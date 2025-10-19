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
        Schema::table('resume_bank_access_requests', function (Blueprint $table) {
            $table->foreignId('company_id')->after('id')->constrained()->onDelete('cascade');
            $table->foreignId('requested_by')->after('company_id')->constrained('users')->onDelete('cascade');
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending')->after('requested_by');
            $table->text('rejection_reason')->nullable()->after('status');
            $table->foreignId('processed_by')->nullable()->after('rejection_reason')->constrained('users')->onDelete('set null');
            $table->timestamp('processed_at')->nullable()->after('processed_by');
            
            // Индексы для оптимизации
            $table->index(['company_id', 'status']);
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('resume_bank_access_requests', function (Blueprint $table) {
            $table->dropForeign(['company_id']);
            $table->dropForeign(['requested_by']);
            $table->dropForeign(['processed_by']);
            
            $table->dropIndex(['company_id', 'status']);
            $table->dropIndex(['status']);
            
            $table->dropColumn([
                'company_id',
                'requested_by',
                'status',
                'rejection_reason',
                'processed_by',
                'processed_at',
            ]);
        });
    }
};

