<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ringa_security_petitions', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('tsc_number', 20)->unique();
            $table->foreignId('sub_county_id')->constrained('sub_counties')->cascadeOnDelete();
            $table->string('phone_number', 20)->nullable();
            $table->enum('school_level', ['junior_school', 'senior_school']);
            $table->text('comment')->nullable();
            $table->string('signature_path')->nullable();
            $table->string('verification_code', 6)->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent')->nullable();
            $table->string('integrity_hash', 64);
            $table->boolean('consent_given')->default(true);
            $table->timestamps();

            $table->index(['sub_county_id', 'school_level']);
            $table->index('verified_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ringa_security_petitions');
    }
};