<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Create Truck + Financing</h2></x-slot>
    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('fleet.trucks.store') }}" class="bg-white rounded shadow p-6 space-y-4">
                @csrf
                <div class="grid grid-cols-2 gap-4">
                    <input name="registration_number" placeholder="Registration Number" class="rounded border-gray-300" required>
                    <input name="make" placeholder="Make" class="rounded border-gray-300" required>
                    <input name="model" placeholder="Model" class="rounded border-gray-300" required>
                    <input type="date" name="start_date" class="rounded border-gray-300" required>
                    <input type="number" step="0.01" name="purchase_price" placeholder="Purchase Price" class="rounded border-gray-300" required>
                    <input type="number" step="0.01" name="down_payment" placeholder="Down Payment" class="rounded border-gray-300" value="0" required>
                    <input type="number" step="0.0001" name="interest_rate_annual" placeholder="Interest % annual" class="rounded border-gray-300" required>
                    <input type="number" name="tenor_months" placeholder="Tenor Months" class="rounded border-gray-300" required>
                    <input type="number" step="0.01" name="fees" placeholder="Fees" class="rounded border-gray-300" value="0">
                    <input type="number" step="0.01" name="insurance_monthly" placeholder="Insurance monthly" class="rounded border-gray-300" value="0">
                    <input type="number" step="0.01" name="maintenance_reserve_monthly" placeholder="Maintenance reserve" class="rounded border-gray-300" value="0">
                    <input type="number" step="0.01" name="tyre_reserve_monthly" placeholder="Tyre reserve" class="rounded border-gray-300" value="0">
                    <input type="number" name="target_km_per_month" placeholder="Target km/month" value="3000" class="rounded border-gray-300">
                    <input type="number" name="billing_days_per_month" placeholder="Billing days/month" value="30" class="rounded border-gray-300">
                </div>
                <button class="px-4 py-2 bg-indigo-600 text-white rounded" type="submit">Create Truck</button>
            </form>
        </div>
    </div>
</x-app-layout>
