<x-app-layout>
<x-slot name="header"><h2 class="font-semibold text-xl">Settlements</h2></x-slot>
<div class="py-8"><div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
<div class="bg-white p-4 rounded shadow"><h3 class="font-semibold mb-2">Run Settlement</h3><form method="POST" action="{{ route('settlements.runs.store') }}" class="grid grid-cols-4 gap-2">@csrf<select name="period_type" class="rounded border-gray-300"><option value="monthly">Monthly</option><option value="weekly">Weekly</option></select><input type="date" name="period_start" class="rounded border-gray-300" required><input type="date" name="period_end" class="rounded border-gray-300" required><button class="px-3 py-2 bg-indigo-600 text-white rounded">Generate</button></form></div>
<div class="bg-white p-4 rounded shadow overflow-auto"><table class="min-w-full text-sm"><thead><tr class="border-b"><th class="p-2">Run</th><th class="p-2">Period</th><th class="p-2">Status</th><th></th></tr></thead><tbody>@foreach($runs as $run)<tr class="border-b"><td class="p-2">#{{ $run->id }}</td><td class="p-2">{{ $run->period_start }} to {{ $run->period_end }}</td><td class="p-2">{{ $run->status }}</td><td class="p-2"><a class="text-indigo-600" href="{{ route('settlements.runs.show',$run) }}">Open</a></td></tr>@endforeach</tbody></table>{{ $runs->links() }}</div>
</div></div>
</x-app-layout>
