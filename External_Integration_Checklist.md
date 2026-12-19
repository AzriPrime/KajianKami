# External Integration Checklist — configuration only

**18 Desember 2026 WITA.** No secret is stored here. No external application data transfer, public endpoint, production email, remote CI or deployment was performed. Elephant retains PostgreSQL 18 local, Docker Media Volume, Cloudflare R2, age and rclone; Neon is excluded.

| Integration | Local readiness | Elephant must provide/decide before activation |
|---|---|---|
| GitHub Actions | `.github/workflows/wave0-foundation.yml` prepares isolated Compose, Pest, Playwright and dependency audits; local equivalents passed | Approved Git remote/repository, branch/reviewer policy and explicit commit/push authorization; CI runner/secrets policy |
| Cloudflare Tunnel | `ops/cloudflared/config.yml.example` is a placeholder; web stays on loopback, DB internal | Approved hostname/domain and tunnel ID, private credentials file/token, origin/TLS/proxy/cookie policy, go-live approval after E-04; install `cloudflared` on the chosen host |
| Cloudflare R2 | `age` and `rclone` available in WSL; encrypted backup/restore to a local rclone path passed | R2 account endpoint, private bucket name, least-privilege scoped access key pair, remote name/path, encryption key custody, approved retention/deletion/RPO/RTO/schedule and remote restore rehearsal |
| Resend | Development uses local/log mail; Fortify flows verified with synthetic accounts | Verified sending domain, approved sender address, production credential via private environment, provider/SMTP settings, rate/deliverability policy and synthetic production-path test approval |
| Uptime Kuma | Healthy loopback container and persistent local volume; Elephant completed admin setup; `KajianKami local /up` HTTP monitor returned Up/200 OK | Alert recipient and notification policy if alerts are desired. No public exposure of port 3001. |
| systemd timer | Service template exists, timer contains an unexpanded schedule placeholder and is not installed | Elephant-approved schedule, retention, operator/service account, backup destination and recovery objectives before installation/enabling |

Do not place secrets in Git, logs, screenshots, tickets, or these checklists. E-04 privacy, E-06 final design/NFR/UAT, and E-07 release governance remain open gates. Actual external integration tests require the relevant credentials and explicit authorization to send synthetic data.
