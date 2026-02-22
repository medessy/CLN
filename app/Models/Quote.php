<?php
namespace App\Models;

use App\Models\Concerns\BelongsToCompanyScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Quote extends Model
{
    use HasFactory, BelongsToCompanyScope;
    protected $fillable=['group_id','company_id','logistics_request_id','quoted_amount','currency','status','created_by'];
    protected function casts(): array { return ['quoted_amount'=>'decimal:2']; }
    public function logisticsRequest(): BelongsTo { return $this->belongsTo(LogisticsRequest::class); }
}
