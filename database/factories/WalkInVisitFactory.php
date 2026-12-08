<?php

namespace Database\Factories;

use App\Enums\WalkInPaymentMethod;
use App\Models\User;
use App\Models\WalkInVisit;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<WalkInVisit>
 */
class WalkInVisitFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $checkedInAt = now('Asia/Jakarta');

        return [
            'invoice_code' => 'WLK-'.$checkedInAt->format('Ymd').'-'.strtoupper(Str::random(4)),
            'guest_name' => $this->faker->name(),
            'phone' => '0812'.$this->faker->numerify('########'),
            'gender' => $this->faker->randomElement(['Laki-laki', 'Perempuan']),
            'amount' => 50000,
            'payment_method' => $this->faker->randomElement(WalkInPaymentMethod::values()),
            'visit_date' => $checkedInAt->toDateString(),
            'checked_in_at' => $checkedInAt,
            'notes' => null,
            'recorded_by' => User::factory()->state(['role' => 'admin']),
        ];
    }
}
