<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Category>
 */
class CategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $colors = ['#007bff', '#28a745', '#ffc107', '#dc3545', '#6f42c1', '#e83e8c', '#17a2b8', '#fd7e14'];

        return [
            'name'  => $this->faker->unique()->words(2, true),   // مثال: "تصنيف مهم"
            'color' => $this->faker->randomElement($colors),
        ];
    }
}
