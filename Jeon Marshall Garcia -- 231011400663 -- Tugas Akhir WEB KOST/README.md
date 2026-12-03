# Kost Rempoa

PHP/MySQL rental-room management app. Local development uses PHP, `mysqli`, and MySQL. Import `db_kost.sql` into the local database before opening `index.php`.

## Vercel

The project uses Vercel's Container Runtime with FrankenPHP. Set the Vercel project root directory to this folder; the `Dockerfile` and `Caddyfile` are at its root.

The production deployment requires an external MySQL database and these Vercel environment variables:

- `DB_HOST`
- `DB_PORT`
- `DB_NAME`
- `DB_USER`
- `DB_PASSWORD`
- `DB_SSL_CA_PATH` (optional; defaults to `config/tidb-ca.pem`)
- `APP_AUTH_USER`
- `APP_AUTH_PASSWORD`

The app requires HTTP Basic authentication in production. Set a strong, unique username and password directly in Vercel's environment settings. Do not commit secrets or `.env` files.

Public MySQL endpoints must use TLS. For TiDB Cloud, download its public CA certificate to `config/tidb-ca.pem`, or set `DB_SSL_CA_PATH` to the certificate path inside the container.
