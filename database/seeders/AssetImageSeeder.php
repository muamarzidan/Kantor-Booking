<?php

namespace Database\Seeders;

use App\Models\Asset;
use Illuminate\Database\Seeder;

class AssetImageSeeder extends Seeder
{
    public function run(): void
    {
        Asset::query()
            ->whereNull('image')
            ->orWhere('image', '')
            ->orWhere('image', 'aset-tetap.jpg')
            ->update(['image' => 'assets/aset-tetap.jpg']);
    }
}
