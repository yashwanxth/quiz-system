<?php

namespace Database\Seeders;

use App\Models\Option;
use App\Models\Question;
use App\Models\Quiz;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $quiz = Quiz::create([
            'title'       => 'General Knowledge Demo Quiz',
            'description' => 'A demo quiz covering all five question types.',
        ]);

        // 1. Binary
        $q1 = $quiz->questions()->create([
            'type'  => 'binary',
            'body'  => 'Is the Earth the third planet from the Sun?',
            'marks' => 1,
            'order' => 1,
        ]);
        $q1->options()->createMany([
            ['text' => 'Yes', 'is_correct' => true,  'order' => 1],
            ['text' => 'No',  'is_correct' => false, 'order' => 2],
        ]);

        // 2. Single Choice
        $q2 = $quiz->questions()->create([
            'type'  => 'single_choice',
            'body'  => 'Which planet is known as the Red Planet?',
            'marks' => 2,
            'order' => 2,
        ]);
        $q2->options()->createMany([
            ['text' => 'Venus',   'is_correct' => false, 'order' => 1],
            ['text' => 'Mars',    'is_correct' => true,  'order' => 2],
            ['text' => 'Jupiter', 'is_correct' => false, 'order' => 3],
            ['text' => 'Saturn',  'is_correct' => false, 'order' => 4],
        ]);

        // 3. Multiple Choice
        $q3 = $quiz->questions()->create([
            'type'  => 'multiple_choice',
            'body'  => 'Which of the following are programming languages? (Select all that apply)',
            'marks' => 3,
            'order' => 3,
        ]);
        $q3->options()->createMany([
            ['text' => 'Python',     'is_correct' => true,  'order' => 1],
            ['text' => 'HTML',       'is_correct' => false, 'order' => 2],
            ['text' => 'JavaScript', 'is_correct' => true,  'order' => 3],
            ['text' => 'Rust',       'is_correct' => true,  'order' => 4],
        ]);

        // 4. Number Input
        $quiz->questions()->create([
            'type'           => 'number_input',
            'body'           => 'How many planets are in our Solar System?',
            'marks'          => 1,
            'order'          => 4,
            'correct_answer' => '8',
        ]);

        // 5. Text Input
        $quiz->questions()->create([
            'type'           => 'text_input',
            'body'           => 'What is the capital of France?',
            'marks'          => 2,
            'order'          => 5,
            'correct_answer' => 'paris',
        ]);

        $this->command->info("Demo quiz created with ID {$quiz->id}.");
    }
}
