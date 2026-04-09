<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('attempt_id')->constrained()->cascadeOnDelete();
            $table->foreignId('question_id')->constrained()->cascadeOnDelete();

            // JSON array — uniform storage for all question types:
            //   Choice types  → ["42"] or ["42","43"]  (option IDs as strings)
            //   Input types   → ["Paris"] or ["3.14"]
            $table->json('answer_value')->nullable();
            $table->decimal('score_obtained', 8, 2)->default(0);

            $table->timestamps();

            $table->unique(['attempt_id', 'question_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('answers');
    }
};
