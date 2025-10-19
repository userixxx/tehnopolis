<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create("job_offers", function (Blueprint $table) {
            $table->id();
            $table->foreignId("application_id")->constrained("applications")->onDelete("cascade");
            $table->decimal("salary_gross", 10, 2);
            $table->text("cover_letter");
            $table->enum("status", ["pending", "sent", "accepted", "rejected"])->default("pending");
            $table->timestamp("sent_at")->nullable();
            $table->timestamp("responded_at")->nullable();
            $table->foreignId("sent_by")->nullable()->constrained("users")->onDelete("set null");
            $table->timestamps();
            
            $table->index("application_id");
            $table->index("status");
            $table->index("sent_at");
        });
    }

    public function down(): void
    {
        Schema::dropIfExists("job_offers");
    }
};
