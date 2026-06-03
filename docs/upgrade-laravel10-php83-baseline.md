# Laravel 10 + PHP 8.3 Upgrade Baseline

## Scope

This document defines the pre-upgrade baseline for moving this repository from `Laravel 6` to `Laravel 10` and from the current legacy runtime to `PHP 8.3`. Phase 1 does not change business behavior or upgrade Composer packages in bulk.

## Current Baseline

| Area | Current |
| --- | --- |
| PHP target in composer | `^7.2.5|^8.0` |
| Framework | `laravel/framework ^6.20.26` |
| Admin backend | `dcat/laravel-admin 2.*` |
| Mail stack | Laravel 6 mail config + `swiftmailer/swiftmailer` |
| Runtime baseline | local Docker flow on PHP 7.4 |

## Must-Pass Acceptance After Upgrade

- Frontend page `/` returns `200`.
- Frontend page `/buy/{id}` can render an existing product.
- Order search page `/order-search` returns `200`.
- Order creation `POST /create-order` still redirects into bill/payment flow.
- Bill page `/bill/{orderSN}` and order detail page `/detail-order-sn/{orderSN}` still work.
- Admin login page `/admin/auth/login` is reachable.
- Admin core modules still open: goods, goods-group, order, coupon, system-setting.
- Queue, mail sending, and payment callback entry routes still bootstrap without framework errors.

## Dependency Matrix

| Package / area | Current | Laravel 10 / PHP 8.3 action | Risk |
| --- | --- | --- | --- |
| `laravel/framework` | 6.x | staged upgrade target `10.x` | high |
| `php` | mixed legacy | pin target to `^8.3` after code cleanup | high |
| `dcat/laravel-admin` | `2.*` | keep on a Laravel-10-compatible line before core upgrade | high |
| `fideloper/proxy` | active | remove, switch to framework-native proxy middleware | medium |
| `facade/ignition` | 1.x | replace with `spatie/laravel-ignition` | medium |
| `swiftmailer/swiftmailer` mail assumptions | implicit | refactor to Symfony mailer-compatible config flow | high |
| old factories / seeders | closure factory API | migrate to class-based factories | medium |
| `paypal/rest-api-sdk-php` | legacy SDK | verify PHP 8.3 behavior or replace | high |
| `xhat/payjs-laravel` / `yansongda/pay` / captcha / geetest | legacy integrations | validate package support one by one before Composer bump | high |

## Code Hotspots To Refactor Before Main Upgrade

- `app/Exceptions/Handler.php`: old exception signatures.
- `app/Http/Kernel.php`: maintenance middleware and legacy stack names.
- `app/Http/Middleware/TrustProxies.php`: `fideloper/proxy` dependency.
- `app/Jobs/MailSend.php`: re-registering mail provider at runtime.
- `app/Admin/Forms/EmailTest.php`: same dynamic mail pattern.
- `app/Providers/RouteServiceProvider.php`: legacy namespace mapping.
- `database/factories/OrderFactory.php` and `database/seeds/OrderTableSeeder.php`: old factory API.
- `config/mail.php`: old `MAIL_DRIVER`-style configuration assumptions.

## Gate For Phase 2

Phase 2 can start only after:

- baseline smoke tests stay green;
- target package versions are pinned explicitly;
- PHP 8.3 local runtime plan is added;
- each high-risk package has a keep, upgrade, or replace decision.
