<?php

namespace App\Models;

use App\Models\Concerns\BelongsToCompanyScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TruckAvailabilityWindow extends Model
{
    use HasFactory;
    use BelongsToCompanyScope;

    protected $fillable = ['group_id', 'company_id', 'truck_id', 'window_start', 'window_end', 'window_type', 'reason'];
    protected function casts(): array { return ['window_start' => 'datetime', 'window_end' => 'datetime']; }
    public function truck(): BelongsTo { return $this->belongsTo(Truck::class); }
}
