<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\BookingSlot;
use App\Services\SlotConflictService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

readonly class BookingSlotController {

    public function __construct(
        private SlotConflictService $slotConflictService,
    ) {
    }

    public function store(Request $request, Booking $booking): JsonResponse {
        $userId = $request->user()['id'];
        if ($booking->user_id !== $userId) {
            return response()->json(['error' => 'Forbidden'], 403);
        }

        $validated = $request->validate([
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
        ]);

        if ($this->slotConflictService->hasConflict([$validated])) {
            return response()->json(['error' => 'Time slot conflict'], 422);
        }

        $slot = $booking->slots()->create($validated);
        return response()->json($slot, 201);
    }

    public function update(Request $request, Booking $booking, BookingSlot $slot): JsonResponse {
        $userId = $request->user()['id'];
        if ($booking->user_id !== $userId || $slot->booking_id !== $booking->id) {
            return response()->json(['error' => 'Forbidden'], 403);
        }

        $validated = $request->validate([
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
        ]);

        if ($this->slotConflictService->hasConflict([$validated], $slot->id)) {
            return response()->json(['error' => 'Time slot conflict'], 422);
        }

        $slot->update($validated);
        return response()->json($slot, 201);
    }
}
