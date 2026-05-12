<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ShipmentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'reference' => $this->reference,
            'status' => $this->status,
            'origin' => [
                'city' => $this->origin_city,
                'province' => $this->origin_province,
            ],
            'destination' => [
                'city' => $this->destination_city,
                'province' => $this->destination_province,
            ],
            'scheduled_pickup_at' => $this->scheduled_pickup_at,
            'scheduled_dropoff_at' => $this->scheduled_dropoff_at,
            'picked_up_at' => $this->picked_up_at,
            'delivered_at' => $this->delivered_at,
            'distance_km' => $this->distance_km,
            'customer' => $this->whenLoaded('customer', fn () => [
                'id' => $this->customer->id,
                'name' => $this->customer->name,
            ]),
            'vehicle' => $this->whenLoaded('vehicle', fn () => $this->vehicle ? [
                'id' => $this->vehicle->id,
                'unit_number' => $this->vehicle->unit_number,
                'type' => $this->vehicle->type,
            ] : null),
            'created_at' => $this->created_at,
        ];
    }
}

