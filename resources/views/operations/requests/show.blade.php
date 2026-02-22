<x-app-layout>
<x-slot name="header"><h2 class="font-semibold text-xl">Request {{ $requestModel->request_no }}</h2></x-slot>
<div class="py-8"><div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
<div class="bg-white rounded shadow p-4"><p class="font-semibold">{{ $requestModel->title }}</p><p>{{ $requestModel->origin }} → {{ $requestModel->destination }} ({{ $requestModel->estimated_km }} km)</p><p>Status: {{ $requestModel->status }}</p></div>
<div class="grid grid-cols-2 gap-4">
<div class="bg-white rounded shadow p-4"><h3 class="font-semibold mb-2">Add Quote</h3><form method="POST" action="{{ route('operations.requests.quotes.store',$requestModel) }}">@csrf<input name="quoted_amount" type="number" step="0.01" class="rounded border-gray-300" placeholder="Quoted amount" required><button class="ml-2 px-3 py-2 bg-indigo-600 text-white rounded">Add</button></form></div>
<div class="bg-white rounded shadow p-4"><h3 class="font-semibold mb-2">Create Booking</h3><form method="POST" action="{{ route('operations.requests.booking.store',$requestModel) }}">@csrf<button class="px-3 py-2 bg-green-600 text-white rounded">Generate Booking</button></form></div>
</div>
<div class="bg-white rounded shadow p-4"><h3 class="font-semibold">Quotes</h3>@forelse($requestModel->quotes as $q)<div class="text-sm border-b py-2">₦{{ number_format((float)$q->quoted_amount,2) }} - {{ $q->status }}</div>@empty<p class="text-sm text-gray-500">No quotes yet.</p>@endforelse</div>
</div></div>
</x-app-layout>
