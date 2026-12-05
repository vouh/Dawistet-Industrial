# Sign in & email codes

## First sign-in (temporary password)

When a super admin creates your account, they set a **temporary password** and can copy a message with the sign-in URL, your email, and that password.

1. Open the admin sign-in page.
2. Sign in with your email and the temporary password.
3. You are taken straight to **Choose a new password** (no email code on this first step).
4. Pick a strong password (8+ characters, mixed case, number, and symbol). You cannot reuse the temporary one.
5. After that, every sign-in uses the email code flow below.

## Everyday sign-in

1. Email + password on `/admin/login`.
2. Check your inbox for a **6-digit code** (valid for about 10 minutes).
3. Enter the code on the verify screen.

You can request a new code from the verify screen if the first one expired (rate limits apply).

## Security notes

- You are signed out after **30 minutes** without activity, and when you close the browser (reopened tabs ask you to sign in again).
- After several failed attempts from the same IP, sign-in is locked briefly.
- Suspended accounts cannot sign in until a super admin unsuspends them.
- Never share your personal password. Temporary passwords are only for first access or resets.
