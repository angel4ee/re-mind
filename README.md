# RE-MIND website

> 🇲🇰 Македонската верзија на овој документ е во [README.mk.md](README.mk.md).

The public website of the **RE-MIND** project (mindful museums), with an admin panel for the content team.

- **Backend / framework:** Laravel 13 (PHP 8.4)
- **Admin panel:** Filament 4, at `/admin`
- **Frontend:** Blade templates, Tailwind CSS 4, Vite
- **Translations of content:** `spatie/laravel-translatable` (one database row, one text per language)
- **Database:** SQLite by default (a file in `database/`), can be switched to MySQL in `.env`
- **Languages (8):** `en`, `mk`, `sr`, `it`, `hr`, `pl`, `sl`, `bs`. The list is in `config/locales.php` and `config/app.php` (`available_locales`). Every public URL starts with the language, e.g. `/en/news`, `/mk/news`.

---

## Contents

1. [First steps for the new owner](#1-first-steps-for-the-new-owner)
2. [Setup on a computer](#2-setup-on-a-computer)
3. [Configuration (`.env`)](#3-configuration-env)
4. [Google Analytics (must be added)](#4-google-analytics-must-be-added)
5. [Using the admin panel](#5-using-the-admin-panel)
6. [Newsletter](#6-newsletter)
7. [Editing fixed text and translations](#7-editing-fixed-text-and-translations)
8. [Project structure](#8-project-structure)
9. [Public pages and routes](#9-public-pages-and-routes)
10. [Tests and code style](#10-tests-and-code-style)
11. [Deploying to a server](#11-deploying-to-a-server)
12. [Backups](#12-backups)
13. [Troubleshooting](#13-troubleshooting)
14. [Open items and known limits](#14-open-items-and-known-limits)

---

## 1. First steps for the new owner

Do these in order in your first week:

1. Get the code, set it up locally (section 2) and open the site and `/admin`.
2. Create your own admin login (`php artisan make:filament-user`) and **delete or change any login you did not create**.
3. Create a **Google Analytics 4** property and put its ID in `.env` (section 4). Analytics is **not** set up yet.
4. Fill in the empty `.env` links: social media, Media Kit presentation/brochure, Blueprint, platform (section 3).
5. Decide how newsletters will be sent. The site only **collects** subscribers; it does **not** send mail (section 6).
6. Take a backup of the database and the `storage/app/public` folder (section 12).

## 2. Setup on a computer

**Requirements:** PHP 8.4 (the project needs at least 8.3), Composer, Node.js with npm, and the PHP `sqlite` extension (if you keep SQLite).

```bash
composer install
npm install
cp .env.example .env          # on Windows PowerShell: copy .env.example .env
php artisan key:generate
php artisan migrate           # creates all tables, including newsletter_issues
php artisan storage:link      # REQUIRED: makes uploaded images/files visible on the site
npm run build                 # production CSS/JS; use `npm run dev` while developing
php artisan serve             # site at http://127.0.0.1:8000
```

Create an admin account:

```bash
php artisan make:filament-user
```

Then open `http://127.0.0.1:8000/admin` and log in.

> **Windows tip:** the `php` command on your PATH may be an old version (for example from XAMPP 8.2). If `artisan` or `composer` fails with a *platform check* or *PHP version* error, run them with PHP 8.4 instead. Laravel Herd installs it at `C:\Users\<you>\.config\herd\bin\php.bat`.

> `database/seeders/DatabaseSeeder.php` still creates a placeholder "Test User" (`test@example.com`). Do not run `db:seed` on a live site.

## 3. Configuration (`.env`)

Copy `.env.example` to `.env` and change the values below. Never commit `.env` to git.

| Variable | What it does | Notes |
|---|---|---|
| `APP_NAME`, `APP_URL` | Site name and public address | Set the real URL (`https://…`) in production |
| `APP_ENV`, `APP_DEBUG` | Mode | Live site: `production` and `false` |
| `APP_LOCALE`, `APP_FALLBACK_LOCALE` | Default language | Currently `en` |
| `DB_CONNECTION` | Database | `sqlite` by default; for MySQL also set `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` |
| `MAIL_*` | Mail settings | Default is `log` (nothing is really sent) |
| `SOCIAL_FACEBOOK`, `SOCIAL_INSTAGRAM`, `SOCIAL_LINKEDIN`, `SOCIAL_TIKTOK`, `SOCIAL_YOUTUBE` | Social links | An icon appears in the header only when its URL is set |
| `MEDIA_KIT_PRESENTATION_URL`, `MEDIA_KIT_BROCHURE_URL` | Links on the Media Kit page | Hidden while empty |
| `BLUEPRINT_URL` | Link to the Mindful Museum Blueprint file | Alternative: put the PDF at `public/documents/mindful-museum-blueprint.pdf`. The download button is hidden if neither exists |
| `SLE_PLATFORM_URL` | Smart Learning Ecosystem platform | The "Access platform" button is hidden while empty |
| `GA_MEASUREMENT_ID` | Google Analytics 4 ID | **Empty now. See section 4** |

After changing `.env` on a server that uses cached config, run `php artisan config:clear` (or `php artisan config:cache`).

Other settings are plain PHP files in `config/`:

- `config/contact.php`: the two contact persons on the Contact page (same in all languages).
- `config/consortium.php`: the 11 partners (logo, country, links). Their translated names and bios are in `lang/<locale>/consortium.php`, using the same keys.
- `config/filler.php`: three built-in example posts shown on Events/Blog before real posts. Their text is in `lang/<locale>/filler.php`.

## 4. Google Analytics (must be added)

**There is no Google Analytics set up for this project yet.** The code is ready for it: the tracking tag, the cookie-consent banner and the analytics rows in the cookie table are all in the site and **only appear when an ID is set**. Until then no tracking and no consent banner run.

Steps:

1. Sign in at <https://analytics.google.com> with the Google account that should own the data (use an organisation account, not a personal one, so access survives staff changes).
2. Create an **Account** and a **GA4 property** for the website.
3. Add a **Web data stream** with the site's address.
4. Copy the **Measurement ID**. It looks like `G-XXXXXXXXXX`.
5. Put it in `.env`:
   ```
   GA_MEASUREMENT_ID=G-XXXXXXXXXX
   ```
6. Clear the config cache on the server: `php artisan config:clear`.
7. Open the site in a private window. The consent banner should appear. After accepting, check **Reports → Realtime** in Google Analytics to see your visit.

How it works in the code:

- `resources/views/components/analytics.blade.php` renders Google's `gtag` script, with IP anonymisation (`anonymize_ip`), only when `config('analytics.measurement_id')` is set.
- `resources/views/components/consent-banner.blade.php` is the cookie consent banner, with the same condition.
- `resources/views/components/cookie-table.blade.php` adds the `_ga` cookies to the table on the Cookies Policy page.
- The ID is read in `config/analytics.php`.

The tag uses Google Consent Mode: storage is **denied by default** and is granted only after the visitor accepts the banner (the choice is remembered in the browser as `remind_consent`). Before going live, check this in the browser, and make sure the texts in `lang/<locale>/cookies.php` and `privacy.php` describe your actual use of Analytics (this is a legal requirement in the EU). Please have this reviewed by whoever is responsible for GDPR.

## 5. Using the admin panel

Address: `https://your-site/admin`. Only people with an account can log in (create more with `php artisan make:filament-user`).

### Working with languages

Most content is translated. On the **Create** and **Edit** pages there is a **language button** (top right). Choose a language, fill in the fields, save. Repeat for each language. Switching language does **not** copy text; an untranslated language is empty (some pages then hide the item, others fall back to English).

### Menus

| Menu | Purpose | Shown on the site |
|---|---|---|
| **Posts** | News, events and blog posts. Choose the **Type** (news / event / blog) | News, Events, Blog pages; "All" page; latest post on the home page |
| **Results** | Project results: title, description, image, link and an optional downloadable file | Results page |
| **Team members** | People per partner, with photo and sort order | Consortium partner pages |
| **Videos** | YouTube videos (paste the video link or the 11-character ID) | Media Kit page |
| **Newsletter** | Newsletter issues (see section 6) | Newsletter page |

### Posts

Tabs: **Content** (title, slug, category, excerpt, body), **Media** (cover image and an image gallery) and **Settings** (type, draft, publication date, event dates).

- A post is public only if it is **not a draft** and its **publication date is today or earlier**. A future date schedules it.
- The **slug** is the address part (`/en/news/my-slug`). It must be unique **per language**.
- Body text is cleaned on save (`mews/purifier`), so unsafe HTML is removed.
- Event posts have a start date and an optional end date.

### Results, Team members, Videos

- **Published** toggle: off means hidden.
- **Sort order**: lower numbers appear first.
- Uploaded files go to `storage/app/public/...` (needs `php artisan storage:link`). Image limit is about 4 MB, results files about 50 MB.

## 6. Newsletter

### Newsletter issues (admin → Newsletter)

Each issue is one page of content, in each language:

- **Title**, for example "RE-MIND Newsletter No. 1".
- **Highlight boxes (purple):** up to 3 short boxes, each with a title and a text.
- **Content sections:** any number. Each has an **image**, a **title** and a **text**. On the site they alternate: image left / text right, then text left / image right.
- **Publication date** and the **Published** switch. The issue is hidden until Published is on.

The public **Newsletter** page (`/<lang>/newsletter`) shows the **newest published** issue for the visitor's language. If no issue is published it shows a "coming in November 2026" box (texts in `lang/<locale>/newsletter.php`). Images are uploaded **per language** because each language holds its own copy of the sections.

At the bottom of the Newsletter page and on the home page there is the grey **"Subscribe to our newsletter"** bar.

### Subscribers

- The form posts to `/<lang>/newsletter/subscribe` (limited to 6 requests per minute) and saves the e-mail in the table `newsletter_subscribers` with the visitor's language. Signing up again re-activates an unsubscribed address.
- Unsubscribing: `/<lang>/newsletter/unsubscribe/<token>` shows a confirmation page; `/<lang>/newsletter/unsubscribe` lets someone request the link by e-mail. In code use `$subscriber->unsubscribeUrl()` in every newsletter e-mail.
- Admin: **Subscribers** in the admin panel (search, filters, unsubscribe/resubscribe, bulk delete, CSV export - subscribed only by default).
- Each new subscription e-mails `NEWSLETTER_NOTIFY_EMAIL` (hello@remind-project.com) and sends the subscriber a confirmation in their language. These mails are **queued**: run `php artisan queue:work` on the server (or set `QUEUE_CONNECTION=sync`) and configure real `MAIL_*` settings, otherwise nothing leaves the site.

### Sending newsletter issues

The site does not send the issues themselves. Export the subscribed list (admin > Subscribers > Export CSV) to Mailchimp, Brevo or MailerLite, or send with `$subscriber->unsubscribeUrl()` in the footer of every mail (legally required).

## 7. Editing fixed text and translations

Menu texts, buttons, headings and legal pages are **not** in the admin. They are in `lang/<locale>/<page>.php`:

```
lang/en/home.php     lang/mk/home.php     ...one folder per language
```

Files: `home`, `nav`, `about`, `consortium`, `contact`, `results`, `posts`, `newsletter`, `media-kit`, `blueprint`, `smart-learning`, `privacy`, `cookies`, `accessibility`, `filler`, `objectives`, `admin` (English only).

Rules:

- When you add or change a text key, do it in **all 8 language folders**, otherwise the page shows the raw key (`home.some_key`) in that language.
- Keep the same keys and the same punctuation in every language.
- Escape apostrophes inside single-quoted PHP strings: `'l\'iscrizione'`.
- After editing, check the file has no PHP error: `php -l lang/mk/home.php`.
- The texts were prepared for the project and should be proof-read by native speakers, especially the Media Kit and newsletter texts.

## 8. Project structure

```
app/
  Enums/PostType.php            news / event / blog
  Filament/
    Resources/                  admin screens (Post, Result, TeamMember, Video, NewsletterIssue)
    Concerns/                   helpers that make translated admin pages work (language switcher, saving per language)
    SpatieTranslatableContentDriver.php
  Models/                       Post (+ News, Event, Blog), PostImage, Result, TeamMember, Video,
                                NewsletterIssue, NewsletterSubscriber, User
  Providers/Filament/AdminPanelProvider.php   admin panel setup (path, login, colours)
bootstrap/app.php               registers the `setlocale` middleware
config/                         app, locales, consortium, contact, social, analytics, media-kit,
                                blueprint, sle, filler, purifier, ...
database/migrations/            table definitions
lang/<locale>/                  all fixed text
public/images/                  site images and partner logos
public/media-kit/               logos/ and one-pagers/ (picked up automatically)
resources/css/app.css           Tailwind setup and brand colours (orange #FF9F38, purple #834B9C, light gray #EBEBEB)
resources/views/                page templates
resources/views/components/     post card, post detail, newsletter form, analytics, consent banner, ...
resources/views/layout/         header, nav, footer (shared by every page)
routes/web.php                  all public routes, inside the {locale} group
tests/Feature/                  automated tests
```

**Careful:** `layout/header`, `layout/nav`, `layout/footer`, `home.blade.php` and `contact.blade.php` are used everywhere or are key pages. Change them deliberately and re-check all languages.

## 9. Public pages and routes

All under `/{locale}/…`:

| Address | Page |
|---|---|
| `/` | Home (latest post, partners, subscribe bar, Media Kit block) |
| `/about` | About us (`/objectives` redirects here) |
| `/consortium`, `/consortium/{partner}` | Partners and partner pages |
| `/results`, `/results/mindful-museum-blueprint` | Results and the Blueprint page |
| `/smart-learning-ecosystem` | Smart Learning Ecosystem |
| `/news`, `/events`, `/blog` (+ `/{slug}`) | Listings and single posts |
| `/all` | Overview of News, Media and Newsletter |
| `/newsletter` | Latest newsletter issue and subscribe bar |
| `/media-kit` | Logos, one-pagers, materials, videos |
| `/contact` | Contacts (no form; the addresses are in `config/contact.php`) |
| `/privacy`, `/cookies-policy`, `/accessibility-statement` | Legal pages |

`/` redirects to the default language.

## 10. Tests and code style

```bash
php artisan test            # run all tests (tests/Feature)
./vendor/bin/pint           # fix code style (Laravel Pint)
```

Run the tests after every change and before every deployment.

## 11. Deploying to a server

1. Upload the code (git clone or copy). Point the web server's document root to the **`public/`** folder.
2. Create `.env` from `.env.example` and set: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL`, database, mail, and `php artisan key:generate` (once only; never change the key later).
3. Install and build:
   ```bash
   composer install --no-dev --optimize-autoloader
   npm ci && npm run build        # or build locally and upload public/build
   php artisan migrate --force
   php artisan storage:link
   php artisan config:cache && php artisan route:cache && php artisan view:cache
   ```
4. Make `storage/` and `bootstrap/cache/` writable by the web server.
5. Create the admin account: `php artisan make:filament-user`.
6. For every later update: pull the code, run `composer install`, `npm run build`, `php artisan migrate --force`, then clear caches (`php artisan optimize:clear`, then `config:cache route:cache view:cache` again).

Sessions, cache and queue use the **database** driver (`SESSION_DRIVER`, `CACHE_STORE`, `QUEUE_CONNECTION` = `database`). No queue worker is needed unless you start using queued jobs.

## 12. Backups

Back up regularly:

- the **database** (`database/database.sqlite`, or a MySQL dump), and
- the folder **`storage/app/public`** (all uploaded images and files), and
- your `.env` (store it safely, outside git).

## 13. Troubleshooting

| Problem | Likely cause and fix |
|---|---|
| `Composer detected issues in your platform` | Wrong PHP version. Use PHP 8.4 |
| Uploaded images do not show | Run `php artisan storage:link`; check `APP_URL` |
| CSS/JS missing or unstyled | Run `npm run build` (or `npm run dev` while developing) |
| Page shows text like `home.some_key` | Key missing in that language's `lang/<locale>/*.php` file |
| A post does not appear | It is a draft, its date is in the future, or it has no title/slug in that language |
| `Class … not found` after pulling code | Run `composer install` and `php artisan optimize:clear` |
| `.env` change has no effect | Run `php artisan config:clear` |
| Newsletter page still shows "coming soon" | No issue is **Published** with a date of today or earlier |
| No cookie banner | `GA_MEASUREMENT_ID` is empty (section 4) |

Logs are in `storage/logs/laravel.log`.

## 14. Open items and known limits

- **Google Analytics is not set up.** Create the property and set `GA_MEASUREMENT_ID` (section 4). Review the consent and cookie texts for GDPR.
- **Newsletter sending is not built** (section 6). Subscribers are collected only; there is no admin list of them.
- Fill in the empty `.env` links (social, Media Kit, Blueprint, platform).
- Admin labels exist only in English.
- Newsletter images are uploaded once per language.
- The placeholder seeder user (`test@example.com`) should never exist on a live site.
- Native-speaker review of all translations is recommended.
