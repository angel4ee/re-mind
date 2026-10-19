# RE-MIND – upload bundle

This folder holds only the files that changed or are new. It mirrors the project
layout, so each file goes to the same path in the project root on the server
(the folder that contains `artisan`). Do **not** replace the whole project with it.

Contents:

- `app/`, `bootstrap/`, `config/`, `database/migrations/`, `routes/` – PHP code
- `lang/` – translations for all 8 locales (bs, en, hr, it, mk, pl, sl, sr)
- `resources/` – Blade views and `app.css`
- `public/build/` – compiled CSS/JS (already built, no `npm` needed on the server)
- `public/images/`, `public/media-kit/` – images and media-kit assets

## 1. Upload

Copy everything into the project root, merging with the existing folders and
overwriting files. Two files are new and the site needs both for the header
social icons: `resources/views/layout/nav.blade.php` and `config/social.php`.

## 2. Delete from the server

These files are obsolete. Remove them:

- `app/Support/Consortium.php`
- `public/build/assets/app-D0pZIz3u.css` (replaced by `app-DeUBy9PN.css`)

## 3. Add to the server's `.env`

`.env` is not part of this bundle. Add these lines to the existing `.env` on the
server. Without the `SOCIAL_*` lines the social icons do not appear in the nav.

```
SOCIAL_FACEBOOK=https://www.facebook.com/profile.php?id=61576466777892
SOCIAL_INSTAGRAM=https://www.instagram.com/re_mindproject/
SOCIAL_LINKEDIN=https://www.linkedin.com/company/remind-project/
SOCIAL_TIKTOK=https://www.tiktok.com/@remindproject
GA_MEASUREMENT_ID=G-SHHJTNN0BJ
```

Optional (leave out or empty until you have the links; the matching buttons stay
hidden while a value is empty):

```
SOCIAL_YOUTUBE=
BLUEPRINT_URL=
MEDIA_KIT_PRESENTATION_URL=
MEDIA_KIT_BROCHURE_URL=
SLE_PLATFORM_URL=
```

## 4. Run on the server

From the project root:

```
php artisan migrate --force
php artisan optimize:clear
```

`migrate` creates the new tables: event dates on posts, newsletter subscribers,
team members, results, videos and newsletter issues. `optimize:clear` clears the
config, view and route caches, which is required after changing `.env`.

If the site is served through PHP-FPM with opcache, also restart it
(for example `sudo systemctl restart php8.4-fpm`).

## 5. Check

Hard refresh the site (Ctrl+F5).

- The social icons show in the nav from 1024px wide. On a phone they are at the
  bottom of the hamburger menu. YouTube stays hidden until `SOCIAL_YOUTUBE` is set.
- Privacy, Cookies and Accessibility pages have matching headings.
- The icons on the Activities & Results page are centered.

## If the icons still do not show

Run in the project root:

```
grep SOCIAL .env
php artisan tinker --execute="dump(config('social'));"
```

If the values are `null`, the `.env` lines are missing or the cache was not
cleared. If they are set, check that `resources/views/layout/header.blade.php`
and `layout/nav.blade.php` from this bundle were uploaded, and that the browser
is not blocking the Font Awesome CDN (`cdnjs.cloudflare.com`).
