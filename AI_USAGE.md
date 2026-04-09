# AI Usage Documentation

## Tool Used
Claude by Anthropic — used as a senior Laravel architect and pair-programming assistant
throughout the entire project lifecycle.

---

## 1. How AI Was Used

### Architecture Design
**Prompt:** "Design an extensible evaluation engine for a quiz system supporting 5 question types
(binary, single choice, multiple choice, number input, text input) in Laravel. The system must
avoid hardcoded if/switch logic per type and be easy to extend with new types in the future."

**AI Suggestion:** Strategy Pattern with a `QuestionEvaluatorInterface`, one evaluator class per
type, and a central `EvaluatorFactory` that maps type strings to evaluator instances.

**Why it was good:** Adding a new type requires only one new class and one line in the factory.
No existing files change. This satisfies the Open/Closed Principle.

---

### Data Modeling
**Prompt:** "Design a Laravel database schema for a quiz system. Cover quizzes, questions, options,
attempts, and answers. Answers must support all 5 question types uniformly."

**AI Suggestion:** Store all answers as a JSON array in `answers.answer_value` regardless of type
(choice types store option IDs, input types store the raw value). Correct answers for choice types
live on `options.is_correct`; correct answers for input types live on `questions.correct_answer`.

**Correction made:** Initial schema had separate `text_answer` and `option_answer` columns in the
answers table. Revised to a single JSON column to eliminate null-heavy dual columns and simplify
the evaluator interface.

---

### Evaluation Logic
**Prompt:** "Write a NumberInputEvaluator that compares a submitted numeric string to a stored
correct answer, handling floating-point precision."

**AI Suggestion:** Use epsilon comparison (`abs($a - $b) < 1e-9`) rather than `==` to avoid
floating-point equality bugs.

**Prompt:** "Write a MultipleChoiceEvaluator with all-or-nothing scoring."

**Correction made:** Initial draft used PHP `==` for array comparison after sorting. Changed to
strict `===` after recognising type coercion could produce false positives comparing `["1","2"]`
vs `[1,2]`. Both sides are now explicitly cast to `int` before comparison.

---

### Service Layer
**Prompt:** "Write an AttemptService that accepts raw form data (mixed scalar and array values from
HTML checkboxes and radio buttons), normalises them into a uniform format, calls the correct
evaluator per question, and persists scored answers."

**Correction made:** The initial `normalizeSubmission()` returned a scalar for all types. HTML
checkbox arrays (`answers[id][]`) arrive as PHP arrays; radio buttons arrive as scalars. The
normalizer was revised to always return a `string[]` array, and `extractForEvaluator()` was added
to convert back to what each evaluator expects.

---

### Form Validation
**Prompt:** "Write a Laravel FormRequest for quiz creation that validates quiz meta, questions,
and options, including cross-field business rules: binary questions must have exactly one correct
option, multiple choice must have at least one, input questions require a correct_answer."

**AI Suggestion:** Use `withValidator()` with a closure for cross-field rules that run after
standard attribute rules pass.

---

### Frontend (Blade + Alpine.js)
**Prompt:** "Build an Alpine.js quiz builder component that supports dynamically adding/removing
questions, switching question types, adding/removing options, image file preview, and
radio-button correct-option selection."

**Correction made:** When switching a question type, options were not reset. Added `onTypeChange()`
that reinitialises options to defaults for the new type.

**Correction made:** For binary questions, the radio selection was broken because Alpine `x-model`
bound to a boolean while the radio value was an index integer. Replaced with explicit
`setCorrectOption(question, index)` method.

---

### Result Review Page
**Prompt:** "Build a Blade result page showing per-question answer review with tick/cross highlights
for choice types and submitted-vs-correct for input types."

**Correction made:** Initial loop iterated over `$attempt->answers`, missing skipped questions.
Changed to iterate over `$attempt->quiz->questions` with null-safe answer lookup.

---

## 2. All Prompts (Condensed List)

| # | Prompt Summary | Used For |
|---|---|---|
| 1 | Design extensible evaluation engine, avoid hardcoded type logic | EvaluatorFactory + Strategy Pattern |
| 2 | Design uniform answer storage schema for 5 question types | answers.answer_value JSON column |
| 3 | Generate Eloquent models with relationships, casts, constants | All 5 models |
| 4 | Write Strategy interface with supports() and evaluate() | QuestionEvaluatorInterface |
| 5 | Implement Binary and SingleChoice evaluators | Two evaluators |
| 6 | Implement MultipleChoiceEvaluator all-or-nothing | MultipleChoice evaluator |
| 7 | Implement NumberInputEvaluator with epsilon float comparison | Number evaluator |
| 8 | Implement TextInputEvaluator case-insensitive | Text evaluator |
| 9 | Write EvaluatorFactory with discovery pattern | EvaluatorFactory |
| 10 | Write QuizService with media upload + DB transaction | QuizService |
| 11 | Write AttemptService: normalise, evaluate, persist | AttemptService |
| 12 | Write thin controllers delegating to services | Both controllers |
| 13 | Write StoreQuizRequest with cross-field business rules | StoreQuizRequest |
| 14 | Write SubmitAttemptRequest with double-submission guard | SubmitAttemptRequest |
| 15 | Build Alpine.js quiz builder with dynamic questions/options | quizzes/create.blade.php |
| 16 | Build quiz-taking page with per-type answer inputs | attempts/take.blade.php |
| 17 | Build result review page with tick/cross per option | attempts/result.blade.php |
| 18 | Write migrations with cascade deletes and JSON column | All 5 migrations |
| 19 | Write DatabaseSeeder with one question of each type | DatabaseSeeder |

---

## 3. What Was Not AI-Generated

- Final review of all cross-file consistency (model relationships vs migration FKs)
- Decision to use `updateOrCreate` in AttemptService (prevents duplicate answers on retry)
- Decision to use Alpine.js `uid()` counter for stable `x-for` keys on dynamic lists
- YouTube URL to embed URL regex in the take view
- Epsilon constant value (`1e-9`) validated against IEEE 754 double precision limits
