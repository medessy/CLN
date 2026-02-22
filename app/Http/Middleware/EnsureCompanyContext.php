<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureCompanyContext
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || $user->is_platform_super_admin) {
            return $next($request);
        }

        if (! $user->current_company_id) {
            return redirect()->route('company-context.select')
                ->with('status', 'Select an active company context to continue.');
        }

        return $next($request);
    }
}
