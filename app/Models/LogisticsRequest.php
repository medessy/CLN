<?php
namespace App\Models;

use App\Models\Concerns\BelongsToCompanyScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LogisticsRequest extends Model
{
    use HasFactory, BelongsToCompanyScope;
    protected $fillable = ['group_id','company_id','request_no','title','origin','destination','estimated_km','requested_pickup_date','notes','status','created_by'];
    protected function casts(): array { return ['requested_pickup_date' => 'date','estimated_km'=>'decimal:2']; }
    public function quotes(): HasMany { return $this->hasMany(Quote::class); }
    public function bookings(): HasMany { return $this->hasMany(Booking::class); }
}
