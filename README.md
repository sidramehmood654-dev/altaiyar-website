# AL TAIYAR UPVC & ALUMINIUM — Website

A full website with a database-backed admin dashboard, built for shared
hosting (PHP + MySQL — works on virtually any cPanel-style hosting account).

## What's included

- **Public site**: Home, About, Products (filterable by category), Gallery
  ("Our Work"), Contact (quote request form with WhatsApp/phone/email/map)
- **Admin dashboard** (`/admin`): login, quote request inbox, product
  manager, gallery manager, site settings (phone numbers, address, etc.)
- **Database**: MySQL schema for products, categories, gallery, quote
  requests, testimonials (empty, ready for future use), and site settings
- 33 of your real installation photos, sorted into UPVC Windows, UPVC Doors,
  and Residential galleries. 32 appear in the gallery; the 33rd is already
  the homepage hero image, so it is not repeated there.
- Your logo, brand colours (navy/gold), and fonts (Cinzel + Montserrat)
  applied throughout

## Before you start — keep secrets out of sight

Two files are private to each server and must **never** be shared, e-mailed,
pasted into a chat, or committed to Git:

- `includes/config.local.php` — your database password (you create it in
  Step 3; it is listed in `.gitignore`)
- your **admin password** (you choose it in Step 4; no default password
  ships with this package)

Use HTTPS (a free SSL certificate from your host) before you log in to the
admin panel on a live site.

## 1. Set up the database

1. In your hosting control panel (cPanel or similar), create a new MySQL
   database and a database user with full privileges on it. Note down:
   - Database name
   - Database username
   - Database password
   - Database host (usually `localhost`)
2. Open **phpMyAdmin**, select your new database, go to **Import**, and
   import these two files **in this order**:
   1. `database/schema.sql` — creates all tables and inserts your starting
      content (categories, settings) and a **locked** admin account (nobody
      can log in yet; see Step 4).
   2. `database/seed_gallery.sql` — adds the 32 gallery photos. It is safe to
      run again: it does nothing if the gallery already has photos.

   (`database/migration_phase3.sql` is **not** needed for a new install. It
   only upgrades a database that was created before the security update.)

## 2. Upload the files

Upload the **entire contents** of this folder to your hosting account —
usually into `public_html` (if the site is at your domain root) or a
subfolder if it's at `yourdomain.com/somewhere`.

**Make sure the hidden files are uploaded too** (`.htaccess` in the main
folder and in both `uploads/` folders). They protect the site. In most file
managers you must turn on "Show hidden files" first. After uploading, check
that visiting `yourdomain.com/database/schema.sql` and
`yourdomain.com/includes/config.php` shows "Forbidden" (403), not a file.

Make sure these folders are writable by the web server (the admin panel
uploads photos into them):
- `uploads/products/`
- `uploads/gallery/`

