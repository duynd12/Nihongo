# Nihongo Visual

A Japanese learning platform for Vietnamese learners, following the Minna no Nihongo lesson
order (N5 first). Its core feature is interactive grammar diagrams.

- Architecture, data model, roadmap: [docs/architecture-proposal.md](docs/architecture-proposal.md)

## Stack (versions as installed in Phase 0, 2026-12-31)

| Area                                | Version                                                           |
| ----------------------------------- | ----------------------------------------------------------------- |
| PHP (Docker image)                  | 8.4                                                               |
| Laravel                             | 13.50 (from the official Vue starter kit)                         |
| Inertia (server / client)           | inertia-laravel 3.8 / @inertiajs/vue3 3.12 (SSR on)               |
| Vue / TypeScript                    | 3.5 / 6.0                                                         |
| Tailwind CSS                        | 4.3                                                               |
| Build, lint, format, frontend tests | vite-plus 1.12 (Vite 8, Oxlint, Oxfmt, Vitest 5.1)                |
| Auth                                | Laravel Fortify (registration, email verification, 2FA, passkeys) |
| Roles & permissions                 | spatie/laravel-permission 8.6                                     |
| Backend tests                       | Pest 5.5 on PHPUnit 13, against MySQL                             |
| Database / cache, queue, sessions   | MySQL 8.4 / Redis 7.4                                             |

## Local development

The stack runs in Docker. The host only needs Docker Desktop: local PHP is never used.

```bash
cp .env.example .env
docker compose up -d                                   # app, nginx, vite, mysql, redis, queue, scheduler, mailpit
docker compose exec app composer install
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate --seed
```

| URL                   | What                                                                     |
| --------------------- | ------------------------------------------------------------------------ |
| http://localhost:8000 | The app (Vite dev server with HMR and dev SSR run in the `node` service) |
| http://localhost:8025 | Mailpit (outgoing mail)                                                  |
| localhost:33060       | MySQL (user `nihongo` / `secret`)                                        |

Local demo accounts (seeded only when `APP_ENV=local`, password `password`):
`admin@nihongo-visual.test`, `editor@nihongo-visual.test`, `student@nihongo-visual.test`.

### Common commands

```bash
docker compose exec app vendor/bin/pest              # backend tests (MySQL database nihongo_testing)
docker compose exec app npx vp test                  # frontend tests
docker compose exec app npm run check                # format + lint (frontend)
docker compose exec app npm run types:check          # vue-tsc
docker compose exec app vendor/bin/pint              # format PHP
docker compose exec app vendor/bin/phpstan analyse   # static analysis
docker compose exec app php artisan roles:sync       # sync roles/permissions from code
docker compose exec app php artisan user:role you@example.com admin
```

### Notes for Windows

