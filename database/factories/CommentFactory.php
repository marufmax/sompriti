<?php

namespace Database\Factories;

use App\Models\Comment;
use App\Models\Incident;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class CommentFactory extends Factory
{
    protected $model = Comment::class;

    public function definition()
    {
        return [
            'incident_id' => Incident::factory(),
            'user_id' => User::factory(),
            'is_anonymous' => $this->faker->boolean(10),
            'parent_id' => null, // top-level by default
            'content' => $this->faker->sentence(8),
        ];
    }
}
