<?php

namespace App\Http\Controllers\Web;

use App\Enums\EquipmentStatus;
use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Http\Requests\CatalogFilterRequest;
use App\Http\Requests\EquipmentCalendarRequest;
use App\Http\Requests\EquipmentRequest;
use App\Models\Department;
use App\Models\Document;
use App\Models\Equipment;
use App\Models\Lab;
use App\Models\Tag;
use App\Services\ActivityRecorder;
use App\Support\ScheduleTime;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class EquipmentController extends Controller
{
    /** Catalog with search and filters by department, lab, status and tag. */
    public function index(CatalogFilterRequest $request)
    {
        $this->authorize('viewAny', Equipment::class);

        $user = $request->user();
        $isHead = $user->hasRole(Role::DepartmentHead);
        $filters = $request->only(['q', 'department_id', 'lab_id', 'status', 'tag']);
        $search = $filters['q'] ?? '';
        $model = $request->input('model');
        $sort = $request->input('sort', 'name');
        $direction = $request->input('direction', 'asc');

        $catalog = Equipment::query()
            ->when($isHead, fn ($query) => $query->whereHas('lab', fn ($lab) => $lab->where('department_id', $user->department_id)))
            ->filter(collect($filters)->except('q')->all());

        if ($model !== null) {
            $catalog->where('catalog_model_key', Equipment::catalogModelKey($model));
        }

        $showUnits = $this->applyCatalogSearch(
            $catalog, $search, $model !== null || isset($filters['lab_id']) || isset($filters['department_id'])
        );
        $catalog->orderBy($sort, $direction)->orderBy('id')->withAvailability();

        $equipment = $showUnits
            ? $catalog->with('lab.department')->paginate(12, page: $request->integer('page', 1))
            : $this->paginateCatalogModels($catalog, $sort, $direction, $request->integer('page', 1));
        $equipment->appends($request->except('page'));

        $visibleUnits = $showUnits ? $equipment->getCollection() : $equipment->pluck('unit')->filter();
        $wishlistIds = $user->isBorrower() && $visibleUnits->isNotEmpty()
            ? $user->wishlist()->whereIn('equipment.id', $visibleUnits->pluck('id'))->pluck('equipment.id')->all()
            : [];

        return view('equipment.index', [
            'equipment' => $equipment,
            'model' => $model,
            'showUnits' => $showUnits,
            'modelFilters' => $request->only(['status', 'tag', 'sort', 'direction']),
            'departments' => Department::when($isHead, fn ($query) => $query->whereKey($user->department_id))->orderBy('name')->get(),
            'labs' => Lab::when($isHead, fn ($query) => $query->where('department_id', $user->department_id))->orderBy('name')->get(),
            'tags' => Tag::orderBy('name')->get(),
            'filters' => $filters,
            'sort' => $sort,
            'direction' => $direction,
            'wishlistIds' => $wishlistIds,
        ]);
    }

    /** Numbered units and identifier/location matches use the unit table. */
    private function applyCatalogSearch(Builder $catalog, string $search, bool $showUnits): bool
    {
        if ($search === '') {
            return $showUnits;
        }

        if (preg_match('/^(.*?)\s*#(\d+)$/u', $search, $parts)) {
            $catalog->where(function (Builder $query) use ($parts, $search) {
                $query->where(fn (Builder $name) => $this->whereCatalogLike($name, 'name', '% #'.$parts[2])
                    ->when($parts[1] !== '', fn ($name) => $this->matchCatalogName($name, $parts[1])));
                $literal = $this->escapeCatalogLike($search);
                $this->whereCatalogLike($query, 'serial_number', $literal, 'or');
                $this->whereCatalogLike($query, 'qr_code', $literal, 'or');
            });

            return true;
        }

        $exact = fn ($query) => $this->matchUnitIdentifiers($query, $this->escapeCatalogLike($search));
        if ((clone $catalog)->where($exact)->exists()) {
            $catalog->where($exact);

            return true;
        }

        $pattern = '%'.$this->escapeCatalogLike($search).'%';
        $matchesName = fn ($query) => $this->matchCatalogName($query, $search);
        if (! $showUnits && (clone $catalog)->where($matchesName)->exists()) {
            $catalog->where($matchesName);

            return false;
        }

        $catalog->where(fn ($query) => $this->matchUnitIdentifiers($query, $pattern)->orWhere($matchesName));

        return true;
    }

    private function matchCatalogName(Builder $query, string $search): Builder
    {
        $aliases = config('equipment.catalog_search_aliases', [])[Str::lower($search)] ?? [];

        return $query->where(function (Builder $names) use ($search, $aliases) {
            $this->whereCatalogLike($names, 'name', '%'.$this->escapeCatalogLike($search).'%');

            foreach ($aliases as $alias) {
                $literal = $this->escapeCatalogLike($alias);
                $this->whereCatalogLike($names, 'name', $literal, 'or');
                $this->whereCatalogLike($names, 'name', $literal.' #%', 'or');
            }
        });
    }

    private function matchUnitIdentifiers(Builder $query, string $pattern): Builder
    {
        $this->whereCatalogLike($query, 'serial_number', $pattern);

        return $this->whereCatalogLike($query, 'qr_code', $pattern, 'or')
            ->orWhereHas('lab', fn ($lab) => $this->whereCatalogLike($lab, 'name', $pattern))
            ->orWhereHas('lab.department', fn ($department) => $this->whereCatalogLike($department, 'name', $pattern));
    }

    private function escapeCatalogLike(string $text): string
    {
        return strtr($text, ['!' => '!!', '%' => '!%', '_' => '!_']);
    }

    private function whereCatalogLike(Builder $query, string $column, string $pattern, string $boolean = 'and'): Builder
    {
        $column = $query->getQuery()->getGrammar()->wrap($column);

        return $query->whereRaw("{$column} LIKE ? ESCAPE '!'", [$pattern], $boolean);
    }

    private function paginateCatalogModels(Builder $catalog, string $sort, string $direction, int $page): LengthAwarePaginator
    {
        // CatalogFilterRequest allowlists both values before building these expressions.
        $order = $catalog->getQuery()->getGrammar()->wrap($sort).' '.$direction.', id';
        // Split standalone items by ID, even when their names match.
        $partition = 'PARTITION BY catalog_model_key, CASE WHEN catalog_is_numbered = 0 THEN id END';
        $groups = DB::query()->fromSub((clone $catalog)->reorder()->toBase(), 'units')
            ->select('units.*')
            ->selectRaw("ROW_NUMBER() OVER ({$partition} ORDER BY {$order}) AS group_rank")
            ->selectRaw("COUNT(*) OVER ({$partition}) AS quantity")
            ->selectRaw("FIRST_VALUE(photo_path) OVER ({$partition}
                ORDER BY CASE WHEN NULLIF(TRIM(photo_path), '') IS NULL THEN 1 ELSE 0 END, {$order}) AS group_photo")
            ->selectRaw("SUM(CASE WHEN status <> ? AND has_open_repairs = 0 AND closure_until IS NULL
                AND checked_out_until IS NULL AND booked_until IS NULL THEN 1 ELSE 0 END)
                OVER ({$partition}) AS available", [EquipmentStatus::UnderRepair->value]);

        return DB::query()->fromSub($groups, 'models')->where('group_rank', 1)
            ->orderBy($sort, $direction)->orderBy('id')->paginate(12, page: $page)
            ->through(fn (object $row) => [
                'name' => Equipment::normalizeCatalogModel($row->name),
                'photo_url' => filled($row->group_photo) ? Storage::disk('public')->url($row->group_photo) : null,
                'quantity' => (int) $row->quantity,
                'available' => (int) $row->available,
                'unit' => (int) $row->quantity === 1 ? (new Equipment)->newFromBuilder((array) $row) : null,
            ]);
    }

    public function show(EquipmentCalendarRequest $request, Equipment $equipment)
    {
        $this->authorize('view', $equipment);

        $equipment = Equipment::query()->withAvailability()
            ->with(['lab.department', 'tags', 'documents'])->findOrFail($equipment->id);
        $week = Carbon::parse($request->input('week', ScheduleTime::localNow()->toDateString()), ScheduleTime::timezone())
            ->startOfWeek(Carbon::MONDAY);
        $weekStartUtc = $week->copy()->utc();
        $weekEndUtc = $week->copy()->addWeek()->utc();
        $weekBookings = $equipment->reservations()->blocking()
            ->where('starts_at', '<', $weekEndUtc)
            ->where('ends_at', '>', $weekStartUtc)->orderBy('starts_at')
            ->get(['id', 'starts_at', 'ends_at', 'status']);

        // Free slot picker: upcoming booked windows only (no borrower names).
        $booked = $equipment->reservations()
            ->blocking()
            ->where('ends_at', '>', now())
            ->orderBy('starts_at')
            ->get(['id', 'starts_at', 'ends_at', 'status']);

        // The viewer's own download and acknowledgement state for each document.
        $progress = $request->user()->documents()
            ->whereIn('documents.id', $equipment->documents->pluck('id'))
            ->get()
            ->keyBy('id');

        $wishlisted = $request->user()->isBorrower() && $request->user()->wishlist()->whereKey($equipment->id)->exists();

        return view('equipment.show', compact('equipment', 'booked', 'progress', 'week', 'weekBookings', 'wishlisted'));
    }

    public function qrLabel(Equipment $equipment)
    {
        $this->authorize('update', $equipment);

        return view('equipment.qr-label', compact('equipment'));
    }

    public function create(Request $request)
    {
        $this->authorize('create', Equipment::class);

        return view('equipment.create', $this->formData($request));
    }

    public function store(EquipmentRequest $request): RedirectResponse
    {
        $this->authorize('create', Equipment::class);

        $user = $request->user();
        $labId = $user->hasRole(Role::LabManager) ? $user->lab_id : $request->integer('lab_id');

        // A head may only add to labs of their own department.
        abort_unless(Lab::whereKey($labId)->when(
            $user->hasRole(Role::DepartmentHead),
            fn ($q) => $q->where('department_id', $user->department_id)
        )->exists(), 403);

        $photoPath = $this->storeEquipmentPhoto($request);

        try {
            $equipment = DB::transaction(function () use ($request, $user, $labId, $photoPath) {
                $equipment = Equipment::create([
                    'lab_id' => $labId,
                    'name' => $request->string('name'),
                    'serial_number' => $request->string('serial_number'),
                    'photo_path' => $photoPath,
                ]);
                $equipment->tags()->sync($request->input('tags', []));
                ActivityRecorder::record('equipment.created', $user, $equipment, details: ['name' => $equipment->name, 'serial_number' => $equipment->serial_number]);

                return $equipment;
            });
        } catch (\Throwable $exception) {
            if ($photoPath) {
                Storage::disk('public')->delete($photoPath);
            }
            throw $exception;
        }

        return redirect()->route('equipment.show', $equipment)->with('status', 'Equipment added.');
    }

    public function edit(Request $request, Equipment $equipment)
    {
        $this->authorize('update', $equipment);

        return view('equipment.edit', $this->formData($request) + ['equipment' => $equipment->load('tags')]);
    }

    public function update(EquipmentRequest $request, Equipment $equipment): RedirectResponse
    {
        $this->authorize('update', $equipment);

        $oldPhotoPath = $equipment->photo_path;
        $newPhotoPath = $request->hasFile('photo') ? $this->storeEquipmentPhoto($request) : null;
        $data = [
            'name' => $request->string('name'),
            'serial_number' => $request->string('serial_number'),
        ];
        if ($request->hasFile('photo')) {
            $data['photo_path'] = $newPhotoPath;
        }

        try {
            DB::transaction(function () use ($equipment, $data, $request) {
                $equipment->update($data);
                $equipment->tags()->sync($request->input('tags', []));
                ActivityRecorder::record('equipment.updated', $request->user(), $equipment, details: ['name' => $equipment->name, 'serial_number' => $equipment->serial_number]);
            });
        } catch (\Throwable $exception) {
            if ($newPhotoPath) {
                Storage::disk('public')->delete($newPhotoPath);
            }
            throw $exception;
        }

        // Keep the previous image until the database points at the replacement.
        if ($newPhotoPath && $oldPhotoPath && $oldPhotoPath !== $newPhotoPath) {
            DB::afterCommit(fn () => Storage::disk('public')->delete($oldPhotoPath));
        }

        return redirect()->route('equipment.show', $equipment)->with('status', 'Equipment updated.');
    }

    /** Store on the public disk and fail validation rather than persisting a broken path. */
    private function storeEquipmentPhoto(Request $request): ?string
    {
        $photo = $request->file('photo');
        if (! $photo) {
            return null;
        }

        $path = $photo->store('equipment', 'public');
        if (! is_string($path) || $path === '') {
            throw ValidationException::withMessages(['photo' => 'The equipment photo could not be stored. Please try again.']);
        }

        return $path;
    }

    public function destroy(Request $request, Equipment $equipment): RedirectResponse
    {
        $this->authorize('delete', $equipment);

        DB::transaction(function () use ($equipment, $request) {
            $equipment = Equipment::whereKey($equipment->id)->lockForUpdate()->firstOrFail();
            if ($equipment->reservations()->exists() || $equipment->maintenanceLogs()->exists()) {
                throw ValidationException::withMessages([
                    'equipment' => 'Equipment with reservation or maintenance history cannot be deleted. Keep this record for audit history.',
                ]);
            }
            $photo = $equipment->photo_path;
            $files = $equipment->documents()->distinct()->pluck('file_path');
            ActivityRecorder::record('equipment.deleted', $request->user(), $equipment, details: ['name' => $equipment->name, 'serial_number' => $equipment->serial_number]);
            $equipment->delete();
            DB::afterCommit(function () use ($photo, $files) {
                if ($photo && ! Equipment::where('photo_path', $photo)->exists()) {
                    Storage::disk('public')->delete($photo);
                }
                foreach ($files as $path) {
                    if (! Document::where('file_path', $path)->exists()) {
                        Storage::disk('local')->delete($path);
                    }
                }
            });
        });

        return redirect()->route('equipment.index')->with('status', 'Equipment deleted.');
    }

    private function formData(Request $request): array
    {
        $user = $request->user();

        return [
            'tags' => Tag::orderBy('name')->get(),
            'labs' => Lab::query()
                ->when($user->hasRole(Role::DepartmentHead), fn ($q) => $q->where('department_id', $user->department_id))
                ->when($user->hasRole(Role::LabManager), fn ($q) => $q->whereKey($user->lab_id))
                ->orderBy('name')->get(),
        ];
    }
}
