# YBT Digital — Database Schema

## Overview
This document describes the core tables and relationships used in the YBT Digital platform.

## Tables (summary)
- `users`: Registered users and admins.
- `categories`: Product categories.
- `products`: Product metadata and pricing.
- `product_files`: One-to-many product to files relationship (supports multiple assets per product).
- `orders`: Purchase transactions (one per checkout flow).
- `order_items`: Items associated with an order.
- `payments`: Payment gateway events and payloads.
- `downloads`: Generated signed download tokens and usage tracking.
- `admin_logs`: Admin actions for auditing.

## Key Design Notes
- Prices stored in cents (integer) to avoid precision issues.
- Files should be stored outside webroot; `product_files.path` stores path reference.
- Download links are implemented via time-limited tokens stored in `downloads`.
- Use JSON `payload` for storing gateway responses to support multiple gateways.

## ER Overview (text)

users (1) --- (N) orders
products (1) --- (N) product_files
orders (1) --- (N) order_items --- (N) products
orders (1) --- (N) payments
orders (1) --- (N) downloads

## Security Recommendations
- Store files outside `public/` and serve via `download.php?token=...` endpoint after token validation.
- On payment webhook, verify the signature and confirm payment status before generating downloads.

## Migration
A SQL migration script exists at `scripts/001_create_schema.sql`.

---
If you'd like, I can generate an ER diagram SVG or a migration script per environment (dev/staging/prod).