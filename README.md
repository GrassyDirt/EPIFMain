# EPIFMain
epifservices.com — WordPress site.

## What's custom

| Path | Purpose |
| --- | --- |
| `wp-content/mu-plugins/epif-core.php` + `epif-core/` | Always-on site backend: coming-soon mode, newsletter signups (**Subscribers**), lead capture (**Leads**), **Settings → EPIF Business Info**, legal pages, security + performance defaults. |
| `wp-content/mu-plugins/epif-core/legal/` | Draft Privacy Policy, Terms of Use, Cookie Policy, Accessibility Statement. |
| `wp-content/themes/epif/` | Child theme of Twenty Twenty-Five: coming-soon page, site footer, **Landing Page** template, EPIF block patterns. |
| `wp-config.php` | EPIF-tuned settings. Secrets are loaded from `wp-config-local.php` (never committed). |

## Names

**EPIF** is the parent name. **EPIF Services** is the hauling and cleanout business on this site. `epif-core/includes/site-identity.php` replaces the old spellings and WordPress's default tagline (the search description); anything else saved in the dashboard still wins.

## Server setup

1. Copy `wp-config-local-sample.php` to `wp-config-local.php` — preferably one directory **above** the web root — and fill in the DB credentials and fresh salts from https://api.wordpress.org/secret-key/1.1/salt/.
   `wp-config.php` refuses to boot (HTTP 503) if this file is missing.
2. Dashboard → Appearance → Themes → activate **EPIF**.
3. **Settings → EPIF Business Info**: fill in the legal name, contact email, mailing address, governing law, and effective date. The footer, legal pages, and emails all read from here.
4. Configure **GoSMTP** so newsletter confirmation and lead emails are delivered. Send yourself a test signup.
5. **Pages**: review the legal drafts (a dashboard notice links to them), have them checked by a lawyer, then publish. Links appear in the footer once each page is published. Publish the Privacy Policy before promoting the signup form.
6. LiteSpeed Cache → **Purge All** after deploying.

## Property-manager landing page

`themes/epif/patterns/property-managers.php` is the landing page for property managers in Carroll County, MD and Hanover / McSherrystown, PA. It covers junk removal, cleanouts and showing prep. Sections: hero with the four promises (flat-rate pricing up front, before-and-after photos and documentation, insured against accidents, turnaround on your schedule), services, pricing, why property managers, how a job works, service area, a "free walkthrough" form, and FAQ. Visitors see it on the homepage while coming-soon mode is on, and any page can use it via the **Property Managers (junk removal and cleanouts)** template.

- **Prices** are the customer-facing ones and live in the `$epif_prices` array and the pricing section: $1,200 minimum (truck, crew, up to a full day), from $1.45/sq ft for broom-clean cleanouts over 2,000 sq ft, $2.00–$2.50 standard, custom quotes for packed properties, barns and business closings, a +$0.25–$0.45/sq ft sweep-and-mop add-on, and disposal included in every price. Keep internal costs and margins off the page. Don't advertise $1.45 for cleaning-only work.
- **Smaller jobs**: the line under the headline prices offers a rough range from texted photos, with the price confirmed in person. Never give a firm price from photos.
- **Resale credit** is described as set at the walkthrough, in writing, never over the phone.
- **Proof points** (jobs since February 2026, amount kept out of the landfill, items resold) are in the `$epif_proof` array, empty for now. The stats band appears only once a value is filled in. Use real figures from your records, not estimates.
- The quote form is `[epif_lead_form]` and saves to **Leads**. "Company" is the management company and "Service needed" is the job type.
- Phone and email come from EPIF Business Info. The phone defaults to (240) 565-8622 until a different number is saved there. Colors follow the logo, scoped to `.epif-pm` in `style.css`: blue leads (`#3b91e6` logo blue, `#1c6dc4` for buttons and text on white, `#0d3a66` for the dark band) and green `#9dcc58` is the accent. The header shows the logo from `assets/images/epif-logo.png`.
- **Hero: the two-sided pill.** The page opens on "Two sides. One idea." and a pill split into **Enjoy the Past** (typewriter, cream) and **Improve the Future** (navy). Hovering a side, or tapping it on a phone, expands it to show four photos and a button; a second tap follows the button. "Enter the shop" goes to https://epifservices.shop/ by default: change `$epif_shop_url` in the pattern or use the `epif_shop_url` filter. "Book a service" scrolls to the property-manager section (`#future`). Shop photos live in `assets/images/shop/`; edit `$epif_shop_photos` and `$epif_future_photos` to swap them.
- **Navigation.** At the top there is only the logo and a three-line menu button for returning visitors. Once the hero scrolls away, a sticky bar slides in with the section links and a Free walkthrough button (a Menu button on phones). Behaviour is in `assets/js/property-managers.js`; without JavaScript the pill links and quick nav still work.
- **Type.** Typewriter accents use Special Elite (headline side of the pill, Shop link) and Courier Prime (small labels), self-hosted in `assets/fonts/` with their licenses (Apache 2.0 and OFL 1.1).
- Photos are real EPIF jobs from the "Advertisement worthy content" Drive folder, with location data stripped. The hero uses the loaded van (`assets/images/epif-van-load*`). The **Our work** gallery shows all 16 job photos from `assets/images/work/` with the `$epif_work` descriptions as captions (640×480 WebP + JPEG thumbnails, and a 1400px `-full.jpg` that opens on tap). To add or reorder photos, edit the `$epif_work` array in the pattern and add the three files for each one.

