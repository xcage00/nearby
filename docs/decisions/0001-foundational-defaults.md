# ADR 0001 — Foundational Defaults

**Status:** Accepted
**Date:** 2026-11-26
**Context:** Initial project setup. These are the defaults adopted until
explicitly changed by a later ADR.

## Decisions

| # | Decision | Default |
|---|---|---|
| A1 | Accommodation booking model | Support both; per-property `booking_mode = instant / request`. MVP launches with `request`. |
| A2 | Driver acceptance/payment order | Driver accepts first, then payment. |
| A3 | Cash commission | Provider prepaid balance / invoice settlement cycle. No auto-debit in MVP. |
| A4 | Commission basis | Configurable: % of gross, per service type, excluding taxes/fees. Rates seeded as 0 placeholders. |
| B5 | Transport dispatch | Scheduled bookings only in MVP. No live on-demand dispatch. |
| B6 | Fleet / vehicle owner | Post-MVP. Schema supports it; UI deferred. |
| B7 | Payouts | Tracking only in MVP; payout execution manual/offline. |
| B8 | Multi-role | One account, multiple role assignments. Role switcher in UI. |
| C10 | NEARBY Drivers launch | Built but feature-flagged OFF until legal/insurance sign-off. |
| C11 | Payment provider | Gateway interface; first adapter is a sandbox/stub. Cash-only MVP acceptable. |
| D12 | RWF | Integer RWF, exponent 0. |
| D13 | Public IDs | UUIDv7 for public identifiers; internal bigint PKs. |
| D14 | Booking reference | Format `NB-{YYYY}-{base32 6 chars}` (e.g. `NB-2026-K7Q2MX`). |
| D15 | Maps | Abstract behind interface; Mapbox first candidate. Stub in MVP. |
| D16 | Multi-tenancy | Hard row-level scoping by `organization_id` everywhere. |
| D17 | Notifications infra | Outbox + queue + preferences table in foundation; concrete email/push channels later. |
| D18 | Guest access | Guest browse = yes. Guest checkout = no. |
| E19 | Drivers feature flag | Yes — `nearby_drivers_enabled`. |
| E20 | Cash-only MVP | Acceptable if no payment provider onboarded by launch. |
| E21 | Tagline | Brand promise = "Everything you need, closer." Marketing tagline = "Find it. Book it. Get there." |
| E22 | Dates | Target MVP/pilot dates to be supplied later. |

## Consequences

- Booking state machine supports both instant and request accommodation modes; MVP launches with request.
- Payment gateway is abstracted; MVP may ship cash-only.
- NEARBY Drivers is built but feature-flagged off pending legal review.
- All financial amounts are integer RWF (exponent 0).
- Multi-tenancy is enforced by row-level organization_id scoping.
