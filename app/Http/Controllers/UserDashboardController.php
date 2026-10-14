<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Actions\Booking\CancelBookingAction;
use App\Actions\Booking\CreateBookingAction;
use App\Data\CreateBookingData;
use App\Enums\AssetStatus;
use App\Enums\AssetType;
use App\Enums\BookingStatus;
use App\Http\Requests\StoreBookingRequest;
use App\Models\Asset;
use App\Models\Booking;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Queries\AssetCatalogQuery;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class UserDashboardController extends Controller
{
    public function index(Request $request): View
    {
        $statusFilter = $request->string('status')->toString();
        $assets = AssetCatalogQuery::paginate($request);

        $userId = (int) auth()->id();

        $myBookings = Booking::query()
            ->where('user_id', $userId)
            ->with('asset')
            ->when($statusFilter !== '', fn ($q) => $q->where('status', $statusFilter))
            ->latest()
            ->paginate(10, ['*'], 'bookings_page')
            ->withQueryString();

        $unreadCount = Booking::query()
            ->where('user_id', $userId)
            ->unread()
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

    public function storeBooking(StoreBookingRequest $request, CreateBookingAction $action): RedirectResponse
    {
        $action->execute($request->user(), CreateBookingData::fromRequest($request));

        return redirect()
            ->route('dashboard')
            ->with('success', 'Permintaan peminjaman berhasil dikirim. Menunggu persetujuan Admin.');
    }

    public function markAsViewed(Booking $booking): RedirectResponse
    {
        Gate::authorize('markViewed', $booking);

        $booking->markAsViewed();

        return back();
    }

    public function markAllAsViewed(): RedirectResponse
    {
        Booking::query()
            ->where('user_id', auth()->id())
            ->unread()
            ->update(['viewed_at' => now()]);

        return back()->with('success', 'Semua notifikasi telah ditandai sebagai dibaca.');
    }

    public function exportPdf(Booking $booking, \App\Services\BookingQrCodeService $qrCodeService): Response|RedirectResponse
    {
        Gate::authorize('exportPdf', $booking);

        $booking->loadMissing(['user', 'asset']);
        $qrCode = $qrCodeService->generateDataUri($booking);
        $verificationUrl = route('booking.verify', $booking);

        $pdf = Pdf::loadView('bookings.pdf', compact('booking', 'qrCode', 'verificationUrl'));

        return $pdf->download("bukti-peminjaman-{$booking->id}.pdf");
    }

    public function verifyBooking(Booking $booking): View
    {
        $booking->loadMissing(['user', 'asset']);

        return view('bookings.verify', compact('booking'));
    }

    public function cancelBooking(Request $request, Booking $booking, CancelBookingAction $action): RedirectResponse
    {
        Gate::authorize('cancel', $booking);

        $request->validate([
            'cancellation_reason' => ['nullable', 'string', 'max:500'],
        ]);

        $action->execute($booking, auth()->user(), $request->input('cancellation_reason'));

        return back()->with('success', 'Pengajuan peminjaman berhasil dibatalkan.');
    }
}
