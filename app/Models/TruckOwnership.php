<?php

namespace App\Models;

use App\Models\Concerns\BelongsToCompanyScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TruckOwnership extends Model
{
    use HasFactory;
    use BelongsToCompanyScope;

    protected $fillable = ['group_id', 'company_id', 'truck_id', 'ownership_type', 'effective_from', 'effective_to', 'ownership_share_percent'];

    protected function casts(): array
    {
        return ['effective_from' => 'date', 'effective_to' => 'date', 'ownership_share_percent' => 'decimal:2'];
    }

    public function truck(): BelongsTo { return $this->belongsTo(Truck::class); }
}
