# Research: Add Laravel Framework to src

## Goal
Initialize a new Laravel application in src as the backend foundation for this repository.

## Relevant Documents
- README.md: States architecture direction includes a Laravel backend API and React frontend.
- design-docs/rpie.md: Defines required RPIE workflow and phase constraints for this cycle.
- design-docs/2026-07-30-add-laravel-framework-to-src/research.md: This research log for cycle context and decisions.

## Initial Observations
- The repository currently has no src directory.
- Work should create Laravel within src while preserving existing planning documents.

## Open Questions
1. Which Laravel major version should be used (for example, latest stable 12.x)?
2. Should we initialize only the backend now, or also scaffold API auth and a starter health endpoint?
3. Do you want Docker files included in this implementation scope?
