# PHP 7.4 Local Startup

This project does not run on the current host `PHP 8.5.x`. Use Docker with PHP 7.4 instead.

## 1. Prepare env

```bash
cp .env.php74.example .env
```

If `.env` already contains local machine settings you want to keep, only update these keys:

```env
APP_URL=http://127.0.0.1:8080
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=lelexiao
DB_USERNAME=root
DB_PASSWORD=12345678
REDIS_HOST=redis
REDIS_PORT=6379
```

## 2. Start containers

```bash
docker compose -f docker-compose.php74.yml up -d
```

## 3. Install dependencies and app key

```bash
docker compose -f docker-compose.php74.yml exec app composer install --ignore-platform-reqs
docker compose -f docker-compose.php74.yml exec app php artisan key:generate
```

## 4. Initialize database

Import the bundled schema:

```bash
docker compose -f docker-compose.php74.yml exec -T mysql mysql -uroot -p12345678 lelexiao < database/sql/install.sql
```

If you need writable directories:

```bash
docker compose -f docker-compose.php74.yml exec app chmod -R 777 storage bootstrap/cache
```

## 5. Open the app

- Frontend: `http://127.0.0.1:8080`
- Admin: `http://127.0.0.1:8080/admin`

Default admin credentials from `README.md`:

- username: `admin`
- password: `admin`

## Optional demo storefront data

To populate one zero-price demo product for frontend QA:

```bash
docker compose -f docker-compose.php74.yml exec app php artisan db:seed --class=DemoStorefrontSeeder
```

This creates:

- group: `演示专区`
- product: `乐消宝演示商品`
- sample delivery text: `DEMO-LELEXIAO-001`

## Useful commands

```bash
docker compose -f docker-compose.php74.yml logs -f app
docker compose -f docker-compose.php74.yml exec app php artisan config:clear
docker compose -f docker-compose.php74.yml down
```
