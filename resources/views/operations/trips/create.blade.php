<x-app-layout>
<x-slot name="header"><h2 class="font-semibold text-xl">Create Trip for Booking {{ $booking->booking_no }}</h2></x-slot>
<div class="py-8"><div class="max-w-4xl mx-auto sm:px-6 lg:px-8"><form method="POST" action="{{ route('operations.trips.store',$booking) }}" class="bg-white rounded shadow p-6 grid grid-cols-2 gap-4">@csrf
<select name="truck_id" class="rounded border-gray-300"><option value="">-- Select Truck --</option>@foreach($trucks as $truck)<option value="{{ $truck->id }}">{{ $truck->registration_number }} - {{ $truck->make }}</option>@endforeach</select>
<input type="text" class="rounded border-gray-300 bg-gray-100" value="Paying company: current company context" disabled>
<input name="origin" placeholder="Origin" class="rounded border-gray-300" required>
<input name="destination" placeholder="Destination" class="rounded border-gray-300" required>
<input name="distance_km" type="number" step="0.01" placeholder="Distance KM" class="rounded border-gray-300" required>
<div class="col-span-2"><button class="px-4 py-2 bg-indigo-600 text-white rounded">Create Trip</button></div>
</form></div></div>
</x-app-layout>
