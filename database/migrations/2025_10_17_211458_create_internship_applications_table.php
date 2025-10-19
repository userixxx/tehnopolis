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
        Schema::create('internship_applications', function (Blueprint $table) {
            $table->id();
            $table->string('university_name'); // Название учебного заведения
            $table->string('contact_person'); // Контактное лицо
            $table->string('phone'); // Телефон
            $table->string('email'); // Email
            $table->foreignId('specialization_id')->constrained()->onDelete('cascade');
            $table->integer('students_count'); // Количество студентов
            $table->date('start_date'); // Дата начала практики
            $table->date('end_date'); // Дата окончания практики
            $table->json('students_data')->nullable(); // Данные студентов (JSON массив)
            $table->string('excel_file_path')->nullable(); // Путь к Excel файлу с данными
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->text('rejection_reason')->nullable(); // Причина отказа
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
        Schema::dropIfExists('internship_applications');
    }
};
