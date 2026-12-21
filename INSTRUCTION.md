# Полная инструкция: сайт cosmobeauty.moscow

Сайт: Laravel 13 + Filament 4 (админка) + Tailwind CSS 4. Старый PHP-сайт лежит в `legacy/` (для справки и импорта данных).

## Содержание
1. [Требования](#1-требования)
2. [Запуск на своём компьютере](#2-запуск-на-своём-компьютере)
3. [Админка: как наполнить сайт](#3-админка-как-наполнить-сайт)
4. [Перенос данных со старого сайта](#4-перенос-данных-со-старого-сайта)
5. [Публикация на хостинг (простой способ, SQLite)](#5-публикация-на-хостинг-простой-способ-sqlite)
6. [Публикация на хостинг с MySQL (альтернатива)](#6-публикация-на-хостинг-с-mysql-альтернатива)
7. [Обновление, резервные копии, откат](#7-обновление-резервные-копии-откат)
8. [Структура проекта и разработка](#8-структура-проекта-и-разработка)
9. [Частые проблемы](#9-частые-проблемы)

---

## 1. Требования

- PHP 8.3+ с расширениями: `intl`, `zip`, `mbstring`, `dom`, `fileinfo`, `curl`, `openssl`, `pdo_sqlite`, `sqlite3` (для MySQL: `pdo_mysql`)
- Composer 2
- Node.js 20+ и npm

**Windows:** проще всего поставить [Laravel Herd](https://herd.laravel.com): PHP и Composer с нужными расширениями.
**macOS:** `brew install php composer node`
**Ubuntu:** `sudo apt install php-cli php-intl php-zip php-mbstring php-xml php-sqlite3 php-curl composer nodejs npm`

Проверка: `php -m` (Windows: `php -m | findstr /i "sqlite intl zip"`).
Если расширения выключены, откройте `php.ini` (путь: `php --ini`) и уберите `;` перед `extension=intl`, `zip`, `pdo_sqlite`, `sqlite3`, `mbstring`, `fileinfo`, `curl`, `openssl`.

## 2. Запуск на своём компьютере

```sh
git clone https://github.com/flyingniki/cosmobeautymoscow.git
cd cosmobeautymoscow
git checkout feature/laravel-filament-redesign

composer install
npm install
npm run build

cp .env.example .env            # Windows PowerShell: Copy-Item .env.example .env
php artisan key:generate
```

Создайте пустую базу SQLite:

- macOS/Linux: `touch database/database.sqlite`
- Windows PowerShell: `New-Item database/database.sqlite`

```sh
php artisan migrate --seed       # таблицы и начальное содержимое
php artisan make:filament-user   # администратор (имя, email, пароль)
php artisan serve
```

- Сайт: http://localhost:8000
- Админка: http://localhost:8000/admin

После `git pull`: `composer install`, `php artisan migrate`, `npm run build`.

## 3. Админка: как наполнить сайт

Вход: `/admin`. Забыли пароль: `php artisan make:filament-user` создаст нового администратора.

| Раздел | Что редактируется |
|---|---|
| **Настройки сайта** | Название, логотип, SEO по умолчанию; телефон, WhatsApp, Instagram; адреса и карты; тексты и фото главной (первый экран, блок процедур, преимущества); текст формы записи; подвал |
| **Разделы процедур** | Название, адрес страницы (slug), обложка, краткое описание, порядок (перетаскиванием), показ/скрытие, противопоказания, SEO |
| **Процедуры** (вкладка внутри раздела) | Название, описание с форматированием, фото, порядок, показ/скрытие |
| **Прайс-лист** | Группа, название, время, цена текстом («3 500», «от 2 000», «по запросу»), порядок |
| **Заявки** | Заявки из формы: имя, телефон, процедура, комментарий; статус |

Меню (шапка) правится только в коде: `resources/views/partials/header.blade.php`. Список процедур в нём берётся из «Разделов процедур».

**Типовые задачи**
- *Новая процедура:* «Разделы процедур» → раздел → вкладка «Процедуры» → «Создать».
- *Новый раздел:* «Разделы процедур» → «Создать». Сразу попадает в меню, на главную, в форму записи и `sitemap.xml`.
- *Скрыть:* выключить «Показывать на сайте» (страница отдаст 404).
- *Цены:* «Прайс-лист». Строки с одинаковой «Группой» попадают в одну таблицу.
- *Телефон/адрес:* «Настройки сайта». Для карты: Google Maps → «Поделиться» → «Встроить карту» → скопировать `src` из `iframe`.

**Фото** сохраняются в `public/images/uploads/` (до 4 МБ). Папка не хранится в git: включайте её в резервные копии.

## 4. Перенос данных со старого сайта

Начальные тексты и цены в seed это заглушки. Два способа получить реальные данные.

**Способ 1 (проще): вручную через админку.** Данных немного: 11 разделов и прайс. Старые картинки скопируйте из `legacy/images/` (или с хостинга из `images/`) в `public/images/` с сохранением подпапок.

**Способ 2: автоимпорт из старой MySQL.** Нужен доступ к старой базе (локально или на хостинге с разрешённым удалённым доступом, либо загрузите дамп в локальный MySQL).

1. В `.env`:
   ```env
   LEGACY_DB_HOST=127.0.0.1
   LEGACY_DB_DATABASE=имя_базы
   LEGACY_DB_USERNAME=пользователь
   LEGACY_DB_PASSWORD=пароль
   ```
2. `php artisan db:seed` (если ещё не выполнялся), затем `php artisan legacy:import`.

Команда заменяет процедуры и цены данными из старых таблиц (`electro`, `mesohead`, `mesobody`, `biorev`, `lpg`, `facemassage`, `faceclean`, `peeling`, `eyebrow`, `laser`, `guinot`, `price`, `price_laser`).

## 5. Публикация на хостинг (простой способ, SQLite)

Подходит, если на хостинге нет SSH. Всё готовится на вашем компьютере, на хостинг заливаются готовые файлы по FTP. Старая MySQL-база не затрагивается, так что откат в любой момент.

**Нужно на хостинге:** PHP 8.3+ с `pdo_sqlite`, `intl`, `zip`, `mbstring` (в панели TimeWeb версия и расширения PHP выбираются в настройках сайта).

### Шаг 1. Резервные копии (обязательно)
1. В панели хостинга/phpMyAdmin экспортируйте старую базу (`.sql`).
2. Скачайте по FTP всю папку старого сайта, особенно `images/`.

### Шаг 2. Подготовка на компьютере
```sh
git clone https://github.com/flyingniki/cosmobeautymoscow.git
cd cosmobeautymoscow
git checkout feature/laravel-filament-redesign

composer install --no-dev --optimize-autoloader
npm install
npm run build

cp .env.example .env
php artisan key:generate
```
Скопируйте картинки старого сайта в `public/images/` (подпапки сохранить).

Отредактируйте `.env`:
```env
APP_NAME="Cosmobeauty"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://cosmobeauty.moscow

DB_CONNECTION=sqlite
SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync
```
Создайте базу и администратора:
```sh
New-Item database/database.sqlite      # Windows; macOS/Linux: touch database/database.sqlite
php artisan migrate --seed
php artisan make:filament-user
```
Заполните сайт через `php artisan serve` и `/admin` (см. раздел 3). Всё, что внесёте, попадёт в `database/database.sqlite`.

### Шаг 3. Загрузка по FTP
Загрузите **всю папку проекта** (включая `vendor/`, `public/build/`, `public/images/`, `database/database.sqlite`, `.env`) в новую папку рядом со старым сайтом, например `cosmobeauty_new/`. Папки `node_modules/`, `legacy/`, `tests/`, `.git/` загружать не нужно.

### Шаг 4. Права
Папкам `storage/`, `bootstrap/cache/`, `database/` (и файлу `database.sqlite`), `public/images/uploads/` нужны права на запись (chmod 775 или 777, если хостинг не принимает 775).

### Шаг 5. Подключение домена
**Вариант 1 (лучший):** в панели хостинга для домена укажите директорию сайта `cosmobeauty_new/public`.

**Вариант 2 (если директорию менять нельзя):**
1. Содержимое `public/` скопируйте в корень сайта (`public_html`) вместо старых файлов (старый сайт предварительно сохранён в шаге 1).
2. Остальные файлы проекта положите уровнем выше или в папку `laravel/` рядом.
3. В `public_html/index.php` поправьте пути, например для папки `../laravel`:
   ```php
   require __DIR__.'/../laravel/vendor/autoload.php';
   $app = require_once __DIR__.'/../laravel/bootstrap/app.php';
   ```
   и там же `maintenance` путь: `__DIR__.'/../laravel/storage/framework/maintenance.php'`.

### Шаг 6. Проверка
- Открываются `/`, `/price`, `/contacts`, страница любой процедуры.
- Старые ссылки вида `/procedures/peeling.php` ведут на новые (301).
- `/admin` открывается и вход работает.
- Тестовая заявка приходит в «Заявки».
- Загрузка фото в админке работает.
- `/sitemap.xml` открывается. Отправьте его в Яндекс.Вебмастер и Google Search Console.

### Шаг 7. Безопасность
- Смените пароль старой MySQL-базы: старый (`ElzaCosmo2022`) остался в истории git.
- Убедитесь, что `.env`, `database/database.sqlite` не открываются из браузера (`https://домен/.env` должен давать 404; для этого директория сайта должна быть именно `public/`).
- Сложный пароль администратора, `APP_DEBUG=false`.

## 6. Публикация на хостинг с MySQL (альтернатива)

Если важно хранить данные в MySQL.

1. Создайте на хостинге новую пустую базу (или используйте старую: новые таблицы создаются рядом и со старыми не конфликтуют, но если в базе уже есть таблица `users`, миграция упадёт, тогда создайте отдельную базу).
2. В `.env` укажите:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=localhost
   DB_DATABASE=...
   DB_USERNAME=...
   DB_PASSWORD=...
   SESSION_DRIVER=database
   CACHE_STORE=database
   QUEUE_CONNECTION=database
   ```
3. **Есть SSH:** на сервере `composer install --no-dev --optimize-autoloader`, `php artisan key:generate`, `php artisan migrate --force --seed`, `php artisan make:filament-user`, `php artisan optimize`. `public/build` соберите локально и загрузите.
4. **Нет SSH:** поднимите локальный MySQL, пропишите его в `.env`, выполните `migrate --seed`, `make:filament-user`, заполните сайт. Экспортируйте базу (`mysqldump` или phpMyAdmin → Экспорт) и импортируйте на хостинге через phpMyAdmin. В `.env` на хостинге укажите данные боевой базы. Остальные шаги (FTP, права, домен, проверка) как в разделе 5.

## 7. Обновление, резервные копии, откат

**Резервная копия (делайте регулярно):**
- SQLite: файл `database/database.sqlite`
- Папка `public/images/uploads/`
- Файл `.env`

**Обновление сайта (с SSH):** `git pull`, `composer install --no-dev --optimize-autoloader`, `php artisan migrate --force`, `php artisan optimize:clear && php artisan optimize`.
**Обновление без SSH:** соберите локально (`composer install --no-dev`, `npm run build`) и перезалейте изменённые файлы по FTP, не затирая `.env`, `database.sqlite` и `public/images/uploads/`.

**Откат:** верните в панели хостинга прежнюю директорию сайта (старый сайт). Старая база не менялась, так что ничего не потеряно.

## 8. Структура проекта и разработка

```
app/Models/               Category, Procedure, Price, Booking, Setting, User
app/Http/Controllers/     страницы, форма записи, sitemap
app/Filament/             админка (Resources, Pages/SiteSettings)
app/Console/Commands/     legacy:import
config/site.php           значения по умолчанию для «Настроек сайта»
database/migrations/      структура БД
database/seeders/         начальное содержимое
resources/views/          шаблоны (Blade)
resources/css/app.css     стили (цвета и шрифты в блоке @theme)
routes/web.php            маршруты и 301-редиректы со старых *.php
public/images/            изображения (загрузки: public/images/uploads)
legacy/                   старый сайт
tests/Feature/            автотесты
```

```sh
php artisan test     # тесты
npm run dev          # стили на лету
vendor/bin/pint      # форматирование PHP
```
После изменения стилей нужен `npm run build`.

## 9. Частые проблемы

| Проблема | Решение |
|---|---|
| `could not find driver` | Включите `pdo_sqlite` и `sqlite3` (для MySQL: `pdo_mysql`) в `php.ini` |
| `composer install` просит `ext-intl` / `ext-zip` | Включите расширения в `php.ini` |
| `touch` не найден (Windows) | `New-Item database/database.sqlite` |
| Нет стилей | `npm run build` и загрузите `public/build` |
| Белый экран / ошибка 500 на хостинге | Права на `storage/` и `bootstrap/cache/`; проверьте `storage/logs/laravel.log`; версию PHP |
| `attempt to write a readonly database` | Права на запись для `database/` и `database.sqlite` |
| Не загружается фото | Права на `public/images/uploads/`, лимит `upload_max_filesize` |
| Изменения в админке не видны | `php artisan optimize:clear` (или удалите файлы из `bootstrap/cache/`, кроме `.gitignore`) |
| `/.env` открывается в браузере | Директория сайта не `public/`: срочно исправьте (раздел 5, шаг 5) |
