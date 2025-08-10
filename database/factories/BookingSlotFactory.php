<?php

namespace Database\Factories;

use App\Models\Booking;
use App\Models\BookingSlot;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BookingSlot>
 */
class BookingSlotFactory extends Factory {
    public function definition(): array {
        $start = $this->faker->dateTimeBetween('+1 day', '+2 days');
        $end = (clone $start)->modify('+1 hour');

        return [
            'booking_id' => Booking::factory(),
            'start_time' => $start,
            'end_time' => $end,
        ];
    }
}
