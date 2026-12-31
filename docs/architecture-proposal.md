# Nihongo Visual — Architecture Proposal (Phase 0, for approval)

Status: **Draft for approval** · Date: 2026-12-31 · Scope: N5 first release, model extensible to N4/N3.

Repository inspection result: **greenfield**. No existing project, conventions or code to preserve.
Host environment: PHP 8.1 (too old for the target), Composer 2.4, Node 22, Docker 28 → **all PHP tooling runs in Docker**.

---

## 0. Key decisions at a glance

| #   | Decision           | Choice                                                                                                                                                    | Why                                                                                           |
| --- | ------------------ | --------------------------------------------------------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------- |
| D1  | App shape          | Modular **monolith**: Laravel + Inertia (Vue 3 + TS) + Inertia SSR                                                                                        | One deploy, shared auth/session, SSR for SEO without a separate SPA/API split                 |
| D2  | Laravel version    | Laravel 12 on PHP 8.3, **or the newest stable major at scaffold time** if every package below supports it                                                 | Pin exact versions in Phase 0 after `composer require` resolves; no unverified assumptions    |
| D3  | Roles/permissions  | `spatie/laravel-permission` (roles, permissions, pivots) + Laravel Policies                                                                               | Mature, matches the required tables; policies hold the business rules                         |
| D4  | Publishing model   | **Live tables = published truth; edits to published content become a draft revision (JSON snapshot) applied on publish**                                  | Editors can't accidentally change live pages; preview renders the snapshot                    |
| D5  | Diagram data       | **Semantic JSON per diagram type** (actor, receiver, components…), _not_ node coordinates. Layout is computed by the renderer                             | Authors describe grammar, not geometry; layouts stay responsive; mobile gets its own renderer |
| D6  | Diagram validation | One JSON Schema per type (single source) → PHP validates on save (`opis/json-schema` + semantic checks), TS types generated + runtime check before render | Same rules on server and client                                                               |
| D7  | Diagram SSR        | Vue Flow renders **client-only**; SSR outputs an accessible, semantic text/list version of the same diagram                                               | Vue Flow needs the DOM; the SSR fallback also serves SEO, screen readers and no-JS            |
| D8  | SRS algorithm      | **SM-2 (Anki-style variant, documented)** behind a `Scheduler` interface; full review log stored so **FSRS** can be added later                           | SM-2 is predictable and easy to test; FSRS gains most once real review data exists to tune it |
| D9  | Answer checking    | **Server-side only.** Correct answers are never sent to the browser before submission                                                                     | Quiz integrity; guests use a stateless check endpoint                                         |
| D10 | Furigana           | Inline markup `{漢字                                                                                                                                      | かんじ}`stored in text, parsed to`<ruby>` by one shared parser (PHP + TS)                     | Compact, editable, no relational overhead; plain text derived for meta/search |
| D11 | Rich text          | Markdown, rendered **server-side** by CommonMark with HTML disabled + allowlist                                                                           | XSS-safe; no `v-html` on untrusted input                                                      |
| D12 | URLs               | Vietnamese, SEO-friendly slugs (`/ngu-phap/vte-agemasu`)                                                                                                  | Target audience searches in Vietnamese                                                        |

---

## 1. Architecture proposal

```
            Browser (Vue 3 + Inertia client, Vue Flow on client only)
                 │  HTML (SSR on first load)    │ JSON (XHR: answers, reviews, progress)
                 ▼                               ▼
┌──────────────────────────── Nginx ─────────────────────────────┐
│  Laravel (PHP-FPM 8.3)                       Node SSR server    │
│  ├─ Http: thin Controllers ─ FormRequests ─ Resources           │
│  │     └─ calls ▼                         (renders Inertia     │
│  ├─ Domain: Actions / Services / Policies / Enums / Data DTOs    │   pages to HTML)   │
│  │   Curriculum · Grammar · Diagram · Vocabulary · Srs           │
│  │   Exercise · Progress · Cms(Revision, Publishing) · Identity  │
│  ├─ Events → Listeners (cache invalidation, sitemap, audit)     │
│  └─ Queue workers (Redis): media processing, sitemap, stats     │
└──────────┬──────────────────────┬──────────────────────────────┘
           ▼                      ▼
        MySQL 8               Redis (cache w/ tags, queue, sessions, rate limits)
                              Object storage (S3-compatible / local disk) for media
```

Layer rules:

- **Controllers**: authorize → validate (FormRequest) → call one Action/Service → return Inertia page or Resource. No queries beyond trivial lookups.
- **Actions** (single use-case, e.g. `PublishGrammarPoint`, `GradeReviewCard`, `SubmitQuizAttempt`) own transactions.
- **Services** hold reusable logic (e.g. `Sm2Scheduler`, `DiagramValidator`, `FuriganaParser`, `StreakCalculator`).
- **Read side**: public pages use dedicated **query classes** (`PublishedGrammarQuery`) that eager-load and cache. They read only `status = published`, and that filter is enforced in one place (a `Published` scope + query classes), never left to individual controllers.
- **Resources** define the payload shape the Vue pages receive. **The revision snapshot uses the same shape**, so preview = render the snapshot with the public page component.
- **Frontend**: pages are display + interaction only. No grading, scheduling or permission logic. Content always comes from props.

