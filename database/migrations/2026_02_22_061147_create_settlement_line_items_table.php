<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('settlement_line_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('group_id')->constrained()->cascadeOnDelete();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->foreignId('settlement_statement_id')->constrained()->cascadeOnDelete();
            $table->foreignId('truck_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('trip_id')->nullable()->constrained()->nullOnDelete();
            $table->string('line_type'); // fixed, variable, adjustment
            $table->string('description');
            $table->decimal('quantity', 15, 4)->default(1);
            $table->decimal('unit_rate', 15, 4)->default(0);
            $table->decimal('amount', 15, 2);
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->index(['settlement_statement_id', 'line_type']);
        });
    }

    public function down(): void { Schema::dropIfExists('settlement_line_items'); }
};
