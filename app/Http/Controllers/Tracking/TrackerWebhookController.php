<?php

namespace App\Http\Controllers\Tracking;

use App\Http\Controllers\Controller;
use App\Models\TrackerDevice;
use App\Services\Tracking\TrackerIngestionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TrackerWebhookController extends Controller
{
    public function ping(Request $request, TrackerDevice $device, TrackerIngestionService $ingestion): JsonResponse
    {
        $data = $request->validate([
            'latitude' => ['required', 'numeric'],
            'longitude' => ['required', 'numeric'],
            'speed_kph' => ['nullable', 'numeric'],
            'heading_deg' => ['nullable', 'numeric'],
            'recorded_at' => ['nullable', 'date'],
        ]);

        $ping = $ingestion->ingest($device, $data);

        return response()->json(['ok' => true, 'ping_id' => $ping->id]);
    }
}
