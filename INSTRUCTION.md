# Полная инструкция: сайт cosmobeauty.moscow

Сайт на Laravel 13 + Filament 4 (админка) + Tailwind CSS 4. Старый PHP-сайт лежит в `legacy/` (только для справки и импорта данных).

Перенос на хостинг с сохранением данных: см. [DEPLOY.md](DEPLOY.md).

## Содержание
1. [Требования](#1-требования)
2. [Запуск на своём компьютере](#2-запуск-на-своём-компьютере)
3. [Админка: как наполнить сайт](#3-админка-как-наполнить-сайт)
4. [Перенос данных со старого сайта](#4-перенос-данных-со-старого-сайта)
5. [Структура проекта](#5-структура-проекта)
6. [Тесты и разработка](#6-тесты-и-разработка)
7. [Деплой на хостинг](#7-деплой-на-хостинг)
8. [Частые проблемы](#8-частые-проблемы)

---

## 1. Требования

- PHP 8.3+ с расширениями: `intl`, `zip`, `mbstring`, `dom`, `fileinfo`, `curl`, `openssl`, `pdo_sqlite`, `sqlite3` (для MySQL: `pdo_mysql`)
- Composer 2
- Node.js 20+ и npm

**Windows:** проще всего установить [Laravel Herd](https://herd.laravel.com), он ставит PHP и Composer с нужными расширениями.
**macOS:** `brew install php composer node`
**Ubuntu:** `sudo apt install php-cli php-intl php-zip php-mbstring php-xml php-sqlite3 php-curl composer nodejs npm`

Проверка расширений: `php -m` (Windows: `php -m | findstr /i "sqlite intl zip"`).

Если расширения не включены, откройте `php.ini` (путь покажет `php --ini`) и уберите `;` в начале строк `extension=intl`, `extension=zip`, `extension=pdo_sqlite`, `extension=sqlite3`, `extension=mbstring`, `extension=fileinfo`, `extension=curl`, `extension=openssl`.

## 2. Запуск на своём компьютере

```sh
git clone https://github.com/flyingniki/cosmobeautymoscow.git
cd cosmobeautymoscow
git checkout feature/laravel-filament-redesign

composer install
npm install
npm run build

cp .env.example .env          # Windows PowerShell: Copy-Item .env.example .env
php artisan key:generate
```

Создайте пустой файл базы данных SQLite:

- macOS/Linux: `touch database/database.sqlite`
- Windows PowerShell: `New-Item database/database.sqlite`

Затем:

```sh
php artisan migrate --seed    # таблицы и начальное содержимое
php artisan make:filament-user  # создать администратора (имя, email, пароль)
php artisan serve
```

- Сайт: http://localhost:8000
- Админка: http://localhost:8000/admin

### Обновление после `git pull`

```sh
composer install
php artisan migrate
npm run build
```

## 3. Админка: как наполнить сайт

Вход: `/admin`, email и пароль из `make:filament-user`.
Если забыли пароль, создайте нового администратора той же командой.

### Разделы админки

| Раздел | Что редактируется |
|---|---|
| **Настройки сайта** | Название сайта, логотип, SEO-описание по умолчанию; телефон, WhatsApp, Instagram; адреса и карты; тексты и фото главной (первый экран, блок процедур, преимущества); заголовок и текст формы записи; текст подвала |
| **Разделы процедур** | Название, адрес страницы (slug), обложка для главной, краткое описание, порядок (перетаскиванием), показывать или скрыть, противопоказания, SEO (title, description) |
| **Процедуры** (вкладка внутри раздела) | Название, описание с форматированием, фото, порядок, показывать или скрыть |
| **Прайс-лист** | Группа, название, время, цена (текстом: «3 500», «от 2 000», «по запросу»), порядок |
| **Заявки** | Заявки из формы на сайте: имя, телефон, процедура, комментарий; статус (новая, подтверждена, выполнена, отменена) |

Меню сайта (шапка) редактируется только в коде: `resources/views/partials/header.blade.php`. Список процедур в нём формируется автоматически из «Разделов процедур».

### Типовые задачи

**Добавить новую процедуру в существующий раздел:** «Разделы процедур» → выбрать раздел → внизу вкладка «Процедуры» → «Создать».

**Добавить новый раздел (например, «Ботулинотерапия»):** «Разделы процедур» → «Создать». Slug заполнится из названия автоматически. Раздел сразу появится в меню, на главной, в форме записи и в `sitemap.xml`.

**Скрыть раздел или процедуру:** выключите «Показывать на сайте». Скрытый раздел отдаёт 404.

**Изменить цены:** «Прайс-лист». Группы создаются автоматически по полю «Группа» (все строки с одинаковым названием группы попадут в одну таблицу).

**Сменить телефон или адрес:** «Настройки сайта» → «Контакты» / «Адреса и карты».
Карта: в Google Maps нажмите «Поделиться» → «Встроить карту», скопируйте значение `src` из кода `iframe` и вставьте в поле «Ссылка для встраивания карты».

**Смотреть заявки:** «Заявки». Количество новых показано числом рядом с названием раздела.

### Фото

Загруженные фото сохраняются в `public/images/uploads/` (до 4 МБ, есть встроенный редактор). Эта папка не хранится в git, поэтому её нужно сохранять отдельно (резервная копия, перенос на сервер).

## 4. Перенос данных со старого сайта

Начальное содержимое (описания и цены) — заглушки. Реальные данные лежат в старой MySQL-базе.

1. Добавьте в `.env` параметры старой базы:
   ```env
   LEGACY_DB_HOST=127.0.0.1
   LEGACY_DB_DATABASE=имя_базы
   LEGACY_DB_USERNAME=пользователь
   LEGACY_DB_PASSWORD=пароль
   ```
2. Убедитесь, что `php artisan db:seed` уже выполнен (нужны разделы).
3. Запустите:
   ```sh
   php artisan legacy:import
   ```
   Команда заменяет процедуры и цены данными из старых таблиц (`electro`, `mesohead`, `mesobody`, `biorev`, `lpg`, `facemassage`, `faceclean`, `peeling`, `eyebrow`, `laser`, `guinot`, `price`, `price_laser`).
   Картинки берутся из `public/images/<раздел>/`, как на старом сайте.

Если доступа к базе нет, заполните содержимое вручную через админку.

## 5. Структура проекта

```
app/
  Models/                 Category, Procedure, Price, Booking, Setting, User
  Http/Controllers/       страницы, форма записи, sitemap
  Filament/               админка (Resources, Pages/SiteSettings)
  Console/Commands/       legacy:import
config/site.php           значения по умолчанию для «Настроек сайта»
database/migrations/      структура БД
database/seeders/         начальное содержимое
resources/views/          шаблоны сайта (Blade)
resources/css/app.css     стили (Tailwind, цвета и шрифты в блоке @theme)
routes/web.php            маршруты и 301-редиректы со старых *.php URL
public/images/            изображения (загрузки: public/images/uploads)
legacy/                   старый сайт
tests/Feature/SiteTest.php
```

Цвета и шрифты меняются в `resources/css/app.css` (блок `@theme`), после чего нужно выполнить `npm run build`.

## 6. Тесты и разработка

```sh
php artisan test        # автотесты
npm run dev             # пересборка стилей и скриптов на лету (в отдельном терминале)
vendor/bin/pint         # форматирование PHP-кода
```

## 7. Деплой на хостинг

Требования те же, что в разделе 1. Рекомендуется PHP 8.3+ и MySQL.

1. Загрузите проект на сервер (git clone). **Document root сайта должен указывать на папку `public/`.**
2. Создайте `.env`:
   ```env
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://cosmobeauty.moscow

   DB_CONNECTION=mysql
   DB_HOST=localhost
   DB_DATABASE=...
   DB_USERNAME=...
   DB_PASSWORD=...
   ```
   Пароли храните только в `.env` (он не хранится в git).
3. Выполните:
   ```sh
   composer install --no-dev --optimize-autoloader
   npm install && npm run build      # или соберите локально и загрузите public/build
   php artisan key:generate
   php artisan migrate --force --seed
   php artisan make:filament-user
   php artisan optimize
   ```
4. Выдайте серверу права на запись в `storage/`, `bootstrap/cache/` и `public/images/uploads/`.
5. Старые адреса `*.php` автоматически перенаправляются на новые с кодом 301, поэтому позиции в поиске сохраняются.
6. После запуска отправьте `https://cosmobeauty.moscow/sitemap.xml` в Яндекс.Вебмастер и Google Search Console.

**Безопасность:**
- Пароль БД из старого репозитория (`ElzaCosmo2022`) нужно сменить на сервере: он остаётся в истории git.
- Используйте надёжный пароль администратора.
- Не включайте `APP_DEBUG=true` на боевом сайте.

### Обновление сайта на сервере

```sh
git pull
composer install --no-dev --optimize-autoloader
php artisan migrate --force
npm run build
php artisan optimize:clear && php artisan optimize
```

## 8. Частые проблемы

| Проблема | Решение |
|---|---|
| `could not find driver` | В `php.ini` не включены `pdo_sqlite` и `sqlite3` (для MySQL: `pdo_mysql`) |
| `composer install` требует `ext-intl` или `ext-zip` | Включите расширения в `php.ini` |
| `touch` не найден (Windows) | Используйте `New-Item database/database.sqlite` |
| Нет стилей на сайте | Выполните `npm run build` |
| После `git pull` ошибка о таблице | Выполните `php artisan migrate` |
| Не загружается фото в админке | Проверьте права на запись в `public/images/uploads/` и лимит `upload_max_filesize` в `php.ini` |
| Забыли пароль админа | `php artisan make:filament-user` создаст нового |
| Изменения в админке не видны на боевом сайте | `php artisan optimize:clear` |
