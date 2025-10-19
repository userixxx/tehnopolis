<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('company_id')->nullable()->constrained()->onDelete('cascade');
            $table->enum('role', ['admin', 'hr', 'university'])->default('hr');
            $table->string('full_name')->nullable(); // Полное имя пользователя
            $table->string('phone')->nullable(); // Телефон
            $table->boolean('is_active')->default(true); // Активен ли пользователь
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['company_id']);
            $table->dropColumn(['company_id', 'role', 'full_name', 'phone', 'is_active']);
        });
    }
};
