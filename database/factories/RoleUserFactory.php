<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\RoleUser>
 */
class RoleUserFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            //
            'role_id' => $this->faker->numberBetween(1, 8), // Assuming you have roles with IDs 1 to 8
            'user_id' => $this->faker->numberBetween(1, 10),
        ];
    }
}
