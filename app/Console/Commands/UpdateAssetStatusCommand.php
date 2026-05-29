<?php

namespace App\Console\Commands;

use App\Models\Asset;
use Illuminate\Console\Command;

class UpdateAssetStatusCommand extends Command
{
    protected $signature = 'assets:update-status';
    protected $description = 'Update asset status based on active bookings';

    public function handle(): int
    {
        $this->info('Updating asset statuses...');

        $assets = Asset::whereIn('status', ['available', 'borrowed'])->get();
        
        $updatedCount = 0;
        foreach ($assets as $asset) {
            $oldStatus = $asset->status->value;
            $asset->updateStatusBasedOnBookings();
            
            if ($asset->fresh()->status->value !== $oldStatus) {
                $updatedCount++;
                $this->line("Asset #{$asset->id} ({$asset->name}): {$oldStatus} → {$asset->status->value}");
            }
        }

        $this->info("Completed! {$updatedCount} assets updated.");
        
        return Command::SUCCESS;
    }
}
