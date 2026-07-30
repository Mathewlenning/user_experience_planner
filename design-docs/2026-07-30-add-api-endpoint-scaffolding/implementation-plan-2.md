# Implementation Plan 2: Index Test Tree

## Description
Create the `Index` (collection route) Feature test tree for all 8 resources, covering the
`Get` and `Post` HTTP methods across the 4 test categories (`BehaviorTest`, `ValidationTest`,
`SecurityTest`, `RegressionTest`). Only `Index/Get/BehaviorTest.php` contains real test
methods; all other files are empty PHPUnit test class skeletons.

## Progress Tracking
- [x] For each of the 8 resources (Users, Accounts, Strategies, Scopes, Structures,
      Skeletons, Surfaces, Notes), created:
  - [x] `tests/Feature/Api/V1/{Resource}/Index/Get/BehaviorTest.php` (real test cases)
  - [x] `tests/Feature/Api/V1/{Resource}/Index/Get/ValidationTest.php` (skeleton)
  - [x] `tests/Feature/Api/V1/{Resource}/Index/Get/SecurityTest.php` (skeleton)
  - [x] `tests/Feature/Api/V1/{Resource}/Index/Get/RegressionTest.php` (skeleton)
  - [x] `tests/Feature/Api/V1/{Resource}/Index/Post/BehaviorTest.php` (skeleton)
  - [x] `tests/Feature/Api/V1/{Resource}/Index/Post/ValidationTest.php` (skeleton)
  - [x] `tests/Feature/Api/V1/{Resource}/Index/Post/SecurityTest.php` (skeleton)
  - [x] `tests/Feature/Api/V1/{Resource}/Index/Post/RegressionTest.php` (skeleton)
- Status: Complete


## Acceptance Criteria
- Every file's namespace matches its path exactly, e.g.
  `Tests\Feature\Api\V1\Users\Index\Get` for
  `tests/Feature/Api/V1/Users/Index/Get/BehaviorTest.php`.
- `Index/Get/BehaviorTest.php` for each resource contains passing test methods that assert:
  - `GET /api/v1/{resource}` returns `200 OK`.
  - The JSON response is an array of exactly 10 objects shaped `{"id": n}` for n = 1 to 10.
- All other test files in this step are valid, empty classes extending
  `Tests\TestCase` with no test methods (they must not cause PHPUnit errors when run).

## Testing Requirements
- Run `php artisan test --filter=Index` inside the Docker container; all `BehaviorTest`
  cases must pass and skeleton files must not error.
- Full `php artisan test` suite must continue to pass with zero failures.

## Execution Notes
- Skeleton test classes required a single placeholder test method
  (`$this->markTestIncomplete('Pending implementation.')`) instead of being fully empty,
  because PHPUnit reports "No tests found in class" warnings (and a non-zero exit code) for
  classes with zero test methods. This keeps `php artisan test` exiting cleanly (0) while
  still clearly marking the file as not-yet-implemented.
- Committed one commit per resource (8 commits total) for this step, per user direction.
- Verified via `docker exec uxp-laravel-app php artisan test`: 19 passed (20 assertions),
  56 incomplete (skeleton placeholders), 0 failures, exit code 0.
