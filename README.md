# Косметолог Эльза — cosmobeauty.moscow

Laravel 13 + Filament 4 (админка) + Tailwind CSS 4. Старый PHP-сайт лежит в `legacy/` (только для справки и импорта данных).

## Запуск

Нужны MySQL, PHP 8.3+ с расширением `pdo_mysql`, Composer и Node.js. Создайте пустую базу MySQL и укажите её параметры в `.env`.

```sh
composer install && npm install && npm run build
cp .env.example .env && php artisan key:generate
php artisan migrate --seed
php artisan make:filament-user                                  # администратор
php artisan serve
```

Админка: `/admin`. Разделы: «Заявки» (форма записи с сайта), «Разделы процедур» (с вложенными процедурами, фото, SEO, противопоказаниями), «Прайс-лист».
Загруженные фото сохраняются в `public/images/uploads`.

## Перенос данных со старого сайта

При первоначальном заполнении пустой базы `db:seed` использует снимок опубликованного сайта из `database/seeders/site-data.json`; существующие каталог и цены не перезаписываются.
Укажите `LEGACY_DB_*` в `.env` и выполните `php artisan legacy:import` (после `db:seed`).

## Деплой

`APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://cosmobeauty.moscow`, document root — `public/`.
`npm run build` и `php artisan optimize` выполняются при деплое. Старые URL `*.php` редиректятся на новые (301).
Пароли БД храните только в `.env` (старый пароль из прежнего репозитория нужно сменить).
