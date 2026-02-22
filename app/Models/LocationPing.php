<?php
namespace App\Models;

use App\Models\Concerns\BelongsToCompanyScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LocationPing extends Model
{
    use HasFactory, BelongsToCompanyScope;
    protected $fillable=['group_id','company_id','tracker_device_id','latitude','longitude','speed_kph','heading_deg','recorded_at','raw_payload'];
    protected function casts(): array { return ['recorded_at'=>'datetime','raw_payload'=>'array']; }
}
