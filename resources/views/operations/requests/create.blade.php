<x-app-layout>
<x-slot name="header"><h2 class="font-semibold text-xl">Create Logistics Request</h2></x-slot>
<div class="py-8"><div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
<form method="POST" action="{{ route('operations.requests.store') }}" class="bg-white rounded shadow p-6 grid grid-cols-2 gap-4">
@csrf
<input name="title" placeholder="Title" class="rounded border-gray-300" required>
<input name="estimated_km" type="number" step="0.01" placeholder="Estimated KM" class="rounded border-gray-300" required>
<input name="origin" placeholder="Origin" class="rounded border-gray-300" required>
<input name="destination" placeholder="Destination" class="rounded border-gray-300" required>
<input name="requested_pickup_date" type="date" class="rounded border-gray-300">
<input name="notes" placeholder="Notes" class="rounded border-gray-300">
<div class="col-span-2"><button class="px-4 py-2 bg-indigo-600 text-white rounded">Save Request</button></div>
</form></div></div>
</x-app-layout>
