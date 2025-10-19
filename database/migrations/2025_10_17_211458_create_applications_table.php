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
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->string('full_name'); // ФИО соискателя
            $table->string('phone'); // Телефон
            $table->string('email'); // Email
            $table->string('resume_path'); // Путь к файлу резюме
            $table->foreignId('vacancy_id')->constrained()->onDelete('cascade');
            $table->enum('status', ['new', 'viewed', 'invited', 'rejected'])->default('new');
            $table->text('notes')->nullable(); // Заметки HR
            $table->foreignId('processed_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
