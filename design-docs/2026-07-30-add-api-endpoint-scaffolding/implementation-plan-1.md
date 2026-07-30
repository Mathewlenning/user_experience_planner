# Implementation Plan 1: API Route Files

## Description
Create the `src/routes/api/v1/` directory with one route file per resource (users, accounts,
strategies, scopes, structures, skeletons, surfaces, notes), each registering Index (GET,
POST) and Item (GET, PATCH, DELETE) closures returning static/echoed JSON. Wire these files
into `src/routes/api.php` under a `v1` prefix group.

## Progress Tracking
- [ ] `src/routes/api.php` updated to register `v1` prefix group and `require` each resource
      file from `src/routes/api/v1/`.
- [ ] `src/routes/api/v1/users.php` created.
- [ ] `src/routes/api/v1/accounts.php` created.
- [ ] `src/routes/api/v1/strategies.php` created.
- [ ] `src/routes/api/v1/scopes.php` created.
- [ ] `src/routes/api/v1/structures.php` created.
- [ ] `src/routes/api/v1/skeletons.php` created.
- [ ] `src/routes/api/v1/surfaces.php` created.
- [ ] `src/routes/api/v1/notes.php` created.

## Acceptance Criteria
- Each resource file defines its own `Route::prefix('{resource}')->group(...)` containing:
  - `GET /` -> `200 OK`, static array of 10 objects `[{"id": 1}, ..., {"id": 10}]`.
  - `POST /` -> `201 Created`, static `{"id": 1}`.
  - `GET /{id}` -> `200 OK`, echoes `{"id": <id>}`.
  - `PATCH /{id}` -> `200 OK`, echoes `{"id": <id>}`.
  - `DELETE /{id}` -> `200 OK`, echoes `{"id": <id>}`.
- All routes are reachable under the `api/v1/{resource}` prefix (e.g.
  `api/v1/users`, `api/v1/users/1`).
- Existing `/health` route in `src/routes/api.php` continues to work unchanged.
- No controller classes are introduced; only inline closures are used.

## Testing Requirements
- Manually verify routes are registered via `php artisan route:list --path=api/v1` inside the
  Docker container.
- No automated tests are added in this step (test scaffolding is covered by Implementation
  Plans 2 and 3); existing test suite (`php artisan test`) must continue to pass.
