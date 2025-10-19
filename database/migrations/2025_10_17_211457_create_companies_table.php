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
        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Название компании
            $table->string('inn')->unique(); // ИНН
            $table->string('description')->nullable();
            $table->string('logo_path')->nullable(); // Путь к логотипу
            $table->string('contact_person')->nullable(); // Контактное лицо
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->string('website')->nullable();
            $table->foreignId('platform_id')->constrained()->onDelete('cascade'); // Площадка ОЭЗ
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending'); // Статус модерации
            $table->timestamp('approved_at')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->onDelete('set null'); // Кто одобрил
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('companies');
    }
};
