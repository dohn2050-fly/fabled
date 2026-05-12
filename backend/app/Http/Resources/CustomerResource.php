<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CustomerResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'industry' => $this->industry,
            'email' => $this->email,
            'phone' => $this->phone,
            'city' => $this->city,
            'province' => $this->province,
            'status' => $this->status,
            'shipments_count' => $this->whenCounted('shipments'),
            'invoices_count' => $this->whenCounted('invoices'),
            'created_at' => $this->created_at,
        ];
    }
}

