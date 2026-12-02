# SocialHub — Laravel 13 SMM Platform

SocialHub is a modular Laravel 13 foundation for a compliant social-media marketing services marketplace.

## Current foundation
- Customer registration and login with session regeneration and strong password validation.
- Explicit `admin`, `customer`, and `reseller` roles with route middleware.
- Social platform and service catalogue schema.
- Customer order creation with quantity bounds and pending-payment state.
- Wallet transaction ledger schema (append-only accounting direction).
- Initial feature tests for registration privilege escalation, role access and order creation.
- Seed data for major social platforms and a compliant YouTube channel audit service.

## Requirements
- PHP 8.3+
- Composer 2
- SQLite for local development (or MySQL 8.0.)
- Laravel 13 dependencies

## Install
```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan test
php artisan serve
```

## Important implementation boundaries
- This repository intentionally does not implement fake followers, bot views, watch-time exchange, or artificial engagement.
- YouTube Watch Time is analytics-only. Organic audience campaigns and official advertising integrations can be added using platform-approved APIs and policies.
- Orders remain `awaiting_payment` until a verified payment workflow is implemented. Provider dispatch must only happen after payment verification and should be idempotent.
- Do not store provider secrets in plain text. Next phase should add encrypted provider credentials, webhook signature verification, idempotency keys, queue retries and audit trails.
- The initial HTML views are functional scaffolding, not the final premium SaaS design.
- Never use the seeded example account as a production admin. Provision privileged users through a controlled deployment command/process.

## Next modules
1. Database-backed wallet balance and double-entry ledger.
2. Payment gateway adapters (bKash/Nagad/card) with signed webhook verification.
3. Provider adapters and service synchronization.
4. Admin CRUD for platforms, services, providers, users and orders.
5. Reseller pricing, API keys, quotas and sub-client accounts.
6. YouTube Analytics OAuth integration and compliant campaign reporting.
7. Rate limiting, MFA, email verification, backups, monitoring and CI.
