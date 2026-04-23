# Deployment Guide

This document explains how to safely deploy the Parimala Hospital website to the live server using cPanel Git Version Control.

## Deployment Setup

The project is deployed through:

- GitHub repository
- cPanel Git Version Control
- cPanel deployment configuration via `.cpanel.yml`

### Repository Clone Path in cPanel

```text
/home3/parimala/repositories/parimalahospital.in
```

### Live Website Path

```text
/home3/parimala/public_html
```

## Deployment Workflow

### 1. Make changes locally

Work on the local project copy and test it before pushing.

Recommended checks:

- verify homepage
- verify key internal pages
- verify assets such as logo, favicon, hero image, and hospital photos
- check responsive layout where possible

### 2. Commit locally

Example:

```bash
git add .
git commit -m "Describe the change clearly"
```

### 3. Push to GitHub

```bash
git push origin main
```

### 4. Pull latest changes in cPanel

In cPanel:

1. Open **Git Version Control**
2. Open the `parimalahospital.in` repository
3. Go to **Pull or Deploy**
4. Click **Update from Remote**

This fetches the latest commit from GitHub into the cPanel-managed repository.

### 5. Deploy to live site

After pull completes:

1. Click **Deploy HEAD Commit**

This copies project files into:

```text
/home3/parimala/public_html
```

## Current `.cpanel.yml`

The project uses explicit copy commands for safer deployment:

```yaml
---
deployment:
  tasks:
    - export DEPLOYPATH=/home3/parimala/public_html
    - /bin/cp -R assets "${DEPLOYPATH}"
    - /bin/cp -R includes "${DEPLOYPATH}"
    - /bin/cp about.php "${DEPLOYPATH}"
    - /bin/cp contact.php "${DEPLOYPATH}"
    - /bin/cp doctors.php "${DEPLOYPATH}"
    - /bin/cp facilities.php "${DEPLOYPATH}"
    - /bin/cp index.php "${DEPLOYPATH}"
    - /bin/cp insurance.php "${DEPLOYPATH}"
    - /bin/cp manifest.json "${DEPLOYPATH}"
    - /bin/cp README.md "${DEPLOYPATH}"
    - /bin/cp FUTURE_PLANS.md "${DEPLOYPATH}"
    - /bin/cp CHANGELOG.md "${DEPLOYPATH}"
    - /bin/cp DEPLOYMENT.md "${DEPLOYPATH}"
    - /bin/cp service-worker.js "${DEPLOYPATH}"
    - /bin/cp services.php "${DEPLOYPATH}"
```

## Important Note About New Files

If you add a new root-level file later, update `.cpanel.yml` as well.

Examples:

- `gallery.php`
- `robots.txt`
- `sitemap.xml`
- `team.php`

If the file is not listed in `.cpanel.yml`, cPanel deployment will not copy it to `public_html`.

## Pre-Deployment Checklist

Before pushing:

- test the website locally
- review changed files
- confirm no accidental assets or temp files are included
- update `.cpanel.yml` if new deployable files were added

Before clicking deploy in cPanel:

- confirm latest commit is on GitHub
- click **Update from Remote**
- confirm the latest commit appears in cPanel

## Post-Deployment Checklist

After deployment:

- open the live homepage
- verify CSS and JS load correctly
- verify images load correctly
- verify navbar logo and favicon
- check About, Services, Doctors, Facilities, Insurance, and Contact pages
- hard refresh browser if assets appear stale

## Rollback Advice

Before large changes, create a backup of `public_html`.

Recommended safe rollback options:

- create a ZIP backup from File Manager
- redeploy a previously known-good commit
- restore a backup if deployment introduces major issues

## Best Practices

- edit code locally first
- keep GitHub as the source of truth
- avoid editing deployed files directly in `public_html`
- avoid editing `.cpanel.yml` directly in cPanel unless absolutely necessary
- commit deployment config changes to GitHub so local and server stay in sync

## Suggested Release Process

For important releases:

1. update changelog
2. review README if needed
3. commit changes
4. push to GitHub
5. pull in cPanel
6. deploy
7. test live site

## Project References

- [README.md](C:/xampp/htdocs/parimalahospital.in/README.md)
- [CHANGELOG.md](C:/xampp/htdocs/parimalahospital.in/CHANGELOG.md)
- [FUTURE_PLANS.md](C:/xampp/htdocs/parimalahospital.in/FUTURE_PLANS.md)