## Join our team page

`/join-our-team/` (`themes/epif/patterns/join-our-team.php`) lists the kinds of work and has a short form. Nothing needs creating in the dashboard, and it works while coming-soon mode is on. It is linked from the homepage menus.

- Roles and descriptions are in `EPIF_Careers::roles()` in `epif-core/includes/class-epif-careers.php`. Each has a drawing in `assets/images/roles/`.
- Applications are saved to **Leads** with "Job interest: role" as the service, and emailed like any other lead.
- Don't list pay, hours or openings unless they are real.

## Classes page

`/classes/` (`themes/epif/patterns/classes.php`) shows each class, its price and what people learn, with a form to join that class's list. Linked from the homepage menus.

- Classes, prices and text words are in `EPIF_Classes::all()` in `epif-core/includes/class-epif-classes.php`. Drawings are in `assets/images/classes/`.
- To announce a date, set that class's `date` (for example "Saturday, February 13"). While it is empty the page says "Dates coming soon". Don't set one until the space, insurance and teacher are confirmed.
- It takes no payments. People who join are saved to **Leads** with "Class: name" as the service.
- Describe these as hobby workshops, not job training.

Both this page and Join our team are served by `epif-core/includes/class-epif-virtual-pages.php`.

## Early-access page (digital mall)

`themes/epif/patterns/early-access.php` is the early-access page from the "EPIF Early Access" design: hero, how the mall works, rollout, founding spots and prices, a join form, and FAQ. Any page can use it via the **Early Access (digital mall)** template. (Until the property-manager page replaced it, visitors saw this page while coming-soon mode was on.)

- The join form (`[epif_join_form]`) saves to **Leads**: role → Service, "what you sell / shop for" → Company, ticked features → message.
- Highlighted `[TERM]`, `[YOUR PRICE]`, `[YOUR START TERMS]` and `[OWNER NAMES]` are placeholders to fill in by editing the pattern before launch. Phone and email come from EPIF Business Info. Founding spots default to 25 (`epif_founding_spots` filter).
- The two dashed boxes are photo placeholders.
- Fonts (Public Sans, Young Serif; SIL OFL) are self-hosted in `themes/epif/assets/fonts/`.

## Coming-soon mode

`EPIF_COMING_SOON` (on by default in `wp-config.php`) shows visitors the "coming soon" page with the newsletter signup. Every other URL redirects to it, except the published legal pages.
Logged-in editors see the real site; preview the visitor view at `/?epif_preview=coming-soon`. The admin bar shows **Coming soon: ON** while it's active.

At launch: set `EPIF_COMING_SOON` to `false` (in `wp-config-local.php` or `wp-config.php`) and purge the cache.

## Newsletter

- Form: `[epif_newsletter_form button="Notify me"]` (already on the coming-soon page).
- Double opt-in: signups get a confirmation email and only count once they click it (`EPIF_NEWSLETTER_DOUBLE_OPTIN`). Each subscriber stores proof of consent (the wording they agreed to, when, and a hashed IP).
- Unconfirmed signups are deleted automatically after 30 days (the Privacy Policy says so).
- **Subscribers → Download CSV** exports confirmed subscribers to import into Mailchimp, Brevo, ConvertKit, etc. `EPIF_Newsletter::unsubscribe_url( $id )` gives a signed one-click unsubscribe link, and the `epif_subscriber_confirmed` / `epif_subscriber_unsubscribed` actions are there for syncing to an email platform.

