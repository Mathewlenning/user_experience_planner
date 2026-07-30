# Research: Add API Endpoint Scaffolding

## Related Documents
- [rpie.md](/design-docs/rpie.md) - RPIE workflow rules followed for this cycle.
- [src/routes/api.php](/src/routes/api.php) - Existing API entry point (contains `/health` route),
  wired via `bootstrap/app.php`'s `withRouting(api: ...)`.
- [src/bootstrap/app.php](/src/bootstrap/app.php) - Registers `routes/api.php` as the API route file.
- [src/composer.json](/src/composer.json) - Confirms PSR-4 autoloading: `Tests\` maps to `tests/`,
  `App\` maps to `app/`. Laravel `^13.8`, PHP `^8.3`, PHPUnit `^12.5.12`.
- [src/phpunit.xml](/src/phpunit.xml) - Current PHPUnit test suite configuration.

## Summary
Add simulated (static JSON) V1 API endpoint scaffolding for 8 resources: users, accounts,
strategies, scopes, structures, skeletons, surfaces, and notes. No database or model layer
exists yet, so all responses are static/echoed JSON. Also scaffold a matching Feature test
directory structure, with real test cases only for GET behavior tests; all other
method/category combinations are scaffolded as empty test class skeletons for future work.

## Decisions

### Routing
- Route files live at `src/routes/api/v1/{resource_name}.php`, one file per resource
  (e.g. `src/routes/api/v1/users.php`).
- `src/routes/api.php` registers the `v1` prefix group and `require`s each resource file from
  the `v1` directory. Each resource file is responsible for adding its own resource-name prefix
  within that group (e.g. `Route::prefix('users')->group(...)`).
- Inline closures are used directly in route files (no controller classes), since there is no
  model layer yet.
- Collection ("Index") routes support only:
  - `GET /api/v1/{resource}` -> `200 OK`, returns a static array of 10 sample objects:
    `[{"id": 1}, {"id": 2}, ..., {"id": 10}]`.
  - `POST /api/v1/{resource}` -> `201 Created`, returns a static `{"id": 1}` JSON object.
- Single-item ("Item") routes support:
  - `GET /api/v1/{resource}/{id}` -> `200 OK`, echoes back the requested id: `{"id": <id>}`.
  - `PATCH /api/v1/{resource}/{id}` -> `200 OK`, echoes back the requested id: `{"id": <id>}`.
  - `DELETE /api/v1/{resource}/{id}` -> `200 OK`, echoes back the requested id: `{"id": <id>}`.
- No real validation or security logic exists yet (no model layer), so POST/PATCH do not
  validate request bodies at this time.

### Testing
- Test files live under the existing `tests/Feature` directory (not a new top-level `tests/api`
  directory), following PSR-4 autoloading conventions already configured in `composer.json`.
- Full path pattern: `tests/Feature/Api/V1/{Resource}/{RouteType}/{HttpMethod}/{TestType}.php`
  - `{Resource}` - PascalCase, matches the plural resource name (e.g. `Users`, `Accounts`,
    `Strategies`, `Scopes`, `Structures`, `Skeletons`, `Surfaces`, `Notes`).
  - `{RouteType}` - `Index` (collection route: GET, POST) or `Item` (single-item route: GET,
    PATCH, DELETE).
  - `{HttpMethod}` - `Get`, `Post`, `Patch`, or `Delete`, matching the methods supported by
    that route type.
  - `{TestType}` - one of `BehaviorTest`, `ValidationTest`, `SecurityTest`, `RegressionTest`.
- Namespace matches the path exactly, e.g. `Tests\Feature\Api\V1\Users\Index\Get` for
  `tests/Feature/Api/V1/Users/Index/Get/BehaviorTest.php`.
- Only the `Get` `BehaviorTest` files (both `Index` and `Item`) contain real test cases
  verifying the static/echoed JSON responses described above.
- All other test files (Index/Post/*, Item/Get/Validation|Security|Regression,
  Item/Patch/*, Item/Delete/*) are scaffolded as valid, empty PHPUnit test class skeletons
  (class extends `TestCase`, no test methods yet) for future implementation.

## Open Items for Plan Phase
- Confirm exact `phpunit.xml` configuration needs (if any) since tests remain under the
  existing `Feature` suite.
- Confirm final list/order of implementation steps for the PRD.
