# PHP website

Plain PHP with one stylesheet and one script. No framework, database or build step. Needs PHP 8.1 or newer.

## Run it

- **XAMPP / Laragon:** put this folder in `htdocs` (or `www`) and open `http://localhost/pinnacle-vision-agency/`
- **PHP only:** run `php -S localhost:8000` in this folder and open `http://localhost:8000`
- **Hosting:** upload the contents of this folder to `public_html`

## What to change where

| I want to change | File |
| --- | --- |
| Brand name, logo, favicon, colours, fonts | `includes/config.php` |
| Email, phone, address, menu, social links | `includes/config.php` |
| SEO titles, descriptions, share image, domain | `data/seo.php` |
| Home page text | `data/home.php` |
| Work page text / projects | `data/work.php` / `data/projects.php` |
| About page text, team, awards (page: `about.php`) | `data/studio.php` |
| Services page text, packages, FAQ, mega menu text / the five services | `data/services.php` / `data/service-list.php` |
| One service page (`services/seo` and so on) | `data/service-pages.php` |
| Journal page text / articles | `data/journal.php` / `data/articles.php` |
| Contact page text, budget options | `data/contact.php` |
| Footer text | `data/footer.php` |
| Design (sizes, spacing) | `assets/css/style.css` |
| Animations | `assets/js/main.js` |
| Images | `assets/images/` |

In `data` files, `{brand}`, `{city}` and `{email}` are replaced with the values from `includes/config.php`.

## Adding things

- **Project, article, team member, FAQ:** copy an existing entry in its `data` file and edit it. The order in the file is the order on the site.
- **Image:** save it as `assets/images/name.jpg` and write `name` in the `data` file. Optional smaller copies named `name-512.jpg` and `name-1024.jpg` are used automatically.
- **Apostrophes:** use `’` in texts, or write `\'`. A plain `'` ends the text and breaks the page.

## SEO

Fill in `site_url` in `data/seo.php` when the site is live, then submit `https://your-domain/sitemap.xml` in Google Search Console.
The sitemap and `robots.txt` are made automatically; new projects and articles appear in the sitemap by themselves.
On a server without `.htaccess` support, use `sitemap.php` and `robots.php`. `robots.txt` only counts when the site is at the root of the domain.

## Service pages

Each service has its own page under the Services page: `services/web-design-development`, `services/logo-design`,
`services/digital-marketing`, `services/seo` and `services/brand-development`. These addresses use the rules in `.htaccess`
(Apache `mod_rewrite`, on by default in XAMPP and on Hostinger). If they show a 404 on your server, set `pretty_urls` to `false`
in `includes/config.php` and the pages move to `service.php?slug=…`.

To add a service: add it to `data/service-list.php` (with a new `slug`), its page texts to `data/service-pages.php`
and its packages to `data/services.php`. The menu, footer, sitemap and Services page pick it up by themselves.

## Contact form

Set `form_to` and `form_from` in `includes/config.php`. Mail is sent with PHP's `mail()`, which works on most hosting but not on a default XAMPP install.
