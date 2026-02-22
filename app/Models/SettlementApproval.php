<?php
namespace App\Models;

use App\Models\Concerns\BelongsToCompanyScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SettlementApproval extends Model
{
    use HasFactory, BelongsToCompanyScope;
    protected $fillable=['group_id','company_id','settlement_statement_id','approved_by','decision','comment','approved_at'];
    protected function casts(): array { return ['approved_at'=>'datetime']; }
}
