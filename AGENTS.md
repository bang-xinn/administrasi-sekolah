# AGENTS.md

Laravel 13 admin app for an Indonesian school (TK and SD). Domain names, UI copy, and validation messages are Indonesian and hardcoded in Blade, FormRequests, and controllers; there are no `lang/` files.

## Commands

- `composer setup` — first run: installs deps, copies `.env`, `key:generate`, `migrate --force`, `npm install --ignore-scripts`, `npm run build`.
- `composer dev` — runs `php artisan dev`, which starts `serve`, `queue:listen`, and Vite together. Prefer this over starting servers one by one.
- `composer test` — clears config then runs `php artisan test` (PHPUnit 12, not Pest).
- Single test: `php artisan test --filter=test_name`, or `php artisan test tests/Feature/AdministrasiSekolahTest.php`.
- `php vendor/bin/pint` formats PHP; add `--test` to check without writing.
- Local DB is SQLite at `database/database.sqlite`. Tests always use in-memory SQLite from `phpunit.xml`.
- Bulk UI/query data: `php artisan db:seed --class=StressTestSeeder` (requires a seeded DB with an active year; adds 500 wali and 1000 siswa).

## Gotchas

- `php artisan test` prints compact JSON because `laravel/pao` is installed. That is expected output, not a broken runner.
- `.npmrc` sets `ignore-scripts=true`, so npm will not run package lifecycle scripts.
- Tailwind is v3 through PostCSS (`postcss.config.js`). `@tailwindcss/vite` v4 is in `package.json` but not wired into `vite.config.js`; don't switch to it. Tokens (`canvas`, `paper`, `ash`, `ink`, `electric`, `brand`, `btn`, `sidebar`) live in `tailwind.config.js` and mirror `.agents/skills/DESIGN.md`; content globs only scan Blade views.
- `User` uses Laravel 13 attribute style `#[Fillable([...])]` and `#[Hidden([...])]`; every other model uses `protected $fillable`. Match the file you edit.
- Factories exist only for `User`, `Siswa`, and `Wali`. `Kelas` and `TahunAjaran` `use HasFactory` without a definition, so `Kelas::factory()` throws; create them with `create()` or the seeders.
- `DatabaseSeeder` creates `admin@sekolah.test` / `password`, an active `2026/2027` year, and the full rombel set (`Kelas 1A`–`6C`, `TK A1`–`B3`).
- `role` and `aktif` on `User` are unused: there is no role middleware, only `auth`. `/register` is Breeze's public route, so don't assume admin-only gating.
- `CLAUDE.md` is only the stock Laravel Boost bootstrap that tells agents to install Boost. Boost is not installed; don't add it unless asked.

## Domain model

- Tables use singular Indonesian names and models set `$table`: `siswa`, `kelas`, `wali`, `tahun_ajaran`, `siswa_kelas`.
- Enrollment is `siswa_kelas` (student + class + `tahun_ajaran_id`, status `baru|naik|tinggal|aktif`), so history is kept per year. There is no DB unique on `(siswa_id, tahun_ajaran_id)`; `NaikKelasController` enforces one row per student/year with `updateOrCreate`.
- `TahunAjaran::aktif()` returns the single active year (`setAktif` unsets the rest). Enrollment creation is silently skipped when no year is active, so activate one before creating students or expecting `Siswa::kelasAktif()` to resolve.
- `Siswa::kelasAktif()` is a `HasOneThrough` filtered to the active year. `Siswa::aktif()`, `Siswa::jenjang()`, and `Kelas::jenjang()` are scopes.
- Promotion target classes are derived from class names: `NaikKelasController` parses the first number for SD (same or +1 tingkat) and checks for `a`/`b` substrings for TK. Renaming classes can silently break the target-class list.
- Uniqueness of `kelas.nama` per jenjang, and of NIS/NISN, is enforced in FormRequests, not the DB (only `siswa.nis` and `siswa.nisn` have unique indexes).

