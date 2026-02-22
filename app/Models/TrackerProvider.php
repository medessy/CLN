<?php
namespace App\Models;

use App\Models\Concerns\BelongsToCompanyScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrackerProvider extends Model
{
    use HasFactory, BelongsToCompanyScope;
    protected $fillable=['group_id','company_id','name','slug','type','is_active','settings'];
    protected function casts(): array { return ['is_active'=>'boolean','settings'=>'array']; }
}
