# Перенос сайта на хостинг (TimeWeb) без потерь

Дано: старый сайт и MySQL-база уже лежат на хостинге. Нужно заменить старый сайт новым (Laravel), сохранив все данные, картинки и позиции в поиске.

Принцип: **старые таблицы базы не трогаем**. Новые таблицы (`categories`, `procedures`, `prices`, `bookings`, `settings`, `users`, `sessions`, `cache`, `jobs`, `migrations` и др.) создаются рядом. Старые (`electro`, `mesohead`, `mesobody`, `biorev`, `lpg`, `facemassage`, `faceclean`, `peeling`, `eyebrow`, `laser`, `guinot`, `price`, `price_laser`) остаются как есть, и из них данные копируются в новые таблицы. Откат возможен в любой момент.

> Если в вашей базе уже есть таблица `users` (в старом проекте её не было), сначала сообщите об этом: миграция упадёт с ошибкой «table already exists».

## Что нужно заранее

- Доступ к панели хостинга и к phpMyAdmin.
- FTP или файловый менеджер панели. Желательно SSH (на TimeWeb он есть на большинстве тарифов). Выберите свой вариант ниже:
  - **Вариант A: есть SSH** (проще, рекомендуется).
  - **Вариант B: только FTP и phpMyAdmin** (всё готовится на своём компьютере).
- На компьютере: PHP 8.3+, Composer, Node.js 20+ (см. `INSTRUCTION.md`, раздел 1).
- В панели хостинга для сайта выбрана версия **PHP 8.3 или новее** и включены расширения `intl`, `zip`, `mbstring`, `pdo_mysql`, `fileinfo`.

---

## Шаг 1. Резервные копии (обязательно)

1. **База данных:** phpMyAdmin → выберите базу → «Экспорт» → «Быстрый» → SQL. Сохраните файл `backup-YYYY-MM-DD.sql`.
2. **Файлы:** скачайте по FTP всю папку старого сайта (особенно `images/`, там могут быть картинки, которых нет в репозитории).
3. Храните эти копии до тех пор, пока новый сайт не проработает без проблем хотя бы неделю.

## Шаг 2. Подготовьте проект на компьютере

```sh
git clone https://github.com/flyingniki/cosmobeautymoscow.git
cd cosmobeautymoscow
git checkout feature/laravel-filament-redesign
composer install --no-dev --optimize-autoloader
npm install
npm run build
```

После этого:

1. **Картинки со старого сайта.** Скопируйте содержимое папки `images/` с хостинга в `public/images/` проекта (с заменой файлов). Так сохранятся все старые фото.
2. Папки `vendor/` и `public/build/` не хранятся в git, но они нужны на хостинге. Они появились после команд выше, их надо будет загрузить вместе с проектом.

---

## Вариант A. Есть SSH

### A1. Загрузка проекта

1. По SSH создайте рядом со старым сайтом новую папку, например `~/cosmobeauty-new/`, и склонируйте туда проект:
   ```sh
   git clone https://github.com/flyingniki/cosmobeautymoscow.git cosmobeauty-new
   cd cosmobeauty-new
   git checkout feature/laravel-filament-redesign
   ```
2. Установите зависимости. Если на хостинге есть Composer и Node, выполните там:
   ```sh
   composer install --no-dev --optimize-autoloader
   npm install && npm run build
   ```
   Если нет, загрузите по FTP папки `vendor/` и `public/build/` с компьютера (шаг 2).
3. Загрузите картинки со старого сайта в `public/images/` (скопируйте со старой папки `images/`).

### A2. Настройка `.env`

```sh
cp .env.example .env
php artisan key:generate
```

Откройте `.env` и задайте:

```env
APP_NAME="Косметолог Эльза"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://cosmobeauty.moscow
APP_LOCALE=ru

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=ce74315_elza
DB_USERNAME=ce74315_elza
DB_PASSWORD=НОВЫЙ_ПАРОЛЬ

# Старые таблицы лежат в той же базе
LEGACY_DB_HOST=localhost
LEGACY_DB_DATABASE=ce74315_elza
LEGACY_DB_USERNAME=ce74315_elza
LEGACY_DB_PASSWORD=НОВЫЙ_ПАРОЛЬ
```

Название базы и пользователя проверьте в панели хостинга. Старый пароль `ElzaCosmo2022` был в публичной истории git: **смените его в панели хостинга** и впишите новый.

### A3. База данных

