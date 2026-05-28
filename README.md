# editorial-hub

Внутренняя система редактора: материалы, черновики, dashboard и простая административная зона.

## Требования

- PHP 8.3+
- Composer
- Node.js 20.19+ или 22.12+
- SQLite (расширение `php-sqlite3`)

## Установка

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
npm install
npm run dev
```

## Тесты

```bash
php artisan test
```
