<?php
namespace App\Models;

use App\Models\Concerns\BelongsToCompanyScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SettlementStatement extends Model
{
    use HasFactory, BelongsToCompanyScope;
    protected $fillable=['group_id','company_id','settlement_run_id','billing_company_id','fixed_total','variable_total','adjustment_total','grand_total','status'];
    protected function casts(): array { return ['fixed_total'=>'decimal:2','variable_total'=>'decimal:2','adjustment_total'=>'decimal:2','grand_total'=>'decimal:2']; }
    public function run(): BelongsTo { return $this->belongsTo(SettlementRun::class, 'settlement_run_id'); }
    public function lineItems(): HasMany { return $this->hasMany(SettlementLineItem::class); }
    public function approvals(): HasMany { return $this->hasMany(SettlementApproval::class); }
}
