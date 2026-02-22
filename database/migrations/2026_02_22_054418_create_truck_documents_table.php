<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('truck_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('group_id')->constrained()->cascadeOnDelete();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->foreignId('truck_id')->constrained()->cascadeOnDelete();
            $table->string('document_type');
            $table->string('file_path');
            $table->date('issued_on')->nullable();
            $table->date('expires_on')->nullable();
            $table->timestamps();

            $table->index(['truck_id', 'document_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('truck_documents');
    }
};
