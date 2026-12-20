# Project Guide

## Project Overview

This repository contains a multi-tenant, multi-branch point-of-sale application built with Laravel 13 and PHP 8.3. Its main areas are owner/staff administration, products and ingredient inventory, orders and payments, shift reconciliation, wallets, reporting/exports, and tenant-specific landing pages.

Direct dependencies include Laravel Sanctum, Maatwebsite Excel, and Midtrans PHP. The frontend uses Blade, Vite, and Tailwind CSS 4. Check `composer.json` and `package.json` before relying on a package API or changing dependencies. Do not add or upgrade dependencies without approval.

## Application Map

- `app/Http/Controllers/`: web controllers; `Api/` contains API controllers.
- `app/Http/Middleware/`: web and staff authentication plus tenant-domain resolution.
- `app/Models/`: Eloquent models and domain relationships.
- `app/Services/`: integrations and business services, including Midtrans.
- `app/Helpers/`: global helpers autoloaded through Composer (`currentUser()` and `lang()`).
- `app/Traits/`: shared model behavior, including normalized IDs.
- `app/Exports/`: Excel exports and related sheets.
- `routes/web.php`: web/admin and tenant-domain routes.
- `routes/api.php`: versioned API routes under `/api/v1`.
- `resources/views/`: Blade layouts and feature pages.
- `resources/lang/`: JSON translations.
- `database/migrations/`, `database/seeders/`, `database/factories/`: schema and test data.
- `tests/`: Pest feature and unit tests.

## Domain and Data Boundaries

- `User` represents an owner/admin account and uses the `web` guard. `Staff` represents an employee and uses the `staff` guard; staff also authenticate API requests through Sanctum.
- Owners may access tenant-wide information. Staff belong to a tenant and branch; their requests should normally be restricted to both IDs.
- Use `currentUser()` in shared web flows, and distinguish `Staff` from `User` when tenant or branch scope differs. Existing route middleware includes `AnyAuthentication` (either guard), `Authenticate` (web guard), and `StaffAuthentication` (staff guard).
- Scope every tenant-owned query, update, delete, export, and lookup to the authenticated user’s tenant. Add branch scope for branch-owned records. Never trust a submitted record ID as proof of ownership. Apply the same rules to related records such as order items, inventory, wallets, staff, shifts, and reports.
- Check the target model and migrations to confirm its ownership columns and relationships before changing a query. Not every resource necessarily has the same tenant/branch shape.
- Inventory is ingredient-based and branch-specific. Product recipes connect products to ingredients; stock movements should preserve inventory history and its before/after values.
- Orders contain order items, payment type/status, discount data, tenant/branch, and audit state. Follow existing order flow and transaction boundaries when changing payment or stock behavior.
- A `ShiftUpload` is treated as open when `created_at` and `updated_at` are equal. Closing a shift audits eligible unaudited orders and attaches them to the shift; preserve this behavior unless requirements explicitly change it.
- Branch wallets have `cash` and `cashless` types. Keep wallet balance changes and their transaction records consistent and atomic.
- QRIS orders start pending. Midtrans notifications must validate payload/signature and match the order and amount before applying settlement effects. Processing must be idempotent: do not apply inventory or wallet effects more than once. Do not expose server keys or credentials in responses/logs.
- Settings can be tenant- or user-scoped. Prefer the existing `Setting` APIs rather than inventing a second storage convention.

## IDs, Localization, and Views

- Several models expose formatted IDs through traits in `app/Traits/`. Use each model’s `normalizedId()` method rather than reconstructing its format. Confirm the model/trait before assuming a prefix or format; stock reports and wallet transactions use different formats from basic IDs.
- `lang()` loads translations from `resources/lang/{language}.json`; current language selection is resolved from request/user settings. Add or update keys in the existing JSON translation files and preserve their format.
- Blade views are organized by feature under `resources/views/page/`, with admin layouts under `resources/views/layout/admin/`. Reuse existing layouts/components and named routes. The `@authany` Blade condition is registered in `AppServiceProvider`.
- For user-facing copy, follow existing translation usage in the target view/controller rather than introducing a separate localization mechanism.

## Implementation Conventions

- Follow sibling files and existing application patterns. Use Laravel conventions and typed parameters/return types in new PHP code; use braces for control structures.
- Use named routes and `route()` for internal links. Web controllers generally return views; API controllers return JSON using the response envelope and status conventions already used in their neighboring endpoints.
- Validate all input, including nested order items and IDs. Prefer Form Requests for complex new validation when consistent with the area; when using `Validator::make()`, handle failures before processing.
- Use `DB::transaction()` for related multi-table changes. Lock rows when concurrent updates could cause duplicate payments, stock loss, or inconsistent wallet balances. Keep external payment calls and database rollback behavior in mind.
- Inspect migrations and model relationships before changing schema or queries. Add migrations for schema changes; do not edit historical migrations that may already have run in shared environments.
- Check whether an existing export, service, helper, model trait, or Blade component can be extended before adding another abstraction.

## Commands and Verification

- Setup: `composer run setup` (only when setup is intended; it migrates the configured database and builds frontend assets).
- Run the app: `composer run dev`; frontend-only Vite server: `npm run dev`.
- Build assets: `npm run build`.
- Run tests: `php artisan test --compact`; for focused changes, pass the relevant test file or `--filter`.
- Format modified PHP: `vendor/bin/pint --dirty --format agent`.
- Add tests for behavior changes, especially tenant/branch isolation, authorization, payments/webhooks, inventory, and shift reconciliation. Pest is configured with in-memory SQLite for tests; use existing factories and test conventions where available.

Do not run migrations, seeders, setup scripts, or other commands that alter a non-test database unless explicitly requested. Do not remove or rewrite existing tests without approval.
