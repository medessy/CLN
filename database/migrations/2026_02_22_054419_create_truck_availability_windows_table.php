<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('truck_availability_windows', function (Blueprint $table) {
            $table->id();
            $table->foreignId('group_id')->constrained()->cascadeOnDelete();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->foreignId('truck_id')->constrained()->cascadeOnDelete();
            $table->dateTime('window_start');
            $table->dateTime('window_end');
            $table->string('window_type')->default('available');
            $table->string('reason')->nullable();
            $table->timestamps();

            $table->index(['truck_id', 'window_start', 'window_end']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('truck_availability_windows');
    }
};
