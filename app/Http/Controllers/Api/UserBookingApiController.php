<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Actions\Booking\CancelBookingAction;
use App\Actions\Booking\CreateBookingAction;
use App\Data\CreateBookingData;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBookingRequest;
use App\Http\Resources\Api\AssetApiResource;
use App\Http\Resources\Api\BookingApiResource;
use App\Models\Booking;
use App\Queries\AssetCatalogQuery;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\Response;

class UserBookingApiController extends Controller
{
    use ApiResponse;

    public function index(Request $request): JsonResponse
    {
        $statusFilter = $request->string('status')->toString();

        $bookings = $request->user()
            ->bookings()
            ->with('asset')
            ->when($statusFilter !== '', fn ($q) => $q->where('status', $statusFilter))
            ->latest('created_at')
            ->paginate((int) $request->input('per_page', 15));

        return $this->successResponse(
            BookingApiResource::collection($bookings),
            'Daftar peminjaman berhasil dimuat.',
            Response::HTTP_OK,
            [
                'current_page' => $bookings->currentPage(),
                'last_page' => $bookings->lastPage(),
                'per_page' => $bookings->perPage(),
                'total' => $bookings->total(),
            ]
        );
    }

    public function assets(Request $request): JsonResponse
    {
        $assets = AssetCatalogQuery::paginate($request, (int) $request->input('per_page', 12));

        return $this->successResponse(
            AssetApiResource::collection($assets),
            'Katalog aset berhasil dimuat.',
            Response::HTTP_OK,
            [
                'current_page' => $assets->currentPage(),
                'last_page' => $assets->lastPage(),
                'per_page' => $assets->perPage(),
                'total' => $assets->total(),
            ]
        );
    }

    public function show(Booking $booking): JsonResponse
    {
        Gate::authorize('view', $booking);

        $booking->loadMissing('asset');

        return $this->successResponse(
            new BookingApiResource($booking),
            'Detail peminjaman berhasil dimuat.'
        );
    }

    public function store(StoreBookingRequest $request, CreateBookingAction $action): JsonResponse
    {
        $booking = $action->execute(
            $request->user(),
            CreateBookingData::fromRequest($request)
        );

        $booking->load('asset');

        return $this->successResponse(
            new BookingApiResource($booking),
            'Permohonan peminjaman berhasil dikirim dan menunggu persetujuan admin.',
            Response::HTTP_CREATED
        );
    }

    public function cancel(Request $request, Booking $booking, CancelBookingAction $action): JsonResponse
    {
        Gate::authorize('cancel', $booking);

        $action->execute($booking, $request->user());

        $booking->refresh()->load('asset');

        return $this->successResponse(
            new BookingApiResource($booking),
            'Permohonan peminjaman berhasil dibatalkan.'
        );
    }
}
