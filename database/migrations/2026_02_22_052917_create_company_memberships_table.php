<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('company_memberships', function (Blueprint $table) {
            $table->id();
            $table->foreignId('group_id')->constrained()->cascadeOnDelete();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('status')->default('active');
            $table->boolean('is_default')->default(false);
            $table->timestamp('joined_at')->nullable();
            $table->timestamps();

            $table->unique(['company_id', 'user_id']);
            $table->index(['user_id', 'status']);
            $table->index(['group_id', 'company_id']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('current_group_id')->nullable()->after('remember_token')->constrained('groups')->nullOnDelete();
            $table->foreignId('current_company_id')->nullable()->after('current_group_id')->constrained('companies')->nullOnDelete();
            $table->boolean('is_platform_super_admin')->default(false)->after('current_company_id');
            $table->index(['current_group_id', 'current_company_id']);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('current_group_id');
            $table->dropConstrainedForeignId('current_company_id');
            $table->dropColumn('is_platform_super_admin');
        });

        Schema::dropIfExists('company_memberships');
    }
};