SSR scope: public pages are SSR; admin/CMS and learner dashboard are client-rendered (SSR switched off for those route groups). This keeps the SSR server small.

---

## 2. Folder structure

```
nihongo-visual/
├─ docker/                     php/Dockerfile, nginx/default.conf, node-ssr/
├─ docker-compose.yml          app, nginx, mysql, redis, queue, scheduler, ssr, mailpit
├─ .github/workflows/ci.yml    lint (pint, eslint), types (vue-tsc), pest, vitest, build
├─ app/
│  ├─ Domain/
│  │  ├─ Curriculum/   Models(Course, Level, Lesson) Queries/ Actions/
│  │  ├─ Grammar/      Models(GrammarPoint, GrammarExample, …) Queries/ Actions/ Enums(GrammarSection)
│  │  ├─ Diagram/      Models(GrammarDiagram) Enums(DiagramType) Validation/(SchemaValidator, Semantic/*Rule)
│  │  ├─ Vocabulary/   Models/ Queries/ Enums(WordType, VerbGroup)
│  │  ├─ Srs/          Contracts/Scheduler.php  Sm2Scheduler.php  Data/(CardState, ReviewResult) Actions/GradeCard
│  │  ├─ Exercise/     Models/ Graders/(MultipleChoiceGrader, OrderingGrader, …) GraderRegistry Actions/
│  │  ├─ Progress/     Models/ Services/(StreakCalculator, WeakTopicAnalyzer) Actions/
│  │  ├─ Cms/          Models(ContentRevision, AuditLog) Enums(ContentStatus) Actions(SubmitForReview, Publish, Archive)
│  │  │                Snapshots/(GrammarSnapshotter, …)  — build/apply snapshots per aggregate
│  │  ├─ Media/        Models(MediaAsset) Services(MediaUploader)
│  │  └─ Shared/       Furigana/FuriganaParser, Markdown/SafeMarkdown, Support/
│  ├─ Http/
│  │  ├─ Controllers/  Public/  Learner/  Admin/  Api/V1/
│  │  ├─ Requests/     (mirrors controllers)
│  │  ├─ Resources/    (payload shapes; reused by snapshots)
│  │  └─ Middleware/   HandleInertiaRequests, DisableSsr, SecurityHeaders
│  ├─ Policies/
│  ├─ Events/ Listeners/
│  └─ Providers/
├─ resources/
│  ├─ diagram-schemas/         action_flow.schema.json, … (single source of truth)
│  ├─ js/
│  │  ├─ app.ts  ssr.ts
│  │  ├─ Pages/   Public/ Learn/ Admin/ Auth/
│  │  ├─ Layouts/ PublicLayout, LearnerLayout, AdminLayout
│  │  ├─ components/ui/        Button, Card, Modal, Tabs, Badge, Tooltip, … (design system)
│  │  ├─ components/japanese/  JaText (ruby), Romaji, AudioButton, JlptBadge
│  │  ├─ features/diagram/
│  │  │   registry.ts          type → { schema, toGraph, DesktopRenderer, MobileRenderer, StaticRenderer }
│  │  │   schemas/ (generated TS types + validator)
│  │  │   renderers/ ActionFlow/ GrammarStructure/ ConjugationFlow/ Comparison/ SentenceAnalysis/ Timeline/
│  │  │   nodes/ (RoleNode, ParticleNode, FormNode, StepNode…)  edges/ (BenefitEdge, TransformEdge…)
│  │  │   components/ DiagramHost.vue, NodeDetailPanel.vue, DiagramControls.vue, StaticDiagram.vue
│  │  │   composables/ useDiagramSelection, useBreakpointRenderer, useReducedMotion
│  │  ├─ features/exercise/    question-type registry + one component per type
│  │  ├─ features/srs/         ReviewSession, Flashcard, RatingBar
│  │  ├─ features/admin/       DiagramBuilder, RevisionDiff, StatusWorkflowBar
│  │  └─ types/                generated from PHP (spatie/laravel-typescript-transformer)
│  └─ css/app.css             Tailwind + design tokens
├─ database/ migrations/ seeders/ (Curriculum, Roles, SampleN5Content) factories/
├─ routes/ web.php  learner.php  admin.php  api.php
└─ tests/ Unit/ Feature/ Architecture/ (Pest arch tests: no DB in controllers, etc.)  + resources/js/**/__tests__
```

Trade-off: a `app/Domain/*` split slightly diverges from the default Laravel layout (`app/Models`). It pays off once there are ~40 models across 9 areas. Pest architecture tests enforce the boundaries.

---

## 3. Database ERD

