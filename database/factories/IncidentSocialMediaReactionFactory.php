<?php

namespace Database\Factories;

use App\Models\Comment;
use App\Models\Incident;
use App\Models\IncidentSocialMediaReaction;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class IncidentSocialMediaReactionFactory extends Factory
{
    protected $model = IncidentSocialMediaReaction::class;

    public function definition()
    {
        return [
            'incident_id' => Incident::factory(),
            'platform' => $this->faker->randomElement(['twitter', 'facebook', 'instagram']),
            'post_id' => $this->faker->uuid(),
            'author_name' => $this->faker->name(),
            'author_handle' => '@' . $this->faker->userName(),
            'author_profile_url' => $this->faker->url(),
            'content' => $this->faker->sentence(15),
            'media' => [$this->faker->imageUrl()],
            'like_count' => $this->faker->numberBetween(0, 5000),
            'share_count' => $this->faker->numberBetween(0, 1000),
            'comment_count' => $this->faker->numberBetween(0, 200),
            'post_url' => $this->faker->url(),
            'added_by_id' => User::factory(),
        ];
    }
}
