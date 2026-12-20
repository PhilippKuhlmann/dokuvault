<?php

namespace Database\Factories;

use App\Models\ManagedService;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ManagedService>
 */
class ManagedServiceFactory extends Factory
{
    public function definition(): array
    {
        return ['name' => 'Leistung '.$this->faker->unique()->numerify('#####')];
    }
}
