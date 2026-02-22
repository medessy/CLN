<?php

namespace App\Http\Controllers\Architecture;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class ModuleZeroBlueprintController extends Controller
{
    public function __invoke(): View
    {
        return view('architecture.module-zero-blueprint', [
            'coreModules' => [
                '0' => 'Architecture + DB schema + route map + UI map + permissions matrix',
                '1' => 'Auth + company switching + RBAC + privacy scoping',
                '2' => 'Fleet + financing terms + lease schedule + availability',
                '3' => 'Requests + bookings + trip workflow + manual check-in/out',
                '4' => 'Tracker integration + geofences + map UI',
                '5' => 'Pricing + settlement + statements + approvals + audit logs',
                '6' => 'Invoicing + tax + PDF output + payment reconciliation',
                '7' => 'Drivers + KPI templates + portal',
            ],
        ]);
    }
}
