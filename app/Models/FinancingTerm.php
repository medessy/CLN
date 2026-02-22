<?php

namespace App\Models;

use App\Models\Concerns\BelongsToCompanyScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FinancingTerm extends Model
{
    use HasFactory;
    use BelongsToCompanyScope;

    protected $fillable = [
        'group_id','company_id','truck_id','purchase_price','down_payment','interest_rate_annual','tenor_months','fees','insurance_monthly','maintenance_reserve_monthly','tyre_reserve_monthly','target_km_per_month','billing_days_per_month','start_date'
    ];

    protected function casts(): array
    {
        return [
            'purchase_price' => 'decimal:2',
            'down_payment' => 'decimal:2',
            'interest_rate_annual' => 'decimal:4',
            'fees' => 'decimal:2',
            'insurance_monthly' => 'decimal:2',
            'maintenance_reserve_monthly' => 'decimal:2',
            'tyre_reserve_monthly' => 'decimal:2',
            'start_date' => 'date',
        ];
    }

    public function truck(): BelongsTo { return $this->belongsTo(Truck::class); }
}
