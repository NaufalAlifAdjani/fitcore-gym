<?php

namespace Database\Factories;

use App\Models\AdminActivityLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AdminActivityLog>
 */
class AdminActivityLogFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $now = now('Asia/Jakarta');

        return [
            'user_id' => User::factory()->state(['role' => 'admin']),
            'actor_role' => 'admin',
            'action' => 'login',
            'category' => 'auth',
            'description' => 'Admin login ke Portal Admin.',
            'subject_type' => null,
            'subject_id' => null,
            'metadata' => null,
            'ip_address' => '127.0.0.1',
            'activity_date' => $now->toDateString(),
            'logged_at' => $now,
        ];
    }
}
