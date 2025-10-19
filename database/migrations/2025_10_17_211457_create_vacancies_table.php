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
        Schema::create('vacancies', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // Название вакансии
            $table->text('description')->nullable(); // Описание
            $table->json('responsibilities')->nullable(); // Обязанности (JSON массив)
            $table->json('requirements')->nullable(); // Требования (JSON массив)
            $table->string('work_type')->nullable(); // Официальное/неофициальное трудоустройство
            $table->string('work_schedule')->nullable(); // График работы
            $table->string('work_location')->nullable(); // Место работы (адрес)
            $table->string('map_link')->nullable(); // Ссылка на карту
            $table->string('probation_period')->nullable(); // Испытательный срок
            $table->string('salary_range')->nullable(); // Оклад (от и до)
            $table->text('additional_info')->nullable(); // Дополнительно
            $table->text('promo_text')->nullable(); // Сопроводительный текст
            $table->string('website_link')->nullable(); // Ссылка на сайт компании
            $table->string('video_link')->nullable(); // Ссылка на промо-ролик
            $table->foreignId('company_id')->constrained()->onDelete('cascade');
            $table->foreignId('specialization_id')->constrained()->onDelete('cascade');
            $table->foreignId('platform_id')->constrained()->onDelete('cascade');
            $table->enum('status', ['draft', 'pending', 'approved', 'rejected', 'published', 'closed'])->default('draft');
            $table->timestamp('published_at')->nullable();
            $table->timestamp('auto_close_at')->nullable(); // Автоматическое закрытие
            $table->foreignId('approved_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vacancies');
    }
};
