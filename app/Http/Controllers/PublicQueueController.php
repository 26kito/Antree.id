<?php

namespace App\Http\Controllers;

use App\Models\Business;
use App\Services\QueueService;

class PublicQueueController extends Controller
{
    public function show(Business $business)
    {
        $currentQueue = $business->queues()
            ->where('status', 'called')
            ->latest('called_at')
            ->first();

        $waitingCount = $business->queues()
            ->where('status', 'waiting')
            ->count();

        return view('queues.public', compact(
            'business',
            'currentQueue',
            'waitingCount'
        ));
    }

    public function take(Business $business, QueueService $queueService)
    {
        $queue = $queueService->takeQueue($business);

        return view('queues.success', compact('queue', 'business'));
    }
}
