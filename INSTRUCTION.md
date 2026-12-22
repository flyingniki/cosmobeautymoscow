# Полная инструкция: сайт cosmobeauty.moscow

Сайт: Laravel 13 + Filament 4 (админка) + Tailwind CSS 4. Старый PHP-сайт лежит в `legacy/` (для справки и импорта данных).

## Содержание
1. [Требования](#1-требования)
2. [Запуск на своём компьютере](#2-запуск-на-своём-компьютере)
3. [Админка: как наполнить сайт](#3-админка-как-наполнить-сайт)
4. [Перенос данных со старого сайта](#4-перенос-данных-со-старого-сайта)
5. [Публикация на хостинг с MySQL](#5-публикация-на-хостинг-с-mysql)
6. [Обновление, резервные копии, откат](#6-обновление-резервные-копии-откат)
7. [Структура проекта и разработка](#7-структура-проекта-и-разработка)
8. [Частые проблемы](#8-частые-проблемы)

---

## 1. Требования

- PHP 8.3+ с расширениями: `intl`, `zip`, `mbstring`, `dom`, `fileinfo`, `curl`, `openssl`, `pdo_mysql`
- MySQL
- Composer 2
- Node.js 20+ и npm

**Windows:** проще всего поставить [Laravel Herd](https://herd.laravel.com): PHP и Composer с нужными расширениями.
**macOS:** `brew install php composer node`
**Ubuntu:** `sudo apt install php-cli php-intl php-zip php-mbstring php-xml php-mysql php-curl composer nodejs npm`

Проверка: `php -m` (Windows: `php -m | findstr /i "pdo_mysql intl zip"`).
Если расширения выключены, откройте `php.ini` (путь: `php --ini`) и уберите `;` перед `extension=intl`, `zip`, `pdo_mysql`, `mbstring`, `fileinfo`, `curl`, `openssl`.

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

Создайте пустую базу MySQL и задайте её параметры `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` в `.env`. Пользователю нужны права на эту базу.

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

При первом заполнении пустой базы seed использует снимок опубликованных текстов и цен из `database/seeders/site-data.json`. Повторный запуск не перезаписывает существующий каталог и цены. При необходимости данные можно обновить двумя способами.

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

## 5. Публикация на хостинг с MySQL

Можно подготовить проект на компьютере и загрузить по FTP, если на хостинге нет SSH. Используйте отдельную базу для нового сайта.

**Нужно на хостинге:** MySQL и PHP 8.3+ с `pdo_mysql`, `intl`, `zip`, `mbstring` (в панели TimeWeb версия и расширения PHP выбираются в настройках сайта).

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

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=имя_базы
DB_USERNAME=пользователь
DB_PASSWORD=пароль
SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
```
Создайте локальную пустую базу MySQL, укажите её параметры в `.env`, затем создайте таблицы и администратора:
```sh
php artisan migrate --seed
php artisan make:filament-user
```
Заполните сайт через `php artisan serve` и `/admin` (см. раздел 3). Экспортируйте базу через `mysqldump` или phpMyAdmin и импортируйте её в отдельную базу на хостинге. В серверном `.env` укажите параметры базы хостинга.

Если есть SSH, вместо переноса дампа можно настроить `.env` на сервере и выполнить `php artisan migrate --force --seed`, затем `php artisan make:filament-user`.

### Шаг 3. Загрузка по FTP
Загрузите **всю папку проекта** (включая `vendor/`, `public/build/`, `public/images/` и серверный `.env`) в новую папку рядом со старым сайтом, например `cosmobeauty_new/`. Папки `node_modules/`, `legacy/`, `.git/` загружать не нужно.

### Шаг 4. Права
Папкам `storage/`, `bootstrap/cache/`, `public/images/uploads/` нужны права на запись.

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
- Смените пароль старой MySQL-базы, если он остался в истории git.
- Убедитесь, что `.env` не открывается из браузера (`https://домен/.env` должен давать 404; для этого директория сайта должна быть именно `public/`).
- Сложный пароль администратора, `APP_DEBUG=false`.

## 6. Обновление, резервные копии, откат

**Резервная копия (делайте регулярно):**
- Дамп базы MySQL (`mysqldump` или экспорт через phpMyAdmin)
- Папка `public/images/uploads/`
- Файл `.env`

**Обновление сайта (с SSH):** `git pull`, `composer install --no-dev --optimize-autoloader`, `php artisan migrate --force`, `php artisan optimize:clear && php artisan optimize`.
**Обновление без SSH:** соберите локально (`composer install --no-dev`, `npm run build`) и перезалейте изменённые файлы по FTP, не затирая `.env` и `public/images/uploads/`. Миграции БД применяйте отдельно.

**Откат:** верните в панели хостинга прежнюю директорию сайта (старый сайт). Старая база не менялась, так что ничего не потеряно.

## 7. Структура проекта и разработка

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
```

```sh
npm run dev          # стили на лету
vendor/bin/pint      # форматирование PHP
```
После изменения стилей нужен `npm run build`.

## 8. Частые проблемы

| Проблема | Решение |
|---|---|
| `could not find driver` | Включите `pdo_mysql` в `php.ini` |
| `composer install` просит `ext-intl` / `ext-zip` | Включите расширения в `php.ini` |
| Нет стилей | `npm run build` и загрузите `public/build` |
| Белый экран / ошибка 500 на хостинге | Права на `storage/` и `bootstrap/cache/`; проверьте `storage/logs/laravel.log`; версию PHP |
| Ошибка подключения к MySQL | Проверьте запуск MySQL, параметры `DB_*` и права пользователя на базу |
| Не загружается фото | Права на `public/images/uploads/`, лимит `upload_max_filesize` |
| Изменения в админке не видны | `php artisan optimize:clear` (или удалите файлы из `bootstrap/cache/`, кроме `.gitignore`) |
| `/.env` открывается в браузере | Директория сайта не `public/`: срочно исправьте (раздел 5, шаг 5) |
