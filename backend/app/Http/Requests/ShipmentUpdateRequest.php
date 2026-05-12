<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ShipmentUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $shipmentParam = $this->route('shipment');
        $shipmentId = is_object($shipmentParam) ? ($shipmentParam->id ?? null) : $shipmentParam;

        return [
            'customer_id' => ['sometimes', 'required', 'integer', 'exists:customers,id'],
            'vehicle_id' => ['sometimes', 'nullable', 'integer', 'exists:vehicles,id'],
            'reference' => ['sometimes', 'required', 'string', 'max:255', 'unique:shipments,reference,'.$shipmentId],
            'origin_city' => ['sometimes', 'required', 'string', 'max:255'],
            'origin_province' => ['sometimes', 'required', 'string', 'max:32'],
            'destination_city' => ['sometimes', 'required', 'string', 'max:255'],
            'destination_province' => ['sometimes', 'required', 'string', 'max:32'],
            'scheduled_pickup_at' => ['sometimes', 'nullable', 'date'],
            'scheduled_dropoff_at' => ['sometimes', 'nullable', 'date'],
            'picked_up_at' => ['sometimes', 'nullable', 'date'],
            'delivered_at' => ['sometimes', 'nullable', 'date'],
            'status' => ['sometimes', 'required', 'in:planned,in_transit,delivered,cancelled'],
            'distance_km' => ['sometimes', 'nullable', 'numeric', 'min:0'],
        ];
    }
}

