<?php

namespace Database\Factories;

use App\Models\SugarLog;
use App\Models\Snack;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class SugarLogFactory extends Factory
{
    protected $model = SugarLog::class;

    public function definition(): array
    {
        $snack  = Snack::inRandomOrder()->first();
        $amount = $this->faker->randomFloat(1, 20, 200);
        $sugar  = $snack ? round(($snack->sugar_per_100g / 100) * $amount, 2) : 0;
        $cal    = $snack ? round(($snack->calories_per_100g / 100) * $amount, 2) : 0;

        return [
            'user_id'        => User::factory(),
            'snack_id'       => $snack?->id,
            'snack_name'     => $snack ? $snack->name . ($snack->brand ? " ({$snack->brand})" : '') : 'Unknown Snack',
            'amount_g'       => $amount,
            'total_sugar'    => $sugar,
            'total_calories' => $cal,
            'consumed_at'    => $this->faker->dateTimeBetween('-30 days', 'now'),
        ];
    }
}
