<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('truck_ownerships', function (Blueprint $table) {
            $table->id();
            $table->foreignId('group_id')->constrained()->cascadeOnDelete();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->foreignId('truck_id')->constrained()->cascadeOnDelete();
            $table->string('ownership_type')->default('leased');
            $table->date('effective_from');
            $table->date('effective_to')->nullable();
            $table->decimal('ownership_share_percent', 5, 2)->default(100);
            $table->timestamps();

            $table->index(['truck_id', 'effective_from']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('truck_ownerships');
    }
};
