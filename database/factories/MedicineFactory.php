<?php

namespace Database\Factories;

use App\Models\Medicine;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Medicine>
 */
class MedicineFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->word(),
            'brand' => $this->faker->company(),
            'category' => $this->faker->randomElement(['Antibiotic', 'Painkiller', 'Vitamin', 'Cold & Flu', 'Digestion', 'Allergy']),
            'expiry_date' => $this->faker->dateTimeBetween('+3 months', '+2 years'),
        ];
    }
}
