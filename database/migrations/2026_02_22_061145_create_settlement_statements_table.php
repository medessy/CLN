<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('settlement_statements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('group_id')->constrained()->cascadeOnDelete();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->foreignId('settlement_run_id')->constrained()->cascadeOnDelete();
            $table->foreignId('billing_company_id')->constrained('companies')->cascadeOnDelete();
            $table->decimal('fixed_total', 15, 2)->default(0);
            $table->decimal('variable_total', 15, 2)->default(0);
            $table->decimal('adjustment_total', 15, 2)->default(0);
            $table->decimal('grand_total', 15, 2)->default(0);
            $table->string('status')->default('draft');
            $table->timestamps();

            $table->unique(['settlement_run_id', 'billing_company_id']);
        });
    }

    public function down(): void { Schema::dropIfExists('settlement_statements'); }
};
