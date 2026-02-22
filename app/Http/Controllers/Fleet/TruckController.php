<?php

namespace App\Http\Controllers\Fleet;

use App\Http\Controllers\Controller;
use App\Models\FinancingTerm;
use App\Models\LeaseRentalSchedule;
use App\Models\Truck;
use App\Models\TruckAvailabilityWindow;
use App\Models\TruckPricingProfile;
use App\Services\Fleet\LeaseScheduleService;
use App\Services\Fleet\PricingProfileService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TruckController extends Controller
{
    public function index(): View
    {
        return view('fleet.trucks.index', [
            'trucks' => Truck::with(['financingTerm', 'pricingProfile'])->latest()->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('fleet.trucks.create');
    }

    public function store(Request $request, LeaseScheduleService $leaseService, PricingProfileService $pricingService): RedirectResponse
    {
        $validated = $request->validate([
            'registration_number' => ['required', 'string', 'max:255'],
            'make' => ['required', 'string', 'max:255'],
            'model' => ['required', 'string', 'max:255'],
            'purchase_price' => ['required', 'numeric', 'min:0'],
            'down_payment' => ['required', 'numeric', 'min:0'],
            'interest_rate_annual' => ['required', 'numeric', 'min:0'],
            'tenor_months' => ['required', 'integer', 'min:1'],
            'fees' => ['nullable', 'numeric', 'min:0'],
            'insurance_monthly' => ['nullable', 'numeric', 'min:0'],
            'maintenance_reserve_monthly' => ['nullable', 'numeric', 'min:0'],
            'tyre_reserve_monthly' => ['nullable', 'numeric', 'min:0'],
            'target_km_per_month' => ['nullable', 'integer', 'min:1'],
            'billing_days_per_month' => ['nullable', 'integer', 'min:1', 'max:31'],
            'start_date' => ['required', 'date'],
        ]);

        $user = $request->user();

        $truck = Truck::create([
            'group_id' => $user->current_group_id,
            'company_id' => $user->current_company_id,
            'registration_number' => $validated['registration_number'],
            'make' => $validated['make'],
            'model' => $validated['model'],
            'status' => 'active',
        ]);

        $term = FinancingTerm::create([
            'group_id' => $user->current_group_id,
            'company_id' => $user->current_company_id,
            'truck_id' => $truck->id,
            'purchase_price' => $validated['purchase_price'],
            'down_payment' => $validated['down_payment'],
            'interest_rate_annual' => $validated['interest_rate_annual'],
            'tenor_months' => $validated['tenor_months'],
            'fees' => $validated['fees'] ?? 0,
            'insurance_monthly' => $validated['insurance_monthly'] ?? 0,
            'maintenance_reserve_monthly' => $validated['maintenance_reserve_monthly'] ?? 0,
            'tyre_reserve_monthly' => $validated['tyre_reserve_monthly'] ?? 0,
            'target_km_per_month' => $validated['target_km_per_month'] ?? config('cln.billing.target_km_per_month'),
            'billing_days_per_month' => $validated['billing_days_per_month'] ?? config('cln.billing.days_per_month'),
            'start_date' => $validated['start_date'],
        ]);

        $scheduleRows = $leaseService->generate($term);
        foreach ($scheduleRows as $row) {
            LeaseRentalSchedule::create(array_merge($row, [
                'group_id' => $user->current_group_id,
                'company_id' => $user->current_company_id,
                'truck_id' => $truck->id,
            ]));
        }

        $pricing = $pricingService->compute($term, $scheduleRows[0]['installment_amount']);
        TruckPricingProfile::create(array_merge($pricing, [
            'group_id' => $user->current_group_id,
            'company_id' => $user->current_company_id,
            'truck_id' => $truck->id,
        ]));

        return redirect()->route('fleet.trucks.show', $truck)->with('status', 'Truck created with financing, lease schedule, and pricing profile.');
    }

    public function show(Truck $truck): View
    {
        $truck->load(['financingTerm', 'pricingProfile', 'leaseSchedules', 'availabilityWindows']);

        return view('fleet.trucks.show', [
            'truck' => $truck,
        ]);
    }

    public function addAvailabilityWindow(Request $request, Truck $truck): RedirectResponse
    {
        $validated = $request->validate([
            'window_start' => ['required', 'date'],
            'window_end' => ['required', 'date', 'after:window_start'],
            'window_type' => ['required', 'in:available,maintenance,held,offline'],
            'reason' => ['nullable', 'string', 'max:255'],
        ]);

        TruckAvailabilityWindow::create([
            'group_id' => $request->user()->current_group_id,
            'company_id' => $request->user()->current_company_id,
            'truck_id' => $truck->id,
            'window_start' => $validated['window_start'],
            'window_end' => $validated['window_end'],
            'window_type' => $validated['window_type'],
            'reason' => $validated['reason'] ?? null,
        ]);

        return redirect()->route('fleet.trucks.show', $truck)->with('status', 'Availability window added.');
    }
}
