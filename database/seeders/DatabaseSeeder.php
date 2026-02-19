<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Asset;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // 1. Buat Role & Permission Dulu (Wajib urutan pertama)
        $roleAdmin = Role::create(['name' => 'Super Admin']);
        $roleStaff = Role::create(['name' => 'Staff']);

        // 2. Jalankan AdminSeeder (User Andre)
        $this->call(AdminSeeder::class);

        // 3. Buat User Staff Dummy (10 orang)
        User::factory(10)->create()->each(function ($user) {
            $user->assignRole('Staff');
        });

        // 4. Buat Asset Dummy (20 barang)
        Asset::factory(20)->create();
    }
}
