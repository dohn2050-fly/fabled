<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ShipmentStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'customer_id' => ['required', 'integer', 'exists:customers,id'],
            'vehicle_id' => ['nullable', 'integer', 'exists:vehicles,id'],
            'reference' => ['required', 'string', 'max:255', 'unique:shipments,reference'],
            'origin_city' => ['required', 'string', 'max:255'],
            'origin_province' => ['required', 'string', 'max:32'],
            'destination_city' => ['required', 'string', 'max:255'],
            'destination_province' => ['required', 'string', 'max:32'],
            'scheduled_pickup_at' => ['nullable', 'date'],
            'scheduled_dropoff_at' => ['nullable', 'date'],
            'picked_up_at' => ['nullable', 'date'],
            'delivered_at' => ['nullable', 'date'],
            'status' => ['required', 'in:planned,in_transit,delivered,cancelled'],
            'distance_km' => ['nullable', 'numeric', 'min:0'],
        ];
    }
}

