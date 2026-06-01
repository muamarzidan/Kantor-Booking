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

        $roleAdmin = Role::create(['name' => 'Super Admin']);
        $roleStaff = Role::create(['name' => 'Staff']);

        $this->call(AdminSeeder::class);

        User::factory(10)->create()->each(function ($user) {
            $user->assignRole('Staff');
        });

        Asset::factory(20)->create();
        $this->call(AssetImageSeeder::class);
    }
}
