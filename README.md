# SentryDesk Endpoint Guardian

Minimal PHP dashboard scaffold for an air-gapped endpoint operations center.

## Run locally

```bash
php -S 0.0.0.0:8000 -t public public/router.php
```

## Docker

```bash
docker build -t sentrydesk .
docker run --rm -p 8000:8000 sentrydesk
```

## Notes

- The app seeds a local JSON data store on first run under `storage/runtime/database.json`.
- Role and department scope are controlled from the sidebar.
- The dashboard auto-refreshes every 60 seconds from the local API.