## Legal pages

Created as **drafts** the first time an admin opens the dashboard (existing pages are never overwritten). They pull company details from EPIF Business Info through `[epif_info field="…"]`, so unfilled values show as highlighted `[placeholders]`.
They describe the site as built: no analytics or ad cookies, comments off, Akismet spam checks on the contact form, and double opt-in. **Update them before adding Google Analytics, the Meta Pixel, or any other tracking.** These are starting drafts, not legal advice.

## Landing page lead form

- Place anywhere with the shortcode: `[epif_lead_form services="Option A|Option B" button="Get a quote"]`
- Submissions go to `POST /wp-json/epif/v1/leads`, are stored under **Leads** in the dashboard, and emailed to the admin address (override with `EPIF_LEAD_NOTIFY_EMAIL`).
- UTM / gclid / fbclid parameters from the landing URL are saved with each lead. `gtag('event','generate_lead')` and `fbq('track','Lead')` fire on success when those tags are installed.
- Spam protection: nonce, honeypot, minimum fill time, per-IP rate limit (`EPIF_LEAD_RATE_LIMIT`, default 5/hour), and Akismet when it has an API key.
- Integrations (CRM, webhooks) can hook `do_action( 'epif_lead_created', $lead_id, $data )`.

## Settings (`wp-config.php`)

Production defaults: errors never displayed, dashboard file editor disabled, admin forced to HTTPS, automatic minor core updates, `utf8mb4`, 10 revisions per post, 256M/512M memory. Every value can be overridden per server in `wp-config-local.php`.
Set `EPIF_HSTS` to `true` once HTTPS works on every URL.

## Deploying (cPanel Git Version Control)

`.cpanel.yml` copies only what this repo manages into `/home/amngfszdlp/epifservices.com`:
`wp-content/mu-plugins/`, `wp-content/themes/epif/`, `wp-config.php`, and the `# BEGIN EPIF Security` block of `.htaccess`.
WordPress core, other plugins, uploads, caches and backups on the server are never touched; keep updating those from the dashboard.

- `wp-config.php` is only copied when `wp-config-local.php` already exists on the server, so a deploy can't take the site down.
- `.htaccess` is merged, not replaced (`deploy/merge-htaccess.php`): the EPIF block is updated, a WordPress block is added only if missing, and LiteSpeed/Loginizer blocks are kept. The previous file is saved as `.htaccess.epif-bak`.

One-time setup: in cPanel → **Git Version Control**, clone this repo into a folder **outside** the website, for example `/home/amngfszdlp/repositories/EPIFMain`, not into `epifservices.com` itself. Plugins change files in the live folder, and cPanel refuses to deploy a clone with uncommitted changes.
To deploy: **Manage → Pull or Deploy → Update from Remote**, then **Deploy HEAD Commit**.

## Server files

- `.htaccess` (root) is tracked in git. It holds WordPress's rewrite rules plus EPIF security rules: no directory listings; `.git`, `wp-config*.php`, logs and readme files blocked; no PHP execution in uploads; XML-RPC refused.
  LiteSpeed Cache and Loginizer add their own blocks when you save their settings. After a deploy that replaces `.htaccess`, re-save **Settings → Permalinks**, **LiteSpeed Cache** settings, and any Loginizer custom admin URL.
- If the site shows **500 Internal Server Error** right after adding `.htaccess`, the host doesn't allow `Options` overrides: delete the `Options -Indexes` line.

## Locked out? (404 on /wp-admin or the login page)

1. Go to `https://epifservices.com/wp-login.php`. If Loginizer's custom admin/login URL has lost its `.htaccess` rules, EPIF Core automatically switches back to the standard addresses and shows a dashboard notice.
2. Still 404? Make sure the root `.htaccess` from this repo is on the server, then purge the LiteSpeed cache (hosting panel → LiteSpeed → Flush All), because LiteSpeed can cache 404 pages.
3. Force the standard login addresses: add `define( 'EPIF_LOGIN_RESCUE', true );` to `wp-config-local.php`.
4. Last resort: in the hosting File Manager, rename `wp-content/plugins/loginizer-security` (and `loginizer`) to `…-off`. That switches the plugin off; rename it back after logging in.
5. If admin pages redirect to HTTPS and fail, the SSL certificate isn't active yet: add `define( 'FORCE_SSL_ADMIN', false );` to `wp-config-local.php` until it is.
