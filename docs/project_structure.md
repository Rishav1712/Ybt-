# Project Structure — YBT Digital (Core PHP)

Recommended layout:

- public/                # Webroot
  - index.php            # Front controller
  - assets/
  - download.php         # Signed download handler
- app/
  - controllers/
  - models/
  - views/
  - services/            # payment, storage, token generator
  - middlewares/         # auth, admin
- config/
  - config.php           # DB, keys, env flags
- storage/
  - products/            # product files (keep outside public/)
- scripts/
  - 001_create_schema.sql
- tests/
- logs/
- docs/

Notes:
- Keep secret keys in environment variables or `config.local.php` outside VCS.
- Use a lightweight router for clean URLs or implement simple front-controller dispatch.
- Use prepared statements (PDO) and a small DB wrapper for transactions.

Next: I can scaffold a minimal repository with example controller and a secure download handler implementation.