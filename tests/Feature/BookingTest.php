<?php

namespace Feature;

use App\Http\Controllers\BookingController;
use App\Http\Controllers\BookingSlotController;
use App\Models\Booking;
use App\Models\BookingSlot;
use App\Models\User;
use App\Services\SlotConflictService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Mockery;
use Tests\TestCase;

class BookingTest extends TestCase {
    use RefreshDatabase;

    public function test_create_booking_with_multiple_slots() {
        $user = User::factory()->create();

        $slots = [
            ['start_time' => '2025-05-25 12:00:00', 'end_time' => '2025-05-25 13:00:00'],
            ['start_time' => '2025-05-25 14:00:00', 'end_time' => '2025-05-25 15:00:00'],
        ];

        $request = Request::create('/bookings', 'POST', ['slots' => $slots]);
        $request->setUserResolver(fn() => ['id' => $user->id]);

        $slotConflictServiceMock = Mockery::mock(SlotConflictService::class);
        $slotConflictServiceMock->shouldReceive('hasConflict')->once()->with($slots)->andReturn(false);

        $controller = new BookingController($slotConflictServiceMock);

        $response = $controller->store($request);

        $this->assertEquals(201, $response->status());
        $this->assertArrayHasKey('id', $response->getData(true));
        $this->assertArrayHasKey('slots', $response->getData(true));
        $this->assertCount(2, $response->getData(true)['slots']);
    }

    public function test_add_slot_with_conflict_returns_error() {
        $user = User::factory()->create();
        $booking = Booking::factory()->create(['user_id' => $user->id]);

        $request = Request::create("/bookings/{$booking->id}/slots", 'POST', [
            'start_time' => '2025-05-25 12:00:00',
            'end_time' => '2025-05-25 13:00:00',
        ]);
        $request->setUserResolver(fn() => ['id' => $user->id]);

        $slotConflictServiceMock = Mockery::mock(SlotConflictService::class);
        $slotConflictServiceMock->shouldReceive('hasConflict')->once()->andReturn(true);

        $booking = Booking::factory()->make(['id' => $booking->id, 'user_id' => $user->id]);

        $controller = new BookingSlotController($slotConflictServiceMock);

        $booking->setRelation('slots', collect());

        $response = $controller->store($request, $booking);

        $this->assertEquals(422, $response->status());
        $this->assertEquals('Time slot conflict', $response->getData()->error);
    }

    public function test_update_slot_success_and_failure() {
        $user = User::factory()->create();
        $booking = Booking::factory()->create(['user_id' => $user->id]);
        $slot = BookingSlot::factory()->create(['booking_id' => $booking->id]);

        $slotConflictServiceMock = Mockery::mock(SlotConflictService::class);
        $slotConflictServiceMock->shouldReceive('hasConflict')->once()->andReturn(false);

        $controller = new BookingSlotController($slotConflictServiceMock);

        $request = Request::create("/bookings/{$booking->id}/slots/{$slot->id}", 'PATCH', [
            'start_time' => '2025-05-25 15:00:00',
            'end_time' => '2025-05-25 16:00:00',
        ]);
        $request->setUserResolver(fn() => ['id' => $user->id]);

        $response = $controller->update($request, $booking, $slot);

        $this->assertEquals(201, $response->status());

        $wrongBooking = Booking::factory()->make(['id' => $booking->id, 'user_id' => 999]);
        $responseForbidden = $controller->update($request, $wrongBooking, $slot);

        $this->assertEquals(403, $responseForbidden->status());
    }

    public function test_request_without_token_is_denied() {
        $response = $this->json('GET', '/api/bookings');

        $response->assertStatus(401);
    }

    protected function tearDown(): void {
        Mockery::close();
        parent::tearDown();
    }
}
