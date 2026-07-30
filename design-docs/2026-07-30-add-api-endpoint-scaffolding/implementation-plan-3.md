# Implementation Plan 3: Item Test Tree

## Description
Create the `Item` (single-item route) Feature test tree for all 8 resources, covering the
`Get`, `Patch`, and `Delete` HTTP methods across the 4 test categories (`BehaviorTest`,
`ValidationTest`, `SecurityTest`, `RegressionTest`). Only `Item/Get/BehaviorTest.php` contains
real test methods; all other files are empty PHPUnit test class skeletons.

## Progress Tracking
- [ ] For each of the 8 resources (Users, Accounts, Strategies, Scopes, Structures,
      Skeletons, Surfaces, Notes), create:
  - [ ] `tests/Feature/Api/V1/{Resource}/Item/Get/BehaviorTest.php` (real test cases)
  - [ ] `tests/Feature/Api/V1/{Resource}/Item/Get/ValidationTest.php` (skeleton)
  - [ ] `tests/Feature/Api/V1/{Resource}/Item/Get/SecurityTest.php` (skeleton)
  - [ ] `tests/Feature/Api/V1/{Resource}/Item/Get/RegressionTest.php` (skeleton)
  - [ ] `tests/Feature/Api/V1/{Resource}/Item/Patch/BehaviorTest.php` (skeleton)
  - [ ] `tests/Feature/Api/V1/{Resource}/Item/Patch/ValidationTest.php` (skeleton)
  - [ ] `tests/Feature/Api/V1/{Resource}/Item/Patch/SecurityTest.php` (skeleton)
  - [ ] `tests/Feature/Api/V1/{Resource}/Item/Patch/RegressionTest.php` (skeleton)
  - [ ] `tests/Feature/Api/V1/{Resource}/Item/Delete/BehaviorTest.php` (skeleton)
  - [ ] `tests/Feature/Api/V1/{Resource}/Item/Delete/ValidationTest.php` (skeleton)
  - [ ] `tests/Feature/Api/V1/{Resource}/Item/Delete/SecurityTest.php` (skeleton)
  - [ ] `tests/Feature/Api/V1/{Resource}/Item/Delete/RegressionTest.php` (skeleton)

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
