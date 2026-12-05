<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tpd_feedback', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('sub_county_id')
                  ->constrained('sub_counties')
                  ->cascadeOnUpdate()
                  ->restrictOnDelete();
            $table->text('feedback');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tpd_feedback');
    }
};