```sh
php artisan migrate --force        # создаёт новые таблицы, старые не трогает
php artisan db:seed --force        # создаёт разделы процедур
php artisan legacy:import          # копирует процедуры, описания, картинки и цены из старых таблиц
php artisan make:filament-user     # администратор
php artisan optimize
```

Команда `legacy:import` выводит строки вида `peeling: 8 procedures` и `Prices: N`. Проверьте, что количества совпадают со старым сайтом.

### A4. Права на папки

Папки `storage/`, `bootstrap/cache/` и `public/images/uploads/` должны быть доступны на запись (обычно 775):

```sh
mkdir -p public/images/uploads
chmod -R 775 storage bootstrap/cache public/images/uploads
```

Переходите к шагу «Переключение сайта».

---

## Вариант B. Только FTP и phpMyAdmin

База готовится на вашем компьютере, а потом загружается на хостинг целиком.

### B1. Локальная копия базы

1. Поставьте локальный MySQL (OpenServer, XAMPP или Herd Pro: подойдёт любой).
2. Создайте в нём пустую базу `cosmo_local` и импортируйте в неё `backup-YYYY-MM-DD.sql` (шаг 1).
3. Включите в `php.ini` расширение `pdo_mysql`.

### B2. `.env` на компьютере

```sh
cp .env.example .env      # Windows PowerShell: Copy-Item .env.example .env
php artisan key:generate
```

В `.env`:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://cosmobeauty.moscow
APP_LOCALE=ru

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_DATABASE=cosmo_local
DB_USERNAME=root
DB_PASSWORD=root

LEGACY_DB_HOST=127.0.0.1
LEGACY_DB_DATABASE=cosmo_local
LEGACY_DB_USERNAME=root
LEGACY_DB_PASSWORD=root
```

(Логин и пароль локального MySQL подставьте свои.)

### B3. Подготовка базы локально

```sh
php artisan migrate --force
php artisan db:seed --force
php artisan legacy:import
php artisan make:filament-user
```

Проверьте сайт локально (`php artisan serve`, затем http://localhost:8000) и админку: должны быть ваши процедуры, цены и картинки.

### B4. Экспорт и импорт базы

1. В локальном phpMyAdmin: база `cosmo_local` → «Экспорт» → SQL → сохраните `new.sql`.
2. В phpMyAdmin на хостинге откройте рабочую базу → «Импорт» → выберите `new.sql`.
   Импорт перезапишет таблицы с тем же именем (старые процедурные таблицы будут теми же самыми, так как вы импортировали их из бэкапа). Резервная копия из шага 1 у вас есть.
   Если файл слишком большой для импорта, разбейте его или загрузите через менеджер БД хостинга.

### B5. Файлы

Перед загрузкой переименуйте на компьютере `.env` в `.env.production` и **отредактируйте его для хостинга**:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://cosmobeauty.moscow
APP_KEY=ТОТ_ЖЕ_КЛЮЧ_ИЗ_ЛОКАЛЬНОГО_.env
APP_LOCALE=ru

DB_CONNECTION=mysql
DB_HOST=localhost
DB_DATABASE=ce74315_elza
DB_USERNAME=ce74315_elza
DB_PASSWORD=НОВЫЙ_ПАРОЛЬ
```

Загрузите по FTP в новую папку на хостинге (например, `cosmobeauty-new/`) **весь проект**, включая `vendor/` и `public/build/`, но без `node_modules/`, `.git/` и локального `.env`. Файл `.env.production` на сервере переименуйте в `.env`.

Затем в панели хостинга или через FTP выставьте права на запись (775) для `storage/`, `bootstrap/cache/` и `public/images/uploads/`.

---

## Шаг «Переключение сайта»

Сайт должен открываться из папки **`public/`** нового проекта.

**Способ 1 (лучший).** В панели хостинга TimeWeb: «Сайты» → ваш домен → изменить директорию сайта на `cosmobeauty-new/public`. Старые файлы остаются на месте, и вернуться назад можно, указав прежнюю папку.

**Способ 2 (если папку менять нельзя).**
1. Старую папку сайта переименуйте в `public_html_old`.
2. Содержимое новой папки `public/` положите в корень сайта (`public_html`).
3. Остальной проект (всё, кроме `public/`) оставьте на уровень выше, например в `~/laravel/`.
4. В `public_html/index.php` исправьте пути:
   ```php
   require __DIR__.'/../laravel/vendor/autoload.php';
   $app = require_once __DIR__.'/../laravel/bootstrap/app.php';
   ```
   и там же путь к `maintenance.php`, если он используется (`__DIR__.'/../laravel/storage/framework/maintenance.php'`).

