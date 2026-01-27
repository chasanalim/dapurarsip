<?php

namespace Database\Factories;

use App\Models\Form;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Survey>
 */
class SurveyFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->sentence(4),
            'description' => fake()->sentence(),
            'form_id' => Form::factory(),
            'frequency_code' => 'MONTHLY',
            'periode' => now()->format('Y-m'),
            'open_date' => now()->subDays(5),
            'close_date' => now()->addDays(25),
            'is_active' => true,
            'created_by' => 1,
            'updated_by' => 1,
        ];
    }
}
