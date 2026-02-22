<?php

namespace App\Models;

use App\Models\Concerns\BelongsToCompanyScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Truck extends Model
{
    use HasFactory;
    use BelongsToCompanyScope;

    protected $fillable = ['group_id', 'company_id', 'registration_number', 'vin', 'make', 'model', 'year_of_manufacture', 'payload_capacity_tons', 'status'];

    public function group(): BelongsTo { return $this->belongsTo(Group::class); }
    public function company(): BelongsTo { return $this->belongsTo(Company::class); }
    public function ownerships(): HasMany { return $this->hasMany(TruckOwnership::class); }
    public function documents(): HasMany { return $this->hasMany(TruckDocument::class); }
    public function availabilityWindows(): HasMany { return $this->hasMany(TruckAvailabilityWindow::class); }
    public function financingTerm(): HasOne { return $this->hasOne(FinancingTerm::class); }
    public function leaseSchedules(): HasMany { return $this->hasMany(LeaseRentalSchedule::class); }
    public function pricingProfile(): HasOne { return $this->hasOne(TruckPricingProfile::class); }
}
