# ADR 0004 — Backend-First Sequencing

**Status:** Accepted
**Date:** 2026-11-26

## Context

Two reasonable orderings were considered:

1. Build the entire backend domain (auth, accommodation, booking, payments,
   transport, admin) before any frontend work.
2. Accelerate to a minimal visible frontend page as soon as accommodation
   read-only endpoints exist, then continue backend work.

## Decision

Proceed with **Path 1 — backend first**, and defer all frontend work until
the backend MVP is complete and tested.

## Rationale

- The constitution requires the ecosystem to be designed and architected
  together (§2 rule 3). Building a frontend against unstable endpoints
  produces rework and the "prototype trap" the document warns against (§23).
- A server-rendered Blade frontend will be thin and depends on stable,
  versioned endpoints. Building it later costs less than iterating it
  repeatedly.
- The register endpoint and its 6 feature tests establish the pattern that
  every subsequent endpoint will follow. Continuing that pattern through all
  domains keeps the codebase consistent.
- Visual progress is valuable but not urgent for a single-developer MVP;
  functional correctness is the priority at this stage.

## Consequences

- First visible NEARBY page arrives after auth, accommodation, booking,
  payments, transport, and admin APIs are implemented and tested.
- If a need to show visual progress arises earlier, a minimal property
  listing page can be added without disrupting the sequence; the backend
  ordering does not forbid it.
- Frontend design decisions (colors, typography, layout) are deferred; the
  design system in the constitution is authoritative when work begins.
