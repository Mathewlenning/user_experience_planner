# Implementation Plan 3: Item Test Tree

## Description
Create the `Item` (single-item route) Feature test tree for all 8 resources, covering the
`Get`, `Patch`, and `Delete` HTTP methods across the 4 test categories (`BehaviorTest`,
`ValidationTest`, `SecurityTest`, `RegressionTest`). Only `Item/Get/BehaviorTest.php` contains
real test methods; all other files are empty PHPUnit test class skeletons.

## Progress Tracking
- [x] For each of the 8 resources (Users, Accounts, Strategies, Scopes, Structures,
      Skeletons, Surfaces, Notes), create:
  - [x] `tests/Feature/Api/V1/{Resource}/Item/Get/BehaviorTest.php` (real test cases)
  - [x] `tests/Feature/Api/V1/{Resource}/Item/Get/ValidationTest.php` (skeleton)
  - [x] `tests/Feature/Api/V1/{Resource}/Item/Get/SecurityTest.php` (skeleton)
  - [x] `tests/Feature/Api/V1/{Resource}/Item/Get/RegressionTest.php` (skeleton)
  - [x] `tests/Feature/Api/V1/{Resource}/Item/Patch/BehaviorTest.php` (skeleton)
  - [x] `tests/Feature/Api/V1/{Resource}/Item/Patch/ValidationTest.php` (skeleton)
  - [x] `tests/Feature/Api/V1/{Resource}/Item/Patch/SecurityTest.php` (skeleton)
  - [x] `tests/Feature/Api/V1/{Resource}/Item/Patch/RegressionTest.php` (skeleton)
  - [x] `tests/Feature/Api/V1/{Resource}/Item/Delete/BehaviorTest.php` (skeleton)
  - [x] `tests/Feature/Api/V1/{Resource}/Item/Delete/ValidationTest.php` (skeleton)
  - [x] `tests/Feature/Api/V1/{Resource}/Item/Delete/SecurityTest.php` (skeleton)
  - [x] `tests/Feature/Api/V1/{Resource}/Item/Delete/RegressionTest.php` (skeleton)

## Acceptance Criteria
- Every file's namespace matches its path exactly, e.g.
  `Tests\Feature\Api\V1\Users\Item\Get` for
  `tests/Feature/Api/V1/Users/Item/Get/BehaviorTest.php`.
- `Item/Get/BehaviorTest.php` for each resource contains passing test methods that assert:
  - `GET /api/v1/{resource}/{id}` returns `200 OK`.
  - The JSON response echoes the requested id: `{"id": <id>}` (test with at least one
    non-trivial id value, e.g. 5).
- All other test files in this step are valid, empty classes extending
  `Tests\TestCase` with no test methods (they must not cause PHPUnit errors when run).

## Testing Requirements
- Run `php artisan test --filter=Item` inside the Docker container; all `BehaviorTest`
  cases must pass and skeleton files must not error.
- Full `php artisan test` suite must continue to pass with zero failures.

## Execution Notes
- Followed the same one-commit-per-resource strategy used in Implementation Plan 2: all
  12 files for a given resource's `Item` test tree were created together, then committed
  in a single commit (e.g. "Add Item test tree scaffolding for Structures resource"),
  before moving to the next resource. Order: Users, Accounts, Strategies, Scopes,
  Structures, Skeletons, Surfaces, Notes.
- Reused the established `markTestIncomplete('Pending implementation.')` placeholder
  pattern (via a `test_placeholder()` method) for all skeleton classes, consistent with
  Implementation Plan 2, to avoid PHPUnit's "no tests found" warning and the non-zero
  exit code it causes in `php artisan test`.
- Final full-suite verification (`docker exec uxp-laravel-app php artisan test`):
  35 passed (36 assertions), 144 incomplete, 0 failures, exit code 0. This includes the
  16 real `BehaviorTest` files (8 `Index/Get` + 8 `Item/Get`, contributing 32 of the 35
  passed tests) plus the 3 pre-existing tests (`ExampleTest` x2, `HealthEndpointTest`),
  and 144 skeleton placeholder tests marked incomplete across both the Index and Item
  trees for all 8 resources.
