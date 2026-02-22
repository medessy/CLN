<?php
namespace App\Models;

use App\Models\Concerns\BelongsToCompanyScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SettlementLineItem extends Model
{
    use HasFactory, BelongsToCompanyScope;
    protected $fillable=['group_id','company_id','settlement_statement_id','truck_id','trip_id','line_type','description','quantity','unit_rate','amount','metadata'];
    protected function casts(): array { return ['quantity'=>'decimal:4','unit_rate'=>'decimal:4','amount'=>'decimal:2','metadata'=>'array']; }
}
