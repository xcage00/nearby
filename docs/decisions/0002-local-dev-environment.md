# ADR 0002 — Local Development Environment

**Status:** Accepted
**Date:** 2026-11-26
**Supersedes:** the "Docker Desktop" assumption implied in ADR 0001 (no ADR had
formally committed to Docker; this records the actual choice).

## Context

The original plan was Docker Desktop for PostgreSQL + Redis. On this Windows 11
machine the chain Docker Desktop -> WSL2 -> winget -> App Installer ->
Microsoft.WindowsAppRuntime.1.8 could not be resolved: the Windows App Runtime
package would not install (HRESULT 0x80073CF3, missing framework dependency),
which blocked winget, which blocked the modern WSL, which blocked Docker.

## Decision

Run the local development environment natively on Windows:

- PostgreSQL 19 (EDB installer) with PostGIS via StackBuilder.
- PHP 8.2 from XAMPP, with `pdo_pgsql` and `pgsql` extensions enabled.
- Redis via `npx redis-local` (a pure Node.js Redis-compatible server).
- Database `nearby`, user `nearby`, password stored only in local `.env`.

## Consequences

- No Docker, WSL2, winget or Windows App Runtime dependency.
- Development environment is not byte-identical to production. Acceptable for
  a single-developer MVP; revisit if the team grows or parity issues appear.
- Each developer must install PostgreSQL and enable the PHP pgsql extensions.
  This is documented here so onboarding is reproducible.
- `npx redis-local` must be running in its own terminal during development.
- Docker can be introduced later without changing application code, because the
  app only depends on DATABASE_URL and REDIS_HOST/PORT.
