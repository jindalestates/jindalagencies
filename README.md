# Jindal Agencies — WordPress theme

Custom theme for [jindalagencies.co.in](https://jindalagencies.co.in/). No page builder. The front end is React (the copy bundled with WordPress); PHP only supplies content and handles the form.

**Requirements:** WordPress 6.5+, PHP 8.1+.

## Deploy

Clone straight into the site's themes folder:

```bash
cd wp-content/themes
git clone https://github.com/jindalestates/jindalagencies.git jindal
```

Update later with `git -C wp-content/themes/jindal pull`.

Without SSH: download the ZIP from GitHub and upload it under **Appearance → Themes → Add New → Upload Theme**.

Then activate **Jindal Agencies** (back up the site first) and test the enquiry form.

## Development

```bash
npm install
npm run build   # or: npm run watch
```

Source is in `src/`. The built file `assets/build/app.js` is committed, so the server needs no Node. Rebuild and commit it after changing anything in `src/`.

Pages are drawn in the browser, so visitors and crawlers need JavaScript to see the full content.

## What the theme expects

This repository holds the theme only. It is made for the existing Jindal Agencies WordPress site:

- Images are loaded from the media library by attachment ID (see `inc/data.php`).
- Page templates match existing page slugs: `about-us`, `about-us/clients-testimonials`, `our-services`, `amc-support`, `why-choose-jindal-agencies`, `contact`, and the service pages under `our-services`.

On an empty WordPress install, create those pages and update the image IDs.

## Editing content

Text, services, testimonials, client logos and contact details are in `inc/data.php`.
