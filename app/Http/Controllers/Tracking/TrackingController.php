<?php

namespace App\Http\Controllers\Tracking;

use App\Http\Controllers\Controller;
use App\Models\Geofence;
use App\Models\GeofenceEvent;
use App\Models\LocationPing;
use App\Models\TrackerDevice;
use App\Models\TrackerProvider;
use App\Models\Truck;
use App\Services\Tracking\TrackerIngestionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TrackingController extends Controller
{
    public function index(): View
    {
        return view('tracking.index', [
            'devices' => TrackerDevice::with('truck')->latest()->get(),
            'pings' => LocationPing::latest('recorded_at')->limit(20)->get(),
            'events' => GeofenceEvent::latest('event_at')->limit(20)->get(),
            'providers' => TrackerProvider::latest()->get(),
            'geofences' => Geofence::latest()->get(),
            'trucks' => Truck::latest()->get(),
        ]);
    }

    public function storeProvider(Request $request): RedirectResponse
    {
        $data = $request->validate(['name' => ['required'], 'slug' => ['required'], 'type' => ['required', 'in:generic_webhook,manual']]);
        TrackerProvider::create($data + ['group_id' => $request->user()->current_group_id, 'company_id' => $request->user()->current_company_id, 'is_active' => true]);
        return back()->with('status', 'Provider created');
    }

    public function storeDevice(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'tracker_provider_id' => ['required', 'exists:tracker_providers,id'],
            'truck_id' => ['nullable', 'exists:trucks,id'],
            'device_uid' => ['required'],
            'name' => ['required'],
        ]);
        TrackerDevice::create($data + ['group_id' => $request->user()->current_group_id, 'company_id' => $request->user()->current_company_id, 'is_active' => true]);
        return back()->with('status', 'Device created');
    }

    public function storeGeofence(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required'],
            'center_latitude' => ['required', 'numeric'],
            'center_longitude' => ['required', 'numeric'],
            'radius_meters' => ['required', 'integer', 'min:10'],
        ]);
        Geofence::create($data + ['group_id' => $request->user()->current_group_id, 'company_id' => $request->user()->current_company_id, 'geofence_type' => 'premises', 'is_active' => true]);
        return back()->with('status', 'Geofence created');
    }

    public function manualPing(Request $request, TrackerIngestionService $ingestion): RedirectResponse
    {
        $data = $request->validate([
            'tracker_device_id' => ['required', 'exists:tracker_devices,id'],
            'latitude' => ['required', 'numeric'],
            'longitude' => ['required', 'numeric'],
            'recorded_at' => ['required', 'date'],
        ]);
        $device = TrackerDevice::findOrFail($data['tracker_device_id']);
        $ingestion->ingest($device, $data);
        return back()->with('status', 'Manual ping recorded');
    }
}
