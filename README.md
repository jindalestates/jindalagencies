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

## Security and privacy (built in)

- Hides the WordPress version and admin user names (REST user list, `?author=` lookups, oEmbed), disables XML-RPC and the admin file editor, and sends browser security headers. Turn off with `add_filter( 'jindal_harden', '__return_false' );`.
- Creates **Privacy Policy** and **Disclaimer** pages the first time an administrator opens the dashboard, if they don't exist (WordPress's unpublished default privacy template is filled in and published). They are normal pages afterwards: edit them under **Pages**; the theme never overwrites published pages. Have them reviewed by your legal adviser.
- `.htaccess` blocks downloads of development files (`src/`, `*.json`, `*.md`) on Apache hosts.

## Enquiry form and email

Each submission is emailed to the business address (`inc/data.php` → `email`, or the `jindal_enquiry_recipient` filter) as a formatted message with the visitor as Reply-To, and is also saved under **Enquiries** in the WordPress admin, so nothing is lost if mail fails.

WordPress's default mail often lands in spam. For reliable delivery either install an SMTP plugin, or add this to `wp-config.php` (above the "stop editing" line) using a mailbox on the company domain:

```php
define( 'JINDAL_SMTP_HOST', 'smtp.example.com' );
define( 'JINDAL_SMTP_PORT', 587 );
define( 'JINDAL_SMTP_SECURE', 'tls' );        // 'tls', 'ssl' or ''
define( 'JINDAL_SMTP_USER', 'enquiries@example.com' );
define( 'JINDAL_SMTP_PASS', 'the-mailbox-password' );
```

After deploying, submit a test enquiry and check the inbox (and spam folder).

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
