<?php

declare(strict_types=1);

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookingApiResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'asset_id' => $this->asset_id,
            'reason' => $this->reason,
            'status' => $this->status->value,
            'status_label' => $this->status->getLabel(),
            'start_date' => $this->start_date->format('Y-m-d H:i'),
            'end_date' => $this->end_date->format('Y-m-d H:i'),
            'admin_note' => $this->admin_note,
            'verification_url' => url("/verify-booking/{$this->id}"),
            'created_at' => $this->created_at?->toIso8601String(),
            'asset' => $this->whenLoaded('asset', function () {
                return [
                    'id' => $this->asset->id,
                    'name' => $this->asset->name,
                    'serial_number' => $this->asset->serial_number,
                    'type' => $this->asset->type?->value,
                    'type_label' => $this->asset->type?->getLabel() ?? '—',
                    'image_url' => $this->asset->image_url,
                ];
            }),
        ];
    }
}
