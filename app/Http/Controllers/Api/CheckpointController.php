<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\AuthorizationResource;
use App\Http\Resources\ReservationResource;
use App\Models\Equipment;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CheckpointController extends Controller
{
    /** GET /api/equipment/{code}/authorization : who holds it, until when, and is it authorized right now. */
    public function authorization(Equipment $equipment): AuthorizationResource
    {
        $equipment->setRelation('current', $equipment->currentCheckout());

        return new AuthorizationResource($equipment);
    }

    /** GET /api/reservations/active : everything currently checked out. */
    public function active(Request $request): AnonymousResourceCollection
    {
        $request->validate(['page' => ['sometimes', 'integer', 'min:1']]);

        $reservations = Reservation::query()
            ->checkedOut()
            ->with(['equipment', 'user'])
            ->orderBy('ends_at')->orderBy('id')
            ->paginate(20)->withQueryString();

        return ReservationResource::collection($reservations);
    }
}
