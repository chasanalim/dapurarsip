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
        Schema::create('survey_usages', function (Blueprint $table) {
            $table->id();

            $table->foreignId('survey_id')->constrained('surveys')->doNothingOnDelete();
            
            $table->integer('location_library_id');
            $table->foreign('location_library_id')->references('ID')->on('location_library')->doNothingOnDelete();

            // utilization
            $table->integer('judul_tercetak_dimanfaatkan')->nullable();
            $table->integer('eksemplar_tercetak_dimanfaatkan')->nullable();
            $table->integer('judul_digital_dimanfaatkan')->nullable();
            $table->integer('eksemplar_digital_dimanfaatkan')->nullable();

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
        Schema::dropIfExists('survey_usages');
    }
};
