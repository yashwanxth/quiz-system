# Architecture Document — QuizSystem

## 1. High-Level Overview

```
Browser ──► Router ──► FormRequest (validate) ──► Controller (thin)
                                                        │
                                              ┌─────────┴──────────┐
                                          QuizService         AttemptService
                                              │                     │
                                          Models           EvaluatorFactory
                                              │                     │
                                           MySQL /       QuestionEvaluator
                                           SQLite         (per type)
```

The system is structured in **four distinct layers**:

| Layer | Responsibility |
|---|---|
| **HTTP Layer** | Routing, form validation, request/response cycle |
| **Service Layer** | Business logic — quiz creation, submission, evaluation |
| **Evaluation Engine** | Strategy Pattern — one evaluator class per question type |
| **Data Layer** | Eloquent models, relationships, migrations |

---

## 2. Design Patterns

### 2.1 Strategy Pattern — Question Evaluation

The core extensibility mechanism of the system.

**Problem:** Each question type requires different evaluation logic.
Hardcoding type-specific `if/switch` blocks scatters logic across the codebase and violates
the Open/Closed Principle.

**Solution:** Each type is evaluated by a dedicated class implementing a single interface.
The controller and service know nothing about *how* evaluation works — they only call
`EvaluatorFactory::make($type)` and invoke `->evaluate()`.

```
QuestionEvaluatorInterface
        │
        ├── BinaryEvaluator          (binary)
        ├── SingleChoiceEvaluator    (single_choice)
        ├── MultipleChoiceEvaluator  (multiple_choice)
        ├── NumberInputEvaluator     (number_input)
        └── TextInputEvaluator       (text_input)
```

**Adding a new type** requires:
- One new `Evaluator` class (implements interface)
- One line in `EvaluatorFactory`
- One constant in `Question::TYPES`
- One Blade block for the answer input UI

**Zero** changes to controllers, services, migrations, or existing evaluators.

### 2.2 Service Layer

Controllers are intentionally kept **thin** — they only:
1. Receive a validated request
2. Call a service method
3. Return a view or redirect

All business logic lives in:

- `QuizService` — creates quizzes, questions, options; handles media storage; deletes with cleanup.
- `AttemptService` — starts attempts, orchestrates per-question evaluation, persists answers and total score.

### 2.3 Form Request Validation

Validation is separated from controllers via Laravel's `FormRequest` classes:

- `StoreQuizRequest` — validates quiz meta, all questions, all options; includes cross-field
  business rules (e.g. "binary questions must have exactly one correct option").
- `SubmitAttemptRequest` — validates submission payload and guards against double-submission.

---

## 3. Data Modeling

### Answer Storage (Uniform JSON)

All answer types are stored as a JSON array in `answers.answer_value`:

| Question Type | Stored Value |
|---|---|
| Binary | `["42"]` — single option ID |
| Single Choice | `["17"]` — single option ID |
| Multiple Choice | `["17","18","21"]` — multiple option IDs |
| Number Input | `["3.14"]` — numeric string |
| Text Input | `["Paris"]` — text string |

This uniform representation means:
- One table and one column handles all types
- No schema changes needed for new types
- Evaluators decode the array format appropriate to their type

### Correct Answer Storage

| Type | Where Stored |
|---|---|
| Binary, Single Choice, Multiple Choice | `options.is_correct` (boolean flag) |
| Number Input, Text Input | `questions.correct_answer` (string) |

This separation keeps the `options` table clean for choice types and avoids null-heavy
hybrid columns.

### Foreign Key Cascade Strategy

All child tables cascade-delete from their parents:
```
quizzes → questions → options
quizzes → attempts → answers
```
`QuizService::deleteQuiz()` additionally purges uploaded media files before the DB delete.

---

## 4. Extensibility Analysis

### Adding a "Rating" Question Type (Hypothetical)

1. Create `RatingEvaluator implements QuestionEvaluatorInterface`
   ```php
   public function supports(): array { return ['rating']; }
   public function evaluate(Question $q, mixed $s): float {
       return abs((int)$s - (int)$q->correct_answer) <= 1 ? $q->marks : 0;
   }
   ```
2. Add `new RatingEvaluator()` to `EvaluatorFactory::__construct()`
3. Add `'rating' => 'Rating Scale'` to `Question::TYPES`
4. Add a `<input type="range">` block in `attempts/take.blade.php`
5. **Done.** No changes to services, controllers, migrations, or existing evaluators.

### Switching Scoring Model (e.g. partial marks for multiple choice)

Modify only `MultipleChoiceEvaluator::evaluate()` — no other file changes.

---

## 5. Frontend Architecture

- **Blade** for server-side rendering — clean, no build pipeline required.
- **Alpine.js** for the quiz builder's dynamic question/option management (CDN).
- **Tailwind CSS** via CDN — no PostCSS or Vite needed.
- All interactivity is progressive enhancement — the form works with JavaScript,
  file uploads use standard multipart/form-data.

---

## 6. Security Considerations

- All inputs are validated via Form Requests before reaching services.
- File uploads are restricted by MIME type (`image/*`) and size (5 MB max).
- Media is stored in `storage/app/public` (not `public/`) and served via symlink,
  preventing direct PHP execution of uploads.
- CSRF tokens are on all state-changing forms.
- Double-submission is prevented by checking `submitted_at` in `SubmitAttemptRequest::authorize()`.
- HTML in question bodies is rendered with `{!! !!}` — in production, run through
  a sanitizer (e.g. `HTMLPurifier`) before storage if user-supplied HTML is untrusted.

---

## 7. Trade-offs & Future Improvements

| Area | Current Approach | Future Improvement |
|---|---|---|
| Auth | None (per spec) | Add Laravel Breeze / Sanctum |
| Multiple-choice scoring | All-or-nothing | Partial-mark strategy, easily swappable |
| Text matching | Case-insensitive exact match | Levenshtein / keyword matching |
| Quiz editing | Create-only | Add update routes + versioning |
| Media | Local disk | S3 / Cloudflare R2 via `filesystem` config |
| Testing | — | PHPUnit unit tests per evaluator (isolated, no DB) |
