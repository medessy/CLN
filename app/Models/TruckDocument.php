<?php

namespace App\Models;

use App\Models\Concerns\BelongsToCompanyScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TruckDocument extends Model
{
    use HasFactory;
    use BelongsToCompanyScope;

    protected $fillable = ['group_id', 'company_id', 'truck_id', 'document_type', 'file_path', 'issued_on', 'expires_on'];
    protected function casts(): array { return ['issued_on' => 'date', 'expires_on' => 'date']; }
    public function truck(): BelongsTo { return $this->belongsTo(Truck::class); }
}