```mermaid
erDiagram
  courses ||--o{ levels : has
  levels ||--o{ lessons : has
  lessons ||--o{ grammar_points : introduces
  lessons ||--o{ vocabulary : introduces
  levels ||--o{ grammar_points : "jlpt level"
  levels ||--o{ vocabulary : "jlpt level"

  grammar_points ||--o{ grammar_sections : "9-step explanation"
  grammar_points ||--o{ grammar_formation_rules : formed_by
  grammar_points ||--o{ grammar_components : "component breakdown"
  grammar_points ||--o{ grammar_examples : has
  grammar_points ||--o{ grammar_mistakes : has
  grammar_points ||--o{ grammar_references : cites
  grammar_points ||--o{ grammar_relations : "related / prerequisite"
  grammar_points ||--o{ grammar_diagrams : visualized_by
  grammar_comparisons ||--o{ grammar_comparison_items : compares
  grammar_points ||--o{ grammar_comparison_items : in
  grammar_comparisons ||--o{ grammar_diagrams : visualized_by

  vocabulary ||--o{ vocabulary_examples : has
  vocabulary ||--o{ vocabulary_relations : related
  media_assets ||--o{ vocabulary : "audio/image"
  media_assets ||--o{ grammar_examples : audio

  exercises ||--o{ exercise_questions : contains
  exercise_questions ||--o{ exercise_options : offers
  grammar_points ||--o{ exercise_questions : tests
  lessons ||--o{ exercises : belongs

  users ||--o{ quiz_attempts : makes
  quiz_attempts ||--o{ quiz_answers : contains
  exercise_questions ||--o{ quiz_answers : answered
  users ||--o{ user_lesson_progress : tracks
  users ||--o{ user_grammar_progress : tracks
  users ||--o{ user_vocabulary_progress : "SRS cards"
  user_vocabulary_progress ||--o{ vocabulary_reviews : "review log"
  users ||--o{ daily_activity : logs

  users ||--o{ content_revisions : authors
  users ||--o{ audit_logs : acts
  users }o--o{ roles : model_has_roles
  roles }o--o{ permissions : role_has_permissions
```

Important relationships:

- **Lesson → grammar/vocabulary is "introduced in"** (nullable FK). Content can exist without a lesson (future N4/N3 content outside Minna order) and always has a `level_id` for JLPT pages.
- **`grammar_sections`** enforces the required 9-step teaching structure: `section_key` is an enum (`meaning, purpose, formation, components, particles, usage, comparison, mistakes, practice`), unique per grammar point. Publishing is blocked until the required sections exist.
- **Comparisons are first-class** (`grammar_comparisons` + items) because one comparison (あげます/くれます/もらいます) spans several grammar points and has its own page and diagram.
- **Diagrams belong to a grammar point OR a comparison** (exactly one, enforced with a CHECK constraint).
- **SRS state (`user_vocabulary_progress`) is separate from the review log (`vocabulary_reviews`)**: state is mutable, the log is append-only. That log is what later makes FSRS training and analytics possible.
- **`content_revisions` is polymorphic** over the aggregate roots (lesson, grammar point, comparison, vocabulary, exercise).

---

## 4. Database schema proposal

Conventions: `bigint unsigned` PKs, FKs with explicit `on delete` behavior, `timestamps` everywhere, `utf8mb4_0900_ai_ci` (Japanese collation questions → see risks). `status` = enum `draft | pending_review | published | archived` on all content roots. Soft deletes **only** on content roots and users (never on logs, progress or pivot tables).

### Curriculum

| Table   | Key columns                                                                                                                      | Constraints / indexes                                             |
| ------- | -------------------------------------------------------------------------------------------------------------------------------- | ----------------------------------------------------------------- |
| courses | slug, title_vi, description_vi, status, sort_order                                                                               | uq(slug)                                                          |
| levels  | course_id, code (`N5`), slug, title_vi, sort_order                                                                               | uq(course_id, code), uq(slug)                                     |
| lessons | level_id, number, slug, title_ja, title_vi, summary_vi, status, published_at, seo_title, seo_description, sort_order, deleted_at | uq(level_id, number), uq(slug), idx(status, level_id, sort_order) |

### Grammar

| Table                    | Key columns                                                                                                                                                                                                                                                   | Notes                                                                  |
| ------------------------ | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------- |
| grammar_points           | level_id, lesson_id?, slug, title_vi, structure_ja (`Vて + あげます`), reading_hiragana, romaji, meaning_vi, literal_meaning_vi, function_vi, speaker_perspective_vi, status, editorial_reviewed_by?, editorial_reviewed_at?, published_at, seo_*, deleted_at | uq(slug), idx(status, level_id), idx(lesson_id)                        |
| grammar_sections         | grammar_point_id, section_key (enum), body_md                                                                                                                                                                                                                 | uq(grammar_point_id, section_key)                                      |
| grammar_formation_rules  | grammar_point_id, input_form (enum: V_te, V_masu_stem, V_dict, V_nai, N, i_adj, na_adj…), pattern, note_vi, sort                                                                                                                                              | relational, not JSON: used for filtering and for conjugation exercises |
| grammar_components       | grammar_point_id, text_ja, role (enum), meaning_vi, particle?, sort                                                                                                                                                                                           | section 4 "what each component means"                                  |
| grammar_examples         | grammar_point_id, ja (furigana markup), romaji, vi, note_vi?, audio_asset_id?, sort                                                                                                                                                                           |                                                                        |
| grammar_mistakes         | grammar_point_id, wrong_ja, correct_ja, explanation_vi, sort                                                                                                                                                                                                  |                                                                        |
| grammar_relations        | grammar_point_id, related_grammar_point_id, type (related/prerequisite/contrast)                                                                                                                                                                              | uq(pair, type), CHECK(a ≠ b)                                           |
| grammar_comparisons      | slug, title_vi, summary_vi, status, seo_*                                                                                                                                                                                                                     | uq(slug)                                                               |
| grammar_comparison_items | grammar_comparison_id, grammar_point_id, distinction_vi, perspective_vi, sort                                                                                                                                                                                 | uq(comparison, point)                                                  |
| grammar_diagrams         | grammar_point_id?, grammar_comparison_id?, type (enum of 6), schema_version, title_vi, data (JSON), sort                                                                                                                                                      | CHECK exactly one owner; JSON validated per type                       |
| grammar_references       | grammar_point_id, source_title, locator (e.g. "Bài 24"), note                                                                                                                                                                                                 | citations only, never copied text                                      |

