# Short URL (Yii 2)

Short URL service: create short links, QR codes, redirect by code, click statistics (queue), Redis cache/queue cleanup of old URLs.

---

## Run with Docker

### 1. Environment

Copy the example env file and adjust if needed:

```bash
cp .env.example .env
```

Edit `.env`: set `COOKIE_VALIDATION_KEY` to a random string (required for web app). For Docker, defaults for DB and Redis are fine (DB_HOST=db, REDIS_HOST=redis are used inside containers).

### 2. Build and start

```bash
docker compose build
docker compose up -d
```

App: **http://localhost:8048** (nginx)  
phpMyAdmin: **http://localhost:8028**

### 3. Composer (inside Docker)

Install or update dependencies inside the app container:

```bash
docker compose exec app composer install
# or
docker compose exec app composer update
```

### 4. Database migrations

```bash
docker compose exec app php yii migrate
```

### 5. Queue worker (background jobs)

The `queue` service runs the listener. Ensure it is up:

```bash
docker compose up -d queue
```

To run the queue worker manually (e.g. one-off):

```bash
docker compose exec app php yii queue/listen --verbose
```

---

## Useful commands

| Command | Description |
|--------|-------------|
| `php yii migrate` | Run DB migrations |
| `php yii queue/listen` | Start queue worker (processes jobs) |
| `php yii queue/clear` | Clear queue (if supported by driver) |

---

## Possible issues

### Build failed on first run

If the initial build did not complete successfully, run build and start again:

```bash
docker compose up -d --build
```

### Permission errors (e.g. "directory is not writable")

The web process (php-fpm) must be able to write to `runtime/` and `web/assets/`. If you see errors like *"The directory is not writable by the Web process: .../web/assets"*, fix permissions on the host:

```bash
mkdir -p runtime web/assets
chmod -R 777 runtime web/assets
```

Then restart the app container:

```bash
docker compose restart app
```

(The image’s entrypoint also sets these permissions at container start; if the problem persists, use the commands above.)

---

## Environment variables

All sensitive and environment-specific values are read from `.env` (see `.env.example`).

| Variable | Description | Default (example) |
|----------|-------------|-------------------|
| `YII_DEBUG` | Debug mode (0/1) | 1 |
| `YII_ENV` | Environment (dev/prod/test) | dev |
| `COOKIE_VALIDATION_KEY` | Secret key for cookies | (required) |
| `DB_HOST` | Database host | localhost / db (Docker) |
| `DB_PORT` | Database port | 3306 |
| `DB_DATABASE` | Database name | yii_db |
| `DB_USERNAME` | Database user | short |
| `DB_PASSWORD` | Database password | password |
| `REDIS_HOST` | Redis host | 127.0.0.1 / redis (Docker) |
| `REDIS_PORT` | Redis port | 6379 |

Config files that use env: `config/db.php` (DB_*), `config/web.php` (COOKIE_VALIDATION_KEY), `config/console.php` and `config/web.php` (REDIS_*).

---


## Directory structure

```
assets/          asset bundles
commands/        console commands (queue, url)
config/          configuration (web, console, db, params)
controllers/     web controllers (site, url, statistics, redirect)
Enums/           enums (e.g. Status)
jobs/            queue jobs (e.g. RecordUrlStatisticJob)
models/          ActiveRecord models
Services/        application services
Repositories/    data access
views/           view files
web/             entry script and public assets
```

---

<p align="center">
    <a href="https://www.yiiframework.com/" target="_blank">
        <img src="https://avatars0.githubusercontent.com/u/993323" height="100px">
    </a>
    <br>
    Based on <a href="https://www.yiiframework.com/">Yii 2</a> Basic Project Template.
</p>
