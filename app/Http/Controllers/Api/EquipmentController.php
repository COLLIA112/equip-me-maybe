<?php

namespace App\Http\Controllers\Api;

use App\Enums\EquipmentStatus;
use App\Http\Controllers\Controller;
use App\Http\Resources\EquipmentResource;
use App\Models\Equipment;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Validation\Rule;

class EquipmentController extends Controller
{
    /** GET /api/equipment?lab_id=&status= */
    public function index(Request $request): AnonymousResourceCollection
    {
        $filters = $request->validate([
            'lab_id' => ['sometimes', 'integer', 'min:1'],
            'status' => ['sometimes', 'string', Rule::enum(EquipmentStatus::class)],
            'page' => ['sometimes', 'integer', 'min:1'],
        ]);
        $items = Equipment::query()
            ->with(['lab', 'tags'])
            ->filter($filters)
            ->orderBy('name')->orderBy('id')
            ->paginate(20)
            ->withQueryString();

        return EquipmentResource::collection($items);
    }
}
