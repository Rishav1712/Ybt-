# Testing and Environment Setup

Quick steps to prepare the local environment for running tests and the E2E script.

Prerequisites
- PHP CLI with pdo_mysql enabled
- MySQL server running and accessible
- Database and user created for the app
- `config/config.php` populated (copy `config/config.example.php` -> `config/config.php`)
- `storage/` directories writable (e.g., `storage/products`)
- Optional: Composer deps installed (`composer install`) for Stripe/PHPMailer support

Enable PDO MySQL (Windows/XAMPP)
1. Edit your `php.ini` used by the CLI (run `php --ini` to find it).
2. Uncomment or add the line: `extension=pdo_mysql`.
3. Restart Apache / PHP-FPM or your CLI session.
4. Verify with `php -m` that `pdo_mysql` appears in the list.

Database migrations
- Apply SQL files in `scripts/` to your configured database. Example using mysql client:

  mysql -u youruser -p yourdb < scripts/001_create_schema.sql
  mysql -u youruser -p yourdb < scripts/002_create_auth_tables.sql

Or use a GUI (phpMyAdmin) to run the scripts.

Running tests
- Unit-style scripts:
  php tests/tests_validator.php

- E2E script (requires DB and config):
  php tests/e2e_purchase_test.php

If tests fail due to missing env (e.g., PDO driver, DB credentials), follow the steps above and re-run.

CI / Automation
- Add a CI job that sets up a MySQL service, runs migrations, and executes test scripts.

Notes
- The E2E test will attempt to create users/products and simulate a Stripe webhook; make sure the configured DB is a test database.
- Keep secrets out of version control (use environment variables or a local `config/config.php` not tracked in git).

Helper script: `scripts/create_db.php`
- You can use the helper to create the DB and app user and optionally run migrations.
- Example:
  php scripts/create_db.php --host=127.0.0.1 --root-user=root --root-pass="" --db=ybt_dev --app-user=ybt --app-pass=yourpassword --migrate --sql-dir="scripts"
- Notes: The script connects with the root credentials you provide and executes `CREATE DATABASE`, `CREATE USER`, `GRANT` and (optionally) applies `.sql` migration files from the given `--sql-dir`.
- Security: passing passwords on the command line makes them visible to system process listings; prefer using root account with no password on local dev or run the commands interactively where possible.
