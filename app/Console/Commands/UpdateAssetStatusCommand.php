<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Enums\AssetStatus;
use App\Models\Asset;
use Illuminate\Console\Command;

class UpdateAssetStatusCommand extends Command
{
    protected $signature = 'assets:update-status';
    protected $description = 'Update asset status based on active bookings';

    public function handle(): int
    {
        $this->info('Updating asset statuses...');

        $updatedCount = 0;

        Asset::query()
            ->whereIn('status', [AssetStatus::AVAILABLE, AssetStatus::BORROWED])
            ->lazyById(200)
            ->each(function (Asset $asset) use (&$updatedCount) {
                $oldStatus = $asset->status->value;
                $asset->updateStatusBasedOnBookings();

                if ($asset->fresh()->status->value !== $oldStatus) {
                    $updatedCount++;
                    $this->line("Asset #{$asset->id} ({$asset->name}): {$oldStatus} → {$asset->status->value}");
                }
            });

        $this->info("Completed! {$updatedCount} assets updated.");

        return Command::SUCCESS;
    }
}
