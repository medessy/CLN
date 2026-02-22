<?php
namespace App\Models;

use App\Models\Concerns\BelongsToCompanyScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TripLeg extends Model
{
    use HasFactory, BelongsToCompanyScope;
    protected $fillable=['group_id','company_id','trip_id','paying_company_id','origin','destination','distance_km','sequence_no'];
    protected function casts(): array { return ['distance_km'=>'decimal:2']; }
}
