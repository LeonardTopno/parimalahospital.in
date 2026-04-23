# Parimala Hospital Website

Responsive multipage hospital website for Parimala Hospital / Parimala Health Care Services, built with PHP, HTML, CSS, JavaScript, and Bootstrap.

[GitHub Repository](https://github.com/LeonardTopno/parimalahospital.in)

## Overview

This project is a hospital brochure website designed to be:

- responsive across desktop, tablet, and mobile
- easier to maintain through separate PHP pages
- ready for gradual enhancement into a PWA or app-like experience
- simple to run locally with XAMPP

The site currently includes the following pages:

- Home
- About
- Services
- Doctors
- Facilities
- Insurance
- Contact

## Tech Stack

- PHP 8.x
- HTML5
- CSS3
- JavaScript
- Bootstrap 5.3
- XAMPP / Apache

## Local Development

1. Clone or copy the project into your XAMPP `htdocs` directory.
2. Start Apache using XAMPP Control Panel.
3. Open the site in your browser:

```text
http://localhost/parimalahospital.in
```

## Project Structure

```text
parimalahospital.in/
|-- index.php
|-- about.php
|-- services.php
|-- doctors.php
|-- facilities.php
|-- insurance.php
|-- contact.php
|-- manifest.json
|-- service-worker.js
|-- includes/
|   |-- data.php
|   |-- header.php
|   |-- footer.php
|   `-- page-hero.php
`-- assets/
    |-- css/
    |   `-- styles.css
    |-- js/
    |   `-- main.js
    |-- icon.svg
    `-- images/
```

## Key Files

- [index.php](C:/xampp/htdocs/parimalahospital.in/index.php)  
  Homepage layout and primary landing content.

- [includes/data.php](C:/xampp/htdocs/parimalahospital.in/includes/data.php)  
  Shared data for services, consultants, facilities, insurance partners, and common references.

- [includes/header.php](C:/xampp/htdocs/parimalahospital.in/includes/header.php)  
  Shared header, metadata, favicon links, and navigation.

- [includes/footer.php](C:/xampp/htdocs/parimalahospital.in/includes/footer.php)  
  Shared footer and mobile quick-action bar.

- [assets/css/styles.css](C:/xampp/htdocs/parimalahospital.in/assets/css/styles.css)  
  Main visual system, layout rules, responsiveness, and component styling.

- [assets/js/main.js](C:/xampp/htdocs/parimalahospital.in/assets/js/main.js)  
  Smooth scrolling behavior and service worker registration.

## Features

- Multipage PHP structure for easier maintenance
- Shared reusable header and footer
- Responsive navigation and layout
- Hospital-focused content sections
- Click-to-call, email, and map actions
- Contact/enquiry form UI
- Branded favicon and logo assets
- Basic PWA support through:
  - `manifest.json`
  - `service-worker.js`

## Branding and Media

Current branding assets include:

- navbar logo mark: `assets/images/parimala-mark.png`
- favicon assets:
  - `assets/images/favicon.ico`
  - `assets/images/favicon-32x32.png`
  - `assets/images/favicon-16x16.png`
  - `assets/images/apple-touch-icon.png`

Current homepage imagery includes:

- hero image: `assets/images/hero-reception-edited.png`
- hospital section image: `assets/images/Parimala Hospital Image 1200x798.webp`

There are also working and preview assets kept in `assets/images/` from branding and hero-image exploration.

## Content Management Notes

Most reusable hospital data is centralized in:

- `includes/data.php`

That file is the best place to update:

- services
- facilities
- consultants
- room types
- insurance / TPA partners

For page-specific wording and layout, update the individual page files such as:

- `index.php`
- `about.php`
- `services.php`
- `doctors.php`
- `facilities.php`
- `insurance.php`
- `contact.php`

## Screenshots

You can add project screenshots here later for a more polished GitHub presentation.

Suggested screenshots:

1. homepage hero
2. services page
3. doctors page
4. mobile responsive view

Example markdown:

```md
![Homepage](assets/images/screenshot-home.png)
```

## Favicon Notes

The favicon is generated from the cropped logo mark. If a browser continues to show an older tab icon, do a hard refresh or clear the browser favicon cache.

## Future Improvements

- connect the contact form to email or database storage
- add a lightweight CMS or admin-editable content source
- clean unused preview assets after design stabilizes
- improve SEO with page-specific meta descriptions and social preview tags
- add gallery, testimonials, and appointment workflow
- prepare API-backed flows for future mobile app integration

## Contributor Notes

- Keep shared content changes in `includes/data.php` where possible.
- Keep visual changes centralized in `assets/css/styles.css`.
- Prefer updating existing patterns instead of introducing a different structure page-by-page.
- Image explorations and alternates currently remain in the repo as working assets and backups.
