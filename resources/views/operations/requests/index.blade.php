<x-app-layout>
<x-slot name="header"><h2 class="font-semibold text-xl">Logistics Requests</h2></x-slot>
<div class="py-8"><div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
<a class="px-4 py-2 bg-indigo-600 text-white rounded" href="{{ route('operations.requests.create') }}">New Request</a>
<div class="bg-white rounded shadow p-4 overflow-auto"><table class="min-w-full text-sm"><thead><tr class="border-b"><th class="p-2">Req No</th><th class="p-2">Title</th><th class="p-2">Route</th><th class="p-2">Status</th><th></th></tr></thead><tbody>
@foreach($requests as $row)
<tr class="border-b"><td class="p-2">{{ $row->request_no }}</td><td class="p-2">{{ $row->title }}</td><td class="p-2">{{ $row->origin }} → {{ $row->destination }}</td><td class="p-2">{{ $row->status }}</td><td class="p-2"><a class="text-indigo-600" href="{{ route('operations.requests.show',$row) }}">Open</a></td></tr>
@endforeach
</tbody></table>{{ $requests->links() }}</div>
</div></div>
</x-app-layout>
