<x-app-layout>
<x-slot name="header"><h2 class="font-semibold text-xl">Settlement Run #{{ $run->id }}</h2></x-slot>
<div class="py-8"><div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
<div class="bg-white p-4 rounded shadow overflow-auto"><table class="min-w-full text-sm"><thead><tr class="border-b"><th class="p-2">Billing Company ID</th><th class="p-2">Fixed</th><th class="p-2">Variable</th><th class="p-2">Adjustments</th><th class="p-2">Grand</th><th></th></tr></thead><tbody>@foreach($run->statements as $st)<tr class="border-b"><td class="p-2">{{ $st->billing_company_id }}</td><td class="p-2">₦{{ number_format((float)$st->fixed_total,2) }}</td><td class="p-2">₦{{ number_format((float)$st->variable_total,2) }}</td><td class="p-2">₦{{ number_format((float)$st->adjustment_total,2) }}</td><td class="p-2">₦{{ number_format((float)$st->grand_total,2) }}</td><td class="p-2"><a class="text-indigo-600" href="{{ route('settlements.statements.show',$st) }}">Review</a></td></tr>@endforeach</tbody></table></div>
</div></div>
</x-app-layout>
