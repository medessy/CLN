<x-app-layout>
<x-slot name="header"><h2 class="font-semibold text-xl">Trips</h2></x-slot>
<div class="py-8"><div class="max-w-7xl mx-auto sm:px-6 lg:px-8"><div class="bg-white rounded shadow p-4 overflow-auto"><table class="min-w-full text-sm"><thead><tr class="border-b"><th class="p-2">Trip #</th><th class="p-2">Booking</th><th class="p-2">Status</th><th></th></tr></thead><tbody>@foreach($trips as $t)<tr class="border-b"><td class="p-2">{{ $t->trip_no }}</td><td class="p-2">{{ $t->booking->booking_no }}</td><td class="p-2">{{ $t->status }}</td><td class="p-2"><a class="text-indigo-600" href="{{ route('operations.trips.show',$t) }}">View</a></td></tr>@endforeach</tbody></table>{{ $trips->links() }}</div></div></div>
</x-app-layout>
