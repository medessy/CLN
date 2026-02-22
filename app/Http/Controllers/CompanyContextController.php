<?php

namespace App\Http\Controllers;

use App\Models\CompanyMembership;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CompanyContextController extends Controller
{
    public function select(Request $request): View
    {
        $memberships = CompanyMembership::query()
            ->where('user_id', $request->user()->id)
            ->where('status', 'active')
            ->with('company.group')
            ->orderByDesc('is_default')
            ->get();

        return view('company-context.select', [
            'memberships' => $memberships,
        ]);
    }

    public function switch(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'company_id' => ['required', 'integer', 'exists:companies,id'],
        ]);

        $membership = CompanyMembership::query()
            ->where('user_id', $request->user()->id)
            ->where('company_id', $validated['company_id'])
            ->where('status', 'active')
            ->firstOrFail();

        $request->user()->forceFill([
            'current_group_id' => $membership->group_id,
            'current_company_id' => $membership->company_id,
        ])->save();

        return redirect()->intended(route('dashboard'))->with('status', 'Company context updated.');
    }
}
