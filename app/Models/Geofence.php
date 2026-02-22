<?php
namespace App\Models;

use App\Models\Concerns\BelongsToCompanyScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Geofence extends Model
{
    use HasFactory, BelongsToCompanyScope;
    protected $fillable=['group_id','company_id','name','geofence_type','center_latitude','center_longitude','radius_meters','is_active'];
    protected function casts(): array { return ['is_active'=>'boolean']; }
}
