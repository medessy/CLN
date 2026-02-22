<x-app-layout>
<x-slot name="header"><h2 class="font-semibold text-xl">Trip {{ $trip->trip_no }}</h2></x-slot>
<div class="py-8"><div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
<div class="bg-white rounded shadow p-4"><p>Status: <strong>{{ $trip->status }}</strong></p><p>Booking: {{ $trip->booking->booking_no }}</p></div>
<div class="grid grid-cols-2 gap-4">
<div class="bg-white rounded shadow p-4"><h3 class="font-semibold mb-2">Transition Status</h3><form method="POST" action="{{ route('operations.trips.transition',$trip) }}" class="space-y-2">@csrf
<select name="to_status" class="w-full rounded border-gray-300"><option>in_transit</option><option>arrived</option><option>loading</option><option>unloading</option><option>departed</option><option>delivered</option><option>closed</option></select>
<input name="reason" placeholder="Reason" class="w-full rounded border-gray-300">
<button class="px-3 py-2 bg-indigo-600 text-white rounded">Update Status</button>
</form></div>
<div class="bg-white rounded shadow p-4"><h3 class="font-semibold mb-2">Manual Check-in/out</h3><form method="POST" action="{{ route('operations.trips.events.store',$trip) }}" class="space-y-2">@csrf
<select name="event_type" class="w-full rounded border-gray-300"><option>CHECK_IN</option><option>CHECK_OUT</option><option>ARRIVED_AT_PREMISES</option><option>LEFT_PREMISES</option></select>
<input name="location" placeholder="Location" class="w-full rounded border-gray-300">
<input type="datetime-local" name="event_at" class="w-full rounded border-gray-300" required>
<input name="notes" placeholder="Notes" class="w-full rounded border-gray-300">
<button class="px-3 py-2 bg-green-600 text-white rounded">Log Event</button>
</form></div>
</div>
<div class="bg-white rounded shadow p-4"><h3 class="font-semibold">Trip Legs</h3>@foreach($trip->legs as $leg)<div class="text-sm border-b py-2">#{{ $leg->sequence_no }} {{ $leg->origin }} → {{ $leg->destination }} ({{ $leg->distance_km }} km), paying company #{{ $leg->paying_company_id }}</div>@endforeach</div>
<div class="bg-white rounded shadow p-4"><h3 class="font-semibold">Check Events</h3>@forelse($trip->checkEvents as $event)<div class="text-sm border-b py-2">{{ $event->event_type }} at {{ $event->event_at }} {{ $event->location ? '- '.$event->location : '' }}</div>@empty<p class="text-sm text-gray-500">No events yet.</p>@endforelse</div>
</div></div>
</x-app-layout>
