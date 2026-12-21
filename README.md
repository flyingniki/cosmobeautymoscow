# Косметолог Эльза — cosmobeauty.moscow

Laravel 13 + Filament 4 (админка) + Tailwind CSS 4. Старый PHP-сайт лежит в `legacy/` (только для справки и импорта данных).

## Запуск

```sh
composer install && npm install && npm run build
cp .env.example .env && php artisan key:generate
touch database/database.sqlite && php artisan migrate --seed   # SQLite по умолчанию; для MySQL задайте DB_* в .env
php artisan make:filament-user                                  # администратор
php artisan serve
```

Админка: `/admin`. Разделы: «Заявки» (форма записи с сайта), «Разделы процедур» (с вложенными процедурами, фото, SEO, противопоказаниями), «Прайс-лист».
Загруженные фото сохраняются в `public/images/uploads`.

## Перенос данных со старого сайта

Укажите `LEGACY_DB_*` в `.env` и выполните `php artisan legacy:import` (после `db:seed`).

## Деплой

`APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://cosmobeauty.moscow`, document root — `public/`.
`npm run build` и `php artisan optimize` выполняются при деплое. Старые URL `*.php` редиректятся на новые (301).
Пароли БД храните только в `.env` (старый пароль из прежнего репозитория нужно сменить).
