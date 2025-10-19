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
        if (Schema::hasTable('vacancies')) {
            Schema::table('vacancies', function (Blueprint $table) {
                if (!Schema::hasColumn('vacancies', 'salary_min')) {
                    $table->unsignedInteger('salary_min')->nullable();
                }
                if (!Schema::hasColumn('vacancies', 'salary_max')) {
                    $table->unsignedInteger('salary_max')->nullable();
                }
                if (!Schema::hasColumn('vacancies', 'employment_type')) {
                    $table->string('employment_type', 32)->nullable();
                }
                if (!Schema::hasColumn('vacancies', 'experience_level')) {
                    $table->string('experience_level', 32)->nullable();
                }
                if (!Schema::hasColumn('vacancies', 'location')) {
                    $table->string('location', 255)->nullable();
                }
                if (!Schema::hasColumn('vacancies', 'is_remote')) {
                    $table->boolean('is_remote')->default(false);
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('vacancies')) {
            Schema::table('vacancies', function (Blueprint $table) {
                foreach (['employment_type','experience_level','location','is_remote','salary_min','salary_max'] as $col) {
                    if (Schema::hasColumn('vacancies', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};


