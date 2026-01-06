# Demo guide — YBT Digital

This file describes how to demo the site locally (what we added for client presentation).

Quick links (local host):
- Home: http://localhost:8080
- Products: http://localhost:8080/products
- Demo product: http://localhost:8080/product/demo-product
- Login: http://localhost:8080/auth/login
- Admin (after login): http://localhost:8080/admin/products
- Adminer (DB UI): http://localhost:8081
- MailHog (email UI): http://localhost:8025

Demo credentials (created by seeder):
- Admin: admin@example.com / Password123!

Added demo features:
- Modern responsive CSS (`assets/css/style.css`) and placeholder images (`assets/images/`)
- Enhanced homepage with hero and feature cards
- Improved product detail layout and gallery placeholder
- Sample downloadable file attached to the demo product and a valid download token created for an example order (see scripts/show_downloads.php)

To recreate assets locally:
1. Start stack: `docker compose up -d --build`
2. If you need to create demo data: `docker compose exec app php scripts/seed_demo.php`
3. To create a demo download for an order: `docker compose exec app php scripts/create_demo_download.php <order_id> <product_id>`
4. Show current downloads: `docker compose exec app php scripts/show_downloads.php`

Notes:
- The public download link will be in the format `http://localhost:8080/download?token=...`.
- For production use, configure `app.base_url` to your public URL and enable `stripe` settings for payments.
