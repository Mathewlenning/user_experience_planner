# User Experience Planner

User Experience Planner is a web-based planning tool that helps teams and
individual builders design intentional user experiences using the five-layer
framework from The Elements of User Experience (2nd edition) by Jesse James
Garrett.

This repository currently communicates project direction and roadmap. The
capabilities described below are planned and in progress.

## Framework Foundation

The product is structured around five planes of UX design:
- Strategy
- Scope
- Structure
- Skeleton
- Surface

## Project Overview

The project is focused on giving people a simple, structured way to move from
UX intent to execution using a repeatable planning process.

## Who This Is For

User Experience Planner is intended for anyone who wants a practical framework
to plan and track UX work, including:
- Product designers
- Developers
- Founders
- Students and independent makers

## Architecture Direction

The implementation is a web application with:
- Laravel backend API
- React frontend

## Backend Baseline (Implemented)

The backend scaffold now exists in src as a Laravel 13 application with:
- API health endpoint: GET /api/health returning {"status":"ok"}
- Container runtime support via src/Dockerfile
- Root-level Docker Compose workflow via docker-compose.yml

## Backend Quick Start

Run from repository root:
1. docker compose up -d --build
2. Open http://127.0.0.1:8080/api/health
3. docker compose down

Local Laravel validation from src:
1. php artisan about
2. php artisan test --filter HealthEndpointTest

## Roadmap (In Progress)

Planned core capabilities include:
- Full CRUD for projects and each UX plane
- Per-plane support for notes, links, to-dos, and images
- Project export to PDF summary including all five planes

## Status

Core backend foundation is implemented and validated. Frontend and broader
product capabilities remain in progress.