<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Asset;
use Illuminate\Http\Request;

class CalendarController extends Controller
{
    public function getBookings(Request $request)
    {
        $assetId = $request->get('asset_id');
        
        $query = Booking::with(['asset', 'user'])
            ->whereIn('status', ['pending', 'approved', 'overdue']);

        if ($assetId) {
            $query->where('asset_id', $assetId);
        }

        $bookings = $query->get()->map(function ($booking) {
            return [
                'id' => $booking->id,
                'title' => $booking->asset->name . ' - ' . $booking->userName,
                'start' => $booking->start_date->toIso8601String(),
                'end' => $booking->end_date->toIso8601String(),
                'backgroundColor' => $this->getColorByStatus($booking->status->value),
                'borderColor' => $this->getColorByStatus($booking->status->value),
                'extendedProps' => [
                    'asset_name' => $booking->asset->name,
                    'user_name' => $booking->userName,
                    'status' => $booking->status->getLabel(),
                    'reason' => $booking->reason,
                ],
            ];
        });

        return response()->json($bookings);
    }

    public function getAssets()
    {
        $assets = Asset::select('id', 'name', 'type', 'status')
            ->orderBy('name')
            ->get()
            ->map(fn($asset) => [
                'id' => $asset->id,
                'name' => $asset->name,
                'type' => $asset->type->getLabel(),
            ]);

        return response()->json($assets);
    }

    private function getColorByStatus(string $status): string
    {
        return match($status) {
            'pending' => '#6b7280',
            'approved' => '#3b82f6',
            'overdue' => '#dc2626',
            'rejected' => '#ef4444',
            'returned' => '#10b981',
            default => '#6b7280',
        };
    }
}
