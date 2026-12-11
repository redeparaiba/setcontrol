<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Equipment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Equipment>
 */
class EquipmentFactory extends Factory
{
    protected $model = Equipment::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->words(3, true),
            'description' => fake()->sentence(),
            'serial_number' => fake()->unique()->uuid(),
            'brand' => fake()->randomElement(['Canon', 'Sony', 'Nikon', 'Panasonic', 'Blackmagic']),
            'model' => fake()->word() . ' ' . fake()->numerify('###'),
            'status' => fake()->randomElement(['available', 'reserved', 'in_use', 'maintenance']),
            'quantity' => 1,
            'min_quantity' => 1,
            'is_consumable' => false,
            'notes' => fake()->optional()->sentence(),
            'acquisition_date' => fake()->optional()->date(),
            'warranty_until' => fake()->optional()->dateTimeBetween('now', '+2 years'),
        ];
    }

    /**
     * Estado para equipamento disponível.
     */
    public function available(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'available',
        ]);
    }

    /**
     * Estado para equipamento em manutenção.
     */
    public function maintenance(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'maintenance',
        ]);
    }

    /**
     * Estado para equipamento em uso.
     */
    public function inUse(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'in_use',
        ]);
    }
}
