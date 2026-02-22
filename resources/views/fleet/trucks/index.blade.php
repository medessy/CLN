<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Fleet Trucks</h2></x-slot>
    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <div><a href="{{ route('fleet.trucks.create') }}" class="px-4 py-2 bg-indigo-600 text-white rounded">Add Truck</a></div>
            <div class="bg-white shadow rounded p-4 overflow-auto">
                <table class="min-w-full text-sm">
                    <thead><tr class="text-left border-b"><th class="p-2">Reg #</th><th class="p-2">Truck</th><th class="p-2">Fixed Daily</th><th class="p-2">Variable / Km</th><th class="p-2"></th></tr></thead>
                    <tbody>
                    @foreach($trucks as $truck)
                        <tr class="border-b">
                            <td class="p-2">{{ $truck->registration_number }}</td>
                            <td class="p-2">{{ $truck->make }} {{ $truck->model }}</td>
                            <td class="p-2">₦{{ number_format((float) optional($truck->pricingProfile)->fixed_daily_rate, 2) }}</td>
                            <td class="p-2">₦{{ number_format((float) optional($truck->pricingProfile)->variable_rate_per_km, 4) }}</td>
                            <td class="p-2"><a class="text-indigo-600" href="{{ route('fleet.trucks.show', $truck) }}">View</a></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
                <div class="mt-3">{{ $trucks->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
