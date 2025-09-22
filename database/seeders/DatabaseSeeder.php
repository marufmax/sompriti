<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Incident;
use App\Models\IncidentSocialMediaReaction;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        Incident::factory()
            ->count(10)
            ->has(Comment::factory()->count(5)) // 5 comments per incident
            ->has(IncidentSocialMediaReaction::factory()->count(3)) // 3 social posts per incident
            ->create();
    }
}
