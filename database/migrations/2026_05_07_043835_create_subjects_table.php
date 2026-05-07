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
        Schema::create('subjects', function (Blueprint $table) {
            $table->id();
            $table->string('subject_id');
            $table->string('subject_code');
            $table->string('subject_name');
            $table->string('subject_name_thai');
            $table->string('subject_credit');
            $table->string('section');
            $table->string('lecturer_name');
            $table->string('section');
            $table->string('day');
            $table->integer('started_time');
            $table->integer('ended_time');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subjects');
    }
};
