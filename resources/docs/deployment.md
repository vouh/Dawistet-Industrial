# Deployment — Hostinger + GitHub Actions

Dawistet Industrial — website and admin dashboard
Live: **https://dawistetindustrial.com** on Hostinger shared hosting (PHP 8.3, MariaDB 11.8)
Pipeline: `.github/workflows/deploy.yml` on `vouh/Dawistet-Industrial`

A push to `main` runs the tests, builds the CSS/JS on GitHub, copies the changed files to Hostinger over SSH, installs PHP packages, migrates the database and refreshes Laravel's caches. Nobody needs to log in to the server.

---

## 1. How it works

```mermaid
flowchart LR
    A[git push main] --> B[test<br/>PHPUnit on MySQL 8]
    B --> C[deploy<br/>npm run build]
    C --> D[rsync changed files<br/>over SSH]
    D --> E[composer install<br/>migrate · optimize]
    E --> F[check /, /products,<br/>/admin/login return 200]
```

Pull requests into `main` run only the `test` job.

### Server layout

```
/home/u614137255/
├── laravel/                          ← the app
│   ├── .env                          ← production settings (server only, never in Git)
│   ├── storage/                      ← logs, uploaded product images (server only)
│   ├── vendor/                       ← installed by composer on the server
│   └── public/
│       └── storage -> ../storage/app/public
└── domains/dawistetindustrial.com/public_html -> /home/u614137255/laravel/public
```

The pipeline never overwrites or deletes `.env`, `storage/`, `vendor/`, `bootstrap/cache/` or `public/storage`. Everything else in `~/laravel` mirrors the `main` branch: a file deleted from Git is deleted from the server on the next deploy.

> Anything the site shows must be committed to Git, including images in `public/images/`. A file that exists only on the server is removed by the next deploy (except the folders listed above).

---

## 2. One-time setup

### 2.1 SSH key (done)

A deploy key was created on the developer PC at `~/.ssh/dawistet_deploy` and its public half added in hPanel → **Advanced → SSH Access → SSH keys**. The same key is used by GitHub Actions.

Local shortcut in `~/.ssh/config`:

```sshconfig
Host dawistet
    HostName 147.93.17.179
    Port 65002
    User u614137255
    IdentityFile ~/.ssh/dawistet_deploy
    IdentitiesOnly yes
```

`ssh dawistet` logs in without a password.

### 2.2 GitHub secrets

GitHub → repository → **Settings → Secrets and variables → Actions → New repository secret**:

| Secret | Value |
| --- | --- |
| `SSH_PRIVATE_KEY` | the whole contents of `C:\Users\User\.ssh\dawistet_deploy` (including the `BEGIN` and `END` lines) |
| `SSH_KNOWN_HOSTS` | `[147.93.17.179]:65002 ssh-ed25519 …` — the line from `ssh-keyscan -p 65002 -t ed25519 147.93.17.179` |

The server address, port, user and folder are not secret and live at the top of `deploy.yml`.

### 2.3 GitHub environment

**Settings → Environments → New environment → `production`**. Optionally add a required reviewer so each deploy waits for approval.

### 2.4 Production `.env`

Lives only on the server at `~/laravel/.env`. Edit with `ssh dawistet`, `cd ~/laravel`, `nano .env`, then run `php artisan optimize:clear && php artisan optimize`.

```ini
APP_NAME="Dawistet Industrial"
APP_ENV=production
APP_DEBUG=false
APP_KEY=base64:…                 # never change after launch
APP_URL=https://dawistetindustrial.com

LOG_CHANNEL=daily
LOG_LEVEL=warning

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=u614137255_dawistet
DB_USERNAME=u614137255_dawistet
DB_PASSWORD=…

SESSION_DRIVER=database
SESSION_SECURE_COOKIE=true
CACHE_STORE=database
QUEUE_CONNECTION=sync

RESEND_API_KEY=re_…              # one "=", no spaces
RESEND_FROM_EMAIL="Name <address@verified-domain>"
```

---

## 3. Day-to-day

```bash
git checkout main
git merge --no-ff features
git push origin main            # tests, then deploys
```

Watch it in GitHub → **Actions**. Redeploy without a code change: **Actions → Test and deploy → Run workflow**.

While the deploy runs (about a minute) visitors see Laravel's maintenance page; it switches back on its own, even if a step fails.

If a page still looks old afterwards, clear Hostinger's cache: hPanel → website dashboard → **Cache → Clear cache**.

---

## 4. Rollback

Revert the bad commit and push; the pipeline deploys the previous code:

```bash
git revert <commit>
git push origin main
```

If the bad commit ran a migration, undo it first on the server: `ssh dawistet`, `cd ~/laravel`, `php artisan migrate:rollback --step=1 --force`.

---

## 5. Hostinger quirks

| Quirk | Effect | Handled by |
| --- | --- | --- |
| PHP `symlink` and `exec` are disabled | `php artisan storage:link` fails with `Call to undefined function exec()` | Pipeline creates the link with `ln -s ../storage/app/public public/storage` |
| No Node.js on the server | Can't run `npm run build` there | CSS/JS are built on GitHub and uploaded |
| Hostinger CDN caches pages | An old page can show after a change | hPanel → **Cache → Clear cache** |
| SSH port is `65002` | Port 22 doesn't work | Set in `deploy.yml` and `~/.ssh/config` |

---

## 6. Troubleshooting

| Symptom | Likely cause | Fix |
| --- | --- | --- |
| `Permission denied (publickey)` in Actions | `SSH_PRIVATE_KEY` missing or pasted incompletely | Re-paste the whole key file, including `BEGIN`/`END` lines |
| `Host key verification failed` | `SSH_KNOWN_HOSTS` missing or wrong | Re-run `ssh-keyscan -p 65002 -t ed25519 147.93.17.179` and update the secret |
| `test` job fails | A test broke | Open the job log in Actions; nothing was deployed |
| "Check the site" step fails | The site errors after deploy | `ssh dawistet`, `tail -50 ~/laravel/storage/logs/laravel-*.log` |
| Emails fail: "API key is invalid" | Wrong `RESEND_API_KEY` in `.env` | Fix the line, then `php artisan optimize:clear && php artisan optimize` |
| Product images 404 | `public/storage` link missing | `ln -s ../storage/app/public ~/laravel/public/storage` |

---

## 7. Backups

The database and `~/laravel/storage/app/public/` (uploaded images) exist only on the server. Hostinger takes daily backups (hPanel → **Files → Backups**); download one before risky changes.
