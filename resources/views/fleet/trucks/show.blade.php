<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Truck {{ $truck->registration_number }}</h2></x-slot>
    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <div class="bg-white rounded shadow p-6 grid grid-cols-2 gap-6">
                <div>
                    <h3 class="font-semibold">Pricing Profile</h3>
                    <p>Fixed monthly: ₦{{ number_format((float) optional($truck->pricingProfile)->fixed_monthly_cost,2) }}</p>
                    <p>Fixed daily: ₦{{ number_format((float) optional($truck->pricingProfile)->fixed_daily_rate,4) }}</p>
                    <p>Variable monthly: ₦{{ number_format((float) optional($truck->pricingProfile)->variable_monthly_cost,2) }}</p>
                    <p>Variable rate/km: ₦{{ number_format((float) optional($truck->pricingProfile)->variable_rate_per_km,4) }}</p>
                </div>
                <div>
                    <h3 class="font-semibold">Add availability window</h3>
                    <form method="POST" action="{{ route('fleet.trucks.availability.store', $truck) }}" class="space-y-2">
                        @csrf
                        <input type="datetime-local" name="window_start" class="w-full rounded border-gray-300" required>
                        <input type="datetime-local" name="window_end" class="w-full rounded border-gray-300" required>
                        <select name="window_type" class="w-full rounded border-gray-300"><option>available</option><option>maintenance</option><option>held</option><option>offline</option></select>
                        <input type="text" name="reason" placeholder="Reason" class="w-full rounded border-gray-300">
                        <button class="px-3 py-2 bg-indigo-600 text-white rounded">Add Window</button>
                    </form>
                </div>
            </div>

            <div class="bg-white rounded shadow p-6">
                <h3 class="font-semibold mb-2">Lease Schedule (first 12 rows)</h3>
                <table class="min-w-full text-xs"><thead><tr class="border-b"><th class="p-1">Month</th><th class="p-1">Installment</th><th class="p-1">Principal</th><th class="p-1">Interest</th><th class="p-1">Closing</th></tr></thead><tbody>
                    @foreach($truck->leaseSchedules->take(12) as $row)
                    <tr class="border-b"><td class="p-1">{{ $row->period_month }}</td><td class="p-1">₦{{ number_format((float)$row->installment_amount,2) }}</td><td class="p-1">₦{{ number_format((float)$row->principal_component,2) }}</td><td class="p-1">₦{{ number_format((float)$row->interest_component,2) }}</td><td class="p-1">₦{{ number_format((float)$row->closing_balance,2) }}</td></tr>
                    @endforeach
                </tbody></table>
            </div>

            <div class="bg-white rounded shadow p-6">
                <h3 class="font-semibold mb-2">Availability Windows</h3>
                @forelse($truck->availabilityWindows as $window)
                    <div class="text-sm border-b py-2">{{ $window->window_type }} | {{ $window->window_start }} → {{ $window->window_end }} @if($window->reason)- {{ $window->reason }}@endif</div>
                @empty
                    <p class="text-sm text-gray-500">No windows added.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
