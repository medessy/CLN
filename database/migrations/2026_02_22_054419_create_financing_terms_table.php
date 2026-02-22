<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('financing_terms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('group_id')->constrained()->cascadeOnDelete();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->foreignId('truck_id')->unique()->constrained()->cascadeOnDelete();
            $table->decimal('purchase_price', 15, 2);
            $table->decimal('down_payment', 15, 2)->default(0);
            $table->decimal('interest_rate_annual', 8, 4);
            $table->unsignedInteger('tenor_months');
            $table->decimal('fees', 15, 2)->default(0);
            $table->decimal('insurance_monthly', 15, 2)->default(0);
            $table->decimal('maintenance_reserve_monthly', 15, 2)->default(0);
            $table->decimal('tyre_reserve_monthly', 15, 2)->default(0);
            $table->unsignedInteger('target_km_per_month')->default(3000);
            $table->unsignedInteger('billing_days_per_month')->default(30);
            $table->date('start_date');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('financing_terms');
    }
};
