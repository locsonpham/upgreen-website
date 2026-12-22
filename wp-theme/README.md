# UPGREEN Việt Nam – WordPress theme

The `upgreen/` folder is the WordPress version of the static site (`index.html`, `awards/pvcfc_award_2026/`).

## Install

1. Zip the theme: `cd wp-theme && zip -r upgreen.zip upgreen`
2. In WordPress: **Appearance → Themes → Add New → Upload Theme**, choose `upgreen.zip`, then **Activate**.
   (Or copy the `upgreen/` folder to `wp-content/themes/`.)

On activation the theme automatically:

- creates the pages **Trang chủ** (homepage), **Blog** (posts page), **Giải thưởng** (`/awards/`) and its child **PVCFC Award 2026** (`/awards/pvcfc_award_2026/`), skipping any that already exist;
- sets *Settings → Reading* to use Trang chủ as the homepage and Blog for posts, but only if the site still shows the latest posts on the homepage;
- sets permalinks to `/%postname%/`, but only if they are still on the default setting **and** WordPress can write `.htaccess`. Otherwise go to **Settings → Permalinks**, choose *Post name*, and save (see Troubleshooting).

## What maps to what

| Static site | Theme |
|---|---|
| `index.html` header / footer / chat bubbles | `header.php`, `footer.php` |
| Homepage sections | `front-page.php` |
| Awards section | `template-parts/awards.php` (homepage + `/awards/` page) |
| News + FAQ | `template-parts/news-faq.php`: shows the 4 latest WordPress posts; falls back to the sample content when there are no posts |
| `awards/pvcfc_award_2026/` | `page-pvcfc_award_2026.php` + `assets/css/award.css` + `assets/js/award-i18n.js` |
| Blog, categories, search results | `index.php` |
| Posts and ordinary pages | `singular.php` |
| CSS / JS / images | `assets/` (loaded in `functions.php`) |

- **VI/EN**: the same JS mechanism as the static site (`i18n.js`, `?lang=en`). It translates the theme's fixed text. Posts written in WordPress are not translated; for that, use Polylang/WPML.
- **Search** in the header now uses WordPress search.
- **Green Passport**: data still lives in `assets/js/passport-data.js`.
- **Newsletter** form: still only shows a thank-you message and does not store emails. Hook it up to a form/email plugin when needed.
- The theme does not declare `title-tag`, so `<title>` comes from the theme. SEO plugins such as Yoast can still add meta tags.

## Updating after changing the static site

The PHP templates (header, footer, front-page, template-parts, award page), CSS, JS and images are **generated** from the static site:

```bash
python3 wp-theme/build_wp.py
```

The script **overwrites** those files. The hand-written files (`functions.php`, `index.php`, `singular.php`, `page-awards.php`, `404.php`, `style.css`, `assets/css/wp.css`) are never touched. If you edit the generated files directly in the theme, don't re-run the script, or your edits will be lost.

## Next steps (when content needs to be editable in wp-admin)

- Green Passport → custom post type `passport` + fields (ACF), with JS reading them via the REST API.
- Awards cards → custom post type `award`.
- Banner, team, FAQ, contact details → ACF fields / Customizer.

## Troubleshooting: every page except the homepage gives the server's 404

If `/awards/pvcfc_award_2026/`, `/blog/` and so on return the web server's 404 page ("Proudly powered by LiteSpeed…") while `/?page_id=…` works, the server has no rewrite rules for WordPress.

1. In wp-admin, go to **Settings → Permalinks**, keep *Post name*, and click **Save Changes**. WordPress rewrites `.htaccess`.
2. If WordPress says it can't write the file, open the hosting File Manager. In the WordPress root folder (the one with `wp-config.php`), create or edit `.htaccess` so it contains:

```apache
# BEGIN WordPress
<IfModule mod_rewrite.c>
RewriteEngine On
RewriteRule .* - [E=HTTP_AUTHORIZATION:%{HTTP:Authorization}]
RewriteBase /
RewriteRule ^index\.php$ - [L]
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule . /index.php [L]
</IfModule>
# END WordPress
```
