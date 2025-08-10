<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Services\SlotConflictService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

readonly class BookingController {

    public function __construct(
        private SlotConflictService $slotConflictService,
    ) {
    }

    public function index(Request $request): JsonResponse {
        $userId = $request->user()['id'];
        $bookings = Booking::with('slots')
            ->where('user_id', $userId)
            ->get();
        return response()->json($bookings);
    }

    public function store(Request $request): JsonResponse {
        $userId = $request->user()['id'];

        $validated = $request->validate([
            'slots' => 'required|array|min:1',
            'slots.*.start_time' => 'required|date',
            'slots.*.end_time' => 'required|date|after:slots.*.start_time',
        ]);

        if ($this->slotConflictService->hasConflict($validated['slots'])) {
            return response()->json(['error' => 'Time slot conflict'], 422);
        }

        $booking = Booking::create([
            'user_id' => $userId
        ]);

        $booking->slots()->createMany($validated['slots']);
        return response()->json($booking->load('slots'), 201);
    }

    public function destroy(Request $request, Booking $booking): JsonResponse {
        $userId = $request->user()['id'];
        if ($booking->user_id !== $userId) {
            return response()->json(['error' => 'Forbidden'], 403);
        }

        $booking->delete();
        return response()->json(null, 204);
    }
}
