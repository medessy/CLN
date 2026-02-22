<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('geofence_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('group_id')->constrained()->cascadeOnDelete();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->foreignId('tracker_device_id')->constrained()->cascadeOnDelete();
            $table->foreignId('geofence_id')->constrained()->cascadeOnDelete();
            $table->foreignId('location_ping_id')->constrained()->cascadeOnDelete();
            $table->string('event_type'); // ARRIVED_AT_PREMISES, LEFT_PREMISES
            $table->dateTime('event_at');
            $table->timestamps();

            $table->index(['tracker_device_id', 'event_at']);
        });
    }
    public function down(): void { Schema::dropIfExists('geofence_events'); }
};
