# Косметолог Эльза — cosmobeauty.moscow

Laravel 13 + Filament 4 (панель управления) + Tailwind CSS 4.

## Запуск

Нужны MySQL, PHP 8.3+ с расширением `pdo_mysql`, Composer и Node.js версии `^20.19.0` или `>=22.12.0`. Создайте пустую базу MySQL и укажите её параметры в `.env`.

```sh
composer install && npm ci && npm run build
cp .env.example .env && php artisan key:generate
php artisan migrate --seed
php artisan make:filament-user                                  # администратор
php artisan serve
```

Панель управления: `/admin`. Разделы: «Заявки» (форма записи с сайта), «Разделы процедур» (с вложенными процедурами, фото, SEO, противопоказаниями), «Прайс-лист».
Загруженные фото сохраняются в `public/images/uploads`.

Подробная инструкция для работы с сайтом: [руководство для косметолога](./COSMETOLOGIST_GUIDE.md).

## Начальные данные

При первоначальном заполнении пустой базы `db:seed` использует снимок опубликованного сайта из `database/seeders/site-data.json`; существующие каталог и цены не перезаписываются.

## Деплой

Для Timeweb настройте `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://cosmobeauty.moscow`; корневой каталог сайта должен указывать на `public/`. Перед публикацией соберите ресурсы и установите зависимости Composer с `--no-dev`; не загружайте локальный `.env` и `node_modules/`.

Не заменяйте существующие `.env`, базу и загруженные фото при обновлении. Старые адреса цен, контактов и процедур перенаправляются на новые (301). Подробнее: [инструкция по размещению](./INSTRUCTION.md#5-публикация-на-хостинг-с-mysql).
