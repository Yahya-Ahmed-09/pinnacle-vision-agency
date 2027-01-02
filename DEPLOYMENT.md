# Deployment pipeline (GitHub -> hosting)

Push to `main` and the site deploys itself. No manual upload.

```
local code --git push--> GitHub --GitHub Actions (rsync over SSH)--> hosting
```

The workflow is `.github/workflows/deploy.yml`. It is hosting-independent:
the server details live in GitHub **environment secrets**, so moving from
alwaysdata (test) to paid hosting (live) means changing secrets, not code.

## One-time setup: staging (alwaysdata)

1. Create a deploy SSH key on your computer:
   `ssh-keygen -t ed25519 -f deploy_key -C "github-actions-deploy"`
   This makes `deploy_key` (private) and `deploy_key.pub` (public).
2. alwaysdata panel -> **Remote access > SSH/SFTP**: enable the SSH user and
   add the **public** key (`deploy_key.pub` contents).
3. GitHub repo -> **Settings > Environments** -> create `staging`.
   Add these environment secrets:
   | Secret | Value for alwaysdata |
   |---|---|
   | `DEPLOY_HOST` | `ssh-<your-account>.alwaysdata.net` |
   | `DEPLOY_USER` | your alwaysdata account name |
   | `DEPLOY_PATH` | site root from panel **Web > Sites**, e.g. `/home/<account>/www/` |
   | `DEPLOY_SSH_KEY` | full contents of the **private** `deploy_key` file |
   | `DEPLOY_PORT` | `22` (optional) |
4. Push to `main`. Watch it run under the repo's **Actions** tab.

## Later: production (paid hosting)

1. Create a second GitHub environment named `production` with the same five
   secret names, filled with the new hosting's SSH details
   (add the same public key to that hosting, or make a second key pair).
2. Deploy live from **Actions > Deploy website > Run workflow > production**.
   Keeping production manual is deliberate: test on staging first, then ship.
   If you ever want push-to-main to go straight to production, change
   `'staging'` to `'production'` in the workflow's `environment:` line.

## Notes

- The repo root must be the website root (`index.php` at the top). If the
  site lives in a subfolder of the repo, change `./` in the rsync step to
  `./that-folder/`.
- `rsync --delete` makes the server match the repo exactly, including
  deletions. Anything only on the server (uploads, manual edits) will be
  removed on the next deploy, so keep everything in Git.
- The workflow lints every PHP file before deploying; a syntax error stops
  the deploy and the live site keeps the previous version.
- Never commit the private key or passwords to the repo. Secrets only.
- If a future host has no SSH/rsync (some cheap shared hosting), swap the
  rsync step for an FTP deploy action and FTP secrets; the rest stays.