- `vendor/` and `node_modules/` live in Docker volumes, not in the project folder: reading them
  through the Windows bind mount made every PHP boot about 6× slower. Your editor will not see
  them. For full IDE autocompletion and the best speed, keep the project inside WSL2
  (`\\wsl$\...`) instead of `C:\`.
- The Vite container polls for file changes (`VITE_USE_POLLING`): file events do not cross
  the Windows bind mount, so without polling new pages are not found until Vite restarts.
- `.env` is read by Laravel itself. Do not pass it to containers with `env_file`: real
  environment variables would override `phpunit.xml` and tests would run as `local`.

## Public pages (Phase 1)

| URL                             | Page                                                    |
| ------------------------------- | ------------------------------------------------------- |
| `/`                             | Home                                                    |
| `/khoa-hoc/{course}`            | Course                                                  |
| `/jlpt/{level}`                 | JLPT level with its lessons                             |
| `/jlpt/{level}/bai-{n}`         | Lesson: grammar + vocabulary                            |
| `/ngu-phap`, `/ngu-phap/{slug}` | Grammar list, grammar lesson (9-step structure)         |
| `/tu-vung`, `/tu-vung/{slug}`   | Vocabulary list (paginated), word                       |
| `/so-sanh/{slug}`               | Grammar comparison (Phase 2)                            |
| `/sitemap.xml`, `/robots.txt`   | SEO files (robots blocks everything outside production) |

- **Visibility:** a page shows content only if it is published _and_ its level and course
  are published (`App\Domain\Shared\Queries\PublicVisibility`). Drafts never reach pages or the sitemap.
- **Furigana:** write `{漢字|かんじ}` in any Japanese text or Markdown. The PHP and TypeScript
  parsers share the same test fixtures (`tests/fixtures/furigana.json`).
- **Markdown** in grammar sections is rendered on the server with HTML escaped (`SafeMarkdown`).
- **Caching:** public data is cached in Redis and flushed whenever any content row changes.
  Only plain arrays are cached (`ContentCache::toPlainData`): the cache refuses to unserialize
  objects, so a cached Collection would come back broken.
- **Demo content:** `php artisan db:seed` in the `local` environment adds N5 (lessons 1–25) and N4
  (lessons 26–50) with their kanji, from `database/content/`.
  The text is original, but it has **not been reviewed** by a Japanese teacher
  (`editorial_reviewed_at` is empty). Never seed it in production.

## Grammar diagrams (Phase 2)

- **Data:** `grammar_diagrams.definition` stores what a diagram means (elements, roles,
  particles, links), never coordinates. Six types: `action_flow`, `grammar_structure`,
  `conjugation_flow`, `comparison`, `sentence_analysis`, `timeline`.
- **Validation:** one JSON Schema per type in `resources/diagram-schemas/`, used by both
  `DiagramValidator` (PHP, Opis) and `resources/js/diagrams/validate.ts` (Ajv), plus the same
  semantic rules (unique ids, real references, valid furigana, tokens that spell the sentence,
  timelines that run forward). Both run `tests/fixtures/diagrams/cases.json`. An invalid diagram
  is never drawn: the server drops it (and logs a warning), the browser shows a notice.
- **Rendering:** `DiagramHost` + `diagrams/registry.ts`. The list view is rendered on the
  server (SEO, no-JS, screen readers) and used on screens under 768px; wider screens get an
  interactive Vue Flow graph (`@xyflow/vue`, loaded in the browser only). Comparisons are a
  table. Each diagram appears inside the teaching step it illustrates (`diagrams/placement.ts`).
- **Adding a type:** a schema, fixtures, a registry entry and a `DiagramType` case.

## CMS (Phase 3a)

- **Where:** `/admin` (needs `cms.access`; client-rendered, `X-Robots-Tag: noindex`). Demo
  accounts after `db:seed` in local: `admin@` / `editor@nihongo-visual.test`, password `password`.
- **Revisions:** `content_revisions` stores a full snapshot per version. A `Snapshotter` per
  type (lesson, grammar point, vocabulary) converts row + child records to and from the exact
  shape of the editor form, validates it and applies it. `ContentType` is the registry.
- **Workflow (`ContentWorkflow`):** draft → pending review → published, or rejected with a
  note. Published rows only change on publish (one transaction, re-validated, blocked while
  required teaching sections are missing). Never-published content is written through on save,
  since it is not public. Four-eyes: the author or last editor of a revision cannot approve it.
  Restoring an old version creates a new draft that still needs review.
- **Preview (`DraftPreview`):** applies the snapshot inside a transaction that is always rolled
  back, with model events muted and `ContentCache::bypass()`, then calls the real public
  controller. Drafts never reach the database, the cache or a search index.
- **Audit:** `AuditLogger` writes `audit_logs` for every workflow step and role change; the
  model refuses updates and deletes.

## Audio

Words and example sentences get speech from a local [VOICEVOX](https://voicevox.hiroshiba.jp/) engine:

```bash
docker compose --profile audio up -d voicevox
docker compose exec app php artisan audio:generate n5
```

The command only fills gaps (never replaces audio or accents set in the CMS) and skips any text the
engine reads differently from our furigana. Run it again after the content seeders. The dev image
needs `lame` (rebuild it with `docker compose build app`). The voices must be credited: keep the
line in the public footer.

## Roles

Guest (not signed in) → **student** (default on registration) → **editor** → **admin**.
Roles and permissions are defined in code (`app/Domain/Identity/Enums`) and synced by
`roles:sync` and by the seeder. The full matrix is in the architecture document (§5).
Permissions shared with the frontend are only for showing or hiding UI. The server
authorizes every action.

## Defaults chosen for the open questions (Phase 0)

The six questions in the architecture document (§12) were not answered, so the proposal's
recommendations were applied. Each can still be changed:

1. Laravel **13** (current stable; every required package supports it) instead of 12.
2. Vietnamese URL slugs (`/ngu-phap/...`).
3. SM-2 scheduler first, FSRS later behind the same interface.
4. Only admins approve and publish; authors never approve their own revisions.
5. Separate SRS cards per direction (ja→vi and vi→ja).
6. Deployment target: one VPS with Docker ([docs/deployment.md](docs/deployment.md)). The host is not chosen yet.
