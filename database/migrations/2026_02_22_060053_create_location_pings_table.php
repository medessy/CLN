<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('location_pings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('group_id')->constrained()->cascadeOnDelete();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->foreignId('tracker_device_id')->constrained()->cascadeOnDelete();
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->decimal('speed_kph', 8, 2)->nullable();
            $table->decimal('heading_deg', 8, 2)->nullable();
            $table->dateTime('recorded_at');
            $table->json('raw_payload')->nullable();
            $table->timestamps();

            $table->index(['tracker_device_id', 'recorded_at']);
        });
    }
    public function down(): void { Schema::dropIfExists('location_pings'); }
};
