<?php
namespace App\Models;

use App\Models\Concerns\BelongsToCompanyScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Booking extends Model
{
    use HasFactory, BelongsToCompanyScope;
    protected $fillable=['group_id','company_id','logistics_request_id','quote_id','booking_no','status','created_by'];
    public function logisticsRequest(): BelongsTo { return $this->belongsTo(LogisticsRequest::class); }
    public function quote(): BelongsTo { return $this->belongsTo(Quote::class); }
    public function trips(): HasMany { return $this->hasMany(Trip::class); }
}
