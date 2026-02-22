<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CLN Module 0 Blueprint</title>
</head>
<body class="bg-slate-100">
<div class="mx-auto max-w-5xl space-y-6 px-6 py-10">
    <h1 class="text-3xl font-bold text-slate-900">Collaborative Logistics Network — Module 0</h1>
    <p class="text-slate-600">This page confirms the architecture baseline has been wired into the Laravel app.</p>

    <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="mb-3 text-lg font-semibold text-slate-900">Delivery Sequence</h2>
        <ol class="list-decimal space-y-1 pl-5 text-sm text-slate-700">
            @foreach($coreModules as $id => $module)
                <li><span class="font-medium">Module {{ $id }}</span>: {{ $module }}</li>
            @endforeach
        </ol>
    </section>

    <section class="rounded-xl border border-slate-200 bg-slate-50 p-6">
        <h2 class="mb-3 text-lg font-semibold text-slate-900">Key Runtime Defaults</h2>
        <ul class="space-y-1 text-sm text-slate-700">
            <li>Billing days per month: <strong>{{ config('cln.billing.days_per_month') }}</strong></li>
            <li>Target km/month: <strong>{{ config('cln.billing.target_km_per_month') }}</strong></li>
            <li>Billable day rounding policy: <strong>{{ config('cln.billing.billable_day_rounding_policy') }}</strong></li>
            <li>Default VAT rate: <strong>{{ number_format(config('cln.tax.vat_rate') * 100, 1) }}%</strong></li>
        </ul>
    </section>
</div>
</body>
</html>
