<?php

declare(strict_types=1);

namespace App\Data;

use App\Http\Requests\StoreBookingRequest;
use Carbon\CarbonImmutable;

final readonly class CreateBookingData
{
    public function __construct(
        public int $assetId,
        public CarbonImmutable $start,
        public CarbonImmutable $end,
        public string $reason,
    ) {}

    public static function fromRequest(StoreBookingRequest $request): self
    {
        $validated = $request->validated();

        $startDate = (string) $validated['start_date'];
        $endDate = (string) ($validated['end_date'] ?? $startDate);

        $startTime = ! empty($validated['start_time'])
            ? (string) $validated['start_time']
            : '08:00';

        $endTime = ! empty($validated['end_time'])
            ? (string) $validated['end_time']
            : '17:00';

        $start = CarbonImmutable::parse($startDate.' '.$startTime);
        $end = CarbonImmutable::parse($endDate.' '.$endTime);

        return new self(
            assetId: (int) $validated['asset_id'],
            start: $start,
            end: $end,
            reason: (string) $validated['reason'],
        );
    }
}
