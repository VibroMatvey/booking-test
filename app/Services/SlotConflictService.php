<?php declare(strict_types=1);

namespace App\Services;

use App\Models\BookingSlot;

class SlotConflictService {
    public function hasConflict(array $slots, ?int $slotId = null): bool {
        usort($slots, fn($a, $b) => strtotime($a['start_time']) <=> strtotime($b['start_time']));

        $lastEnd = null;

        foreach ($slots as $slot) {
            $start = strtotime($slot['start_time']);
            $end = strtotime($slot['end_time']);

            if ($lastEnd !== null && $start < $lastEnd) {
                return true;
            }

            $slotCheck = BookingSlot::where('start_time', '<', date('Y-m-d H:i:s', $end))
                ->where('end_time', '>', date('Y-m-d H:i:s', $start));

            if ($slotId !== null) {
                $slotCheck->where('id', '!=', $slotId);
            }

            if ($slotCheck->exists()) {
                return true;
            }

            $lastEnd = $end;
        }

        return false;
    }
}

