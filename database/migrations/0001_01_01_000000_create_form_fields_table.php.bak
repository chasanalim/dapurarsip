<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('form_fields', function (Blueprint $table) {
            $table->foreignId('form_id')
                ->constrained('forms')
                ->onDelete('cascade');

            $table->string('field_key'); // unique per form

            $table->string('label');
            $table->string('type');
            $table->json('options')->nullable();

            // Layouting
            $table->integer('order')->default(0);
            $table->integer('section_index')->default(1);
            $table->integer('column_span')->default(12);
            $table->boolean('is_required')->default(false);

            $table->timestamps();

            // Composite primary key
            $table->primary(['form_id', 'field_key']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('form_fields');
    }
};
