<?php

declare(strict_types=1);

namespace App\Queries;

use App\Enums\AssetStatus;
use App\Models\Asset;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

final class AssetCatalogQuery
{
    public static function build(Request $request): Builder
    {
        $search = $request->string('search')->toString();
        $assetType = $request->string('asset_type')->toString();
        $availabilityFilter = $request->string('availability')->toString();
        $sortBy = $request->string('sort_by', 'latest')->toString();
        $availableFrom = $request->input('available_from');
        $availableTo = $request->input('available_to');

        return Asset::query()
            ->when($search !== '', function (Builder $query) use ($search) {
                $escaped = addcslashes($search, '%_');

                return $query->where(function (Builder $q) use ($escaped) {
                    $q->where('name', 'like', "%{$escaped}%")
                        ->orWhere('description', 'like', "%{$escaped}%")
                        ->orWhere('serial_number', 'like', "%{$escaped}%");
                });
            })
            ->when($assetType !== '', function (Builder $query) use ($assetType) {
                return $query->where('type', $assetType);
            })
            ->when($availabilityFilter === 'available_now', function (Builder $query) {
                return $query->availableNow();
            })
            ->when($availabilityFilter === 'available_range' && $availableFrom && $availableTo, function (Builder $query) use ($availableFrom, $availableTo) {
                return $query->availableInRange((string) $availableFrom, (string) $availableTo);
            })
            ->when($availabilityFilter === 'maintenance', function (Builder $query) {
                return $query->where('status', AssetStatus::MAINTENANCE);
            })
            ->when($availabilityFilter === 'borrowed', function (Builder $query) {
                return $query->where('status', AssetStatus::BORROWED);
            })
            ->when($availabilityFilter === '' || $availabilityFilter === 'all', function (Builder $query) {
                return $query->whereIn('status', [AssetStatus::AVAILABLE, AssetStatus::BORROWED]);
            })
            ->when($sortBy === 'name_asc', fn (Builder $q) => $q->orderBy('name', 'asc'))
            ->when($sortBy === 'name_desc', fn (Builder $q) => $q->orderBy('name', 'desc'))
            ->when($sortBy === 'latest', fn (Builder $q) => $q->latest())
            ->when($sortBy === 'oldest', fn (Builder $q) => $q->oldest())
            ->with([
                'activeBooking',
                'upcomingBookings' => fn ($q) => $q->limit(1),
                'blockingBookings' => fn ($q) => $q->select('id', 'asset_id', 'start_date', 'end_date', 'status'),
            ]);
    }

    public static function paginate(Request $request, int $perPage = 8, string $pageName = 'assets_page'): LengthAwarePaginator
    {
        return self::build($request)
            ->paginate($perPage, ['*'], $pageName)
            ->withQueryString();
    }
}
