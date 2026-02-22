<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('logistics_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('group_id')->constrained()->cascadeOnDelete();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->string('request_no')->unique();
            $table->string('title');
            $table->string('origin');
            $table->string('destination');
            $table->decimal('estimated_km', 10, 2)->default(0);
            $table->date('requested_pickup_date')->nullable();
            $table->text('notes')->nullable();
            $table->string('status')->default('request');
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();

            $table->index(['company_id', 'status']);
        });
    }
    public function down(): void { Schema::dropIfExists('logistics_requests'); }
};
