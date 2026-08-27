# Repository Guidelines

## Project Structure & Module Organization
This repository is a Laravel 12 application (PHP 8.3) for payment and storefront workflows, with a Filament 3 admin panel. Core backend code lives in `app/`: HTTP controllers in `app/Http/Controllers/`, business services in `app/Service/`, payment gateways in `app/Payment/Gateways/` (registered via `App\Payment\GatewayRegistry`), and admin resources in `app/Filament/`. Routes are split across `routes/web.php`, `routes/api.php`, and `routes/common/*.php`. Blade templates and language files live in `resources/views/` (single frontend theme: `unicorn`, plus `common`, `email`, `payment`) and `resources/lang/`. Database migrations, seeders, and factories are in `database/`. Public web assets are served from `public/assets/`; the compiled Filament theme is at `public/css/filament/admin/theme.css`.

## Build, Test, and Development Commands
Use Composer for PHP dependencies and npm only for the Filament admin theme build.

- `composer install`: install backend dependencies and trigger Laravel package discovery.
- `php artisan serve`: start a local development server.
- `composer test` or `vendor/bin/pest`: run the Pest unit and feature suites.
- `composer pint`: format PHP code with Laravel Pint.
- `npm install && npm run build:admin-theme`: rebuild the Filament admin theme (Tailwind) after editing `resources/css/filament/admin/theme.css`.

The frontend `unicorn` theme uses static CSS in `public/assets/unicorn/css/` (design tokens in `base.css`) — no build step required.

## Coding Style & Naming Conventions
Follow `.editorconfig`: UTF-8, LF endings, and 4-space indentation for code; YAML uses 2 spaces. Keep PHP classes PSR-4 aligned under `App\...`, with controllers in PascalCase. Use descriptive method names in camelCase and keep Blade view folders grouped by theme (`unicorn`) or feature (`common`, `email`, `payment`). Avoid editing generated files under `vendor/` and `public/js|css/filament/` (the latter is rebuilt from `resources/css/filament/`).

## Testing Guidelines
Pest is configured through `phpunit.xml` with `tests/Unit` and `tests/Feature` suites. Name new tests with the `*Test.php` suffix and place them in the matching suite. The test environment uses in-memory SQLite, so prefer isolated tests that do not depend on external services. Add feature tests for route/controller changes and unit tests for reusable business logic in `app/Service` or `app/Rules`.

## Commit & Pull Request Guidelines
Recent history uses short, imperative commit subjects, sometimes in Chinese. Keep commits focused and use a concise summary of the change. For pull requests, include a clear description, note any config or database changes, link the relevant issue, and attach screenshots for admin or frontend UI changes.

## Security & Configuration Tips
Do not commit real secrets in `.env`. Start from `.env.example`, and document any new environment variables in the PR. The admin panel is served by Filament at `/admin`; treat credential, payment, and webhook changes as security-sensitive and verify them before merge. The payment test route (`pay/test/alipay-success/{orderSN}`) is only registered when `app.debug` is true — never enable debug in production.

## Change Log & Critical Invariants (read before touching payments/DB)
A running log of substantive changes lives under `docs/`. Before modifying payment gateways, order completion, the `Pay` model/credentials, or the database schema, **read [docs/重构日志-支付安全与稳定性-2026-07-26.md](docs/重构日志-支付安全与稳定性-2026-07-26.md)** — its top section lists invariants that must not be broken (callback signature verification, order-completion locking/idempotency, the fault-tolerant credential encryption cast, and the install.sql-based deployment model where existing installs cannot run `php artisan migrate`). Append a new dated log file under `docs/` for each future round of work.
