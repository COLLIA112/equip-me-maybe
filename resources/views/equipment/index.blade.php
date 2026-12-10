
<x-app-layout>

    @php
        $isBorrower = auth()->user()->isBorrower();
        $searchId = $model === null ? 'global-search' : 'model-search';
        $activeFilters = count(\Illuminate\Support\Arr::except($filters, ['q']));

        $packageIcon = 'M12 3 3 8l9 5 9-5-9-5z M3 8v8l9 5 9-5V8 M12 13v8';

        $heartIcon = 'M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8L12 21l8.8-8.6a5.5 5.5 0 0 0 0-7.8z';
    @endphp

    <x-slot name="header">

        <div class="flex w-full flex-wrap items-center justify-between gap-4">

            <div class="min-w-0">

                <p class="mb-2 text-xs font-bold uppercase tracking-widest text-blue-700">
                    Equipment Management
                </p>

                <h1 class="page-title">
                    {{ $model ?? 'Equipment catalog' }}
                </h1>

                <p class="mt-2 text-sm text-slate-600">
                    Discover laboratory equipment and explore available resources.
                </p>

            </div>

            <div class="flex flex-wrap items-center gap-3">

                @if ($isBorrower)

                    <a href="{{ route('wishlist.index') }}"
                       class="inline-flex min-h-11 items-center gap-2 rounded-xl border border-slate-300 px-4 py-2 text-sm font-semibold text-blue-700 hover:bg-slate-100">

                        <svg class="h-5 w-5 shrink-0"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.75"
                             stroke-linecap="round"
                             stroke-linejoin="round"
                             aria-hidden="true">

                            <path d="{{ $heartIcon }}"/>

                        </svg>

                        My wishlist

                    </a>

                @endif

                @can('create', \App\Models\Equipment::class)

                    <a href="{{ route('equipment.create') }}"
                       class="inline-flex min-h-11 items-center gap-2 rounded-xl bg-blue-700 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-800">

                        <svg class="h-5 w-5"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2"
                             stroke-linecap="round"
                             aria-hidden="true">

                            <path d="M12 5v14 M5 12h14"/>

                        </svg>

                        Add equipment

                    </a>

                @endcan

            </div>

        </div>

    </x-slot>

    <div class="catalog-page space-y-6">

        @if ($model === null)
            @can('manage_equipment')
                <x-card>
                    <h2 class="text-lg font-semibold">Export and print</h2>
                    <p class="mt-2 text-sm text-slate-600">Downloads include only equipment you manage, regardless of catalog filters. Spreadsheet formula cells are escaped in CSV exports.</p>
                    <div class="mt-4 flex flex-wrap gap-4 text-sm font-semibold text-blue-700">
                        <a class="underline" href="{{ route('equipment.tools.export') }}">Export equipment CSV</a>
                        <a class="underline" href="{{ route('equipment.tools.labels') }}">Choose QR labels to print</a>
                        <a class="underline" href="{{ route('equipment.tools.template') }}">Download import template</a>
                        @if (auth()->user()->hasRole(\App\Enums\Role::LabManager))
                            <a class="underline" href="{{ route('equipment.tools.index') }}">Import and clone equipment</a>
                        @endif
                    </div>
                </x-card>
            @endcan
        @endif

        @if ($model !== null)

            <a href="{{ route('equipment.index') }}"
               class="inline-flex min-h-11 items-center gap-2 text-sm font-semibold text-blue-700 underline underline-offset-4">

                <svg class="h-4 w-4"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2"
                     stroke-linecap="round"
                     stroke-linejoin="round"
                     aria-hidden="true">

                    <path d="M19 12H5 M12 5l-7 7 7 7"/>

                </svg>

                Back to equipment catalog

            </a>

        @else

            {{-- Catalog welcome banner --}}

            <section class="dashboard-hero relative overflow-hidden rounded-2xl p-6 text-white sm:p-8"
                     aria-labelledby="catalog-welcome-heading">

                <div class="dashboard-hero-decoration"
                     aria-hidden="true">
                </div>

                <div class="relative flex items-center justify-between gap-6">

                    <div class="min-w-0">

                        <p class="text-xs font-semibold uppercase tracking-widest text-blue-100">
                            Explore our resources
                        </p>

                        <h2 id="catalog-welcome-heading"
                            class="mt-3 text-2xl font-bold text-white sm:text-3xl">

                            The right equipment for every project.

                        </h2>

                        <p class="mt-3 max-w-xl text-sm leading-relaxed text-blue-100">

                            Find equipment, check availability and discover the resources you need for your laboratory activities.

                        </p>

                        <a href="#catalog-search"
                           class="dashboard-hero-button mt-5 inline-flex min-h-11 items-center gap-2 rounded-xl px-4 py-2 text-sm font-semibold">

                            Explore catalog

                            <svg class="h-4 w-4"
                                 viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="2"
                                 stroke-linecap="round"
                                 stroke-linejoin="round"
                                 aria-hidden="true">

                                <path d="M12 5v14 M5 12l7 7 7-7"/>

                            </svg>

                        </a>

                    </div>

                    <div class="hidden shrink-0 lg:block"
                         aria-hidden="true">

                        <svg viewBox="0 0 180 150"
                             class="h-36 w-44"
                             fill="none">

                            <circle cx="90" cy="75" r="65"
                                    fill="white" fill-opacity=".07"/>

                            <rect x="24" y="38"
                                  width="112" height="76" rx="12"
                                  fill="#1E3A8A"
                                  stroke="#BFDBFE" stroke-width="2"/>

                            <rect x="34" y="48"
                                  width="92" height="53" rx="5"
                                  fill="#60A5FA"/>

                            <path d="M13 120h134l-8 10H21Z"
                                  fill="#DBEAFE"/>

                            <rect x="108" y="14"
                                  width="55" height="55" rx="15"
                                  fill="#EFF6FF"/>

                            <circle cx="132" cy="37" r="11"
                                    stroke="#1D4ED8"
                                    stroke-width="3"/>

                            <path d="m140 45 9 9"
                                  stroke="#1D4ED8"
                                  stroke-width="3"
                                  stroke-linecap="round"/>

                            <path d="M52 75h54 M79 58v34"
                                  stroke="#DBEAFE"
                                  stroke-width="3"
                                  stroke-linecap="round"/>

                        </svg>

                    </div>

                </div>

            </section>

        @endif

        {{-- Search and filter panel --}}

        <form id="catalog-search"
              method="GET"
              role="search"
              aria-label="Equipment catalog"
              data-instant-filters
              class="ui-card catalog-filter-panel">

            @if ($model !== null)
                <input type="hidden" name="model" value="{{ $model }}">
            @endif

            <div class="mb-5 flex flex-wrap items-center justify-between gap-3">

                <div>

                    <h2 class="text-lg font-bold text-slate-950">
                        Find equipment
                    </h2>

                    <p id="catalog-filter-help"
                       class="mt-1 text-sm text-slate-600">

                        Search by model, serial number or QR code.
                        Results update automatically as you search or change filters.

                    </p>

                </div>

                <span class="rounded-full bg-blue-50 px-3 py-1.5 text-xs font-semibold text-blue-700">

                    {{ $equipment->total() }} results

                </span>

            </div>

            <div class="catalog-search-row flex flex-wrap items-end gap-3 sm:flex-nowrap">

                <div class="min-w-0 flex-1">

                    <label for="{{ $searchId }}"
                           class="mb-2 block text-sm font-semibold">

                        {{ $model === null ? 'Search equipment' : 'Search this model' }}

                    </label>

                    <div class="relative">

                        <svg class="pointer-events-none absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-500"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.75"
                             stroke-linecap="round"
                             aria-hidden="true">

                            <circle cx="11" cy="11" r="7"/>
                            <path d="m16 16 5 5"/>

                        </svg>

                        <input id="{{ $searchId }}"
                               type="search"
                               name="q"
                               data-filter-search
                               data-global-search aria-keyshortcuts="Alt+/"
                               aria-describedby="catalog-filter-help"
                               value="{{ $filters['q'] ?? '' }}"
                               maxlength="150"
                               placeholder="Model, serial, or QR"
                               class="catalog-search-input min-h-11 w-full rounded-xl border-slate-300 pl-10 text-base sm:text-sm">

                    </div>

                </div>

                <button type="submit"
                        class="inline-flex min-h-11 items-center justify-center rounded-xl bg-blue-700 px-5 text-sm font-semibold text-white hover:bg-blue-800">

                    {{ $model === null ? 'Search' : 'Search model' }}

                </button>

            </div>

            @if ($model === null)

                <p class="mt-2 text-xs text-slate-600">
                    Keyboard shortcut: Alt + /
                </p>

            @endif

            <details data-filter-disclosure
                     class="catalog-filter-disclosure group mt-5 rounded-xl border border-slate-200"
                     @if ($activeFilters || $sort !== 'name' || $direction !== 'asc') open @endif>

                <summary class="min-h-11 cursor-pointer rounded-xl bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-800 hover:bg-slate-100">

                    Filters and sorting

                    @if ($activeFilters)

                        <span class="ml-2 font-medium tabular-nums text-slate-600">
                            ({{ $activeFilters }} active)
                        </span>

                    @endif

                </summary>

                <div class="grid gap-4 border-t border-slate-200 p-4 sm:grid-cols-2 xl:grid-cols-3">

                    <label class="block min-w-0 text-sm font-medium">

                        Department

                        <select onchange="this.form.requestSubmit()"
                                name="department_id"
                                class="mt-2 min-h-11 w-full rounded-lg border-slate-300 text-base sm:text-sm">

                            <option value="">All departments</option>

                            @foreach ($departments as $d)
                                <option value="{{ $d->id }}" @selected(($filters['department_id'] ?? '') == $d->id)>{{ $d->name }}</option>
                            @endforeach

                        </select>

                    </label>

                    <label class="block min-w-0 text-sm font-medium">

                        Lab

                        <select onchange="this.form.requestSubmit()"
                                name="lab_id"
                                class="mt-2 min-h-11 w-full rounded-lg border-slate-300 text-base sm:text-sm">

                            <option value="">All labs</option>

                            @foreach ($labs as $l)
                                <option value="{{ $l->id }}" @selected(($filters['lab_id'] ?? '') == $l->id)>{{ $l->name }}</option>
                            @endforeach

                        </select>

                    </label>

                    <label class="block min-w-0 text-sm font-medium">

                        Equipment status

                        <select onchange="this.form.requestSubmit()"
                                name="status"
                                class="mt-2 min-h-11 w-full rounded-lg border-slate-300 text-base sm:text-sm">

                            <option value="">Any status</option>

                            @foreach (\App\Enums\EquipmentStatus::cases() as $s)
                                <option value="{{ $s->value }}" @selected(($filters['status'] ?? '') === $s->value)>{{ $s->label() }}</option>
                            @endforeach

                        </select>

                    </label>

                    <label class="block min-w-0 text-sm font-medium">

                        Equipment tag

                        <select onchange="this.form.requestSubmit()"
                                name="tag"
                                class="mt-2 min-h-11 w-full rounded-lg border-slate-300 text-base sm:text-sm">

                            <option value="">Any tag</option>

                            @foreach ($tags as $t)
                                <option value="{{ $t->id }}" @selected(($filters['tag'] ?? '') == $t->id)>{{ $t->name }}</option>
                            @endforeach

                        </select>

                    </label>

                    <label class="block min-w-0 text-sm font-medium">

                        Sort by

                        <select name="sort"
                                onchange="this.form.requestSubmit()"
                                class="mt-2 min-h-11 w-full rounded-lg border-slate-300 text-base sm:text-sm">

                            @foreach ([
                                'name' => 'Name',
                                'serial_number' => 'Serial number',
                                'status' => 'Status',
                                'created_at' => 'Date added'
                            ] as $value => $label)

                                <option value="{{ $value }}" @selected($sort === $value)>{{ $label }}</option>

                            @endforeach

                        </select>

                    </label>

                    <label class="block min-w-0 text-sm font-medium">

                        Order

                        <select name="direction"
                                onchange="this.form.requestSubmit()"
                                class="mt-2 min-h-11 w-full rounded-lg border-slate-300 text-base sm:text-sm">

                            <option value="asc" @selected($direction === 'asc')>Ascending</option>
                            <option value="desc" @selected($direction === 'desc')>Descending</option>

                        </select>

                    </label>

                    <button type="submit"
                            class="min-h-11 rounded-lg bg-blue-700 px-4 text-sm font-semibold text-white hover:bg-blue-800">

                        Apply filters

                    </button>

                </div>

            </details>

            @if (count($filters))

                <a href="{{ route('equipment.index', $model === null ? ['clear' => 1] : ['model' => $model]) }}"
                   class="mt-3 inline-flex min-h-11 items-center gap-2 text-sm font-semibold text-blue-700 underline underline-offset-4">

                    <svg class="h-4 w-4"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round"
                         aria-hidden="true">

                        <path d="M6 6l12 12 M18 6L6 18"/>

                    </svg>

                    Clear filter

                </a>

            @endif

        </form>

        {{-- Catalog results --}}

        <section aria-labelledby="catalog-results-heading">

            <div class="mb-4 flex flex-wrap items-center justify-between gap-3">

                <div>

                    <h2 id="catalog-results-heading"
                        class="text-xl font-bold text-slate-950">

                        {{ $model === null ? 'Browse equipment' : 'Equipment units' }}

                    </h2>

                    <p class="mt-1 text-sm text-slate-600">

                        Select equipment to view its details and availability.

                    </p>

                </div>

                <x-list-summary :paginator="$equipment" />

            </div>

            @if ($equipment->isEmpty())

                <x-card>

                    <x-empty-state>

                        {{ count($filters) || $model !== null
                            ? 'No equipment matches your filters. Clear the filters to see all available items.'
                            : 'No equipment has been added yet. Please check back later.' }}

                    </x-empty-state>

                </x-card>

            @elseif ($showUnits)

                @include('equipment._units')

            @else

                <div class="catalog-grid grid min-w-0 gap-4 sm:grid-cols-2 xl:grid-cols-3">

                    @foreach ($equipment as $group)

                        @php
                            $item = $group['unit'];

                            $url = $item
                                ? route('equipment.show', $item)
                                : route('equipment.index', ['model' => $group['name']] + $modelFilters);
                        @endphp

                        <article class="equipment-card catalog-card flex min-w-0 flex-col">

                            <div class="equipment-card-media relative">

                                @if ($group['photo_url'])

                                    <img src="{{ $group['photo_url'] }}"
                                         alt="{{ $item?->name ?? $group['name'] }}"
                                         loading="lazy"
                                         class="h-full w-full object-contain">

                                @else

                                    <div class="catalog-placeholder flex flex-col items-center gap-3">

                                        <svg class="h-16 w-16"
                                             viewBox="0 0 24 24"
                                             fill="none"
                                             stroke="currentColor"
                                             stroke-width="1.25"
                                             stroke-linecap="round"
                                             stroke-linejoin="round"
                                             aria-hidden="true">

                                            <path d="{{ $packageIcon }}"/>

                                        </svg>

                                        <span class="text-xs font-medium text-slate-600">
                                            No equipment image available
                                        </span>

                                    </div>

                                @endif

                                @if (! $item)

                                    <span class="catalog-model-label absolute left-3 top-3 rounded-full px-3 py-1.5 text-xs font-semibold">

                                        Multiple units

                                    </span>

                                @endif

                            </div>

                            <div class="flex flex-1 flex-col p-5">

                                <p class="mb-2 text-xs font-semibold uppercase tracking-wider text-slate-600">

                                    {{ $item ? 'Equipment unit' : 'Equipment model' }}

                                </p>

                                <h3 class="text-lg font-bold leading-snug">

                                    <a href="{{ $url }}"
                                       class="inline-flex min-h-11 max-w-full items-center break-words text-blue-800 underline decoration-blue-300 underline-offset-4 hover:decoration-current">

                                        {{ $item?->name ?? $group['name'] }}

                                    </a>

                                </h3>

                                @if ($item)

                                    <div class="catalog-availability mt-3 rounded-xl border border-slate-200 bg-slate-50 p-3">

                                        <p class="mb-2 text-xs font-semibold text-slate-600">

                                            Availability

                                        </p>

                                        <x-availability-glance :equipment="$item" />

                                    </div>

                                @else

                                    <dl class="mt-4 grid grid-cols-2 gap-3">

                                        <div class="catalog-count rounded-xl border border-slate-200 bg-slate-50 p-3">

                                            <dt class="text-xs font-semibold text-slate-600">
                                                Quantity:
                                            </dt>

                                            <dd class="mt-1 text-2xl font-bold tabular-nums text-slate-950">
                                                {{ $group['quantity'] }}
                                            </dd>

                                        </div>

                                        <div class="catalog-count rounded-xl border border-slate-200 bg-slate-50 p-3">

                                            <dt class="text-xs font-semibold text-slate-600">
                                                Available:
                                            </dt>

                                            <dd class="mt-1 text-2xl font-bold tabular-nums {{ $group['available'] > 0 ? 'text-green-700' : 'text-slate-600' }}">
                                                {{ $group['available'] }}
                                            </dd>

                                        </div>

                                    </dl>

                                    <p class="sr-only">Quantity: {{ $group['quantity'] }}. Available: {{ $group['available'] }}.</p>

                                @endif

                                <div class="mt-auto space-y-3 pt-5">

                                    <a href="{{ $url }}"
                                       class="catalog-details-button inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-xl bg-blue-700 px-4 py-3 text-sm font-semibold text-white hover:bg-blue-800">

                                        {{ $item ? 'View equipment details' : 'View equipment units' }}

                                        <svg class="h-4 w-4 shrink-0"
                                             viewBox="0 0 24 24"
                                             fill="none"
                                             stroke="currentColor"
                                             stroke-width="2"
                                             stroke-linecap="round"
                                             stroke-linejoin="round"
                                             aria-hidden="true">

                                            <path d="M5 12h14 M12 5l7 7-7 7"/>

                                        </svg>

                                    </a>

                                    @if ($item && $isBorrower)

                                        @include('equipment._wishlist-action', [
                                            'item' => $item,
                                            'wishlisted' => in_array($item->id, $wishlistIds)
                                        ])

                                    @endif

                                </div>

                            </div>

                        </article>

                    @endforeach

                </div>

            @endif

            <div class="mt-6">
                {{ $equipment->links() }}
            </div>

        </section>

    </div>

</x-app-layout>
