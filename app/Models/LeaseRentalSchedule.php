<?php

namespace App\Models;

use App\Models\Concerns\BelongsToCompanyScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeaseRentalSchedule extends Model
{
    use HasFactory;
    use BelongsToCompanyScope;

    protected $fillable = ['group_id','company_id','truck_id','period_month','period_start','period_end','opening_balance','principal_component','interest_component','installment_amount','closing_balance'];
    protected function casts(): array
    {
        return [
            'period_start' => 'date','period_end' => 'date','opening_balance' => 'decimal:2','principal_component' => 'decimal:2','interest_component' => 'decimal:2','installment_amount' => 'decimal:2','closing_balance' => 'decimal:2'
        ];
    }
    public function truck(): BelongsTo { return $this->belongsTo(Truck::class); }
}
