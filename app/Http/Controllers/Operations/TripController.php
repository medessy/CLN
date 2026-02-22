<?php

namespace App\Http\Controllers\Operations;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\CheckInOutEvent;
use App\Models\Trip;
use App\Models\TripLeg;
use App\Models\Truck;
use App\Services\Operations\TripWorkflowService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TripController extends Controller
{
    public function index(): View
    {
        $trips = Trip::with('booking')->latest()->paginate(20);
        return view('operations.trips.index', compact('trips'));
    }

    public function create(Booking $booking): View
    {
        $trucks = Truck::orderBy('registration_number')->get();
        return view('operations.trips.create', compact('booking', 'trucks'));
    }

    public function store(Request $request, Booking $booking): RedirectResponse
    {
        $data = $request->validate([
            'truck_id' => ['nullable', 'integer', 'exists:trucks,id'],
            'origin' => ['required', 'string'],
            'destination' => ['required', 'string'],
            'distance_km' => ['required', 'numeric', 'min:0'],
        ]);

        $trip = Trip::create([
            'group_id' => $request->user()->current_group_id,
            'company_id' => $request->user()->current_company_id,
            'booking_id' => $booking->id,
            'truck_id' => $data['truck_id'] ?? null,
            'trip_no' => 'TR-'.now()->format('YmdHis').'-'.random_int(100, 999),
            'status' => 'dispatch',
        ]);

        TripLeg::create([
            'group_id' => $request->user()->current_group_id,
            'company_id' => $request->user()->current_company_id,
            'trip_id' => $trip->id,
            'paying_company_id' => $request->user()->current_company_id,
            'origin' => $data['origin'],
            'destination' => $data['destination'],
            'distance_km' => $data['distance_km'],
            'sequence_no' => 1,
        ]);

        $booking->update(['status' => 'trip_created']);
        $booking->logisticsRequest?->update(['status' => 'dispatch']);

        return redirect()->route('operations.trips.show', $trip);
    }

    public function show(Trip $trip): View
    {
        $trip->load('booking.logisticsRequest', 'legs', 'checkEvents');
        return view('operations.trips.show', compact('trip'));
    }

    public function transition(Request $request, Trip $trip, TripWorkflowService $service): RedirectResponse
    {
        $data = $request->validate([
            'to_status' => ['required', 'string'],
            'reason' => ['nullable', 'string'],
        ]);

        $service->transition($trip, $data['to_status'], $request->user()->id, $data['reason'] ?? null);

        return back()->with('status', 'Trip status updated.');
    }

    public function manualEvent(Request $request, Trip $trip): RedirectResponse
    {
        $data = $request->validate([
            'event_type' => ['required', 'in:CHECK_IN,CHECK_OUT,ARRIVED_AT_PREMISES,LEFT_PREMISES'],
            'location' => ['nullable', 'string'],
            'event_at' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
        ]);

        CheckInOutEvent::create([
            'group_id' => $request->user()->current_group_id,
            'company_id' => $request->user()->current_company_id,
            'trip_id' => $trip->id,
            'event_type' => $data['event_type'],
            'location' => $data['location'] ?? null,
            'event_at' => $data['event_at'],
            'notes' => $data['notes'] ?? null,
            'created_by' => $request->user()->id,
        ]);

        return back()->with('status', 'Check-in/out event logged.');
    }
}
