<?php

namespace Database\Seeders;

use App\Models\Asset;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $roleAdmin = Role::create(['name' => \App\Enums\UserRole::SUPER_ADMIN->value]);
        $roleStaff = Role::create(['name' => \App\Enums\UserRole::STAFF->value]);

        $this->call(AdminSeeder::class);

        User::factory(10)->create()->each(function ($user) {
            $user->assignRole(\App\Enums\UserRole::STAFF->value);
        });

        Asset::factory(20)->create();
        $this->call(AssetImageSeeder::class);
    }
}
