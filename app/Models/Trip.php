<?php
namespace App\Models;

use App\Models\Concerns\BelongsToCompanyScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Trip extends Model
{
    use HasFactory, BelongsToCompanyScope;
    protected $fillable=['group_id','company_id','booking_id','truck_id','trip_no','status','dispatched_at','delivered_at'];
    protected function casts(): array { return ['dispatched_at'=>'datetime','delivered_at'=>'datetime']; }
    public function booking(): BelongsTo { return $this->belongsTo(Booking::class); }
    public function truck(): BelongsTo { return $this->belongsTo(Truck::class); }
    public function legs(): HasMany { return $this->hasMany(TripLeg::class); }
    public function checkEvents(): HasMany { return $this->hasMany(CheckInOutEvent::class); }
}
