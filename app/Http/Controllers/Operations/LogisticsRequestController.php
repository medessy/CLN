<?php

namespace App\Http\Controllers\Operations;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\LogisticsRequest;
use App\Models\Quote;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LogisticsRequestController extends Controller
{
    public function index(): View
    {
        $requests = LogisticsRequest::latest()->paginate(15);
        return view('operations.requests.index', compact('requests'));
    }

    public function create(): View
    {
        return view('operations.requests.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string'],
            'origin' => ['required', 'string'],
            'destination' => ['required', 'string'],
            'estimated_km' => ['required', 'numeric', 'min:0'],
            'requested_pickup_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string'],
        ]);

        $user = $request->user();

        $lr = LogisticsRequest::create($data + [
            'group_id' => $user->current_group_id,
            'company_id' => $user->current_company_id,
            'request_no' => 'LR-'.now()->format('YmdHis').'-'.random_int(100, 999),
            'status' => 'request',
            'created_by' => $user->id,
        ]);

        return redirect()->route('operations.requests.show', $lr);
    }

    public function show(LogisticsRequest $requestModel): View
    {
        $requestModel->load('quotes', 'bookings');
        return view('operations.requests.show', ['requestModel' => $requestModel]);
    }

    public function createQuote(Request $request, LogisticsRequest $requestModel): RedirectResponse
    {
        $data = $request->validate(['quoted_amount' => ['required', 'numeric', 'min:0']]);
        Quote::create([
            'group_id' => $request->user()->current_group_id,
            'company_id' => $request->user()->current_company_id,
            'logistics_request_id' => $requestModel->id,
            'quoted_amount' => $data['quoted_amount'],
            'currency' => 'NGN',
            'status' => 'approved',
            'created_by' => $request->user()->id,
        ]);
        $requestModel->update(['status' => 'quote']);

        return back()->with('status', 'Quote added.');
    }

    public function createBooking(Request $request, LogisticsRequest $requestModel): RedirectResponse
    {
        $quote = $requestModel->quotes()->latest()->first();
        $booking = Booking::create([
            'group_id' => $request->user()->current_group_id,
            'company_id' => $request->user()->current_company_id,
            'logistics_request_id' => $requestModel->id,
            'quote_id' => $quote?->id,
            'booking_no' => 'BK-'.now()->format('YmdHis').'-'.random_int(100, 999),
            'status' => 'booked',
            'created_by' => $request->user()->id,
        ]);
        $requestModel->update(['status' => 'booking']);

        return redirect()->route('operations.trips.create', $booking);
    }
}
