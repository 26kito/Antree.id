<?php

namespace App\Services;

use App\Models\Business;
use App\Models\Queue;
use App\Models\QueueSession;

class QueueService
{
    public function takeQueue(Business $business): Queue
    {
        $session = QueueSession::firstOrCreate(
            [
                'business_id' => $business->id,
                'session_date' => now()->toDateString(),
            ],
            [
                'status' => 'open',
            ]
        );

        $lastQueue = Queue::where('queue_session_id', $session->id)
            ->latest('id')
            ->first();

        $nextNumber = $lastQueue
            ? ((int) substr($lastQueue->queue_number, 2)) + 1
            : 1;

        $formattedNumber = sprintf(
            '%s-%03d',
            $business->queue_prefix,
            $nextNumber
        );

        return Queue::create([
            'business_id' => $business->id,
            'queue_session_id' => $session->id,
            'queue_number' => $formattedNumber,
            'status' => 'waiting',
        ]);
    }
}
