# Deployment (Docker + CI)

This document shows how to run the app locally in Docker and how CI is configured to run tests.

Prerequisites
- Docker & Docker Compose installed
- Optional: `mysql` client for running migrations locally

Quickstart (local Docker)
1. Copy `.env.docker.example` to `.env` and update values for DB and secrets.
2. Build and start the stack:

   docker-compose up --build -d

3. Wait for MySQL to be ready, then enter the app container and run migrations (if not auto-run):

   docker-compose exec app sh -c "php scripts/create_db.php --host=db --root-user=root --root-pass=\"$DB_ROOT_PASS\" --db=$DB_NAME --app-user=$DB_USER --app-pass=$DB_PASS --migrate --sql-dir=scripts"

4. Visit http://localhost:8080

Mail testing (MailHog)
- MailHog UI is available at http://localhost:8025 (SMTP host: mailhog:1025). The Docker setup includes MailHog for local email capture.

CI (GitHub Actions)
- The `ci.yml` workflow performs the following:
  - Starts a MySQL 8 service
  - Runs composer install
  - Applies migrations to a test database
  - Runs validator unit tests and e2e test script

Publishing Docker images to GHCR
- The CI workflow also builds and publishes Docker images to GitHub Container Registry (GHCR) when changes are pushed to `main`.
- Images are pushed as:
  - `ghcr.io/<your-org>/ybt-digital:latest`
  - `ghcr.io/<your-org>/ybt-digital:<commit-sha>`
- You can pull and run the published image on any host:
  docker pull ghcr.io/<your-org>/ybt-digital:latest
  docker run -d -p 8080:80 --env-file .env ghcr.io/<your-org>/ybt-digital:latest

Notes & permissions
- The workflow uses the repository `GITHUB_TOKEN` to authenticate to GHCR. For org-level policies or cross-repo publishing you may need a PAT with `write:packages` scope and set it as a repo secret named `CR_PAT` and update the workflow to use it.

Using a Personal Access Token (recommended for some orgs)
- If your organization requires a PAT to publish packages to GHCR, create a PAT with the `write:packages` scope (also `read:packages` if needed).
- Add the PAT to the repository's Secrets as `CR_PAT` (Repository Settings → Secrets → Actions → New repository secret).
- The CI workflow will use `secrets.CR_PAT` when present; otherwise it falls back to `GITHUB_TOKEN` automatically.

Notes & production readiness
- This setup is **for staging / dev**. For production:
  - Use an orchestrator (Kubernetes / cloud-managed DB) or a VPS and run containers with proper secrets management.
  - Ensure `config/config.php` is created from environment variables and secrets are not in source control.
  - Use strong, rotated credentials and configure TLS for web-facing services.

Security & Cleanup
- Keep `storage/` outside the web root or ensure it is not publicly served.
- Add backups for the DB and storage volume.

