<?php

namespace App\Models;

use App\Models\Concerns\BelongsToCompanyScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TruckPricingProfile extends Model
{
    use HasFactory;
    use BelongsToCompanyScope;

    protected $fillable = ['group_id','company_id','truck_id','fixed_monthly_cost','variable_monthly_cost','target_km_per_month','billing_days_per_month','variable_rate_per_km','fixed_daily_rate','calculation_metadata'];
    protected function casts(): array
    {
        return [
            'fixed_monthly_cost' => 'decimal:2','variable_monthly_cost' => 'decimal:2','variable_rate_per_km' => 'decimal:4','fixed_daily_rate' => 'decimal:4','calculation_metadata' => 'array'
        ];
    }
    public function truck(): BelongsTo { return $this->belongsTo(Truck::class); }
}
