# Payment Integration — Stripe (scaffold)

This document describes how Stripe integration is scaffolded in the project.

1. Configure keys in `config/config.php` (copy from `config/config.example.php`):
   - `stripe.secret_key`
   - `stripe.publishable_key`
   - `stripe.webhook_secret`

2. Install dependencies (recommended):
   - composer require stripe/stripe-php phpmailer/phpmailer

3. The `PaymentService` handles creating PaymentIntents and processing webhooks.
   - Endpoint: POST `/webhook/stripe` (configured in `public/index.php`).
   - On `payment_intent.succeeded`, the service marks the payment and order as success, generates download tokens, and emails the buyer with per-product download links.

4. Checkout flow:
   - Buying a product creates an `orders` row and a `payments` row (status `initiated`).
   - If Stripe is configured, `createStripePaymentIntent` is called and a minimal `payment_page` view is shown with `client_secret`. Integrate Stripe.js on the client to confirm payment.

5. Testing webhooks:
   - Use the Stripe CLI to forward and send test events: `stripe listen --forward-to http://localhost/webhook/stripe`

6. Notes & next steps:
   - Add idempotency and robust retry handling for webhooks.
   - Add refund handling and admin UI to manage payment statuses.