### Vocabulary

| Table                | Key columns                                                                                                                                                                      | Notes                                                                                                                                                                |
| -------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| vocabulary           | level_id, lesson_id?, slug, kanji?, hiragana?, katakana?, romaji, meaning_vi, word_type (enum), verb_group?, pitch_accent?, audio_asset_id?, image_asset_id?, status, deleted_at | CHECK(hiragana OR katakana not null); idx(lesson_id, status); idx(level_id, status); FULLTEXT(kanji, hiragana, katakana) **with ngram parser**; FULLTEXT(meaning_vi) |
| vocabulary_examples  | vocabulary_id, ja, romaji, vi, audio_asset_id?, sort                                                                                                                             |                                                                                                                                                                      |
| vocabulary_relations | vocabulary_id, related_vocabulary_id, type (synonym/antonym/related/counterpart)                                                                                                 | uq(pair, type)                                                                                                                                                       |

Kanji, image and audio are all optional, as required.

### Exercises

| Table              | Key columns                                                                                                                                                                                                                                                                       | Notes                                                                                                                                          |
| ------------------ | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------- |
| exercises          | slug, title_vi, lesson_id?, grammar_point_id?, kind (practice/quiz), is_public_for_guests, status                                                                                                                                                                                 |                                                                                                                                                |
| exercise_questions | exercise_id, type (multiple_choice, fill_blank, particle_select, conjugation, sentence_order, error_identification, translation, grammar_comparison), prompt_vi, content_ja?, reading?, difficulty (1–5), grammar_point_id?, lesson_id?, answer_spec (JSON), explanation_vi, sort | `answer_spec` = type-specific, schema-validated (accepted answers, token order, error index…). Never serialized to the client before an answer |
| exercise_options   | exercise_question_id, label_ja?, reading?, label_vi?, is_correct, why_vi                                                                                                                                                                                                          | "why other options are wrong" lives per option                                                                                                 |

### Learner data

