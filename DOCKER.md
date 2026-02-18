# Moodle Docker Setup

## 1) Prepare env file

```bash
cp .env.example .env
```

Edit `.env` and set strong DB passwords.

## 2) Start containers

```bash
docker compose up -d --build
```

## 3) Open Moodle installer

Open:

```text
http://localhost:8080
```

If you changed `MOODLE_HTTP_PORT`, use that port.

Database settings are auto-written to `config.php` from `.env` defaults when missing.
If you run installer manually, use:

- Database type: `MariaDB`
- Database host: value of `DB_HOST` (default `db`)
- Database name: value of `DB_NAME`
- Database user: value of `DB_USER`
- Database password: value of `DB_PASSWORD`

Moodle data directory inside container:

- `/var/www/moodledata`

## 4) Cron

Cron is already running in `cron` service and executes every 60 seconds.

## 5) Useful commands

```bash
docker compose ps
docker compose logs -f web
docker compose logs -f cron
docker compose down
```
