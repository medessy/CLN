<?php
namespace App\Models;

use App\Models\Concerns\BelongsToCompanyScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GeofenceEvent extends Model
{
    use HasFactory, BelongsToCompanyScope;
    protected $fillable=['group_id','company_id','tracker_device_id','geofence_id','location_ping_id','event_type','event_at'];
    protected function casts(): array { return ['event_at'=>'datetime']; }
}
