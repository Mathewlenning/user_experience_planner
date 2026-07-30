# PRD: Add API Endpoint Scaffolding

## Description
Add simulated V1 API endpoint scaffolding to the Laravel application for eight resources:
users, accounts, strategies, scopes, structures, skeletons, surfaces, and notes. Endpoints
return static/echoed JSON payloads since no database or model layer exists yet. Also scaffold
a matching Feature test directory structure for future test coverage, with real test cases
provided only for GET behavior tests.

## Purpose
Establish the API route structure, naming conventions, and test organization that future
work (models, database, validation, security) will build upon, without being blocked on
those layers being implemented first.

## Usage
Developers will hit the `api/v1/{resource}` and `api/v1/{resource}/{id}` endpoints during
frontend/integration development to receive predictable static JSON shapes, and will later
fill in the scaffolded (currently empty) test files as real business logic is added.

## Build Approach
- Add one route file per resource under `src/routes/api/v1/`, using inline closures (no
  controllers) to return static/echoed JSON.
- `src/routes/api.php` registers the `v1` prefix group and `require`s each resource route
  file; each resource file adds its own resource-name prefix.
- Add a matching `tests/Feature/Api/V1/{Resource}/{RouteType}/{HttpMethod}/{TestType}.php`
  test tree for each resource, following PSR-4 conventions already configured for the
  `Tests\` namespace.
- Only `Get` `BehaviorTest` files (Index and Item) contain real assertions; all other
  method/category combinations are valid, empty PHPUnit test class skeletons.

## Feature Requirements
- Resources: users, accounts, strategies, scopes, structures, skeletons, surfaces, notes.
- Index routes (`/api/v1/{resource}`):
  - `GET` -> `200 OK`, static array of 10 objects: `[{"id": 1}, ..., {"id": 10}]`.
  - `POST` -> `201 Created`, static `{"id": 1}`.
- Item routes (`/api/v1/{resource}/{id}`):
  - `GET` -> `200 OK`, echoes `{"id": <id>}`.
  - `PATCH` -> `200 OK`, echoes `{"id": <id>}`.
  - `DELETE` -> `200 OK`, echoes `{"id": <id>}`.
- No request validation or auth/security logic is implemented at this time.
- Test skeleton categories per method: `BehaviorTest`, `ValidationTest`, `SecurityTest`,
  `RegressionTest`. Only `Index/Get/BehaviorTest.php` and `Item/Get/BehaviorTest.php` contain
  real test methods; all others are empty classes extending `TestCase`.

## Technical Design
- **Routing**: `src/routes/api.php` wraps a `Route::prefix('v1')->group(...)` that requires
  each file in `src/routes/api/v1/`. Each resource file (e.g. `users.php`) defines its own
  `Route::prefix('users')->group(...)` containing the 5 closures described above.
- **Namespacing**: Test classes use namespace `Tests\Feature\Api\V1\{Resource}\{RouteType}\
  {HttpMethod}` matching their file path exactly (PSR-4), e.g.
  `Tests\Feature\Api\V1\Users\Index\Get\BehaviorTest`.
- **PHPUnit config**: Tests remain under the existing `Feature` suite already configured in
  `src/phpunit.xml`; no new suite is required since the directory is nested under
  `tests/Feature`.

## Implementation Steps
1. Create the `src/routes/api/v1/` route files for all 8 resources and wire them into
   `src/routes/api.php`.
2. Create the `Index` (collection) test tree for all 8 resources: `Get` (with real
   `BehaviorTest` cases) and `Post` (skeleton-only), across all 4 test categories.
3. Create the `Item` (single-item) test tree for all 8 resources: `Get` (with real
   `BehaviorTest` cases), `Patch`, and `Delete` (skeleton-only), across all 4 test categories.

## Dependencies
- No new packages required; uses existing Laravel 13 routing and PHPUnit 12 test tooling.
- No database/model layer required for this cycle.

## Acceptance Criteria
- All 8 resources have route files under `src/routes/api/v1/` producing the responses
  described in Feature Requirements, reachable via `api/v1/{resource}` and
  `api/v1/{resource}/{id}`.
- All 8 resources have the full `tests/Feature/Api/V1/{Resource}/{Index,Item}/...` directory
  tree present with correct namespaces.
- `Index/Get/BehaviorTest.php` and `Item/Get/BehaviorTest.php` contain passing test methods
  verifying the static/echoed JSON response shapes and status codes.
- All other test files are valid, empty PHPUnit test classes (they compile/run with zero
  test methods, no failures).
- `php artisan test` passes with no failures.
