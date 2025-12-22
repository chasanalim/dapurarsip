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
        Schema::create('survey_activities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('response_id')->constrained('survey_responses')->cascadeOnDelete();

            // activity data
            $table->integer('jumlah_peserta_kegiatan')->nullable();
            $table->integer('jumlah_pemustaka_luring_daring')->nullable();
            $table->integer('jumlah_pemustaka_fasilitas_tik')->nullable();

            $table->integer('created_by')->nullable();
            $table->integer('updated_by')->nullable();

            $table->foreign('created_by')->references('ID')->on('users')->doNothingOnDelete();
            $table->foreign('updated_by')->references('ID')->on('users')->doNothingOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('survey_activities');
    }
};
