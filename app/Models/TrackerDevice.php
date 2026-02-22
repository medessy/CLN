<?php

namespace App\Models;

use App\Models\Concerns\BelongsToCompanyScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TrackerDevice extends Model
{
    use HasFactory, BelongsToCompanyScope;

    protected $fillable = ['group_id', 'company_id', 'tracker_provider_id', 'truck_id', 'device_uid', 'name', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function truck(): BelongsTo
    {
        return $this->belongsTo(Truck::class);
    }

    public function provider(): BelongsTo
    {
        return $this->belongsTo(TrackerProvider::class, 'tracker_provider_id');
    }
}
