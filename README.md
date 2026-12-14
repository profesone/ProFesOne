# profesone.com

Public site for ProFesOne / 500 Lines Media. PHP, no database, no build step. DreamHost should use `website/` as the document root for www.profesone.com.

## Pages

- Home — what the site is
- Projects — each comic, a sample panel, a short description, and where to read it
- Appearances — upcoming dates with Google, Outlook, and Apple Calendar links
- About — shelves (PageSlam, Radiation Effect, Patreon)
- Contact — form that emails `profesone@500lines.com`, plus a mailto link

Edit projects in `website/includes/projects.php`. Edit dates in `website/includes/appearances.php`.

## Contact mail

DreamHost `mail()` sends the form. Copy `website/config.example.php` to `website/config.php` on the server if you need a different address. `config.php` is gitignored and excluded from deploy, so a server copy is not overwritten.

The form uses a session token, a hidden honeypot, a three-second minimum, and strips newlines from mail headers.

## Deploy on push to main

`.github/workflows/deploy.yml` rsyncs `website/` over SSH when `main` is pushed. Add these repository secrets (Settings → Secrets and variables → Actions):

| Secret | Example |
|---|---|
| `DREAMHOST_SSH_KEY` | Private key whose public half is in DreamHost SSH keys |
| `DREAMHOST_HOST` | Server hostname from the DreamHost panel |
| `DREAMHOST_USER` | Shell user for the domain |
| `DREAMHOST_PATH` | Absolute path of the domain directory, often `/home/USER/profesone.com/` |

In the DreamHost panel, set the web directory for profesone.com to that folder so `index.php` is at the docroot. Enable SSH for the user. Until the four secrets exist, the workflow fails and nothing is uploaded.

Do not commit `website/config.php`.
