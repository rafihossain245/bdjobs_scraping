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
        Schema::create('jobs_listings', function (Blueprint $table) {
            $table->id();
            $table->string('job_title');
            $table->text('job_description')->nullable();
            $table->string('company_name')->nullable();
            $table->string('location')->nullable();
            $table->string('salary')->nullable();
            $table->string('employment_type')->nullable();
            $table->date('deadline')->nullable();
            $table->text('requirements')->nullable();
            $table->text('responsibilities')->nullable();
            $table->string('experience')->nullable();
            $table->string('education')->nullable();
            $table->string('job_url')->unique();
            $table->string('job_category');
            $table->enum('status', ['active', 'inactive', 'expired'])->default('active');
            $table->timestamp('posted_date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jobs_listings');
    }
};
