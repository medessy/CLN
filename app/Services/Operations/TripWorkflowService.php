<?php

namespace App\Services\Operations;

use App\Models\StatusHistory;
use App\Models\Trip;
use InvalidArgumentException;

class TripWorkflowService
{
    private const ALLOWED = [
        'dispatch' => ['in_transit'],
        'in_transit' => ['arrived'],
        'arrived' => ['loading', 'unloading', 'departed'],
        'loading' => ['departed'],
        'unloading' => ['departed'],
        'departed' => ['delivered'],
        'delivered' => ['closed'],
        'closed' => [],
    ];

    public function transition(Trip $trip, string $toStatus, int $userId, ?string $reason = null): Trip
    {
        $from = $trip->status;
        $allowed = self::ALLOWED[$from] ?? [];

        if (! in_array($toStatus, $allowed, true)) {
            throw new InvalidArgumentException("Invalid transition from {$from} to {$toStatus}");
        }

        $trip->status = $toStatus;
        if ($toStatus === 'in_transit' && ! $trip->dispatched_at) {
            $trip->dispatched_at = now();
        }
        if ($toStatus === 'delivered') {
            $trip->delivered_at = now();
        }
        $trip->save();

        StatusHistory::create([
            'group_id' => $trip->group_id,
            'company_id' => $trip->company_id,
            'entity_type' => Trip::class,
            'entity_id' => $trip->id,
            'from_status' => $from,
            'to_status' => $toStatus,
            'reason' => $reason,
            'changed_by' => $userId,
        ]);

        return $trip;
    }
}
