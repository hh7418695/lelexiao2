# Repository Guidelines

## Project Structure & Module Organization
This repository is a Laravel 6 application for payment and admin workflows. Core backend code lives in `app/`, with admin-specific logic under `app/Admin/` and HTTP controllers in `app/Http/Controllers/`. Routes are split across `routes/web.php`, `routes/api.php`, and `routes/common/*.php`. Blade templates, language files, and frontend sources live in `resources/views/`, `resources/lang/`, `resources/js/`, and `resources/sass/`. Database seeders, factories, and SQL bootstrap files are in `database/`. Public web assets are served from `public/`.

## Build, Test, and Development Commands
Use Composer for PHP dependencies and npm for asset builds.

- `composer install`: install backend dependencies and trigger Laravel package discovery.
- `php artisan serve`: start a local development server.
- `php artisan test` or `vendor/bin/phpunit`: run the unit and feature suites.
- `npm install`: install frontend build tooling.
- `npm run dev`: compile `resources/js/app.js` and `resources/sass/app.scss` for development.
- `npm run prod`: build optimized production assets.
- `docker-compose up -d`: start the containerized local stack when working through Docker.

## Coding Style & Naming Conventions
Follow `.editorconfig`: UTF-8, LF endings, and 4-space indentation for code; YAML uses 2 spaces. Keep PHP classes PSR-4 aligned under `App\\...`, with controllers in PascalCase such as `PayController`. Use descriptive method names in camelCase and keep Blade view folders grouped by theme (`hyper`, `luna`, `unicorn`) or feature (`admin`, `common`). Avoid editing generated or vendored files under `vendor/` and `public/vendor/` unless a dependency update requires it.

## Testing Guidelines
PHPUnit is configured through `phpunit.xml` with `tests/Unit` and `tests/Feature` suites. Name new tests with the `*Test.php` suffix and place them in the matching suite. The test environment uses in-memory SQLite, so prefer isolated tests that do not depend on external services. Add feature tests for route/controller changes and unit tests for reusable business logic in `app/Service` or `app/Rules`.

## Commit & Pull Request Guidelines
Recent history uses short, imperative commit subjects, sometimes in Chinese (`更新readme`) and sometimes in English (`set sql2`). Keep commits focused and use a concise summary of the change. For pull requests, include a clear description, note any config or database changes, link the relevant issue, and attach screenshots for admin or frontend UI changes.

## Security & Configuration Tips
Do not commit real secrets in `.env`. Start from `.env.example`, and document any new environment variables in the PR. The default admin path is `/admin`; treat credential, payment, and webhook changes as security-sensitive and verify them before merge.
