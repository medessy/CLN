<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('trip_legs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('group_id')->constrained()->cascadeOnDelete();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->foreignId('trip_id')->constrained()->cascadeOnDelete();
            $table->foreignId('paying_company_id')->constrained('companies')->cascadeOnDelete();
            $table->string('origin');
            $table->string('destination');
            $table->decimal('distance_km', 10, 2)->default(0);
            $table->unsignedInteger('sequence_no')->default(1);
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('trip_legs'); }
};
