# Authentication Flow — YBT Digital

## Overview
This document explains the registration, verification, login, and password reset flows.

1. Registration:
   - User POSTs email + password.
   - Server creates user with `is_verified = 0` and password_hash using `password_hash()`.
   - Create an `email_verifications` token (random, HMAC or random bytes) with expiry (e.g., 24h).
   - Send verification email with link: /auth/verify?token=...

2. Email verification:
   - User visits link; server validates token and expiry, sets `is_verified = 1` and marks token used.

3. Login:
   - User POSTs email + password. If password matches and is_verified = 1, create session.
   - Use PHP sessions, optionally persist sessions to `sessions` table for stronger controls.
   - Implement brute-force protection & rate-limiting.

4. Password reset:
   - User requests reset with email; create password_resets token with short expiry (1h), send email.
   - User visits link and sets new password after token validation.

Security notes:
- Always use prepared statements and validate inputs.
- Use HTTPS and secure cookies (HttpOnly, Secure flags).
- Verify mailbox ownership via verification link before allowing purchases.

Next step: implement controller methods and add unit tests for the flows.
