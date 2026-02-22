<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('truck_pricing_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('group_id')->constrained()->cascadeOnDelete();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->foreignId('truck_id')->unique()->constrained()->cascadeOnDelete();
            $table->decimal('fixed_monthly_cost', 15, 2);
            $table->decimal('variable_monthly_cost', 15, 2);
            $table->unsignedInteger('target_km_per_month')->default(3000);
            $table->unsignedInteger('billing_days_per_month')->default(30);
            $table->decimal('variable_rate_per_km', 15, 4);
            $table->decimal('fixed_daily_rate', 15, 4);
            $table->json('calculation_metadata')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('truck_pricing_profiles');
    }
};
