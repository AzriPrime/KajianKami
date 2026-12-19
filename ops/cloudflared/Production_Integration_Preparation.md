# Production integration preparation — no activation

Elephant keeps PostgreSQL 18 and Docker Media Volume local, with Cloudflare Tunnel for the approved HTTPS ingress, Cloudflare R2 for encrypted backup objects, age encryption, rclone transfer, and Resend for production mail. No Neon migration. E-04 privacy and public release remain blocked; no credential or application data has been sent to these services.

- **Tunnel:** `config.yml.example` has placeholder tunnel ID, credentials file, and hostname. Keep the private tunnel JSON outside Git. Before activation, verify approved hostname, HTTPS/proxy trust, secure cookies, authenticated routes, and that DB/monitoring ports remain private.
- **R2:** configure a private rclone S3-compatible remote outside Git using the account endpoint and scoped credentials supplied later. `RCLONE_REMOTE` points to the encrypted backup destination. Rehearse upload, listing, download and isolated restore with synthetic data before production use. Do not enable retention deletion until E-04/E-07 decides it.
- **Resend:** provide production SMTP or supported API credentials through a private environment file, not `.env.example` values. Keep development `MAIL_MAILER=log` until synthetic email verification and deliverability tests are approved. Never send identity documents through mail.
- **GitHub Actions:** `.github/workflows/wave0-foundation.yml` is ready for a private remote to run isolated Composer/Pest, npm audit, and Playwright checks. It has not run remotely because there is no approved commit/push/remote.
