<?php
namespace App\Models;

use App\Models\Concerns\BelongsToCompanyScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SettlementRun extends Model
{
    use HasFactory, BelongsToCompanyScope;
    protected $fillable=['group_id','company_id','period_type','period_start','period_end','status','created_by','processed_at'];
    protected function casts(): array { return ['period_start'=>'date','period_end'=>'date','processed_at'=>'datetime']; }
    public function statements(): HasMany { return $this->hasMany(SettlementStatement::class); }
}
