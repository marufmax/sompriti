<?php

namespace Database\Factories;

use App\Models\Incident;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class IncidentFactory extends Factory
{
    protected $model = Incident::class;

    public function definition(): array
    {
        return [
            'ref_no' => strtoupper(Str::random(10)),
            'reported_on' => now(),
            'happened_at' => $this->faker->date(),
            'reporter' => $this->faker->name(),
            'nature_of_incident' => $this->faker->randomElement(['Bribery', 'Vandalism', 'Harassment', 'Theft', 'Other']),
            'description' => $this->faker->sentence(12),
            'num_of_people_died' => $this->faker->numberBetween(0, 3),
            'num_of_people_injured' => $this->faker->numberBetween(0, 10),
            'is_anonymous' => $this->faker->boolean(20), // 20% anonymous
            'status' => $this->faker->randomElement(['active', 'police_investigation', 'resolved', 'informed']),
            'added_by_id' => User::factory(),
        ];
    }
}