## UI and tests

- Admin pages use `<x-app-layout>` → `layouts/app.blade.php` with `x-sidebar`, `x-topbar`, `x-button`, `x-card`, `x-form-input`, `x-form-select`, and `x-stat-card`; auth pages use `<x-guest-layout>`. `layouts/navigation.blade.php` is unused Breeze leftover.
- Route names use dashes (`naik-kelas.index`, `tahun-ajaran.index`) while view directories use underscores (`naik_kelas/`, `tahun_ajaran/`).
- Keep table action buttons at `min-h-[44px]`; `AdministrasiSekolahTest` asserts that and rejects `min-h-[36px]`.
- `tests/Feature/AdministrasiSekolahTest.php` seeds in `setUp()` and asserts exact Indonesian strings and raw markup (routes, `x-model`, `value="..."`, `data-*`). Update those assertions whenever copy or markup changes.
- Auth and profile tests use `UserFactory`; feature tests rely on `DatabaseSeeder`.

## Working style (Ponytail, lazy senior dev)

- Best code is code never written. Solve the whole problem with the least new code.
- Before writing: read the task and the code it touches, list every caller, test, fixture, config and export the change must reach, and what it could break for users. That is scope; extra features are not.
- Take the first option that fully works: skip what nobody asked for; reuse a helper, component or pattern already in the codebase; use a platform feature; use an installed dependency (never add one for a few lines); one line; otherwise the minimum code that works.
- No abstraction, wrapper, type conversion, option, config, boilerplate or "for later" code nobody asked for. Deletion beats addition. Keep existing layers and conventions. Comment only the why code cannot show, in one line.
- Bug fix: grep every caller of the function you touch, then fix the root cause once in shared code. Code you move or merge keeps its error handling and validation. Between equally small options, choose the one correct on edge cases.
- Non-trivial logic (branch, loop, parser, money, security, new script or app) gets one small test or an assert-based self-check. Trivial changes need none. Known-limit shortcut: `shortcut: <limit>, <when to upgrade>`.
- Never cut: validation at trust boundaries, error handling that prevents data loss, security, accessibility, hardware calibration, or anything the user asked for.
- End replies with one or two lines: what was skipped or not checked, and any risk the user must know.

<!-- antislop:start -->
## antislop
For UI, copy, people, mobile layout, or code comments work, read these installed skill files directly (use these paths even if a same-named global skill exists):
- Core filter, always on: `antislop`: `.agents/skills/antislop/SKILL.md`
- UI / visual: `antislop-ui`: `.agents/skills/antislop-ui/SKILL.md`
- Copy & text: `antislop-copywriting`: `.agents/skills/antislop-copywriting/SKILL.md`
- People: `antislop-human`: `.agents/skills/antislop-human/SKILL.md`
- Mobile / responsive: `antislop-layoutmobile`: `.agents/skills/antislop-layoutmobile/SKILL.md`
- Code comments: `antislop-code`: `.agents/skills/antislop-code/SKILL.md`
Before starting, follow the core's "Two Usage Modes" section in strict order: explicit session instruction first, then global preference, then ask. A session instruction always wins. For a resolved mode, say `antislop active: <mode> (session override).` or `antislop active: <mode> (global preference).` once before presenting findings or making edits, using the actual mode and source. Acknowledging the user's request without naming the source does not replace this notice.
Only an explicit choice of antislop during or after selects a session mode. A request to review, audit, or avoid file edits does not select a mode; read the global preference in that case. Another skill's mode does not select antislop's mode.
If the mode is unresolved, ask during/after and end the response; wait for the answer before any UI review, planning, or concept. For read-only tasks, put the active-mode notice only at the start of the final answer, never in progress messages. For editing tasks, announce before the first edit and omit it from the final answer.
To update antislop later: `npx antislop-ai --update`, or run `npx antislop-ai` and pick Overwrite them.
<!-- antislop:end -->
