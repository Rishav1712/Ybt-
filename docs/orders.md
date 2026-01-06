# Admin Order Management

This document describes the admin order management features and refund workflow implemented.

- Admin endpoint: `/admin/orders` — list orders
- View order: `/admin/order/view?id={order_id}` — view items, payments, and download tokens
- Refund action: POST `/admin/order/refund` with `order_id` will attempt to refund via the payment gateway (Stripe) if available, else mark DB as refunded.

Notes:
- Refunds are recorded in `payments` (`status = refunded`) and `orders` (`payment_status = refunded`).
- Admin actions are logged in `admin_logs` (action_type = 'refund').
- Further work: implement partial refunds, refund reason, and exportable reports.
