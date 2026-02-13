<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Location>
 */
class LocationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'Code' => fake()->unique()->bothify('LOC###'),
            'Name' => fake()->company().' Library',
            'Description' => fake()->sentence(),
            'ISPUSTELING' => false,
            'LocationLibrary_id' => 1,
            'IsPrintBarcode' => true,
            'IsGenerateVisitorNumber' => true,
            'IsInformationSought' => false,
            'IsVisitsDestination' => true,
            'CreateDate' => now(),
            'CreateTerminal' => fake()->ipv4(),
        ];
    }
}
