# Research: Add Laravel Framework to src

## Goal
Initialize a new Laravel application in src as the backend foundation for this repository.

## Relevant Documents
- README.md: States architecture direction includes a Laravel backend API and React frontend.
- design-docs/rpie.md: Defines required RPIE workflow and phase constraints for this cycle.
- design-docs/2026-07-30-add-laravel-framework-to-src/research.md: This research log for cycle context and decisions.
- design-docs/2026-07-30-add-laravel-framework-to-src/prd.md: Plan-phase requirements and
	implementation outline for Laravel scaffold, health endpoint, and Dockerfile.

## Initial Observations
- The repository currently has no src directory.
- Work should create Laravel within src while preserving existing planning documents.

## Decisions So Far
- Laravel version: Use the latest stable release available at implementation time.
- Scope detail: Include a starter health endpoint.
- Scope detail: Do not include API authentication scaffolding in this cycle.
- Scope detail: Include Docker support (at minimum a Dockerfile) in this cycle.

## Open Questions
- None at this time.

## Plan Phase Notes
- PRD scope is constrained to Laravel scaffold in src, one health endpoint,
  and Dockerfile support, with no auth scaffolding.

## Implementation Phase Notes
- Implementation Plan 1 complete: prerequisite tools are available.
- Verified versions:
	- PHP 8.1.11
	- Composer 2.2.7
	- Docker 29.1.3
- Compatibility check against latest Laravel (13.x) indicates:
	- Latest Laravel requires PHP ^8.3.
	- Current local PHP 8.1.11 is not compatible and must be upgraded.
	- Local Composer metadata queries currently fail with TLS certificate error
		(curl error 60), which must be resolved before scaffold.
	- Docker version is sufficient for containerized Laravel runtime builds.
