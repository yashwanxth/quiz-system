<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quiz_id')->constrained()->cascadeOnDelete();

            // Extensible: new types are added to this enum or the column is
            // changed to varchar — only EvaluatorFactory needs a new class.
            $table->enum('type', [
                'binary',
                'single_choice',
                'multiple_choice',
                'number_input',
                'text_input',
            ]);

            $table->text('body');                       // supports HTML / rich text
            $table->string('image_path')->nullable();   // uploaded image
            $table->string('video_url')->nullable();    // YouTube / embed URL
            $table->unsignedSmallInteger('order')->default(1);
            $table->decimal('marks', 8, 2)->default(1);

            // Stored only for number_input and text_input types
            $table->string('correct_answer')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};
