<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookingApiResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'asset_name' => $this->asset->name,
            'asset_type' => $this->asset->type->getLabel(),
            
            'start_date' => $this->start_date->format('Y-m-d'),
            'end_date' => $this->end_date->format('Y-m-d'),
            
            'status_code' => $this->status->value,
            'status_label' => $this->status->getLabel(),
            
            'reason' => $this->reason,
            'admin_note' => $this->status->value === 'rejected' ? $this->reason : null, 
        ];
    }
}