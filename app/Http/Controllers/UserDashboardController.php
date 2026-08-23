<?php

namespace App\Http\Controllers;

use App\Actions\Booking\CreateBookingAction;
use App\Enums\AssetStatus;
use App\Enums\AssetType;
use App\Enums\BookingStatus;
use App\Http\Requests\StoreBookingRequest;
use App\Models\Asset;
use App\Models\Booking;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class UserDashboardController extends Controller
{
    public function index(Request $request)
    {
        $assetType = $request->get('asset_type');
        $statusFilter = $request->get('status');
        $search = $request->get('search');
        $availabilityFilter = $request->get('availability');
        $sortBy = $request->get('sort_by', 'latest');
        $availableFrom = $request->get('available_from');
        $availableTo = $request->get('available_to');

        $assets = Asset::query()
            ->when($search, function ($query) use ($search) {
                return $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%")
                      ->orWhere('serial_number', 'like', "%{$search}%");
                });
            })
            ->when($assetType, function ($query) use ($assetType) {
                return $query->where('type', $assetType);
            })
            ->when($availabilityFilter === 'available_now', function ($query) {
                return $query->availableNow();
            })
            ->when($availabilityFilter === 'available_range' && $availableFrom && $availableTo, function ($query) use ($availableFrom, $availableTo) {
                return $query->availableInRange($availableFrom, $availableTo);
            })
            ->when($availabilityFilter === 'maintenance', function ($query) {
                return $query->where('status', AssetStatus::MAINTENANCE);
            })
            ->when($availabilityFilter === 'borrowed', function ($query) {
                return $query->where('status', AssetStatus::BORROWED);
            })
            ->when(!$availabilityFilter || $availabilityFilter === 'all', function ($query) {
                return $query->whereIn('status', [AssetStatus::AVAILABLE, AssetStatus::BORROWED]);
            })
            ->when($sortBy === 'name_asc', function ($query) {
                return $query->orderBy('name', 'asc');
            })
            ->when($sortBy === 'name_desc', function ($query) {
                return $query->orderBy('name', 'desc');
            })
            ->when($sortBy === 'latest', function ($query) {
                return $query->latest();
            })
            ->when($sortBy === 'oldest', function ($query) {
                return $query->oldest();
            })
            ->with(['activeBooking', 'upcomingBookings'])
            ->paginate(8, ['*'], 'assets_page')
            ->withQueryString();

        $myBookings = Booking::where('user_id', auth()->id())
            ->with('asset')
            ->when($statusFilter, function ($query) use ($statusFilter) {
                return $query->where('status', $statusFilter);
            })
            ->latest()
            ->paginate(10, ['*'], 'bookings_page')
            ->withQueryString();

        $unreadCount = Booking::where('user_id', auth()->id())
            ->whereNull('viewed_at')
            ->where(function ($query) {
                $query->whereNotNull('approved_at')
                      ->orWhereNotNull('rejected_at');
            })
            ->count();

        $assetTypes = AssetType::cases();
        $bookingStatuses = BookingStatus::cases();

        return view('dashboard', compact(
            'assets', 
            'myBookings', 
            'unreadCount',
            'assetTypes',
            'bookingStatuses'
        ));
    }

    public function storeBooking(StoreBookingRequest $request, CreateBookingAction $action)
    {
        $action->execute($request->user(), $request->validated());
        
        return redirect()
            ->route('dashboard')
            ->with('success', 'Permintaan peminjaman berhasil dikirim. Menunggu persetujuan Admin.');
    }

    public function markAsViewed(Booking $booking)
    {
        if ($booking->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        $booking->markAsViewed();

        return back();
    }

    public function markAllAsViewed()
    {
        Booking::where('user_id', auth()->id())
            ->whereNull('viewed_at')
            ->where(function ($query) {
                $query->whereNotNull('approved_at')
                      ->orWhereNotNull('rejected_at');
            })
            ->update(['viewed_at' => now()]);

        return back()->with('success', 'Semua notifikasi telah ditandai sebagai dibaca.');
    }

    public function exportPdf(Booking $booking)
    {
        if ($booking->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }
        if ($booking->status !== BookingStatus::APPROVED) {
            return back()->with('error', 'Hanya booking yang disetujui yang dapat di-export.');
        }

        $pdf = Pdf::loadView('bookings.pdf', compact('booking'));
        
        return $pdf->download("booking-confirmation-{$booking->id}.pdf");
    }

    public function cancelBooking(Booking $booking)
    {
        if ($booking->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        if ($booking->status !== BookingStatus::PENDING) {
            return back()->with('error', 'Hanya pengajuan berstatus menunggu persetujuan yang dapat dibatalkan.');
        }

        $booking->update([
            'status' => BookingStatus::CANCELLED,
        ]);

        return back()->with('success', 'Pengajuan peminjaman berhasil dibatalkan.');
    }
}