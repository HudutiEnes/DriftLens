# DriftLens Project Instructions

`AGENTS.md` and `CLAUDE.md` are intentional mirrors; apply every change to both (`cp AGENTS.md CLAUDE.md`).

These instructions supplement `~/.dsh/AGENTS.md`, which owns role boundaries, the learning sequence, verification/reporting, skill selection, context limits and the Obsidian memory protocol. Do not duplicate or override it here. If generic Laravel advice conflicts with these files, these files win.

## 1. Project

DriftLens is a Linux server visibility and configuration-drift platform: a Laravel web app plus a planned Python collection agent. The repository and Git history are the source of truth; the README describes the target. Detailed status, roadmap and technical debt live in the Obsidian project notes. Treat planned items as absent until code exists.

- Implemented: Breeze auth and profile, authenticated dashboard, per-user `Resource` CRUD (search, filters, pagination), Blade/Tailwind/Alpine UI.
- Planned (core): metric storage and ingestion, ExpectedConfiguration, drift detection, alerts, charts, Python collector/simulator.
- Only after the core is complete, and only if I decide: PostgreSQL, Docker, CI/CD. Out of scope: Kubernetes, Terraform, real-time streaming, complex notifications.
- Dev database is SQLite.

## 2. Code map

- Core domain object: `Resource`, a user-owned cloud resource and the spec's central entity. Planned related entities: Metric/MetricSnapshot, ExpectedConfiguration, DriftDetection, Alert.
- Flow: `routes/web.php` → `ResourceController` → `ResourceRequest` → `Resource` → `resources/views/resources/*`.
- `app/` holds controllers, form requests, models, view components and providers only. Routes: `web.php`, `auth.php`, `console.php`; no `api.php`.

## 3. Backend conventions

- Keep explicit named routes and the controller → form request → model → Blade flow unless a task changes the architecture.
- Validate through form requests (array rules, `Rule::in`). Controllers return typed `View` / `RedirectResponse` and redirect with a `success` flash message.
- Scope Resource queries through `$request->user()->resources()`, filter with `when`, paginate 15, keep `withQueryString()`.
- `Resource::$fillable` is the mass-assignment boundary. Ownership is checked in `ResourceController`; `ResourceRequest::authorize()` returns `true` on purpose (the model is not loaded there).
- Leave Breeze auth/profile behavior alone unless the task concerns it.
- PHP style: curly braces always, explicit parameter and return types, constructor property promotion, TitleCase enum keys, PHPDoc over inline comments, `route()` with named routes.

## 4. Security invariants

- Restrict every Resource read and change to its owner. Non-owner on a route-bound Resource returns 404, not 403.
- Baseline middleware: Resource routes use `auth`; the dashboard uses `auth` and `verified`.
- Validate through form requests, keep `$fillable` whitelisted, use CSRF-protected web forms. Never commit or expose `.env`, app keys, credentials or agent tokens.
- Future agent API work must authenticate reports, apply least privilege, protect credentials and avoid surprise server-side automation.
- Every model reachable from a Resource (metrics, expected configurations, drift detections, alerts) is owner-scoped exactly like Resource: a non-owner gets 404, including on the ingestion path.
- Before building ingestion, decide how the Python collector authenticates (for example a per-resource token) and record it in `05-Decisions`.

## 5. Frontend conventions

- Blade, Tailwind CSS v4, Alpine.js. Tokens live in `resources/css/app.css`; reuse the semantic tokens (`base1`, `base2`, `raised`, `borderline`, `field`, `ink`, `ink-muted`, accent/status scales) and `.dl-*` classes.
- Dark-only UI (`color-scheme: dark`), Figtree and JetBrains Mono. Reuse existing layouts, components and partials; add no parallel design system or CSS/JS framework.
- Navigation is route-driven: entries hide when their named route is missing. `$isAdmin` is a placeholder, not a role system.
- Preserve accessibility: skip link, visible focus rings, `aria-current`/`aria-expanded`, form labels, status text paired with color, reduced-motion support.
- If a frontend change does not appear or Vite reports a missing manifest entry, run `npm run build` or ask me to run `composer run dev`.
- Charts need a small JS chart library; none is chosen yet. Ask before adding the dependency.

## 6. Testing

- Pest feature tests with `RefreshDatabase` on in-memory SQLite (`phpunit.xml`, `tests/Pest.php`).
- Any Resource change needs feature coverage of the changed behavior: CRUD, validation, cross-user isolation (another user's Resource returns 404).
- Preserve existing auth/profile tests. Never delete tests without approval.
- Backend tests are mine to write; you review and run them. Run the narrowest set: `php artisan test --compact <path>` or `--filter=<name>`.
- Run `vendor/bin/pint --dirty --format agent` after any PHP change.

## 7. Laravel Boost tooling

- Before relying on Laravel ecosystem APIs or version-specific syntax, use the Boost `search-docs` tool (scope with `packages`, a few broad topic queries). Skip it for copy-only edits. Confirm installed versions with `composer show` or `package.json`; PHP is 8.5.
- Inspect data with `database-schema` and read-only `database-query`. No tinker, no throwaway verification scripts, no model creation.
- Boost skills (for example `pest-testing`, `tailwindcss-development`) live in `**/skills/**`. Load only the one that fits the task, per the global skill rules.
- Do not create or edit `.ai/rules`. Do not create docs files, add dependencies or add top-level folders without approval.
- Scaffold with `php artisan make:*` and `--no-interaction`; for backend files, give me the command and I run it. Read-only inspection (`route:list`, `config:show`) is fine.

## 8. Working modes

Role behavior and the learning sequence come from `~/.dsh/AGENTS.md` (§8, §9) and the `mentor` skill. For DriftLens:

- **Frontend** (`resources/views`, `resources/css`, `resources/js`): implement autonomously within the agreed scope, following §5.
- **Backend** (`app/`, `routes/`, `database/`, `tests/`, future Python): mentoring first. Explain the approach and why, review my code, give progressive hints. Do not implement unless I explicitly say "implement". If I say "just give me the answer", give the solution.
