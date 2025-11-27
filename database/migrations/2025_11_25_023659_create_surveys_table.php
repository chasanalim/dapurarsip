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
        Schema::create('surveys', function (Blueprint $table) {
            $table->id();

            $table->string('name', 255);
            $table->text('description')->nullable();
            
            $table->foreignId('form_id')->constrained('forms')->doNothingOnDelete();
            $table->string('frequency_code', 10);  // e.g., "monthly", "quarterly", "yearly"
            $table->string('periode');  // "2025-01"
            $table->date('open_date')->nullable();
            $table->date('close_date')->nullable();
            $table->boolean('is_active')->default(true);

            $table->integer('created_by')->nullable();
            $table->integer('updated_by')->nullable();

            $table->foreign('created_by')->references('ID')->on('users')->doNothingOnDelete();
            $table->foreign('updated_by')->references('ID')->on('users')->doNothingOnDelete();

            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('surveys');
    }
};