Старый проект при этом больше не работает. Это нужно, чтобы не осталось доступных по адресу сайта файлов с паролями (`db__access/`, `TimeWeb__DB__Access.txt`).

---

## Проверка после запуска

Откройте и проверьте:

- [ ] `https://cosmobeauty.moscow/` открывается, фото и дизайн на месте
- [ ] `https://cosmobeauty.moscow/procedures/peeling`, `/procedures/laser` и остальные разделы: описания и картинки совпадают со старым сайтом
- [ ] `https://cosmobeauty.moscow/price`: цены те же
- [ ] `https://cosmobeauty.moscow/contacts`: адреса и карты
- [ ] Старые адреса переадресуются: `https://cosmobeauty.moscow/procedures/electro.php` → `/procedures/electro` (код 301), `/index.php` → `/`
- [ ] `https://cosmobeauty.moscow/sitemap.xml` и `/robots.txt` открываются
- [ ] `https://cosmobeauty.moscow/admin`: вход работает, можно изменить цену и она обновится на сайте
- [ ] Загрузка фото в админке работает (проверка прав на `public/images/uploads/`)
- [ ] Форма записи на главной отправляется, заявка появляется в админке в разделе «Заявки»
- [ ] На телефоне всё открывается без горизонтальной прокрутки
- [ ] Закрыты старые файлы: `https://cosmobeauty.moscow/db__access/db__conn.php` и `https://cosmobeauty.moscow/.env` отдают 404

После проверки:

1. Отправьте `https://cosmobeauty.moscow/sitemap.xml` в Яндекс.Вебмастер и Google Search Console (старый `sitemap.xml` от 2022 года заменяется автоматически).
2. Для SSL убедитесь, что сертификат включён, а HTTP перенаправляется на HTTPS (настройка в панели хостинга).

---

## Откат (если что-то пошло не так)

1. Верните в панели прежнюю директорию сайта (способ 1) или старую папку на место (способ 2).
2. Старые таблицы базы не менялись, так что старый сайт сразу заработает. Если в варианте B вы импортировали `new.sql`, при необходимости восстановите базу из `backup-YYYY-MM-DD.sql` (phpMyAdmin → «Импорт»).

---

## Дальнейшая работа

- **Новые тексты, цены, фото, контакты:** только через админку `/admin` (подробно в `INSTRUCTION.md`, раздел 3).
- **Резервные копии:** регулярно выгружайте базу через phpMyAdmin и копируйте папку `public/images/uploads/` (загруженные через админку фото не хранятся в git).
- **Обновление кода:** `git pull`, затем `composer install --no-dev --optimize-autoloader`, `php artisan migrate --force`, `npm run build`, `php artisan optimize:clear && php artisan optimize` (в варианте B повторите подготовку на компьютере и заново загрузите изменённые файлы и `public/build/`).
- Старые таблицы (`electro`, `price` и т. д.) после проверки можно оставить без изменений. Они не мешают, а при необходимости `legacy:import` можно запустить повторно (он перезаписывает процедуры и цены, но **не** трогает заявки и настройки сайта). Перед повторным запуском сохраните правки, которые вы уже сделали в админке: они будут заменены данными из старых таблиц.

## Частые проблемы

| Проблема | Решение |
|---|---|
| Белый экран или ошибка 500 | Проверьте права на `storage/` и `bootstrap/cache/`, наличие `.env` и `APP_KEY`; временно включите `APP_DEBUG=true`, посмотрите ошибку, затем выключите |
| `Access denied for user` | Неверные `DB_USERNAME` или `DB_PASSWORD`; хост на хостинге обычно `localhost` |
| `Table 'users' already exists` | В базе уже есть такая таблица: нужна отдельная база или префикс таблиц, уточните перед запуском |
| Нет стилей или кнопки не работают | Не загружена папка `public/build/` (или не выполнен `npm run build`) |
| Картинки не показываются | Файлы не скопированы в `public/images/<раздел>/` или в `public/images/uploads/` |
| Все страницы, кроме главной, дают 404 | Не обрабатывается `public/.htaccess`: проверьте, что сайт открывается из `public/` и включён `mod_rewrite` |
| Админка не открывается после смены домена | Проверьте `APP_URL` и выполните `php artisan optimize:clear` |
| Ошибка про расширение `intl` или `zip` | Включите их в настройках PHP в панели хостинга |
