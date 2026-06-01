<?php

namespace Database\Factories;

use App\Enums\AssetStatus;
use App\Enums\AssetType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Asset>
 */
class AssetFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->words(3, true),
            'image' => 'assets/aset-tetap.jpg',
            'type' => $this->faker->randomElement(AssetType::class),
            'status' => AssetStatus::AVAILABLE,
            'description' => $this->faker->sentence(),
            'serial_number' => $this->faker->uuid(),
        ];
    }
}
