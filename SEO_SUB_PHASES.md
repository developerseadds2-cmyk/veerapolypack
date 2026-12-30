# Veera Polypack – Detailed Sub-Phases & Project Tracker (`SEO_SUB_PHASES.md`)

> **Reference:** Matches main phases in [SEO_PHASES.md](file:///c:/xampp/htdocs/veerapolypack/SEO_PHASES.md).  
> **Statuses:** `PENDING` | `IN PROGRESS` | `UNDER REVIEW` | `TESTING` | `COMPLETED` | `BLOCKED`

---

## Project Tracking Table

| Sub-phase ID | Task | Status | Dependency | Complexity |
|---|---|---|---|---|
| 1.1 | Existing SEO & head architecture inspection | PENDING | None | Low |
| 1.2 | Centralized SEO configuration (`includes/seo-config.php`) | PENDING | 1.1 | Low |
| 1.3 | Reusable `<head>` component (`includes/head.php`) | PENDING | 1.2 | Low |
| 1.4 | Meta title, description & H1–H6 audit | PENDING | 1.3 | Low |
| 1.5 | Canonical URL & Robots directive implementation | PENDING | 1.3 | Low |
| 1.6 | Open Graph & Twitter/X Card metadata | PENDING | 1.3 | Low |
| 2.1 | Legacy WordPress & current PHP URL inventory | PENDING | 1.1 | Low |
| 2.2 | `.htaccess` clean URLs & HTTPS/non-www canonicalization | PENDING | 1.5, 2.1 | Medium |
| 2.3 | Legacy WordPress 301/302 redirect mapping | PENDING | 2.1, 2.2 | Medium |
| 2.4 | `robots.txt` creation & validation | PENDING | 2.2 | Low |
| 2.5 | Dynamic XML Sitemap (`sitemap.php`) | PENDING | 1.5, 2.2 | Medium |
| 2.6 | Custom `404.php` page & HTTP status handling | PENDING | 2.2 | Low |
| 2.7 | Conditional Hreflang & crawlable internal linking audit | PENDING | 1.3, 2.2 | Low |
| 3.1 | JSON-LD Schema helper (`includes/schema.php`) | PENDING | 1.3 | Low |
| 3.2 | Verified Organization, LocalBusiness & WebSite schema | PENDING | 3.1 | Low |
| 3.3 | BreadcrumbList schema integration | PENDING | 3.1 | Low |
| 3.4 | Product & Person schema integration (no fabricated fields) | PENDING | 3.1 | Low |
| 3.5 | Custom JSON-LD & schema validation | PENDING | 3.1 | Low |
| 4.1 | Centralized tracking config (`includes/tracking.php`) | PENDING | 1.3 | Low |
| 4.2 | Search Console, Bing & GA4/GTM integration | PENDING | 4.1 | Low |
| 4.3 | Google Ads, Meta Pixel & Microsoft Clarity | PENDING | 4.1 | Low |
| 4.4 | Custom header/body/footer scripts & duplicate guard | PENDING | 4.1 | Low |
| 5.1 | MySQL database schema & relationships (`database/schema.sql`) | PENDING | None | Medium |
| 5.2 | PDO database connection & `.htaccess` config protection | PENDING | 5.1 | Low |
| 5.3 | Admin authentication, session security, CSRF & RBAC | PENDING | 5.2 | Medium |
| 5.4 | Seed existing PHP pages & settings with rollback plan | PENDING | 5.1, 5.2 | Medium |
| 5.5 | Audit logging (`audit_logs`) for admin actions | PENDING | 5.2, 5.3 | Low |
| 5.6 | Database backup & recovery procedure | PENDING | 5.1, 5.2 | Low |
| 6.1 | Admin layout & dashboard shell (`admin/index.php`) | PENDING | 5.3 | Medium |
| 6.2 | Page content, rich-text sanitization, FAQ & revision editor | PENDING | 5.4, 6.1, 7.3 | High |
| 6.3 | On-Page SEO editor (counters, SERP preview, optional keywords, robots) | PENDING | 6.2 | Medium |
| 6.4 | Slug management & auto-301 redirect prompt | PENDING | 2.3, 6.3 | Medium |
| 6.5 | Redirect manager & `robots.txt` / Sitemap sync UI | PENDING | 2.4, 2.5, 6.1 | Medium |
| 6.6 | Admin Schema & Tracking integrations UI | PENDING | 3.5, 4.4, 6.1 | Medium |
| 7.1 | Bulk compression & WebP conversion of `assets/images/` | PENDING | None | Medium |
| 7.2 | Responsive `srcset`, smart lazy loading (exclude LCP) & dimensions | PENDING | 7.1 | Low |
| 7.3 | Secure Admin Media Library (`admin/media.php`) & ALT/title editor | PENDING | 5.3, 6.1 | Medium |
| 8.1 | Public blog templates & integration with 5.1 schema (`blog.php`, `blog-post.php`) | PENDING | 5.2, 6.1 | Medium |
| 8.2 | Admin Blog CRUD, categories, tags & scheduling | PENDING | 6.2, 7.3, 8.1 | Medium |
| 8.3 | Blog `Article` schema & automatic sitemap inclusion | PENDING | 2.5, 3.1, 8.1 | Low |
| 8.4 | Final End-to-End SEO, Performance & Regression QA | PENDING | All | Medium |

---

## Phase 1: SEO Foundation & Centralized Metadata

### Sub-phase 1.1: Existing SEO & head architecture inspection
- **Objective:** Document all `<head>` tags, titles, descriptions, and H1–H6 structures across all 13 public `.php` files.
- **Files to Inspect:** `index.php`, `about.php`, `gallery.php`, `contact.php`, `blend-masterbatch.php`, `includes/product-page.php`, `includes/header.php`.
- **Dependencies:** None.
- **Testing & Acceptance Criteria:**
  - *Test:* Inspect all 13 `.php` files.
  - *Expected:* Complete inventory of current `<title>`, `<meta name="description">`, and `<h1>`–`<h3>` tags.
  - *Failure Condition:* Any public `.php` page omitted.
- **Complexity:** Low.

### Sub-phase 1.2: Centralized SEO configuration (`includes/seo-config.php`)
- **Objective:** Define environment-aware base URL (`localhost/veerapolypack` vs `https://veerapolypack.com`), site name, and default OG image.
- **Dependencies:** 1.1.
- **Testing & Acceptance Criteria:**
  - *Test:* `php -l includes/seo-config.php` and var_dump base URL on local.
  - *Expected:* Zero syntax errors; base URL resolves without trailing-slash duplication.
  - *Failure Condition:* Hardcoded `localhost` leaking into production config.
- **Complexity:** Low.

### Sub-phase 1.3: Reusable `<head>` component (`includes/head.php`)
- **Objective:** Replace duplicated `<head>` blocks across all pages with `includes/head.php`.
- **Dependencies:** 1.2.
- **Testing & Acceptance Criteria:**
  - *Test:* Load all 13 pages in browser and inspect Network/Console.
  - *Expected:* All CSS (`style.css`), Google Fonts, and Font Awesome load with HTTP 200; zero visual regressions.
  - *Failure Condition:* Missing stylesheet or broken layout on any page.
- **Complexity:** Low.

### Sub-phase 1.4: Meta title, description & H1–H6 audit
- **Objective:** Ensure every page has a unique title, description, and single `<h1>` with logical `<h2>`/`<h3>` hierarchy.
- **Dependencies:** 1.3.
- **Testing & Acceptance Criteria:**
  - *Test:* View-source check on all 13 pages.
  - *Expected:* Exactly one `<h1>` per page; zero duplicate titles/descriptions.
  - *Failure Condition:* Multiple `<h1>` tags or empty meta description.
- **Complexity:** Low.

### Sub-phase 1.5: Canonical URL & Robots directive implementation
- **Objective:** Output `<link rel="canonical">` (preferred HTTPS/non-www extensionless URL) and `<meta name="robots">` (`index, follow` default).
- **Dependencies:** 1.3.
- **Testing & Acceptance Criteria:**
  - *Test:* Inspect `<head>` on all pages; test `noindex` override.
  - *Expected:* Self-referencing absolute canonical URL; `noindex, nofollow` renders when flagged.
  - *Failure Condition:* Relative canonical URL or query-string pollution in canonical.
- **Complexity:** Low.

### Sub-phase 1.6: Open Graph & Twitter/X Card metadata
- **Objective:** Render `og:title`, `og:description`, `og:image`, `og:url`, `og:type`, and `twitter:card` in `includes/head.php`.
- **Dependencies:** 1.3.
- **Testing & Acceptance Criteria:**
  - *Test:* Inspect `<head>` and test with Meta Sharing Debugger / Twitter Card validator.
  - *Expected:* Absolute `og:image` URL and valid card tags on every page.
  - *Failure Condition:* Missing `og:image` or relative image path.
- **Complexity:** Low.

---

## Phase 2: Technical SEO, Clean URLs, Sitemaps & Redirects

### Sub-phase 2.1: Legacy WordPress & current PHP URL inventory
- **Objective:** Verify actual availability of legacy WordPress URL sources (live sitemap, Search Console export, or FTP) and map them to new PHP routes; do not assume FTP access or completeness. Document any missing sources or unresolved URLs as blockers.
- **Dependencies:** 1.1.
- **Testing & Acceptance Criteria:**
  - *Test:* Audit available URL sources and cross-check against new PHP routes.
  - *Expected:* All verified URLs have a target route; any missing sources/unresolved URLs are explicitly logged as blockers.
  - *Failure Condition:* Unverified assumptions or unlogged missing legacy URLs.
- **Complexity:** Low.

### Sub-phase 2.2: `.htaccess` clean URLs & HTTPS/non-www canonicalization
- **Objective:** Enable extensionless URLs (`/about` -> `about.php`) and enforce HTTPS + non-www.
- **Dependencies:** 1.5, 2.1.
- **Testing & Acceptance Criteria:**
  - *Test:* `curl -I` on `/about`, `/about.php`, `http://`, `www.`, and `POST` to `send-enquiry.php`.
  - *Expected:* `/about` returns HTTP 200; `send-enquiry.php` POST still returns JSON `200/422` without redirect stripping POST body.
  - *Failure Condition:* 500 Internal Server Error or broken `send-enquiry.php` POST.
- **Complexity:** Medium.

### Sub-phase 2.3: Legacy WordPress 301/302 redirect mapping
- **Objective:** Add 301 redirects in `.htaccess` for all legacy WordPress URLs from 2.1.
- **Dependencies:** 2.1, 2.2.
- **Testing & Acceptance Criteria:**
  - *Test:* `curl -I` on each legacy URL.
  - *Expected:* `HTTP/1.1 301 Moved Permanently` pointing directly to the final canonical URL (no redirect chains).
  - *Failure Condition:* 404 or multi-hop redirect chain.
- **Complexity:** Medium.

### Sub-phase 2.4: `robots.txt` creation & validation
- **Objective:** Create `robots.txt` allowing public crawl and pointing to `sitemap.xml`. Note: `robots.txt` is a crawler directive only, **not** a security mechanism—private directories (`/admin/`, `/config/`, `/includes/`, `/vendor/`) must be protected by server-side authentication and `.htaccess` access controls.
- **Dependencies:** 2.2.
- **Testing & Acceptance Criteria:**
  - *Test:* Fetch `/robots.txt` and validate syntax.
  - *Expected:* HTTP 200 `text/plain` with valid `Sitemap:` URL.
  - *Failure Condition:* Blocking `/assets/` CSS/JS/images.
- **Complexity:** Low.

### Sub-phase 2.5: Dynamic XML Sitemap (`sitemap.php`)
- **Objective:** Generate `/sitemap.xml` containing only canonical, `index`-able URLs (auto-excluding `noindex`, deleted, and redirected pages).
- **Dependencies:** 1.5, 2.2.
- **Testing & Acceptance Criteria:**
  - *Test:* Fetch `/sitemap.xml` and validate XML schema.
  - *Expected:* `Content-Type: application/xml`; `noindex` pages absent; all URLs match canonicals.
  - *Failure Condition:* Malformed XML or inclusion of `noindex`/redirected URLs.
- **Complexity:** Medium.

### Sub-phase 2.6: Custom `404.php` page & HTTP status handling
- **Objective:** Render branded 404 page with `http_response_code(404)` for unknown routes.
- **Dependencies:** 2.2.
- **Testing & Acceptance Criteria:**
  - *Test:* Request `/non-existent-page-xyz`.
  - *Expected:* HTTP `404` status code with site header/footer and navigation links.
  - *Failure Condition:* Soft 404 returning HTTP `200`.
- **Complexity:** Low.

### Sub-phase 2.7: Conditional Hreflang & crawlable internal linking audit
- **Objective:** Add conditional `hreflang` (only rendered if multilingual alternates exist) and verify all `<a href>` links use clean canonical paths.
- **Dependencies:** 1.3, 2.2.
- **Testing & Acceptance Criteria:**
  - *Test:* Crawl local site for broken links or `href="#"` placeholders.
  - *Expected:* Zero broken internal links; `hreflang` omitted on single-language pages.
  - *Failure Condition:* Broken nav/footer/product links.
- **Complexity:** Low.

---

## Phase 3: Schema Markup & Structured Data

### Sub-phase 3.1: JSON-LD Schema helper (`includes/schema.php`)
- **Objective:** Create a reusable JSON-LD renderer.
- **Dependencies:** 1.3.
- **Testing & Acceptance Criteria:**
  - *Test:* Parse output with `JSON.parse()` / PHP `json_decode()`.
  - *Expected:* Valid JSON-LD script block.
  - *Failure Condition:* Syntax error from unescaped quotes.
- **Complexity:** Low.

### Sub-phase 3.2: Verified Organization, LocalBusiness & WebSite schema
- **Objective:** Output `Organization`, `LocalBusiness` (verified address: `82, Industrial Area A, Near Suffian Chowk, Ludhiana-141003, Punjab, India`, phone: `+91 98030-31327`, email: `info@Veerapolypack.com`), and `WebSite` schema.
- **Dependencies:** 3.1.
- **Testing & Acceptance Criteria:**
  - *Test:* Google Rich Results Test on `index.php` and `contact.php`.
  - *Expected:* Zero errors; details match footer/contact page.
  - *Failure Condition:* Unverified or mismatched NAP details.
- **Complexity:** Low.

### Sub-phase 3.3: BreadcrumbList schema integration
- **Objective:** Output `BreadcrumbList` JSON-LD matching `.product-breadcrumb` on inner pages.
- **Dependencies:** 3.1.
- **Testing & Acceptance Criteria:**
  - *Test:* Rich Results Test on `about.php`, `polystyrene.php`, `gallery.php`, `contact.php`.
  - *Expected:* Valid `BreadcrumbList` matching visible breadcrumbs.
  - *Failure Condition:* Mismatched URLs or missing `position` integers.
- **Complexity:** Low.

### Sub-phase 3.4: Product & Person schema integration (no fabricated fields)
- **Objective:** Output `Product` schema on product pages (name, description, image, brand/manufacturer—no fabricated price/rating/reviews) and `Person` schema (Mr. Sameer Mahendru) on `about.php`.
- **Dependencies:** 3.1.
- **Testing & Acceptance Criteria:**
  - *Test:* Schema.org Validator on `polystyrene.php` and `about.php`.
  - *Expected:* Valid `Product` and `Person` entities without fabricated `offers` or `aggregateRating`.
  - *Failure Condition:* Fake pricing or review markup.
- **Complexity:** Low.

### Sub-phase 3.5: Custom JSON-LD & schema validation
- **Objective:** Support optional per-page custom JSON-LD with `json_decode()` validation before output.
- **Dependencies:** 3.1.
- **Testing & Acceptance Criteria:**
  - *Test:* Pass valid and invalid JSON strings.
  - *Expected:* Valid JSON renders; invalid JSON is safely skipped/logged.
  - *Failure Condition:* Broken `<script>` tag breaking page HTML.
- **Complexity:** Low.

---

## Phase 4: Google & Third-Party Tracking Integrations

### Sub-phase 4.1: Centralized tracking config (`includes/tracking.php`)
- **Objective:** Centralize tracking IDs and script placement.
- **Dependencies:** 1.3.
- **Testing & Acceptance Criteria:**
  - *Test:* Inspect rendered HTML head/body/footer.
  - *Expected:* Clean modular include with no duplicate output.
  - *Failure Condition:* Scripts injected twice.
- **Complexity:** Low.

### Sub-phase 4.2: Search Console, Bing & GA4/GTM integration
- **Objective:** Render Google Search Console & Bing verification meta tags and async GA4/GTM snippets.
- **Dependencies:** 4.1.
- **Testing & Acceptance Criteria:**
  - *Test:* View-source & Google Tag Assistant.
  - *Expected:* Meta tags in `<head>`; GTM `<noscript>` immediately after `<body>`.
  - *Failure Condition:* Blocking script without `async`.
- **Complexity:** Low.

### Sub-phase 4.3: Google Ads, Meta Pixel & Microsoft Clarity
- **Objective:** Render Google Ads, Meta Pixel, and Microsoft Clarity snippets with privacy/consent gating so non-essential tracking does not fire before required user consent.
- **Dependencies:** 4.1.
- **Testing & Acceptance Criteria:**
  - *Test:* Network tab & Pixel Helper check before and after consent.
  - *Expected:* Non-essential tracking requests fire only when IDs are non-empty and consent is granted.
  - *Failure Condition:* Empty IDs firing requests or tracking firing prior to required consent.
- **Complexity:** Low.

### Sub-phase 4.4: Custom header/body/footer scripts & duplicate guard
- **Objective:** Provide custom script slots with a registry array preventing duplicate script injection.
- **Dependencies:** 4.1.
- **Testing & Acceptance Criteria:**
  - *Test:* Register same script key twice.
  - *Expected:* Script renders only once.
  - *Failure Condition:* Duplicate script execution.
- **Complexity:** Low.

---

## Phase 5: Database Architecture, Security & Admin Authentication

### Sub-phase 5.1: MySQL database schema & relationships (`database/schema.sql`)
- **Objective:** Create `database/schema.sql` with `users`, `pages`, `page_revisions`, `redirects`, `media`, `posts`, `categories`, `tags`, `post_categories`, `post_tags`, `site_settings`, and `audit_logs` with foreign keys and indexes.
- **Dependencies:** None.
- **Testing & Acceptance Criteria:**
  - *Test:* Import `schema.sql` into local MariaDB/MySQL.
  - *Expected:* All tables, FKs, and unique indexes (`slug`, `source_path`, `email`) create cleanly.
  - *Failure Condition:* SQL syntax or FK constraint errors.
- **Complexity:** Medium.

### Sub-phase 5.2: PDO database connection & `.htaccess` config protection
- **Objective:** Implement `config/database.php` (PDO, `ATTR_ERRMODE => ERRMODE_EXCEPTION`, `ATTR_EMULATE_PREPARES => false`) and deny HTTP access to `config/` and `database/`.
- **Dependencies:** 5.1.
- **Testing & Acceptance Criteria:**
  - *Test:* Connect via CLI PHP; request `/config/database.php` via HTTP.
  - *Expected:* DB connects; HTTP request returns `403 Forbidden`.
  - *Failure Condition:* Credentials exposed via HTTP.
- **Complexity:** Low.

### Sub-phase 5.3: Admin authentication, session security, CSRF & RBAC
- **Objective:** Build `includes/auth.php`, `admin/login.php`, `admin/logout.php` with `password_hash()`, `password_verify()`, login rate limiting, `session_regenerate_id(true)` (session fixation protection), `HttpOnly`/`SameSite=Lax`/`Secure` (on HTTPS) cookies, CSRF tokens, output escaping, and server-side RBAC checks on every protected admin action.
- **Dependencies:** 5.2.
- **Testing & Acceptance Criteria:**
  - *Test:* Attempt unauthenticated `/admin/index.php`, invalid CSRF POST, brute-force login, and unauthorized role action.
  - *Expected:* Redirects to login; invalid CSRF returns `403`; rate limiter blocks excessive attempts; valid login regenerates session ID.
  - *Failure Condition:* Session fixation, missing server-side auth check, or unauthenticated admin access.
- **Complexity:** Medium.

### Sub-phase 5.4: Seed existing PHP pages & settings with rollback plan
- **Objective:** Seed all 13 existing pages into `pages` and keep hardcoded PHP arrays as read-only fallback if DB is unavailable. Log DB connection/query failures, display an admin-visible warning when fallback mode is active, prevent stale fallback content from silently overwriting newer DB content, and document recovery/reconciliation.
- **Dependencies:** 5.1, 5.2.
- **Testing & Acceptance Criteria:**
  - *Test:* Run seed script; simulate DB failure and recovery.
  - *Expected:* Failure is logged, admin warning is shown, fallback never overwrites DB rows on reconnect, and reconciliation restores normal mode.
  - *Failure Condition:* Silent DB failure or stale fallback overwriting newer DB content.
- **Complexity:** Medium.

### Sub-phase 5.5: Audit logging (`audit_logs`) for admin actions
- **Objective:** Log login, page edits, redirect changes, media uploads, and settings updates with `user_id`, `ip_address`, and `details_json`.
- **Dependencies:** 5.2, 5.3.
- **Testing & Acceptance Criteria:**
  - *Test:* Perform admin login and edit; query `audit_logs`.
  - *Expected:* Accurate timestamped log row created.
  - *Failure Condition:* Silent state changes without audit trail.
- **Complexity:** Low.

### Sub-phase 5.6: Database backup & recovery procedure
- **Objective:** Implement scheduled `mysqldump` backups, off-site storage, and documented restore procedures; require a successful restore test before production cutover.
- **Dependencies:** 5.1, 5.2.
- **Testing & Acceptance Criteria:**
  - *Test:* Export scheduled backup `.sql`, verify off-site copy, and complete a full restore test into a clean DB before cutover.
  - *Expected:* Full data integrity restored.
  - *Failure Condition:* Corrupted dump, missing tables, or untested restore.
- **Complexity:** Low.

---

## Phase 6: Admin Dashboard – Page, Content & On-Page SEO Management

### Sub-phase 6.1: Admin layout & dashboard shell (`admin/index.php`)
- **Objective:** Build responsive admin navigation shell; clearly distinguish navigation placeholders from implemented modules so unfinished features are never represented as functional.
- **Dependencies:** 5.3.
- **Testing & Acceptance Criteria:**
  - *Test:* Log in and navigate all admin routes.
  - *Expected:* Consistent UI, zero PHP notices, and unbuilt modules clearly marked as placeholders.
  - *Failure Condition:* Broken nav links or unfinished features presented as working.
- **Complexity:** Medium.

### Sub-phase 6.2: Page content, rich-text sanitization, FAQ & revision editor
- **Objective:** Edit page body, headings, lists, tables, links, FAQs, preview page, and restore from `page_revisions`. Implement allowlist-based HTML sanitization defining permitted elements (`p`, `h2`–`h6`, `ul`, `ol`, `li`, `a`, `strong`, `em`, `table`, `thead`, `tbody`, `tr`, `th`, `td`, `br`, `img`) and attributes (`href`, `src`, `alt`, `title`, `target`, `rel`).
- **Dependencies:** 5.4, 6.1, 7.3.
- **Testing & Acceptance Criteria:**
  - *Test:* Test stored and reflected XSS payloads (`<script>`, `onerror=`, `javascript:` URLs) alongside valid HTML tables/lists; restore a previous revision.
  - *Expected:* Disallowed tags/attributes stripped; valid formatting preserved; revision restores cleanly.
  - *Failure Condition:* Stored or reflected XSS execution.
- **Complexity:** High.

### Sub-phase 6.3: On-Page SEO editor (counters, SERP preview, optional keywords, robots)
- **Objective:** Edit meta title/description (live char counters + SERP preview), optional stakeholder keywords field, canonical URL, `index/noindex`, `follow/nofollow`, OG, and Twitter tags.
- **Dependencies:** 6.2.
- **Testing & Acceptance Criteria:**
  - *Test:* Update SEO fields in admin and view-source on frontend.
  - *Expected:* Updated tags appear immediately in `includes/head.php`.
  - *Failure Condition:* Frontend ignores DB SEO fields.
- **Complexity:** Medium.

### Sub-phase 6.4: Slug management & auto-301 redirect prompt
- **Objective:** Allow editing page slugs with uniqueness validation and an automatic prompt to create a 301 redirect from the old slug.
- **Dependencies:** 2.3, 6.3.
- **Testing & Acceptance Criteria:**
  - *Test:* Rename a page slug and accept the 301 prompt.
  - *Expected:* Old slug returns `301` to new slug; duplicate slug is rejected.
  - *Failure Condition:* 404 on old slug or duplicate slug collision.
- **Complexity:** Medium.

### Sub-phase 6.5: Redirect manager & `robots.txt` / Sitemap sync UI
- **Objective:** CRUD UI for `redirects` (301/302), `robots.txt` editor with syntax validation, and sitemap preview/sync.
- **Dependencies:** 2.4, 2.5, 6.1.
- **Testing & Acceptance Criteria:**
  - *Test:* Add a 301 redirect and edit `robots.txt` via admin.
  - *Expected:* Redirect fires immediately; `robots.txt` updates without breaking sitemap directive.
  - *Failure Condition:* Invalid `robots.txt` saved or redirect loop created.
- **Complexity:** Medium.

### Sub-phase 6.6: Admin Schema & Tracking integrations UI
- **Objective:** UI to assign schema types/custom JSON-LD per page and manage GA4/GTM/Pixel/Clarity/verification IDs in `site_settings`.
- **Dependencies:** 3.5, 4.4, 6.1.
- **Testing & Acceptance Criteria:**
  - *Test:* Update GA4 ID and custom JSON-LD in admin; inspect frontend source.
  - *Expected:* Valid JSON-LD and tracking tags render on frontend.
  - *Failure Condition:* Invalid JSON saved or duplicate tracking scripts.
- **Complexity:** Medium.

---

## Phase 7: Image SEO & Performance Optimization

### Sub-phase 7.1: Bulk compression & WebP conversion of `assets/images/`
- **Objective:** Compress the `30.17 MB` `assets/images/` directory (especially `1.7–2.26 MB` PNGs) into optimized WebP.
- **Dependencies:** None (can run independently in parallel with Phase 1/2).
- **Testing & Acceptance Criteria:**
  - *Test:* Compare total folder size and visual quality before/after.
  - *Expected:* Significant size reduction with zero broken image references.
  - *Failure Condition:* Missing images or visible artifacts.
- **Complexity:** Medium.

### Sub-phase 7.2: Responsive `srcset`, smart lazy loading (exclude LCP) & dimensions
- **Objective:** Add `loading="lazy"` to below-the-fold images (explicitly **excluding** above-the-fold/LCP hero slider images) and add `width`/`height` attributes.
- **Dependencies:** 7.1.
- **Testing & Acceptance Criteria:**
  - *Test:* Inspect hero slider `<img>` vs below-fold `<img>` and run Lighthouse.
  - *Expected:* Hero LCP image is NOT lazy-loaded; below-fold images have `loading="lazy"` and dimensions.
  - *Failure Condition:* `loading="lazy"` on LCP hero image.
- **Complexity:** Low.

### Sub-phase 7.3: Secure Admin Media Library (`admin/media.php`) & ALT/title editor
- **Objective:** Upload/replace images with strict MIME (`finfo_file`), extension whitelist (`webp`, `jpg`, `jpeg`, `png` — excluding SVG unless reliable SVG sanitization is implemented), file-size, and image-content (`getimagesize()`) validation; store uploads outside executable locations where practical; manage SEO filenames, `alt`, and `title` text.
- **Dependencies:** 5.3, 6.1.
- **Testing & Acceptance Criteria:**
  - *Test:* Upload valid WebP/JPG, attempt uploading `.svg`, and attempt uploading a `.php` file renamed to `.jpg`.
  - *Expected:* Valid image uploads, compresses, and saves to `media`; `.svg` and fake `.php` uploads are rejected.
  - *Failure Condition:* Arbitrary file upload or unsanitized SVG XSS.
- **Complexity:** Medium.

---

## Phase 8: Blog System, Content SEO & End-to-End Verification

### Sub-phase 8.1: Public blog templates & integration with 5.1 schema (`blog.php`, `blog-post.php`)
- **Objective:** Build public blog listing and single-post pages reusing `header.php`, `footer.php`, `style.css`, and the `posts`/`categories`/`tags` tables defined in Sub-phase 5.1 (without duplicating schema design).
- **Dependencies:** 5.2, 6.1.
- **Testing & Acceptance Criteria:**
  - *Test:* Load `/blog` and `/blog/{slug}` on desktop and mobile.
  - *Expected:* Clean layout, valid breadcrumbs, HTTP 200 for published posts, HTTP 404 for unknown slugs.
  - *Failure Condition:* Layout overflow or 500 error.
- **Complexity:** Medium.

### Sub-phase 8.2: Admin Blog CRUD, categories, tags & scheduling
- **Objective:** Create/edit blog posts with SEO metadata, featured image + ALT, author, categories, tags, and `published_at` scheduling.
- **Dependencies:** 6.2, 7.3, 8.1.
- **Testing & Acceptance Criteria:**
  - *Test:* Create a post scheduled for a future date and a published post.
  - *Expected:* Future post returns 404 on frontend until `published_at`; published post is visible.
  - *Failure Condition:* Scheduled post visible prematurely.
- **Complexity:** Medium.

### Sub-phase 8.3: Blog `Article` schema & automatic sitemap inclusion
- **Objective:** Output `Article` JSON-LD on `blog-post.php` and auto-include published, `index`-able posts in `sitemap.php`.
- **Dependencies:** 2.5, 3.1, 8.1.
- **Testing & Acceptance Criteria:**
  - *Test:* Rich Results Test on a blog post; inspect `/sitemap.xml`.
  - *Expected:* Valid `Article` schema; published post appears in `/sitemap.xml`, draft/scheduled posts do not.
  - *Failure Condition:* Draft posts in `sitemap.xml`.
- **Complexity:** Low.

### Sub-phase 8.4: Final End-to-End SEO, Performance & Regression QA
- **Objective:** Full verification of meta tags, canonicals, robots, sitemap, redirects, schema, tracking, `send-enquiry.php` forms, chatbot, and mobile responsiveness.
- **Dependencies:** All previous sub-phases.
- **Testing & Acceptance Criteria:**
  - *Test:* Run Lighthouse, Rich Results Test, `curl -I` redirect/status checks, and submit all 3 forms (`contact.php`, `product-page.php`, chatbot).
  - *Expected:* Zero regressions; all SEO and functional checks pass.
  - *Failure Condition:* Any broken form, 404, or invalid schema/sitemap.
- **Complexity:** Medium.
