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
        if (Schema::hasTable('internship_applications') && !Schema::hasColumn('internship_applications', 'university_representative_id')) {
            Schema::table('internship_applications', function (Blueprint $table) {
                $table->unsignedBigInteger('university_representative_id');
                $table->index('university_representative_id');

                if (Schema::hasTable('users')) {
                    $table->foreign('university_representative_id')
                        ->references('id')
                        ->on('users')
                        ->onDelete('cascade');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('internship_applications') && Schema::hasColumn('internship_applications', 'university_representative_id')) {
            Schema::table('internship_applications', function (Blueprint $table) {
                try {
                    $table->dropForeign(['university_representative_id']);
                } catch (\Throwable $e) {
                    // ignore if foreign key not exists
                }
                $table->dropIndex(['university_representative_id']);
                $table->dropColumn('university_representative_id');
            });
        }
    }
};