| Table                    | Key columns                                                                                                                                                                                             | Notes                                                                                |
| ------------------------ | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------ |
| quiz_attempts            | user_id, exercise_id, status, started_at, submitted_at, score, max_score                                                                                                                                | idx(user_id, exercise_id)                                                            |
| quiz_answers             | quiz_attempt_id, exercise_question_id, response (JSON), is_correct, duration_ms                                                                                                                         | uq(attempt, question)                                                                |
| user_lesson_progress     | user_id, lesson_id, status, started_at, completed_at                                                                                                                                                    | PK(user_id, lesson_id)                                                               |
| user_grammar_progress    | user_id, grammar_point_id, first_viewed_at, last_viewed_at, view_count, correct_count, wrong_count, is_favorite                                                                                         | PK(user_id, grammar_point_id); weak topics are computed from correct/wrong counts    |
| user_vocabulary_progress | user_id, vocabulary_id, direction (ja_vi / vi_ja), state (new/learning/review/relearning/mastered), interval_days, ease_factor, step_index, due_at, last_reviewed_at, success_count, fail_count, lapses | uq(user_id, vocabulary_id, direction); **idx(user_id, due_at)** for the review queue |
| vocabulary_reviews       | user_vocabulary_progress_id, user_id, rating (again/hard/good/easy), reviewed_at, elapsed_days, prev/new interval, prev/new ease, duration_ms                                                           | append-only, idx(user_id, reviewed_at)                                               |
| daily_activity           | user_id, activity_date (user's local date), reviews, answers, lessons_completed, minutes                                                                                                                | PK(user_id, activity_date): streaks and heatmap                                      |

### CMS, media, identity

| Table                                                                                | Key columns                                                                                                                                                                                              | Notes                                       |
| ------------------------------------------------------------------------------------ | -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------- |
| users                                                                                | + locale, timezone (default Asia/Ho_Chi_Minh), daily_goal, last_active_at, deleted_at                                                                                                                    |                                             |
| roles / permissions / model_has_roles / role_has_permissions / model_has_permissions | spatie standard                                                                                                                                                                                          |                                             |
| content_revisions                                                                    | revisionable_type/id, version, status (draft/pending_review/approved/rejected/superseded/published), snapshot (JSON), change_summary, author_id, reviewer_id?, review_note?, reviewed_at?, published_at? | uq(type, id, version); idx(status)          |
| audit_logs                                                                           | actor_id?, action, subject_type/id, changes (JSON), ip, user_agent, created_at                                                                                                                           | append-only (no update/delete from the app) |
| media_assets                                                                         | disk, path, kind (audio/image), mime, size, width?, height?, duration_ms?, checksum (uq), alt_vi?, source/license, uploaded_by                                                                           |                                             |
| site_settings                                                                        | key (uq), value (JSON)                                                                                                                                                                                   |                                             |

**Publishing flow (D4):**

1. New content: the row is created with `status=draft` → `pending_review` → `published`. Public queries filter `published`.
2. Editing published content: the editor works on a **draft revision** (snapshot JSON in the Resource shape). The live rows are untouched. On approval, `PublishRevision` applies the snapshot to the relational tables in **one transaction**, bumps the version, writes the audit log and fires `ContentPublished` (cache invalidation, sitemap regeneration).
3. Every publish keeps its snapshot, which gives revision history, diffs and rollback (= republish an old snapshot).

---

## 5. Role & permission matrix

| Capability                                               | Guest | Student | Editor | Admin |
| -------------------------------------------------------- | :---: | :-----: | :----: | :---: |
| Read published content                                   |  ✅   |   ✅    |   ✅   |  ✅   |
| Try public exercises (no saving)                         |  ✅   |   ✅    |   ✅   |  ✅   |
| Save progress, quiz attempts, streak                     |       |   ✅    |   ✅   |  ✅   |
| Vocabulary SRS reviews                                   |       |   ✅    |   ✅   |  ✅   |
| Favorite grammar                                         |       |   ✅    |   ✅   |  ✅   |
| Access CMS                                               |       |         |   ✅   |  ✅   |
| Create/edit lessons, grammar, vocab, examples, exercises |       |         |   ✅   |  ✅   |
| Build/edit diagrams                                      |       |         |   ✅   |  ✅   |
| Upload media                                             |       |         |   ✅   |  ✅   |
| Preview unpublished content                              |       |         |   ✅   |  ✅   |
| Submit for review                                        |       |         |   ✅   |  ✅   |
| Approve / publish / unpublish / archive                  |       |         |   ❌   |  ✅   |
| Restore old revision (publish it)                        |       |         |   ❌   |  ✅   |
| Manage users, roles, permissions                         |       |         |        |  ✅   |
| Site configuration                                       |       |         |        |  ✅   |
| View audit logs                                          |       |         |        |  ✅   |

Permission names (`content.create`, `content.publish`, `diagram.edit`, `media.upload`, `users.manage`, `settings.manage`, `audit.view`…) are checked in **Policies**. Roles are only bundles of permissions, so a future "Reviewer" role (can approve, cannot manage users) needs no code change. Guests are simply unauthenticated: there is no guest role row.

Open question: should editors approve **each other's** work (four-eyes) or only admins? The proposal says only admins approve, and an author can never approve their own revision.

---

## 6. Main user journeys

1. **Guest from Google**: searches "ngữ pháp てあげます" → SSR grammar page (title, meaning, static diagram already in HTML) → diagram becomes interactive after load → taps the 友達 node, detail panel shows role / particle に / example → tries 5 practice questions with instant explanations → banner "Đăng ký để lưu tiến độ" → registers, and the answers from this session are kept (guest attempt carried over once at sign-up).
2. **Student daily loop**: dashboard shows the streak, "12 từ cần ôn" and the next lesson → review session (flashcard → Again/Hard/Good/Easy, server schedules) → continues lesson 7 → lesson quiz → weak topics surface ("に vs へ") with links back to the grammar pages.
3. **Student lesson path**: N5 → Bài 24 → overview (grammar + vocabulary + exercises) → each grammar page follows the 9 steps → mark lesson complete.
4. **Editor authoring**: creates grammar point (draft) → fills the 9 sections → adds examples with furigana → diagram builder (pick type → form-based editor → live preview on desktop and mobile → schema validation errors inline) → attaches exercises → preview as public page → submit for review.
5. **Admin review/publish**: queue of pending revisions → diff vs live → approve and publish, or reject with a note → cache purged, sitemap updated, audit logged.
6. **Editing live content**: editor opens a published grammar point → a draft revision is created automatically → the public page is unchanged until publish.

---

## 7. UI page inventory

**Public (SSR)**

- Landing `/`
- Course overview `/khoa-hoc/{course}`
- JLPT level `/jlpt/{level}` (lessons, grammar index, vocab index)
- Lesson list (in level page) · Lesson detail `/jlpt/{level}/bai-{n}`
- Grammar index `/ngu-phap` (filter by level/lesson) · Grammar detail `/ngu-phap/{slug}`
- Comparison `/so-sanh/{slug}`
- Vocabulary index `/tu-vung` · Vocabulary detail `/tu-vung/{slug}`
- Exercise `/bai-tap/{slug}`
- Search `/tim-kiem` (noindex)
- Static pages: about, editorial policy, sources & copyright, privacy, terms
- Auth: login, register, forgot/reset password, verify email

**Learner (auth, client-rendered)**

- Dashboard (streak, due reviews, continue lesson, weak topics)
- Review session · Vocabulary practice (6 modes) · Favorites
- Progress (per lesson / grammar / vocab, quiz history, activity heatmap)
- Profile & settings (timezone, daily goal)

**Admin CMS**

- Dashboard (pending reviews, recent changes)
- Lessons · Grammar points (tabbed editor: info / 9 sections / formation / examples / mistakes / relations / diagrams / exercises / SEO) · Comparisons · Vocabulary (+ CSV import) · Exercises & question editor · Media library
- Diagram builder (per-type forms + live preview + JSON view for power users)
- Review queue · Revision history & diff · Preview
- Users & roles · Site settings · Audit log viewer

**Design system** (Tailwind tokens): one neutral scale + one primary + semantic colors (success/error/warning). A **fixed color per diagram role** (actor, receiver, action, particle) used identically in every diagram and in example highlighting. Japanese font stack (Noto Sans JP) with larger size/line-height for `ja` text, ruby sized for readability, and `prefers-reduced-motion` respected.

---

## 8. Diagram engine architecture

### Data model (stored in `grammar_diagrams.data`)

Authors write **grammar semantics**. The engine turns them into nodes, edges and layout. Shared vocabulary for all types:

```jsonc
// Shared building blocks (defined once in a common schema)
"Term": {
  "id": "friend",                      // unique within diagram
  "ja": "{友達|ともだち}",               // furigana markup
  "romaji": "tomodachi",
  "vi": "bạn bè",
  "role": "receiver",                  // enum: actor, receiver, action, object, topic, particle, modifier, form, time, …
  "particle": "に",                    // optional, only if authored
  "explanation_vi": "Người nhận lợi ích từ hành động. Được đánh dấu bằng trợ từ に.",
  "example": { "ja": "…", "romaji": "…", "vi": "…" }   // optional
}
```

Example `ACTION_FLOW` for **Vてあげます** (schema_version 1):

```json
{
    "sentence": {
        "ja": "{私|わたし}は{友達|ともだち}に{英語|えいご}を{教|おし}えてあげます。",
        "romaji": "watashi wa tomodachi ni eigo o oshiete agemasu.",
        "vi": "Tôi dạy tiếng Anh cho bạn (vì bạn)."
    },
    "actor": {
        "id": "me",
        "ja": "{私|わたし}",
        "vi": "tôi",
        "role": "actor",
        "particle": "は",
        "explanation_vi": "Người thực hiện hành động và đem lại lợi ích. Thường là người nói hoặc người phía người nói."
    },
    "receiver": {
        "id": "friend",
        "ja": "{友達|ともだち}",
        "vi": "bạn",
        "role": "receiver",
        "particle": "に",
        "explanation_vi": "Người nhận lợi ích, đánh dấu bằng に."
    },
    "action": {
        "id": "teach",
        "ja": "{教|おし}えて",
        "vi": "dạy",
        "role": "action",
        "explanation_vi": "Động từ chia thể て, nối với あげます."
    },
    "benefit": {
        "ja": "あげます",
        "label_vi": "Lợi ích đi từ người làm → người nhận",
        "direction": "actor_to_receiver"
    },
    "notes_vi": [
        "Không dùng あげます khi người khác làm gì cho mình → dùng くれます.",
        "Nói trực tiếp với người trên dễ nghe như kể công → tránh dùng."
    ]
}
```

Other types (schemas defined in Phase 2):

- **GRAMMAR_STRUCTURE**: ordered `slots[]` (Term + `required`), `links[]` (from, to, relation enum) → a horizontal structure bar.
- **CONJUGATION_FLOW**: `base` Term + `steps[]` (`rule_vi`, `transform` {remove, add}, `result` Term) per verb group; several `paths` allowed (Group 1/2/3).
- **COMPARISON**: `items[]` (grammar_point ref + Term set + `perspective_vi`), `dimensions[]` (e.g. "Ai làm?", "Ai nhận?", "Góc nhìn") with per-item values.
- **SENTENCE_ANALYSIS**: `tokens[]` (surface with furigana, role, particle-of, gloss_vi) + `relations[]` (token → token, relation).
- **TIMELINE**: `events[]` (Term + order + `connector` like て/てから/まえに) + `reference_point`.

### Validation pipeline

1. **JSON Schema** (`resources/diagram-schemas/{type}.v{n}.schema.json`): structure, enums, required Vietnamese explanations.
2. **Semantic rules** (PHP, per type): unique ids, every edge endpoint exists, the furigana markup parses, the actor ≠ receiver for ACTION_FLOW, conjugation steps actually produce the stated result string, and so on.
3. **Client guard**: the generated validator runs before render. Invalid data shows an error state, never a broken canvas.
4. `schema_version` + migrations-of-JSON (`DiagramUpgrader`) when a schema evolves.

**Accuracy rule:** the engine renders **only authored facts**. It never derives particles, roles or grammatical claims from graph shape. Every explanation shown on screen exists in the reviewed data.

### Frontend

```
DiagramHost (props: diagram)
 ├─ validate(type, data) ──invalid──► DiagramError
 ├─ registry[type] = { toGraph(data) → {nodes, edges},  layout(nodes, viewport),
 │                     DesktopRenderer, MobileRenderer, StaticRenderer }
 ├─ SSR / no-JS  ──► StaticRenderer  (semantic <figure>, ordered lists, <ruby>; also the a11y alternative)
 ├─ ≥ md        ──► DesktopRenderer (Vue Flow: custom nodes/edges, zoom/pan, Controls, Reset view, fitView)
 └─ < md        ──► MobileRenderer  (vertical stepper / card stack with connectors: no tiny canvas)
Shared: useDiagramSelection (selected node, highlight connected, keyboard nav), NodeDetailPanel
        (meaning, role, particle, explanation, example: side panel on desktop, bottom sheet on mobile)
```

- Custom nodes are **role-based, not grammar-based** (`RoleNode`, `ParticleNode`, `FormNode`, `StepNode`, `TokenNode`), so new grammar points need data, not components.
- Edges: `BenefitEdge` (animated direction, optional), `RelationEdge`, `TransformEdge`, `SequenceEdge`, all with labels.
- Accessibility: nodes are focusable buttons (Tab/arrow keys, Enter selects), visible focus ring, labelled controls, `aria-live` detail panel, the static renderer as a text alternative, animation off under `prefers-reduced-motion`.
- Layout: deterministic per-type layout functions (ACTION_FLOW vertical, TIMELINE horizontal…). `elkjs` only if a type genuinely needs automatic layout.

---

## 9. API & route inventory

**Public web (Inertia SSR, GET)**: `/`, `/khoa-hoc/{course}`, `/jlpt/{level}`, `/jlpt/{level}/bai-{number}`, `/ngu-phap`, `/ngu-phap/{slug}`, `/so-sanh/{slug}`, `/tu-vung`, `/tu-vung/{slug}`, `/bai-tap/{slug}`, `/tim-kiem`, `/sitemap.xml`, `/robots.txt`, auth routes.

**Learner web (auth, verified)**: `/dashboard`, `/on-tap` (review), `/luyen-tu-vung`, `/yeu-thich`, `/tien-do`, `/tai-khoan`.

**JSON API `/api/v1`** (Sanctum _stateful_ cookie auth for the web app; token auth possible later for mobile; consistent error envelope `{ message, errors?, code }`):

| Method     | Path                           | Auth                | Purpose                                              |
| ---------- | ------------------------------ | ------------------- | ---------------------------------------------------- |
| POST       | /exercises/{exercise}/check    | guest ok, throttled | Grade one answer statelessly, return the explanation |
| POST       | /exercises/{exercise}/attempts | student             | Start attempt                                        |
| POST       | /attempts/{attempt}/answers    | student (owner)     | Submit answer → grading + explanation                |
| POST       | /attempts/{attempt}/finish     | student (owner)     | Finalize score, update progress                      |
| GET        | /reviews/queue?limit=          | student             | Due + new cards (respects daily new-card limit)      |
| POST       | /reviews/{card}/grade          | student (owner)     | Rating → Scheduler → new state (transaction)         |
| POST       | /vocabulary/{vocab}/learn      | student             | Add card(s) to SRS                                   |
| POST       | /grammar/{grammar}/viewed      | student             | Record view (debounced)                              |
| PUT/DELETE | /grammar/{grammar}/favorite    | student             | Toggle favorite                                      |
| POST       | /lessons/{lesson}/complete     | student             | Mark complete                                        |
| GET        | /me/progress                   | student             | Progress summary                                     |

**Admin (`/admin`, Inertia, policy-guarded, audit-logged)**: resource routes for lessons, grammar, comparisons, vocabulary, exercises, questions, media, users, roles, settings. Plus:
`POST /admin/diagrams/validate` (live builder validation) · `GET /admin/preview/{type}/{id}?revision=` (noindex) · `POST /admin/revisions/{rev}/submit|approve|reject|publish` · `POST /admin/{type}/{id}/unpublish|archive` · `GET /admin/audit-logs`.

Rate limits: auth (5/min/IP), guest check (30/min/IP), API (120/min/user), uploads (10/min/user).

---

## 10. Implementation roadmap

Each phase follows: plan → file list → implement → migrate → tests → run tests → security/edge-case pass → summary. Each phase needs approval before the next starts.

| Phase                              | Content                                                                                                                                                                                                                                                                                                                                                                   | Exit criteria                                                                    |
| ---------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------- |
| **0. Foundation**                  | Docker Compose (php-fpm 8.3, nginx, mysql 8, redis, queue, scheduler, ssr, mailpit); Laravel + Inertia + Vue 3 + TS + Tailwind + SSR; Pint/ESLint/vue-tsc; Pest + Vitest; CI; auth starter (Breeze-style, Vue/TS); spatie roles + seeders; security headers, session/cookie config; version pinning                                                                       | `docker compose up` works, CI green, SSR page renders, role tests pass           |
| **1. Content model + public read** | Curriculum/grammar/vocab migrations; models, Published scopes, query classes, Resources; FuriganaParser (PHP + TS, shared test fixtures); SafeMarkdown; public pages (level, lesson, grammar w/o diagram, vocab); SEO (meta, canonical, breadcrumbs + JSON-LD, sitemap, robots); Redis cache with tags; seed **2–3 sample N5 grammar points marked draft/pending review** | Drafts never reachable publicly (tests), Lighthouse SEO ≥ 95                     |
| **2. Diagram engine**              | Schemas + PHP validator + TS validator; registry; DiagramHost; Static/Desktop/Mobile renderers for ACTION_FLOW, GRAMMAR_STRUCTURE, SENTENCE_ANALYSIS; then CONJUGATION_FLOW, COMPARISON, TIMELINE; comparison pages                                                                                                                                                       | Every type has schema tests, renderer component tests, a11y keyboard tests       |
| **3. CMS core**                    | Admin layout; status workflow; content_revisions + snapshotters + publish action; preview; grammar/lesson/vocab editors; diagram builder; media upload (validated mime/size, re-encoded images, private-until-attached); audit logs                                                                                                                                       | Editor cannot publish (policy tests); publish is atomic; revision rollback works |
| **4. Exercises**                   | 8 question types: grader registry (server), components (client), guest check, attempts, explanations per option                                                                                                                                                                                                                                                           | Graders unit-tested per type; answers never leak in page props                   |
| **5. Vocabulary + SRS**            | 6 practice modes; Sm2Scheduler (unit-tested: intervals, lapses, ease bounds, fuzz, timezone due dates); review queue; review log                                                                                                                                                                                                                                          | Deterministic scheduler tests; concurrent grade requests safe                    |
| **6. Progress**                    | Lesson/grammar/vocab progress, daily_activity, streak (user timezone), weak topics, dashboard                                                                                                                                                                                                                                                                             | Streak edge cases (DST-free VN, timezone change, midnight) tested                |
| **7. Hardening & launch**          | Performance (query count budgets, indexes, cache warmup), image optimization, error pages, logging/monitoring, backups, content QA checklist, editorial review of all N5 content                                                                                                                                                                                          | Load test on public pages; zero unreviewed content published                     |

Content production (writing and reviewing ~ N5 grammar/vocab in Vietnamese) is a **parallel track** that starts with Phase 3 and is the real critical path.

---

## 11. Risks & trade-offs

| Risk                                         | Impact                                        | Mitigation                                                                                                                                                                                                                                                                                                                                                                                                           |
| -------------------------------------------- | --------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| **Copyright / trademark (Minna no Nihongo)** | Legal                                         | Follow only the _curriculum order_ (which grammar point is in which lesson); write all explanations, examples, dialogs, images and audio originally; no scans, no textbook sentences or audio. Describe the site as "theo trình tự giáo trình", not as an official product. `grammar_references` stores citations only. A short legal check before launch is recommended, especially for per-lesson vocabulary lists |
| **Grammar accuracy**                         | Trust                                         | Mandatory editorial review status, reviewer recorded on publish, engine never infers grammar, review checklist (literal meaning / function / perspective / roles / particles)                                                                                                                                                                                                                                        |
| Draft-revision publishing complexity         | Dev time                                      | Snapshot = Resource shape (one serializer); applied in one transaction; strong tests. Cheaper alternative: "edits go live immediately, history only" (rejected because of accidental live changes)                                                                                                                                                                                                                   |
| Vue Flow + SSR                               | SEO, hydration bugs                           | Client-only canvas, static SSR renderer; Vue Flow never imported in the SSR bundle                                                                                                                                                                                                                                                                                                                                   |
| Mobile diagram readability                   | UX                                            | Dedicated mobile renderers per type, not scaled canvases                                                                                                                                                                                                                                                                                                                                                             |
| Japanese search in MySQL                     | Search quality                                | FULLTEXT with `ngram` parser for kana/kanji. If that proves weak, Meilisearch via Laravel Scout later (interface ready)                                                                                                                                                                                                                                                                                              |
| Collation                                    | Wrong uniqueness (e.g. kana treated as equal) | Use `utf8mb4_bin` or `utf8mb4_ja_0900_as_cs` on Japanese columns that carry unique constraints; test                                                                                                                                                                                                                                                                                                                 |
| Romaji consistency                           | Content quality                               | Modified Hepburn; author-entered, with a converter offering suggestions (particles は/を/へ → wa/o/e need human confirmation)                                                                                                                                                                                                                                                                                        |
| SM-2 vs FSRS                                 | Retention efficiency                          | Scheduler interface + full review log → FSRS can be added later without a data migration                                                                                                                                                                                                                                                                                                                             |
| Caching user-specific data                   | Data leak                                     | Cache **data**, not full Inertia responses (shared props contain the user); keys only for published content                                                                                                                                                                                                                                                                                                          |
| Dependency versions                          | Build breaks                                  | Phase 0 resolves and pins versions (Laravel/Inertia/Vue Flow/Tailwind/Pest) and records them in the README; no `*` constraints                                                                                                                                                                                                                                                                                       |
| Local PHP 8.1                                | Tooling                                       | Everything through Docker (`docker compose exec app …`), documented make targets                                                                                                                                                                                                                                                                                                                                     |

---

## 12. Questions for approval

1. Laravel **12** as written, or the newest stable major if all packages support it at scaffold time?
2. Vietnamese URL slugs (`/ngu-phap/...`) OK?
3. SM-2 first with FSRS later, OK?
4. Only Admins approve and publish (editors cannot), and authors can never approve their own revision?
5. Separate SRS cards per direction (ja→vi and vi→ja), or one card per word?
6. Deployment target (VPS + Docker, Laravel Forge/Cloud, other)? This affects Phase 0 and Phase 7 only.
7. Project location: `C:\Users\DuyND\nihongo-visual` OK?
