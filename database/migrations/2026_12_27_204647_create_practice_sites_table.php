<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('practice_sites', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('study_program');
            $table->string('facility_type');
            $table->string('city');
            $table->unsignedInteger('quota');
            $table->string('period_short');
            $table->string('period_full');
            $table->string('mou_status')->default('MoU Aktif');
            $table->string('ci_contact');
            $table->text('address');
            $table->string('search_keywords')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('practice_sites');
    }
};