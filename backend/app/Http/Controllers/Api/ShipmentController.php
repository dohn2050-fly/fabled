<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ShipmentStoreRequest;
use App\Http\Requests\ShipmentUpdateRequest;
use App\Http\Resources\ShipmentResource;
use App\Models\Shipment;
use Illuminate\Http\Request;

class ShipmentController extends Controller
{
    public function index(Request $request)
    {
        $perPage = (int) $request->query('per_page', 15);
        $perPage = max(1, min(100, $perPage));

        $q = Shipment::query()
            ->with(['customer', 'vehicle'])
            ->when($request->filled('status'), fn ($qq) => $qq->where('status', $request->string('status')))
            ->when($request->filled('customer_id'), fn ($qq) => $qq->where('customer_id', (int) $request->query('customer_id')))
            ->when($request->filled('from'), fn ($qq) => $qq->whereDate('scheduled_pickup_at', '>=', $request->date('from')))
            ->when($request->filled('to'), fn ($qq) => $qq->whereDate('scheduled_pickup_at', '<=', $request->date('to')))
            ->when($request->filled('search'), function ($qq) use ($request) {
                $search = '%'.trim((string) $request->query('search')).'%';
                $qq->where('reference', 'like', $search);
            })
            ->orderByDesc('scheduled_pickup_at')
            ->orderByDesc('id');

        return ShipmentResource::collection($q->paginate($perPage));
    }

    public function store(ShipmentStoreRequest $request)
    {
        $shipment = Shipment::create($request->validated());
        $shipment->load(['customer', 'vehicle']);

        return (new ShipmentResource($shipment))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Shipment $shipment)
    {
        $shipment->load(['customer', 'vehicle']);
        return new ShipmentResource($shipment);
    }

    public function update(ShipmentUpdateRequest $request, Shipment $shipment)
    {
        $shipment->fill($request->validated());
        $shipment->save();
        $shipment->load(['customer', 'vehicle']);

        return new ShipmentResource($shipment);
    }

    public function destroy(Shipment $shipment)
    {
        $shipment->delete();
        return response()->json(['ok' => true]);
    }
}

