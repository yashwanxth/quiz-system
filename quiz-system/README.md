# QuizSystem — Dynamic Quiz Platform

A fully-featured Laravel 11 quiz application supporting **five question types**, rich media, and
an extensible Strategy-based evaluation engine.

---

## ✅ Features

| Feature | Status |
|---|---|
| Quiz creation (title + description) | ✅ |
| Binary (Yes/No) questions | ✅ |
| Single Choice questions | ✅ |
| Multiple Choice questions | ✅ |
| Number Input questions | ✅ |
| Text Input questions | ✅ |
| Rich text / HTML question bodies | ✅ |
| Image upload (question & options) | ✅ |
| Video URL embed (YouTube) | ✅ |
| Options with text, image, or both | ✅ |
| Quiz attempt & submission | ✅ |
| Per-question score evaluation | ✅ |
| Total score & percentage result | ✅ |
| Per-answer review after submission | ✅ |
| Extensible Strategy Pattern evaluators | ✅ |
| Service layer / thin controllers | ✅ |
| Form Request validation | ✅ |

---

## 🚀 Quick Start

### Requirements

- PHP >= 8.2
- Composer
- SQLite (bundled with PHP) **or** MySQL / PostgreSQL

### 1 — Clone & Install

```bash
git clone https://github.com/your-username/quiz-system.git
cd quiz-system

composer install
```

### 2 — Environment Setup

```bash
cp .env.example .env
php artisan key:generate
```

#### SQLite (zero config — recommended for local dev)

```bash
touch database/database.sqlite
# DB_CONNECTION=sqlite is already set in .env.example
```

#### MySQL

Edit `.env`:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=quiz_system
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 3 — Migrate & Seed

```bash
php artisan migrate

# Optional: load a demo quiz with all 5 question types
php artisan db:seed
```

### 4 — Storage Link (for uploaded images)

```bash
php artisan storage:link
```

### 5 — Run

```bash
php artisan serve
# Visit http://localhost:8000
```

---

## 📁 Project Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── QuizController.php       # Thin — delegates to QuizService
│   │   └── AttemptController.php    # Thin — delegates to AttemptService
│   └── Requests/
│       ├── StoreQuizRequest.php     # Full validation + business rules
│       └── SubmitAttemptRequest.php
├── Models/
│   ├── Quiz.php
│   ├── Question.php                 # TYPES / CHOICE_TYPES / INPUT_TYPES constants
│   ├── Option.php
│   ├── Attempt.php
│   └── Answer.php
├── Services/
│   ├── QuizService.php              # Quiz + Question + Option creation
│   └── AttemptService.php          # Submission + evaluation orchestration
├── Quiz/
│   └── Evaluation/
│       ├── Contracts/
│       │   └── QuestionEvaluatorInterface.php
│       ├── Evaluators/
│       │   ├── BinaryEvaluator.php
│       │   ├── SingleChoiceEvaluator.php
│       │   ├── MultipleChoiceEvaluator.php
│       │   ├── NumberInputEvaluator.php
│       │   └── TextInputEvaluator.php
│       └── EvaluatorFactory.php    # Central registry — add types here
└── Providers/
    └── AppServiceProvider.php       # Singleton binding for EvaluatorFactory
```

---

## 🔧 Adding a New Question Type

1. **Create** `app/Quiz/Evaluation/Evaluators/YourEvaluator.php` implementing
   `QuestionEvaluatorInterface`.
2. **Register** it in `EvaluatorFactory::__construct()` — one line.
3. **Add** the type string to `Question::TYPES` constant.
4. **Add** a Blade block in `attempts/take.blade.php` for the input UI.
5. **No other files change.**

---

## 🗃️ Database Schema

```
quizzes       id | title | description | timestamps
questions     id | quiz_id | type | body | image_path | video_url | marks | order | correct_answer
options       id | question_id | text | image_path | is_correct | order
attempts      id | quiz_id | started_at | submitted_at | total_score
answers       id | attempt_id | question_id | answer_value(JSON) | score_obtained
```

---

## ⏱️ Timeline Estimate

| Phase | Tasks | Estimated Time |
|---|---|---|
| Architecture & Setup | Project scaffold, migrations, models | 2 hrs |
| Evaluation Engine | Strategy interface + 5 evaluators + factory | 2 hrs |
| Services | QuizService + AttemptService | 1.5 hrs |
| Controllers & Validation | 2 controllers + 2 form requests | 1 hr |
| Frontend (Blade + Alpine) | Layout + 5 views | 3 hrs |
| Testing & Polish | Edge cases, validation, README | 2 hrs |
| **Total** | | **~11.5 hrs** |

**Estimation approach:** Broken down by architectural layer. Each layer maps to clear deliverables
that can be built and tested independently — service/evaluation first (no UI needed), then
controllers that call services, then views wired to controller outputs.
