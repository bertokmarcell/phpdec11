<?php

namespace Database\Factories;
use App\Models\User;
use App\Models\competition;
use App\Models\Result;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Result>
 */
class ResultFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'point' => random_int(0, 100),
            'competition_id' => Competition::factory(),
            'user_id' => User::factory()
        ];
    }
}
