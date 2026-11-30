# ADR 0003 — Identity and Authorization Model

**Status:** Accepted
**Date:** 2026-11-26

## Context

NEARBY has many user types (customers, providers, drivers, admins) and a person
may hold multiple roles simultaneously: a customer can also own a hotel business
and be a verified driver. A single `users.role` column cannot express this.
The architecture document explicitly forbids that approach and requires role
assignments plus organization memberships with explicit scopes.

## Decision

### One account per human

`users` is the single identity record for a person. Registration creates exactly
one user. Every capability a person has is expressed as *assignments* on this
user, never as separate accounts or separate user tables.

### Platform-level roles via role_assignments

`role_assignments(user_id, role_name, granted_by, granted_at, revoked_at)` holds
platform-wide roles:

- `customer` — granted automatically on registration.
- `driver` — granted after driver verification is approved.
- `provider_owner` — granted when a user creates an organization.
- `fleet_partner` — post-MVP, schema present.
- `super_admin`, `ops_admin`, `verification_officer`, `finance_admin`,
  `support_agent`, `content_moderator` — granted by a super_admin.

A user can hold several of these at once. The presence of a role grants the
capabilities attached to that role (see permissions below). Revocation is
recorded (`revoked_at`), not deleted, so history is auditable.

### Organization-level roles via organization_members

`organizations` is a business entity (hotel business, driver fleet). A user can
own or belong to multiple organizations. Membership is scoped to that
organization via `organization_members(organization_id, user_id, role,
invited_by, joined_at, revoked_at)` where org-level `role` is one of `owner`,
`admin`, `staff`.

Org-level roles are **independent** of platform-level roles. An `owner` of a
hotel organization is *not* automatically a `provider_owner` platform role — the
two are checked separately, so that revoking platform access doesn't silently
grant or remove org access.

### Permissions are fine-grained capabilities

`permissions` is a catalogue of named capabilities such as `properties.create`,
`bookings.view_all`, `payments.refund`, `drivers.verify`. Roles map to
permissions via `role_permissions(role_name, permission_name)`. Authorization
checks are always at the permission level, never hardcoded to a role name, so
role definitions can evolve without touching every controller.

### Public identifiers

All user-facing rows carry a UUIDv7 in a `public_id` column. Internal primary
keys remain bigint for join efficiency. Public URLs, API responses, and
references use `public_id` only. No endpoint exposes internal bigint IDs.

### Email and phone uniqueness

Email is unique per user (case-insensitive). Phone is unique per verified user
but may be null until verified. Changing either requires re-verification.

## Consequences

- Adding a new role is a data change (seed addition), not a schema change.
- Multi-role users ("I'm a customer and a provider") need no special handling;
  the UI will provide a role switcher reading their active assignments.
- Every authorization decision runs through a permission check, never through
  a hardcoded role-name comparison in a controller.
- Multi-tenancy is enforced by `organization_id` scoping on organization-owned
  tables, and by policy checks that cross-check the current user's membership.
- Tests must cover: multi-role user, revoked assignment, org-scope leakage,
  privilege escalation via direct role_name write.