Most hosts default to safe permissions automatically; if uploads fail with
a permissions error, set these two folders to `755` (or `775` if `755`
doesn't work) via your hosting file manager. Do not use `777`.

## 3. Create your database settings file

In the `includes/` folder, make a copy of `config.local.example.php` named
`config.local.php`, then open the copy and replace the placeholder values
with the details from Step 1:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'your_database_name');
define('DB_USER', 'your_database_user');
define('DB_PASS', 'your_database_password');
```

`includes/config.php` holds the site's other settings and no secrets; you
normally do not edit it. If your site lives in a subfolder (e.g.
`yourdomain.com/site`) instead of the domain root, open `includes/config.php`
and set:

```php
define('BASE_URL', '/site');
```

Otherwise leave `BASE_URL` as an empty string.

If `config.local.php` is missing or incomplete, the site shows "Sorry, the
site is temporarily unavailable" and the reason is written to the server's
error log.

## 4. Set your admin password

The admin account (`admin`) is created **locked**, so there is no default
password for anyone to guess. To unlock it with a password of your choice:

1. **Create a password hash on your own computer** (this needs PHP on your
   computer, for example the `php` program that comes with XAMPP). Open a
   terminal and run:

   ```
   php -r 'echo password_hash(trim(fgets(STDIN)), PASSWORD_BCRYPT), PHP_EOL;'
   ```

   Type your new password and press Enter. The line that appears (it starts
   with `$2y$`) is your password hash. Choose a long, unique password
   (a passphrase of 12–16 or more characters) and keep it in a password
   manager. Your typed password is visible on screen, so clear the terminal
   afterwards. Never use an online "hash generator" for this.

2. Open **phpMyAdmin**, select your database, open the **SQL** tab, paste the
   following (replace `PASTE_THE_HASH_HERE` with the line from step 1, keeping
   the single quotes), and click **Go**:

   ```sql
   UPDATE admin_users
   SET password_hash = 'PASTE_THE_HASH_HERE'
   WHERE username = 'admin' AND password_hash LIKE '!LOCKED%';
   ```

   It should report **1 row affected**. The `AND password_hash LIKE
   '!LOCKED%'` part is a safety guard: this command can only unlock an
   account that is still locked, so it can never overwrite a password you
   have already set. (0 rows affected means the password is already set, or
   the hash was not pasted correctly.)

3. Visit `yourdomain.com/admin/` and log in with username `admin` and the
   password you chose. Afterwards you can change it any time under **Site
   Settings → Change Admin Password** (that form asks for your current
   password).

**Too many wrong attempts?** After 5 failed logins the login is paused for
15 minutes and then unlocks by itself. If you forget your password, repeat
steps 1–2 but use `WHERE username = 'admin';` (without the `LOCKED` part) to
set a new one.

## 5. What to do next

- **Add products** under **Products** in the admin panel — one entry per
  item, with a photo, category, and short description. No pricing fields
  are shown publicly; every product links to "Request a Quote."
- **Add more gallery photos** under **Gallery** as you complete new
  projects.
- **Review quote requests** under **Quote Requests** — every submission
  from the Contact page lands here, with quick links to call or WhatsApp
  the customer, and a status dropdown (New / Contacted / Quoted / Closed).
- **Update contact details** under **Site Settings** if your phone numbers,
  address, or WhatsApp number ever change — no code editing needed.
- **Back up regularly**: the database (this is where quote requests are
  stored) and the `uploads/` folders. Keep backups private; they contain
  customer information.

## Notes on content decisions

Per your instructions during setup, the site deliberately does **not**
include:
- Public pricing (every product uses "Request a Quote")
- Invented product model names, project names, or client details
- Fabricated testimonials or "trusted by" claims
- Named competitors
- Claims like "best in the market," "lowest prices," or unverified years
  of experience

The `testimonials` database table exists and is ready to use whenever you
have real customer reviews to add (a simple admin page for it can be added
later on request).

## Local folder structure

```
├── admin/              Admin dashboard (login-protected)
├── assets/
│   ├── css/             Stylesheets (site + admin)
│   ├── js/               Nav toggle + gallery filter
│   └── images/           Logo + seeded gallery photos
├── database/
│   ├── schema.sql           Import FIRST (tables, starting content, locked admin)
│   ├── seed_gallery.sql     Import SECOND (the 32 gallery photos; safe to re-run)
│   └── migration_phase3.sql Only for databases created before the security update
├── includes/             Shared PHP
│   ├── config.php                Site settings + security logic (no secrets)
│   ├── config.local.example.php  Template for your database details
│   └── config.local.php          YOUR database details (you create it; never committed)
├── uploads/
│   ├── products/         Product photos uploaded via admin (+ protective .htaccess)
│   └── gallery/          Gallery photos uploaded via admin (+ protective .htaccess)
├── .htaccess             Server protections (hidden file — upload it!)
├── index.php             Homepage
├── about.php
├── products.php
├── gallery.php
├── contact.php
└── quote-submit.php      Handles the Contact page form
```
