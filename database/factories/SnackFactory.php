<?php

namespace Database\Factories;

use App\Models\Snack;
use Illuminate\Database\Eloquent\Factories\Factory;

class SnackFactory extends Factory
{
    protected $model = Snack::class;

    public function definition(): array
    {
        $categories = ['Biskuit', 'Keripik', 'Cokelat', 'Wafer', 'Permen', 'Kacang'];
        $sugarPer100 = $this->faker->randomFloat(1, 0, 80);

        return [
            'name'              => $this->faker->words(2, true) . ' Snack',
            'brand'             => $this->faker->company(),
            'category'          => $this->faker->randomElement($categories),
            'sugar_per_100g'    => $sugarPer100,
            'calories_per_100g' => $this->faker->numberBetween(200, 560),
            'serving_size_g'    => $this->faker->randomElement([25, 30, 40, 50, 68, 100]),
            'is_active'         => true,
        ];
    }
}
