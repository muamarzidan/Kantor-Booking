<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\BookingStatus;
use App\Models\Asset;
use App\Models\Booking;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CalendarController extends Controller
{
    public function getBookings(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'start' => ['nullable', 'date'],
            'end' => ['nullable', 'date'],
            'asset_id' => ['nullable', 'integer'],
        ]);
        $currentUserId = (int) $request->user()->id;
        $query = Booking::query()
            ->with([
                'asset' => fn ($q) => $q->withTrashed()->select('id', 'name', 'deleted_at'),
            ])
            ->whereIn('status', [BookingStatus::PENDING, BookingStatus::APPROVED, BookingStatus::OVERDUE]);
        if (! empty($validated['start']) && ! empty($validated['end'])) {
            $query->where('start_date', '<', $validated['end'])
                ->where('end_date', '>=', $validated['start']);
        }
        if (! empty($validated['asset_id'])) {
            $query->where('asset_id', (int) $validated['asset_id']);
        }

        $bookings = $query->get()->map(function (Booking $booking) use ($currentUserId) {
            $isOwner = $booking->user_id === $currentUserId;
            $assetName = $booking->asset?->name ?? 'Aset Dihapus';
            $colors = $booking->status->calendarColor();
            $title = $assetName.($isOwner ? ' · Anda' : ' · Terisi');

            return [
                'id' => $booking->id,
                'title' => $title,
                'start' => $booking->start_date->toIso8601String(),
                'end' => $booking->end_date->toIso8601String(),
                'backgroundColor' => $colors['backgroundColor'],
                'borderColor' => $colors['borderColor'],
                'textColor' => $colors['textColor'],
                'extendedProps' => [
                    'asset_name' => $assetName,
                    'is_owner' => $isOwner,
                    'status' => $booking->status->getLabel(),
                    'status_color' => $booking->status->value,
                    'reason' => $isOwner ? $booking->reason : 'Peminjaman Internal',
                ],
            ];
        });

        return response()->json($bookings);
    }

    public function getAssets(): JsonResponse
    {
        $assets = Asset::query()
            ->select('id', 'name', 'type', 'status')
            ->orderBy('name')
            ->get()
            ->map(fn (Asset $asset) => [
                'id' => $asset->id,
                'name' => $asset->name,
                'type' => $asset->type->getLabel(),
            ]);

        return response()->json($assets);
    }
}
