# Read-Only Content Audit: New Website vs Original Markdown Files

**Project:** `C:\xampp\htdocs\ritwik_portfolio` (live at `http://localhost/ritwik_portfolio/`)  
**Authoritative Source of Truth:** `page_content/**/*.md` (`42` Markdown files)  
**Audit Mode:** Strictly read-only (zero files, database records, or Git state modified)  
**Date:** 2026-12-29

> [!IMPORTANT]
> For this audit, the **Markdown (`.md`) files are treated as the source of truth** and every difference on the **new live website** is reported as a potential issue. No changes have been executed.

## A. Overall Summary

| Metric | Count | Notes |
|---|---|---|
| Total MD files found in `page_content/` | **42** | 1 About, 1 Contact, 11 Services, 2 Case Studies, 27 Blogs (0 duplicates, 0 unmapped) |
| Total new website pages mapped & fetched | **42** | All 42 returned **HTTP 200** |
| Pages with exact body match (excl. WP widget chrome) | **18** | Body text matches word-for-word; SEO/link differences still apply |
| Pages with body match except punctuation / UI chevron / `*` | **8** | Minor punctuation, accordion `⌄` spacing, or required `*` marker only |
| Pages with substantive body differences | **16** | Missing, modified wording, or extra content blocks |
| Pages fully matching body + SEO + links | **0** | All 42 pages are missing `<link rel="canonical">` and/or have SEO/link mismatches |
| `MISSING` content blocks (genuine, excl. WP related-posts widget) | **22** | Separate from **517** WP trailing Related Posts widget blocks skipped across 22 blogs |
| `MODIFIED` content blocks — wording / stats / labels | **21** | Exact MD vs live wording reported below |
| `MODIFIED` content blocks — punctuation / UI chevron / `*` | **54** | E.g., missing trailing `.`, `Name` vs `Name *`, `⌄` spacing, `✓` prefix |
| `EXTRA` content blocks (excl. `Home / ...` breadcrumb) | **39** | Includes real extra headings/text, FAQ answers rendered in DOM, figcaptions, alt-label h3s |
| `MISPLACED` content blocks (genuine) | **0** | Separate from **6** WP related-post title / breadcrumb overlaps |
| `LINK MISMATCH` findings (genuine, excl. WP related-posts widget) | **255** | Includes `.php` links (which 301-redirect), changed destinations, missing inline/external links, and 3 social links moved to global footer; separate from **273** WP related-post links |
| SEO / Meta tag mismatches | **125** | Missing `<link rel="canonical">`: **42/42**, `<title>` differs: **42/42**, `<meta name="description">` differs: **41/42** (of which **9** are truncated mid-word!) |

### Key Systemic Observations & Caveats

1. **Missing `<link rel="canonical">` across all 42/42 pages:** Every MD file lists a `## Canonical URL`, but zero live pages currently render a `<link rel="canonical">` tag. Note that some MD `## Canonical URL` values still reference pre-reorganization paths (e.g., `/about-us/`, `/contact-us/`, `/case-studies/...`, `/branding-design-for-delhi-businesses/`, or root-level service slugs without `/service/`), so verify intended canonical targets before adding tags.
2. **Truncated `<meta name="description">` on 9 live DB pages:** 8 blogs are hard-cut at exactly **320 chars** mid-word, and `case_studies/digital_marketing_ngo.md` is cut at **105 chars** right before `'t` (`"...the biggest obstacle wasn"`). Every MD file has a complete, concise meta summary (except `about.md`, whose `## Summary` is a scrape artifact: `"01"`).
3. **Internal `.php` links causing extra 301 hops:** Live service pages, blogs, and case studies output `.php` links (`contact.php`, `index.php`, `blogs.php`, `case-studies.php`, `freelance-graphic-designer-in-delhi.php`, etc.). Verified via HTTP check (no redirect follow): all of them return **301** to the clean URL (e.g., `/service/...` or `/contact`). On `/service/...` pages, `<base href="/ritwik_portfolio/">` prevents broken relative paths, so they work but incur unnecessary redirects.
4. **WordPress Export Artifacts Present in MD Files (separated from genuine issues):**
   - **Trailing Related Posts widget** on 22 of 27 blog MD files (5 posts with `September ..., 2026 | by mukesh` and `Read More →`), accounting for **517** raw `MISSING` blocks and **273** raw `LINK MISMATCH` entries excluded from the genuine counts above.
   - **`Scroll to Top`** and **`By asif / September 18, 2026`** WP scrape lines skipped consistently.
   - **Zeroed animated counters in `services/best-marketing-consultant.md`:** MD has `0 M+`, `0 +`, `0 +`, `0`, `0 K`, `0 +`, `0 %`, whereas live displays `100 M+`, `100 +`, `500 +`, `6`, `100 K`, `120 +`, `98 %`. Listed faithfully below as `MODIFIED` / `MISSING` / `EXTRA` (since MD is source of truth), **but do NOT blindly overwrite live stats with `0` without confirming** — those zeros are almost certainly WordPress JS counter-animation export artifacts.
5. **Site-wide phone typo shared identically by BOTH MD and Live (all 27/27 blogs):** Every blog MD file and every live blog page displays **`9289626386`** instead of the website's actual contact number **`9289626986`** (digit `3` vs `9`). Flagged as an informational alert since MD and live match each other on this string.
6. **Prior approved edit note (`services/graphic-designer.md`):** In the previous turn, the user explicitly approved updating `page_content/services/graphic-designer.md` to match live `/service/freelance-graphic-designer-in-delhi`. Current on-disk file was audited as-is (body matches 100%; backup of prior MD exists outside the repo in scratch).
7. **Missing `page_content/` overview MD files:** No `services.md`, `case-studies.md`, `blogs.md`, `index.md`, or `projects.md` exist in `page_content/`. Therefore Homepage, `/services`, `/blogs`, `/case-studies`, and `/projects` have no MD counterpart to audit.
8. **Suspicious external anchor links in MD blog files:** Several blog MD files contain off-topic or third-party Web 2.0 / profile links (e.g., `issuu.com/mukeshadsinsights`, `medium.com/@Ritwik.`, `pikumil.com`, `site123.me`, `weebly.com`, `wikikarts.com`, `godaddysites.com`, `tumblr.com`, `pin.it`, `mn.co`, `mystrikingly.com`, `inflearn.com`, `4shared.com`, `penzu.com`, `sites.google.com`) that are **absent** from the live website — including `"best running shoes under 3000"` linked to `pikumil.com` in `what-is-smo-and-how-is-it-different-from-seo.md`. Review before restoring any of these links!

### Complete 42-Page Overview Matrix

| # | MD File | Live URL | HTTP | Body Sim | MISS | MOD (Word/Punct) | EXT | MISP | LINK | SEO | Status |
|---:|---|---|---:|---:|---:|---:|---:|---:|---:|---:|---|
| 1 | `about.md` | `/about` | 200 | 0.967 | 1 | 4/0 | 2 | 0 | 0 | 3 | DIFFS (Body + SEO/Links) |
| 2 | `blogs/branding-design-for-delhi-businesses.md` | `/why-branding-design-matters-more-than-a-logo-for-delhi-businesses` | 200 | 0.995 | 0 | 0/0 | 0 | 0 | 7 | 3 | BODY MATCH (SEO/Links differ) |
| 3 | `blogs/choose-social-media-marketing-agency-delhi.md` | `/how-to-choose-the-right-social-media-marketing-agency-in-delhi` | 200 | 0.932 | 0 | 0/0 | 0 | 0 | 9 | 3 | BODY MATCH (SEO/Links differ) |
| 4 | `blogs/common-performance-marketing-mistakes.md` | `/common-performance-marketing-mistakes-that-waste-ad-budget` | 200 | 0.919 | 0 | 0/1 | 0 | 0 | 7 | 3 | MINOR DIFFS (Punct/UI + SEO/Links) |
| 5 | `blogs/common-ppc-campaign-mistakes.md` | `/common-ppc-campaign-mistakes-that-drain-your-budget` | 200 | 0.923 | 0 | 0/0 | 0 | 0 | 8 | 3 | BODY MATCH (SEO/Links differ) |
| 6 | `blogs/common-seo-myths-delhi-business-owners.md` | `/common-seo-myths-delhi-business-owners-still-believe` | 200 | 0.918 | 0 | 0/0 | 0 | 0 | 9 | 3 | BODY MATCH (SEO/Links differ) |
| 7 | `blogs/common-smo-mistakes-hurt-engagement.md` | `/common-smo-mistakes-that-hurt-engagement-and-how-to-fix-them` | 200 | 0.890 | 0 | 0/0 | 0 | 0 | 7 | 3 | BODY MATCH (SEO/Links differ) |
| 8 | `blogs/ecommerce-management-mistakes-delhi-brands-make.md` | `/common-ecommerce-management-mistakes-delhi-brands-make` | 200 | 0.997 | 0 | 0/0 | 0 | 0 | 6 | 3 | BODY MATCH (SEO/Links differ) |
| 9 | `blogs/ecommerce-management-services-guide-delhi.md` | `/how-ecommerce-management-services-help-online-stores-grow-in-delhi` | 200 | 0.995 | 0 | 0/0 | 0 | 0 | 5 | 3 | BODY MATCH (SEO/Links differ) |
| 10 | `blogs/ecommerce-management-vs-ecommerce-marketing.md` | `/ecommerce-management-vs-ecommerce-marketing-whats-the-difference` | 200 | 0.996 | 0 | 0/1 | 0 | 0 | 7 | 3 | MINOR DIFFS (Punct/UI + SEO/Links) |
| 11 | `blogs/google-ads-vs-meta-ads-delhi-businesses.md` | `/google-ads-vs-meta-ads-which-works-better-for-delhi-businesses` | 200 | 0.929 | 0 | 0/0 | 0 | 0 | 8 | 3 | BODY MATCH (SEO/Links differ) |
| 12 | `blogs/how-to-choose-branding-consultant-delhi.md` | `/how-to-choose-the-right-branding-consultant-in-delhi` | 200 | 0.932 | 0 | 1/1 | 0 | 0 | 9 | 3 | DIFFS (Body + SEO/Links) |
| 13 | `blogs/how-to-choose-right-ppc-expert-delhi.md` | `/how-to-choose-the-right-ppc-expert-for-your-business-in-delhi` | 200 | 0.934 | 0 | 1/0 | 0 | 0 | 8 | 3 | DIFFS (Body + SEO/Links) |
| 14 | `blogs/how-to-choose-seo-expert-in-delhi.md` | `/how-to-choose-the-right-seo-expert-in-delhi` | 200 | 0.934 | 0 | 0/0 | 0 | 0 | 9 | 3 | BODY MATCH (SEO/Links differ) |
| 15 | `blogs/organic-vs-paid-social-media-marketing-strategy.md` | `/organic-vs-paid-social-media-marketing-whats-the-right-mix` | 200 | 0.935 | 0 | 0/0 | 0 | 0 | 9 | 3 | BODY MATCH (SEO/Links differ) |
| 16 | `blogs/performance-marketing-agencies-delhi-track-roi.md` | `/how-performance-marketing-agencies-track-roi-for-delhi-businesses` | 200 | 0.920 | 0 | 0/0 | 0 | 0 | 8 | 3 | BODY MATCH (SEO/Links differ) |
| 17 | `blogs/performance-marketing-vs-traditional-advertising.md` | `/what-is-performance-marketing-and-how-it-differs-from-traditional-advertising` | 200 | 0.925 | 0 | 0/0 | 0 | 0 | 9 | 3 | BODY MATCH (SEO/Links differ) |
| 18 | `blogs/product-photography-mistakes-online-sales.md` | `/product-photography-mistakes-that-hurt-online-sales` | 200 | 0.921 | 0 | 0/1 | 0 | 0 | 9 | 3 | MINOR DIFFS (Punct/UI + SEO/Links) |
| 19 | `blogs/professional-product-photography-ecommerce-sales.md` | `/why-professional-product-photography-boosts-ecommerce-sales` | 200 | 0.922 | 0 | 0/0 | 0 | 0 | 7 | 3 | BODY MATCH (SEO/Links differ) |
| 20 | `blogs/professional-product-shoot-delhi.md` | `/what-to-expect-from-a-professional-product-shoot-in-delhi` | 200 | 0.935 | 0 | 0/1 | 0 | 0 | 10 | 3 | MINOR DIFFS (Punct/UI + SEO/Links) |
| 21 | `blogs/professional-video-editing-for-brand-content.md` | `/why-professional-video-editing-matters-for-brand-content` | 200 | 0.892 | 0 | 1/3 | 0 | 0 | 7 | 3 | DIFFS (Body + SEO/Links) |
| 22 | `blogs/reels-vs-long-form-video-brand-growth.md` | `/reels-vs-long-form-video-what-works-better-for-brand-growth` | 200 | 0.929 | 0 | 0/0 | 1 | 0 | 8 | 3 | DIFFS (Body + SEO/Links) |
| 23 | `blogs/signs-brand-identity-needs-redesign.md` | `/signs-your-brand-identity-needs-a-redesign` | 200 | 0.929 | 0 | 0/0 | 0 | 0 | 7 | 3 | BODY MATCH (SEO/Links differ) |
| 24 | `blogs/signs-website-needs-seo-expert-delh.md` | `/signs-your-website-needs-an-seo-expert-not-a-diy-approach` | 200 | 0.897 | 1 | 0/0 | 0 | 0 | 8 | 3 | DIFFS (Body + SEO/Links) |
| 25 | `blogs/smo-services-improve-brand-visibility.md` | `/how-smo-services-improve-brand-visibility-on-social-media` | 200 | 0.930 | 0 | 0/0 | 0 | 0 | 9 | 3 | BODY MATCH (SEO/Links differ) |
| 26 | `blogs/social-media-strategy-needs-professional-help.md` | `/signs-your-social-media-strategy-needs-professional-help` | 200 | 0.918 | 0 | 0/1 | 0 | 0 | 7 | 3 | MINOR DIFFS (Punct/UI + SEO/Links) |
| 27 | `blogs/video-editing-mistakes-that-reduce-engagement.md` | `/common-video-editing-mistakes-that-reduce-engagement` | 200 | 0.990 | 0 | 0/0 | 1 | 0 | 5 | 3 | DIFFS (Body + SEO/Links) |
| 28 | `blogs/what-is-smo-and-how-is-it-different-from-seo.md` | `/what-is-smo-and-how-its-different-from-seo` | 200 | 0.893 | 1 | 0/1 | 0 | 0 | 9 | 3 | DIFFS (Body + SEO/Links) |
| 29 | `case_studies/digital_marketing_ngo.md` | `/digital-marketing-case-study-for-ngo` | 200 | 0.985 | 2 | 3/0 | 1 | 0 | 2 | 3 | DIFFS (Body + SEO/Links) |
| 30 | `case_studies/meta_ads.md` | `/meta-ads-case-study-for-education` | 200 | 0.973 | 3 | 3/0 | 0 | 0 | 2 | 3 | DIFFS (Body + SEO/Links) |
| 31 | `contact.md` | `/contact` | 200 | 0.547 | 4 | 0/2 | 4 | 0 | 3 | 3 | DIFFS (Body + SEO/Links) |
| 32 | `services/best-marketing-consultant.md` | `/service/best-digital-marketing-consultant` | 200 | 0.825 | 1 | 8/2 | 20 | 0 | 2 | 3 | DIFFS (Body + SEO/Links) |
| 33 | `services/e-commerce.md` | `/service/e-commerce-management-services-in-delhi` | 200 | 0.982 | 2 | 0/0 | 0 | 0 | 3 | 3 | DIFFS (Body + SEO/Links) |
| 34 | `services/graphic-designer.md` | `/service/freelance-graphic-designer-in-delhi` | 200 | 1.000 | 0 | 0/0 | 0 | 0 | 2 | 2 | BODY MATCH (SEO/Links differ) |
| 35 | `services/performance-marketing-consultant-in-delhi.md` | `/service/performance-marketing-consultant-in-delhi` | 200 | 0.889 | 2 | 0/16 | 10 | 0 | 3 | 3 | DIFFS (Body + SEO/Links) |
| 36 | `services/ppc-expert-in-delhi.md` | `/service/ppc-expert-in-delhi` | 200 | 0.965 | 3 | 0/0 | 0 | 0 | 3 | 3 | DIFFS (Body + SEO/Links) |
| 37 | `services/product-shoot-service-in-delhi.md` | `/service/product-shoot-services-in-delhi` | 200 | 0.977 | 2 | 0/0 | 0 | 0 | 3 | 3 | DIFFS (Body + SEO/Links) |
| 38 | `services/seo-expert-in-delhi.md` | `/service/seo-expert-in-delhi` | 200 | 0.999 | 0 | 0/0 | 0 | 0 | 4 | 3 | BODY MATCH (SEO/Links differ) |
| 39 | `services/smo-service-in-delhi.md` | `/service/smo-services-in-delhi` | 200 | 0.989 | 0 | 0/1 | 0 | 0 | 4 | 3 | MINOR DIFFS (Punct/UI + SEO/Links) |
| 40 | `services/social-media-marketing-agency-in-delhi.md` | `/service/social-media-marketing-consultant-in-delhi` | 200 | 0.996 | 0 | 0/10 | 0 | 0 | 5 | 3 | MINOR DIFFS (Punct/UI + SEO/Links) |
| 41 | `services/video-editing-service-in-delhi.md` | `/service/video-editing-services-in-delhi` | 200 | 1.000 | 0 | 0/13 | 0 | 0 | 4 | 3 | MINOR DIFFS (Punct/UI + SEO/Links) |
| 42 | `services/website-designer-in-delhi.md` | `/service/website-designer-in-delhi` | 200 | 0.999 | 0 | 0/0 | 0 | 0 | 4 | 3 | BODY MATCH (SEO/Links differ) |

> *Note:* `Body Sim` for `services/ppc-expert-in-delhi.md` is computed with `autojunk=False` (`0.9645`; 63/67 blocks match cleanly). Blog `MISS` / `LINK` counts exclude WP trailing Related Posts widget residue (see individual page entries for skipped counts).

---

## B. Page-by-Page Comparison (All 42 Mapped Pages)

### 1. `about.md` ↔ `/about`
- **HTTP Status:** 200 | **Overall Status:** DIFFS (Body + SEO/Links) | **MD Type:** `Company information` | **Blocks:** MD 32 / Live 34 (Matched exact/paired: 27)
- **WP Scrape Residue Excluded:** 0 related-post blocks, 0 related-post links, 0 breadcrumb/card overlaps, artifacts=['Scroll to Top']
- **SEO / Meta Differences:**
  - `title`:
    - **MD:** About Us - Ritiwk Sachdeva
    - **Live:** About Ritwik Sachdeva \| Digital Marketing Consultant
  - `meta_description` (live len=92, md len=2):
    - **MD:** 01
    - **Live:** About Ritwik Sachdeva - Digital Marketing Consultant, Delhi. The Person Behind the Strategy.
  - `canonical_tag`: MD=`https://ritwiksachdeva.in/about-us/` | Live=`(missing <link rel="canonical">)`
- **MISSING on Live (1):**
  - `[h2]` under *In His Own Words & From Clients*: Brands He's Worked With
- **MODIFIED — Wording / Stats / Labels (4):**
  - `[h3 → h3]` under *How an Engagement Actually Runs*:
    - **MD:** Audit & Discovery
    - **Live:** 01 - Audit & Discovery
  - `[h3 → h3]` under *Audit & Discovery*:
    - **MD:** Strategy Built for the Business
    - **Live:** 02 - Strategy Built for the Business
  - `[h3 → h3]` under *Strategy Built for the Business*:
    - **MD:** Execution Across Channels
    - **Live:** 03 - Execution Across Channels
  - `[h3 → h3]` under *Execution Across Channels*:
    - **MD:** Transparent Reporting
    - **Live:** 04 - Transparent Reporting
- **EXTRA on Live (2):**
  - `[h1]` under *(Top)*: THE BEST MARKETING CONSULTANT IN DELHI
  - `[h2]` under *04 - Transparent Reporting*: Client Video Testimonial
- **Heading Tag Level Shifts (1):** `h1→h3` The Person Behind the Strategy
- **Formatting Split/Merge (text present on both, split differently):** MD=0, Live=1

### 2. `blogs/branding-design-for-delhi-businesses.md` ↔ `/why-branding-design-matters-more-than-a-logo-for-delhi-businesses`
- **HTTP Status:** 200 | **Overall Status:** BODY MATCH (SEO/Links differ) | **MD Type:** `Blog` | **Blocks:** MD 41 / Live 42 (Matched exact/paired: 41)
- **WP Scrape Residue Excluded:** 0 related-post blocks, 0 related-post links, 0 breadcrumb/card overlaps, artifacts=['Scroll to Top']
- **SEO / Meta Differences:**
  - `title`:
    - **MD:** Branding Design for Delhi Businesses
    - **Live:** Why Branding Design Matters More Than a Logo for Delhi Businesses \| Ritwik Sachdeva
  - `meta_description` (live len=292, md len=182):
    - **MD:** Explore how branding design, brand identity design, visual branding strategy, and a branding design consultant in Delhi can help businesses build consistency, trust, and recognition.
    - **Live:** Most Delhi business owners think branding is done once they've paid someone ₹5,000 for a logo on Fiverr. It isn't. A logo is one asset inside a much bigger system - and if that system doesn't exist, the logo ends up looking like a sticker slapped on a shop that has nothing else going for it.
  - `canonical_tag`: MD=`https://ritwiksachdeva.in/branding-design-for-delhi-businesses/` | Live=`(missing <link rel="canonical">)`
- **Heading Tag Level Shifts (2):** `h4→h2` Common questions Delhi businesses ask; `h4→h2` Building a brand that Delhi actually remembers
- **LINK MISMATCH (7):**
  - `missing_link_on_live` — *business profile*: MD=`https://ritwiksachdeva.in/freelance-graphic-designer-in-delhi/` | Live=`(not found on live page)`
  - `destination_changed` — *ritwiksachdeva.in*: MD=`https://ritwiksachdeva.in/` | Live=`index.php`
  - `live_file_extension` — *Home*: MD=`(expected clean URL)` | Live=`index.php`
  - `live_file_extension` — *Blogs*: MD=`(expected clean URL)` | Live=`blogs.php`
  - `live_file_extension` — *branding design consultant*: MD=`(expected clean URL)` | Live=`freelance-graphic-designer-in-delhi.php`
  - `live_file_extension` — *graphic design and branding design consulting*: MD=`(expected clean URL)` | Live=`freelance-graphic-designer-in-delhi.php`
  - `live_file_extension` — *ritwiksachdeva.in*: MD=`(expected clean URL)` | Live=`index.php`

### 3. `blogs/choose-social-media-marketing-agency-delhi.md` ↔ `/how-to-choose-the-right-social-media-marketing-agency-in-delhi`
- **HTTP Status:** 200 | **Overall Status:** BODY MATCH (SEO/Links differ) | **MD Type:** `Blog` | **Blocks:** MD 87 / Live 64 (Matched exact/paired: 63)
- **WP Scrape Residue Excluded:** 22 related-post blocks, 12 related-post links, 1 breadcrumb/card overlaps, artifacts=['Scroll to Top']
- **SEO / Meta Differences:**
  - `title`:
    - **MD:** Social Media Marketing Agency in Delhi: 5 Proven Tips
    - **Live:** How to Choose the Right Social Media Marketing Agency in Delhi \| Ritwik Sachdeva
  - `meta_description` (live len=320, md len=140):
    - **MD:** Choose the right social media marketing agency in Delhi with 5 practical tips covering strategy, platforms, reporting, pricing, and results.
    - **Live:** If you're comparing a social media marketing agency in Delhi, the decision usually comes down to four things: what they've actually built before, whether they know the platforms you need (not just Instagram), how honestly they report numbers, and whether they can explain a content strategy beyond "we'll post consistent
  - `canonical_tag`: MD=`https://ritwiksachdeva.in/choose-social-media-marketing-agency-delhi/` | Live=`(missing <link rel="canonical">)`
- **Heading Tag Level Shifts (6):** `h3→h2` Check Platform Expertise, Not Just Platform Presence; `h3→h2` Demand Reporting Transparency Upfront; `h4→h2` Ask How They Actually Build a Content Strategy; `h4→h2` Red Flags Worth Walking Away From; `h5→h2` Making the Final Call; `h6→h2` FAQs
- **LINK MISMATCH (9):**
  - `destination_changed` — *social media marketing agency in Delhi*: MD=`https://ritwiksachdeva.in/smo-services-in-delhi/` | Live=`social-media-marketing-consultant-in-delhi.php`
  - `missing_link_on_live` — *seasonal patterns*: MD=`https://medium.com/@Ritwik./what-happens-when-you-scale-google-ads-before-fixing-your-sales-process-3912cea6bac8?postPublishedType=initial` | Live=`(not found on live page)`
  - `destination_changed` — *social media marketing agency*: MD=`https://ritwiksachdeva.in/smo-services-in-delhi/` | Live=`social-media-marketing-consultant-in-delhi.php`
  - `destination_changed` — *ritwiksachdeva.in*: MD=`https://ritwiksachdeva.in/` | Live=`index.php`
  - `live_file_extension` — *Home*: MD=`(expected clean URL)` | Live=`index.php`
  - `live_file_extension` — *Blogs*: MD=`(expected clean URL)` | Live=`blogs.php`
  - `live_file_extension` — *social media marketing agency in Delhi*: MD=`(expected clean URL)` | Live=`social-media-marketing-consultant-in-delhi.php`
  - `live_file_extension` — *social media marketing agency*: MD=`(expected clean URL)` | Live=`social-media-marketing-consultant-in-delhi.php`
  - `live_file_extension` — *ritwiksachdeva.in*: MD=`(expected clean URL)` | Live=`index.php`
- **Formatting Split/Merge (text present on both, split differently):** MD=1, Live=0

### 4. `blogs/common-performance-marketing-mistakes.md` ↔ `/common-performance-marketing-mistakes-that-waste-ad-budget`
- **HTTP Status:** 200 | **Overall Status:** MINOR DIFFS (Punct/UI + SEO/Links) | **MD Type:** `Blog` | **Blocks:** MD 80 / Live 58 (Matched exact/paired: 55)
- **WP Scrape Residue Excluded:** 24 related-post blocks, 12 related-post links, 0 breadcrumb/card overlaps, artifacts=['Scroll to Top']
- **SEO / Meta Differences:**
  - `title`:
    - **MD:** Common Performance Marketing Mistakes That Waste Ad Budget
    - **Live:** Common Performance Marketing Mistakes That Waste Ad Budget \| Ritwik Sachdeva
  - `meta_description` (live len=273, md len=149):
    - **MD:** Discover common performance marketing mistakes like poor targeting, weak creatives, no A/B testing, and poor analytics that can waste your ad budget.
    - **Live:** Common Performance Marketing Mistakes are one of the biggest reasons ad spend gets wasted. Most wasted ad spend doesn't come from a bad platform or a stingy algorithm - it comes from performance marketing mistakes that show up early in a campaign and just never get caught.
  - `canonical_tag`: MD=`https://ritwiksachdeva.in/common-performance-marketing-mistakes/` | Live=`(missing <link rel="canonical">)`
- **MODIFIED — Punctuation / UI Marker (1):**
  - `[p → p]` under *No A/B Testing: Guessing Instead of Knowing*: MD `Without structured testing, " campaign optimization " usually just means turning off whatever looks worst today - which isn't optimization, it's reaction.` vs Live `Without structured testing, "campaign optimization" usually just means turning off whatever looks worst today - which isn't optimization, it's reaction.`
- **Heading Tag Level Shifts (6):** `h2→h3` Poor Targeting: Spending to Reach People Who Were Never Going to Buy; `h2→h3` Weak Creatives: The Ad That Looks Fine but Says Nothing; `h4→h3` Ignoring Analytics: Optimizing the Wrong Number; `h5→h3` The Pattern Behind All Four; `h6→h2` Frequently Asked Questions; `h6→h2` Getting Your Campaigns Reviewed
- **LINK MISMATCH (7):**
  - `missing_link_on_live` — *Common Performance Marketing Mistakes*: MD=`https://ritwiksachdeva.in/performance-marketing-consultant-in-delhi/` | Live=`(not found on live page)`
  - `missing_link_on_live` — *campaign optimization*: MD=`https://medium.com/@Ritwik./google-ads-management-fees-in-delhi-2026-complete-cost-breakdown-top-partner-pricing-d76482043c11` | Live=`(not found on live page)`
  - `missing_link_on_live` — *Performance Marketing Consultant & Agency*: MD=`https://ritwiksachdeva.in/` | Live=`(not found on live page)`
  - `destination_changed` — *ritwiksachdeva.in*: MD=`https://ritwiksachdeva.in/` | Live=`index.php`
  - `live_file_extension` — *Home*: MD=`(expected clean URL)` | Live=`index.php`
  - `live_file_extension` — *Blogs*: MD=`(expected clean URL)` | Live=`blogs.php`
  - `live_file_extension` — *ritwiksachdeva.in*: MD=`(expected clean URL)` | Live=`index.php`
- **Formatting Split/Merge (text present on both, split differently):** MD=0, Live=1

### 5. `blogs/common-ppc-campaign-mistakes.md` ↔ `/common-ppc-campaign-mistakes-that-drain-your-budget`
- **HTTP Status:** 200 | **Overall Status:** BODY MATCH (SEO/Links differ) | **MD Type:** `Blog` | **Blocks:** MD 73 / Live 50 (Matched exact/paired: 49)
- **WP Scrape Residue Excluded:** 24 related-post blocks, 12 related-post links, 0 breadcrumb/card overlaps, artifacts=['Scroll to Top']
- **SEO / Meta Differences:**
  - `title`:
    - **MD:** PPC Campaign Mistakes: 4 Ways to Stop Wasting Ad Budget
    - **Live:** Common PPC Campaign Mistakes That Drain Your Budget \| Ritwik Sachdeva
  - `meta_description` (live len=221, md len=171):
    - **MD:** Discover common PPC campaign mistakes that drain your Google Ads budget and learn practical ways to reduce wasted clicks, improve conversions, and optimize ad performance.
    - **Live:** PPC campaign mistakes can quietly drain your Google Ads budget if they're not identified and fixed early. If your Google Ads spend keeps climbing but sales don't move with it, the problem is usually hiding in plain sight.
  - `canonical_tag`: MD=`https://ritwiksachdeva.in/common-ppc-campaign-mistakes/` | Live=`(missing <link rel="canonical">)`
- **Heading Tag Level Shifts (3):** `h3→h2` How These Mistakes Compound; `h4→h2` Frequently Asked Questions; `h6→h2` Getting Your PPC Spend Back Under Control
- **LINK MISMATCH (8):**
  - `missing_link_on_live` — *PPC campaign mistakes*: MD=`https://ritwiksachdeva.in/ppc-expert-in-delhi/` | Live=`(not found on live page)`
  - `missing_link_on_live` — *google ads budget waste*: MD=`https://6a7addf94b34b.site123.me/blog/top-google-ads-specialists-in-delhi-for-startup-and-business-scaling-2026` | Live=`(not found on live page)`
  - `destination_changed` — *PPC Expert*: MD=`https://ritwiksachdeva.in/ppc-expert-in-delhi/` | Live=`ppc-expert-in-delhi.php`
  - `destination_changed` — *ritwiksachdeva.in*: MD=`https://ritwiksachdeva.in/` | Live=`index.php`
  - `live_file_extension` — *Home*: MD=`(expected clean URL)` | Live=`index.php`
  - `live_file_extension` — *Blogs*: MD=`(expected clean URL)` | Live=`blogs.php`
  - `live_file_extension` — *PPC Expert*: MD=`(expected clean URL)` | Live=`ppc-expert-in-delhi.php`
  - `live_file_extension` — *ritwiksachdeva.in*: MD=`(expected clean URL)` | Live=`index.php`

### 6. `blogs/common-seo-myths-delhi-business-owners.md` ↔ `/common-seo-myths-delhi-business-owners-still-believe`
- **HTTP Status:** 200 | **Overall Status:** BODY MATCH (SEO/Links differ) | **MD Type:** `Blog` | **Blocks:** MD 65 / Live 42 (Matched exact/paired: 41)
- **WP Scrape Residue Excluded:** 24 related-post blocks, 12 related-post links, 0 breadcrumb/card overlaps, artifacts=['Scroll to Top']
- **SEO / Meta Differences:**
  - `title`:
    - **MD:** SEO Myths for Delhi Businesses: 7 Costly Mistakes
    - **Live:** Common SEO Myths Delhi Business Owners Still Believe \| Ritwik Sachdeva
  - `meta_description` (live len=259, md len=150):
    - **MD:** Discover common SEO myths that can hurt your rankings. Learn what Delhi businesses should know about keywords, meta tags, SEO results, and modern SEO.
    - **Live:** SEO Myths for Delhi Business Owners can make it harder to grow your website in search results. Many businesses still follow outdated advice, such as stuffing keywords into every sentence, focusing on meta keywords, or expecting SEO results within a few weeks.
  - `canonical_tag`: MD=`https://ritwiksachdeva.in/common-seo-myths-delhi-business-owners/` | Live=`(missing <link rel="canonical">)`
- **Heading Tag Level Shifts (3):** `h3→h2` Why these outdated SEO practices keep spreading; `h4→h2` Frequently Asked Questions; `h6→h2` Get a Straight Answer on Where Your SEO Actually Stands
- **LINK MISMATCH (9):**
  - `missing_link_on_live` — *SEO Myths for Delhi Business Owners*: MD=`https://ritwiksachdeva.in/seo-expert-in-delhi/` | Live=`(not found on live page)`
  - `missing_link_on_live` — *Best ecommerce management*: MD=`https://ritwiksachdeva.in/e-commerce-management-services-in-delhi/` | Live=`(not found on live page)`
  - `missing_link_on_live` — *why click this result*: MD=`https://www.inflearn.com/en/users/1840341/@ritwikksachdeva` | Live=`(not found on live page)`
  - `missing_link_on_live` — *SEO Expert Delhi guide*: MD=`https://ritwiksachdeva.in/` | Live=`(not found on live page)`
  - `destination_changed` — *ritwiksachdeva.in*: MD=`https://ritwiksachdeva.in/` | Live=`index.php`
  - `live_file_extension` — *Home*: MD=`(expected clean URL)` | Live=`index.php`
  - `live_file_extension` — *Blogs*: MD=`(expected clean URL)` | Live=`blogs.php`
  - `live_file_extension` — *SEO Expert Delhi*: MD=`(expected clean URL)` | Live=`seo-expert-in-delhi.php`
  - `live_file_extension` — *ritwiksachdeva.in*: MD=`(expected clean URL)` | Live=`index.php`

### 7. `blogs/common-smo-mistakes-hurt-engagement.md` ↔ `/common-smo-mistakes-that-hurt-engagement-and-how-to-fix-them`
- **HTTP Status:** 200 | **Overall Status:** BODY MATCH (SEO/Links differ) | **MD Type:** `Blog` | **Blocks:** MD 60 / Live 38 (Matched exact/paired: 36)
- **WP Scrape Residue Excluded:** 23 related-post blocks, 12 related-post links, 1 breadcrumb/card overlaps, artifacts=['Scroll to Top']
- **SEO / Meta Differences:**
  - `title`:
    - **MD:** Common SMO Mistakes: 4 Ways to Boost Engagement
    - **Live:** Common SMO Mistakes That Hurt Engagement (And How to Fix Them) \| Ritwik Sachdeva
  - `meta_description` (live len=218, md len=136):
    - **MD:** Learn the common SMO mistakes that hurt engagement and discover practical ways to improve social media reach, interactions, and results.
    - **Live:** Most brands don't lose engagement because their content is bad - they lose it because of small, repeatable social media optimization errors that quietly cap reach before the algorithm even gets a fair shot at the post.
  - `canonical_tag`: MD=`https://ritwiksachdeva.in/common-smo-mistakes-hurt-engagement/` | Live=`(missing <link rel="canonical">)`
- **Heading Tag Level Shifts (4):** `h2→h3` Inconsistent Posting Kills Momentum Before It Starts; `h4→h3` Generic Content Doesn't Give the Algorithm (or People) a Reason to Stop Scrolling; `h5→h3` No Community Interaction Signals to the Algorithm That the Post Isn't Working; `h6→h2` FAQs
- **LINK MISMATCH (7):**
  - `missing_link_on_live` — *social media optimization*: MD=`https://ritwiksachdeva.in/smo-services-in-delhi/` | Live=`(not found on live page)`
  - `missing_link_on_live` — *social media optimization*: MD=`https://ritwiksachdeva.in/smo-services-in-delhi/` | Live=`(not found on live page)`
  - `missing_link_on_live` — *Generic content*: MD=`https://medium.com/@Ritwik.` | Live=`(not found on live page)`
  - `destination_changed` — *ritwiksachdeva.in*: MD=`https://ritwiksachdeva.in/` | Live=`index.php`
  - `live_file_extension` — *Home*: MD=`(expected clean URL)` | Live=`index.php`
  - `live_file_extension` — *Blogs*: MD=`(expected clean URL)` | Live=`blogs.php`
  - `live_file_extension` — *ritwiksachdeva.in*: MD=`(expected clean URL)` | Live=`index.php`

### 8. `blogs/ecommerce-management-mistakes-delhi-brands-make.md` ↔ `/common-ecommerce-management-mistakes-delhi-brands-make`
- **HTTP Status:** 200 | **Overall Status:** BODY MATCH (SEO/Links differ) | **MD Type:** `Blog` | **Blocks:** MD 58 / Live 59 (Matched exact/paired: 58)
- **WP Scrape Residue Excluded:** 0 related-post blocks, 0 related-post links, 0 breadcrumb/card overlaps, artifacts=['Scroll to Top']
- **SEO / Meta Differences:**
  - `title`:
    - **MD:** Common Ecommerce Management Mistakes Delhi Brands Make
    - **Live:** Common Ecommerce Management Mistakes Delhi Brands Make \| Ritwik Sachdeva
  - `meta_description` (live len=212, md len=189):
    - **MD:** Delhi ecommerce management often lose revenue to stock mismanagement, slow fulfillment, poor customer service, and ignored analytics. Learn how to fix these and boost your platform ranking.
    - **Live:** Most ecommerce management mistakes don't show up as one big disaster - they show up as a slow leak. A few orders shipped late, a stockout on your best-seller during a sale, a support ticket that sat for two days.
  - `canonical_tag`: MD=`https://ritwiksachdeva.in/ecommerce-management-mistakes-delhi-brands-make/` | Live=`(missing <link rel="canonical">)`
- **LINK MISMATCH (6):**
  - `destination_changed` — *ecommerce management service*: MD=`https://ritwiksachdeva.in/e-commerce-management-services-in-delhi/` | Live=`e-commerce-management-services-in-delhi.php`
  - `live_file_extension` — *Home*: MD=`(expected clean URL)` | Live=`index.php`
  - `live_file_extension` — *Blogs*: MD=`(expected clean URL)` | Live=`blogs.php`
  - `live_file_extension` — *ecommerce management service*: MD=`(expected clean URL)` | Live=`e-commerce-management-services-in-delhi.php`
  - `live_file_extension` — *ecommerce management services*: MD=`(expected clean URL)` | Live=`e-commerce-management-services-in-delhi.php`
  - `live_file_extension` — *ritwiksachdeva.in*: MD=`(expected clean URL)` | Live=`index.php`

### 9. `blogs/ecommerce-management-services-guide-delhi.md` ↔ `/how-ecommerce-management-services-help-online-stores-grow-in-delhi`
- **HTTP Status:** 200 | **Overall Status:** BODY MATCH (SEO/Links differ) | **MD Type:** `Blog` | **Blocks:** MD 47 / Live 48 (Matched exact/paired: 47)
- **WP Scrape Residue Excluded:** 0 related-post blocks, 0 related-post links, 0 breadcrumb/card overlaps, artifacts=['Scroll to Top']
- **SEO / Meta Differences:**
  - `title`:
    - **MD:** Ecommerce Management Services in Delhi
    - **Live:** How Ecommerce Management Services Help Online Stores Grow in Delhi \| Ritwik Sachdeva
  - `meta_description` (live len=277, md len=160):
    - **MD:** Looking for ecommerce management services in Delhi? Get expert ecommerce management consultant support for order processing, inventory sync & marketplace growth
    - **Live:** Running an online store sounds simple until you're the one doing it - updating stock across three marketplaces at midnight, replying to a customer's "where is my order" message while another one asks for a refund, and realizing you haven't looked at your ad spend in two weeks.
  - `canonical_tag`: MD=`https://ritwiksachdeva.in/ecommerce-management-services-guide-delhi/` | Live=`(missing <link rel="canonical">)`
- **LINK MISMATCH (5):**
  - `destination_changed` — *Ecommerce management services*: MD=`https://ritwiksachdeva.in/e-commerce-management-services-in-delhi/` | Live=`e-commerce-management-services-in-delhi.php`
  - `live_file_extension` — *Home*: MD=`(expected clean URL)` | Live=`index.php`
  - `live_file_extension` — *Blogs*: MD=`(expected clean URL)` | Live=`blogs.php`
  - `live_file_extension` — *Ecommerce management services*: MD=`(expected clean URL)` | Live=`e-commerce-management-services-in-delhi.php`
  - `live_file_extension` — *ritwiksachdeva.in*: MD=`(expected clean URL)` | Live=`index.php`

### 10. `blogs/ecommerce-management-vs-ecommerce-marketing.md` ↔ `/ecommerce-management-vs-ecommerce-marketing-whats-the-difference`
- **HTTP Status:** 200 | **Overall Status:** MINOR DIFFS (Punct/UI + SEO/Links) | **MD Type:** `Blog` | **Blocks:** MD 60 / Live 61 (Matched exact/paired: 59)
- **WP Scrape Residue Excluded:** 0 related-post blocks, 0 related-post links, 0 breadcrumb/card overlaps, artifacts=['Scroll to Top']
- **SEO / Meta Differences:**
  - `title`:
    - **MD:** Ecommerce Management vs Marketing
    - **Live:** Ecommerce Management vs Ecommerce Marketing: What's the Difference \| Ritwik Sachdeva
  - `meta_description` (live len=254, md len=156):
    - **MD:** Understand the difference between ecommerce management and ecommerce marketing, including operations, inventory, fulfillment, SEO, ads, and business growth.
    - **Live:** If your online store has plenty of traffic but orders still feel unpredictable, or your ad campaigns look great on paper but returns keep eating your margin, you're probably mixing up two very different jobs: ecommerce management and ecommerce marketing.
  - `canonical_tag`: MD=`https://ritwiksachdeva.in/ecommerce-management-vs-ecommerce-marketing/` | Live=`(missing <link rel="canonical">)`
- **MODIFIED — Punctuation / UI Marker (1):**
  - `[p → p]` under *How Ritwik Sachdeva Approaches This*: MD `If you have traffic and interest but struggle with fulfillment, stock, or account issues, it's operational. If your store runs smoothly but isn't getting enough visibility or conversions, it's a marketing issue` vs Live `If you have traffic and interest but struggle with fulfillment, stock, or account issues, it's operational. If your store runs smoothly but isn't getting enough visibility or conversions, it's a marketing issue.`
- **Heading Tag Level Shifts (1):** `h4→h2` FAQs
- **LINK MISMATCH (7):**
  - `missing_link_on_live` — *ecommerce management*: MD=`https://ritwiksachdeva.in/e-commerce-management-services-in-delhi/` | Live=`(not found on live page)`
  - `destination_changed` — *E-Commerce Management Services*: MD=`https://ritwiksachdeva.in/` | Live=`e-commerce-management-services-in-delhi.php`
  - `destination_changed` — *ritwiksachdeva.in*: MD=`https://ritwiksachdeva.in/` | Live=`index.php`
  - `live_file_extension` — *Home*: MD=`(expected clean URL)` | Live=`index.php`
  - `live_file_extension` — *Blogs*: MD=`(expected clean URL)` | Live=`blogs.php`
  - `live_file_extension` — *E-Commerce Management Services*: MD=`(expected clean URL)` | Live=`e-commerce-management-services-in-delhi.php`
  - `live_file_extension` — *ritwiksachdeva.in*: MD=`(expected clean URL)` | Live=`index.php`

### 11. `blogs/google-ads-vs-meta-ads-delhi-businesses.md` ↔ `/google-ads-vs-meta-ads-which-works-better-for-delhi-businesses`
- **HTTP Status:** 200 | **Overall Status:** BODY MATCH (SEO/Links differ) | **MD Type:** `Blog` | **Blocks:** MD 86 / Live 63 (Matched exact/paired: 62)
- **WP Scrape Residue Excluded:** 24 related-post blocks, 12 related-post links, 0 breadcrumb/card overlaps, artifacts=['Scroll to Top']
- **SEO / Meta Differences:**
  - `title`:
    - **MD:** Google Ads vs Meta Ads for Delhi Businesses
    - **Live:** Google Ads vs Meta Ads: Which Works Better for Delhi Businesses \| Ritwik Sachdeva
  - `meta_description` (live len=270, md len=144):
    - **MD:** Compare Google Ads vs Meta Ads for Delhi businesses and discover which platform delivers better leads, conversions, audience targeting, and ROI.
    - **Live:** If you're running a business in Delhi and have to pick one platform to start with, the honest answer is: it depends on what stage your buyer is at. Google Ads wins when someone is already searching for what you sell - a plumber, a CA, a gym membership near Lajpat Nagar.
  - `canonical_tag`: MD=`https://ritwiksachdeva.in/google-ads-vs-meta-ads-delhi-businesses/` | Live=`(missing <link rel="canonical">)`
- **Heading Tag Level Shifts (6):** `h3→h2` Why this question comes up so often in Delhi; `h4→h2` Meta Ads: built for audience targeting; `h5→h2` Search intent ads vs social ads: the actual difference; `h5→h2` Cost per click comparison: what actually matters; `h5→h2` A quick way to decide for your business; `h6→h2` FAQs
- **LINK MISMATCH (8):**
  - `missing_link_on_live` — *Meta Ads*: MD=`https://ritwiksachdeva.in/performance-marketing-consultant-in-delhi/` | Live=`(not found on live page)`
  - `missing_link_on_live` — *raw CPC*: MD=`https://site-hm6ogt2w9.godaddysites.com/f/top-5-google-ads-experts-reviewed-2026` | Live=`(not found on live page)`
  - `destination_changed` — *PPC Expert*: MD=`https://ritwiksachdeva.in/performance-marketing-consultant-in-delhi/` | Live=`ppc-expert-in-delhi.php`
  - `destination_changed` — *ritwiksachdeva.in*: MD=`https://ritwiksachdeva.in/` | Live=`index.php`
  - `live_file_extension` — *Home*: MD=`(expected clean URL)` | Live=`index.php`
  - `live_file_extension` — *Blogs*: MD=`(expected clean URL)` | Live=`blogs.php`
  - `live_file_extension` — *PPC Expert*: MD=`(expected clean URL)` | Live=`ppc-expert-in-delhi.php`
  - `live_file_extension` — *ritwiksachdeva.in*: MD=`(expected clean URL)` | Live=`index.php`

### 12. `blogs/how-to-choose-branding-consultant-delhi.md` ↔ `/how-to-choose-the-right-branding-consultant-in-delhi`
- **HTTP Status:** 200 | **Overall Status:** DIFFS (Body + SEO/Links) | **MD Type:** `Blog` | **Blocks:** MD 87 / Live 64 (Matched exact/paired: 61)
- **WP Scrape Residue Excluded:** 24 related-post blocks, 12 related-post links, 0 breadcrumb/card overlaps, artifacts=['Scroll to Top']
- **SEO / Meta Differences:**
  - `title`:
    - **MD:** Branding Consultant in Delhi
    - **Live:** How to Choose the Right Branding Consultant in Delhi \| Ritwik Sachdeva
  - `meta_description` (live len=320, md len=162):
    - **MD:** Looking for a branding consultant in Delhi? Discover how a branding design consultant can build a strong brand strategy, identity, and consistent visual presence.
    - **Live:** If you're searching for a branding consultant in Delhi, you've probably already sat through a few calls where every agency says the same thing - "we do branding, logo design, strategy, everything." The real question isn't who says they can do it. It's who can actually take your business from "we have a logo" to "people
  - `canonical_tag`: MD=`https://ritwiksachdeva.in/how-to-choose-branding-consultant-delhi/` | Live=`(missing <link rel="canonical">)`
- **MODIFIED — Wording / Stats / Labels (1):**
  - `[p → p]` under *Brand Strategy vs. Execution - Know the Difference*:
    - **MD:** Branding work is largely collaborative over calls and shared files, so remote works for most projects. A Delhi-based consultant can help if in-person meetings, market familiarity, or local vendor coordination (printers, signage, etc.) matter to your business.
    - **Live:** Branding work is largely collaborative over calls and shared files, so remote works for most projects. A Delhi-based consultant can help if in-person meetings, market familiarity, or local vendor coordination (printers, signage, etc.) matter.
- **MODIFIED — Punctuation / UI Marker (1):**
  - `[p → p]` under *Ready to Build a Brand That Actually Holds Together?*: MD `📞 9289626386 🌐ritwiksachdeva.in` vs Live `📞 9289626386 🌐 ritwiksachdeva.in`
- **Heading Tag Level Shifts (6):** `h3→h2` Start With a Real Portfolio Review; `h4→h2` Questions Worth Asking Before You Hire; `h5→h2` Common Mistakes Businesses Make While Hiring; `h5→h2` How Ritwik Sachdeva Approaches Branding Projects; `h6→h2` FAQs; `h3→h2` Ready to Build a Brand That Actually Holds Together?
- **LINK MISMATCH (9):**
  - `destination_changed` — *branding consultant in Delhi*: MD=`https://ritwiksachdeva.in/freelance-graphic-designer-in-delhi/` | Live=`freelance-graphic-designer-in-delhi.php`
  - `missing_link_on_live` — *branding consultant*: MD=`https://issuu.com/mukeshadsinsights/docs/google_ads_expert_delhi_guide` | Live=`(not found on live page)`
  - `destination_changed` — *Graphic Designer & Branding Design Consultant*: MD=`https://ritwiksachdeva.in/` | Live=`freelance-graphic-designer-in-delhi.php`
  - `destination_changed` — *ritwiksachdeva.in*: MD=`https://ritwiksachdeva.in/` | Live=`index.php`
  - `live_file_extension` — *Home*: MD=`(expected clean URL)` | Live=`index.php`
  - `live_file_extension` — *Blogs*: MD=`(expected clean URL)` | Live=`blogs.php`
  - `live_file_extension` — *branding consultant in Delhi*: MD=`(expected clean URL)` | Live=`freelance-graphic-designer-in-delhi.php`
  - `live_file_extension` — *Graphic Designer & Branding Design Consultant*: MD=`(expected clean URL)` | Live=`freelance-graphic-designer-in-delhi.php`
  - `live_file_extension` — *ritwiksachdeva.in*: MD=`(expected clean URL)` | Live=`index.php`

### 13. `blogs/how-to-choose-right-ppc-expert-delhi.md` ↔ `/how-to-choose-the-right-ppc-expert-for-your-business-in-delhi`
- **HTTP Status:** 200 | **Overall Status:** DIFFS (Body + SEO/Links) | **MD Type:** `Blog` | **Blocks:** MD 83 / Live 60 (Matched exact/paired: 58)
- **WP Scrape Residue Excluded:** 24 related-post blocks, 12 related-post links, 0 breadcrumb/card overlaps, artifacts=['Scroll to Top']
- **SEO / Meta Differences:**
  - `title`:
    - **MD:** How to Choose the Right PPC Expert in Delhi
    - **Live:** How to Choose the Right PPC Expert for Your Business in Delhi \| Ritwik Sachdeva
  - `meta_description` (live len=213, md len=168):
    - **MD:** Looking for a PPC Expert in Delhi? Learn how to evaluate PPC specialists, review case studies, assess campaign strategy, and ensure complete transparency before hiring.
    - **Live:** PPC Expert in Delhi hiring requires looking at three things: a verifiable case history, a campaign strategy built around your actual numbers (not industry averages), and complete transparency on spend and results.
  - `canonical_tag`: MD=`https://ritwiksachdeva.in/how-to-choose-right-ppc-expert-delhi/` | Live=`(missing <link rel="canonical">)`
- **MODIFIED — Wording / Stats / Labels (1):**
  - `[p → p]` under *Certifications: Useful Signal, Not a Deciding Factor*:
    - **MD:** If a hire a PPC specialist conversation starts and ends with "we're Google certified," that's a sign to keep looking, not a reason to sign.
    - **Live:** If a conversation about hiring a PPC specialist starts and ends with "we're Google certified," that's a sign to keep looking, not a reason to sign.
- **Heading Tag Level Shifts (6):** `h3→h2` Case History Review: How to Actually Vet Past Work; `h4→h2` Campaign Strategy: What a Real Strategy Conversation Sounds Like; `h5→h2` Transparency: The Non-Negotiable Filter; `h5→h2` Common Mistakes Businesses in Delhi Make When Hiring; `h6→h2` FAQ; `h6→h2` Getting This Right the First Time
- **LINK MISMATCH (8):**
  - `destination_changed` — *PPC Expert in Delhi*: MD=`https://ritwiksachdeva.in/ppc-expert-in-delhi/` | Live=`ppc-expert-in-delhi.php`
  - `missing_link_on_live` — *Google Ads certification*: MD=`https://mukeshadinsights.weebly.com/blog/driving-maximum-roas-with-hyper-focused-ppc-services-in-delhi` | Live=`(not found on live page)`
  - `destination_changed` — *ritwiksachdeva.in*: MD=`https://ritwiksachdeva.in/` | Live=`index.php`
  - `live_file_extension` — *Home*: MD=`(expected clean URL)` | Live=`index.php`
  - `live_file_extension` — *Blogs*: MD=`(expected clean URL)` | Live=`blogs.php`
  - `live_file_extension` — *PPC Expert in Delhi*: MD=`(expected clean URL)` | Live=`ppc-expert-in-delhi.php`
  - `live_file_extension` — *hiring a PPC expert*: MD=`(expected clean URL)` | Live=`ppc-expert-in-delhi.php`
  - `live_file_extension` — *ritwiksachdeva.in*: MD=`(expected clean URL)` | Live=`index.php`

### 14. `blogs/how-to-choose-seo-expert-in-delhi.md` ↔ `/how-to-choose-the-right-seo-expert-in-delhi`
- **HTTP Status:** 200 | **Overall Status:** BODY MATCH (SEO/Links differ) | **MD Type:** `Blog` | **Blocks:** MD 89 / Live 66 (Matched exact/paired: 65)
- **WP Scrape Residue Excluded:** 24 related-post blocks, 12 related-post links, 0 breadcrumb/card overlaps, artifacts=['Scroll to Top']
- **SEO / Meta Differences:**
  - `title`:
    - **MD:** How to Choose the Right SEO Expert in Delhi
    - **Live:** How to Choose the Right SEO Expert in Delhi \| Ritwik Sachdeva
  - `meta_description` (live len=320, md len=147):
    - **MD:** Learn how to choose the right SEO expert in Delhi. Check case studies, white-hat SEO, transparent reporting, strategies, and results before hiring.
    - **Live:** If you're evaluating an SEO expert in Delhi, the short answer is this: don't hire on promises, hire on proof. Ask for real case studies with before-and-after numbers, insist on a transparent breakdown of what work is actually being done each month, confirm the strategy is entirely white hat, and lock in a reporting cad
  - `canonical_tag`: MD=`https://ritwiksachdeva.in/how-to-choose-seo-expert-in-delhi/` | Live=`(missing <link rel="canonical">)`
- **Heading Tag Level Shifts (4):** `h3→h2` What to Actually Check Before You Hire; `h4→h2` Common Mistakes Businesses Make When Hiring; `h5→h2` What This Looks Like in Practice; `h6→h2` FAQs
- **LINK MISMATCH (9):**
  - `destination_changed` — *SEO expert in Delhi*: MD=`https://ritwiksachdeva.in/seo-expert-in-delhi/` | Live=`seo-expert-in-delhi.php`
  - `destination_changed` — *SEO expert*: MD=`https://ritwikksachdeva.wikikarts.com/article-new` | Live=`seo-expert-in-delhi.php`
  - `destination_changed` — *ritwiksachdeva.in*: MD=`https://ritwiksachdeva.in/seo-expert-in-delhi/` | Live=`index.php`
  - `destination_changed` — *SEO Expert*: MD=`https://ritwiksachdeva.in/seo-expert-in-delhi/` | Live=`seo-expert-in-delhi.php`
  - `live_file_extension` — *Home*: MD=`(expected clean URL)` | Live=`index.php`
  - `live_file_extension` — *Blogs*: MD=`(expected clean URL)` | Live=`blogs.php`
  - `live_file_extension` — *SEO expert in Delhi*: MD=`(expected clean URL)` | Live=`seo-expert-in-delhi.php`
  - `live_file_extension` — *ritwiksachdeva.in*: MD=`(expected clean URL)` | Live=`index.php`
  - `live_file_extension` — *SEO Expert*: MD=`(expected clean URL)` | Live=`seo-expert-in-delhi.php`

### 15. `blogs/organic-vs-paid-social-media-marketing-strategy.md` ↔ `/organic-vs-paid-social-media-marketing-whats-the-right-mix`
- **HTTP Status:** 200 | **Overall Status:** BODY MATCH (SEO/Links differ) | **MD Type:** `Blog` | **Blocks:** MD 73 / Live 50 (Matched exact/paired: 49)
- **WP Scrape Residue Excluded:** 22 related-post blocks, 12 related-post links, 1 breadcrumb/card overlaps, artifacts=['Scroll to Top']
- **SEO / Meta Differences:**
  - `title`:
    - **MD:** Organic vs Paid Social Media: 5 Smart Ways to Avoid Loss
    - **Live:** Organic vs Paid Social Media Marketing: What's the Right Mix \| Ritwik Sachdeva
  - `meta_description` (live len=320, md len=148):
    - **MD:** Learn organic vs paid social media marketing, compare their benefits, and find the right social media strategy to grow your brand, reach, and leads.
    - **Live:** If you're only running paid social ads, you're renting attention. If you're only posting organically, you're hoping the algorithm notices you. The right mix of organic vs paid social media almost always beats either one alone - organic builds trust and keeps costs down over time, paid social ads get you in front of the
  - `canonical_tag`: MD=`https://ritwiksachdeva.in/organic-vs-paid-social-media-marketing-strategy/` | Live=`(missing <link rel="canonical">)`
- **Heading Tag Level Shifts (5):** `h3→h2` Budget Allocation: A Framework, Not a Fixed Number; `h4→h2` Long-Term vs Short-Term Results: Match the Channel to the Timeline; `h5→h2` A Practical Way to Decide the Mix; `h5→h2` Where Paid Strategy Needs a Sharper Hand; `h5→h2` FAQs
- **LINK MISMATCH (9):**
  - `missing_link_on_live` — *trust-building*: MD=`https://issuu.com/mukeshadsinsights/docs/untitled_document_2_` | Live=`(not found on live page)`
  - `destination_changed` — *Social Media Marketing Agency*: MD=`https://ritwiksachdeva.in/social-media-marketing-consultant-in-delhi/` | Live=`social-media-marketing-consultant-in-delhi.php`
  - `destination_changed` — *Performance Marketing Consultant*: MD=`https://ritwiksachdeva.in/social-media-marketing-consultant-in-delhi/` | Live=`performance-marketing-consultant-in-delhi.php`
  - `destination_changed` — *ritwiksachdeva.in*: MD=`https://ritwiksachdeva.in/` | Live=`index.php`
  - `live_file_extension` — *Home*: MD=`(expected clean URL)` | Live=`index.php`
  - `live_file_extension` — *Blogs*: MD=`(expected clean URL)` | Live=`blogs.php`
  - `live_file_extension` — *Social Media Marketing Agency*: MD=`(expected clean URL)` | Live=`social-media-marketing-consultant-in-delhi.php`
  - `live_file_extension` — *Performance Marketing Consultant*: MD=`(expected clean URL)` | Live=`performance-marketing-consultant-in-delhi.php`
  - `live_file_extension` — *ritwiksachdeva.in*: MD=`(expected clean URL)` | Live=`index.php`
- **Formatting Split/Merge (text present on both, split differently):** MD=1, Live=0

### 16. `blogs/performance-marketing-agencies-delhi-track-roi.md` ↔ `/how-performance-marketing-agencies-track-roi-for-delhi-businesses`
- **HTTP Status:** 200 | **Overall Status:** BODY MATCH (SEO/Links differ) | **MD Type:** `Blog` | **Blocks:** MD 77 / Live 56 (Matched exact/paired: 53)
- **WP Scrape Residue Excluded:** 24 related-post blocks, 12 related-post links, 0 breadcrumb/card overlaps, artifacts=['Scroll to Top']
- **SEO / Meta Differences:**
  - `title`:
    - **MD:** Performance Marketing Agencies in Delhi: How They Track ROI
    - **Live:** How Performance Marketing Agencies Track ROI for Delhi Businesses \| Ritwik Sachdeva
  - `meta_description` (live len=320, md len=175):
    - **MD:** Discover how a Performance Marketing Agencies tracks ROI using conversion tracking, CAC, LTV, attribution models, and data-driven strategies to improve campaign profitability.
    - **Live:** If you're spending money on ads and can't say exactly what it returned last month, you don't have a marketing problem - you have a tracking problem. A performance marketing agency in Delhi earns its fee by tying every rupee spent to a rupee (or more) earned back, using conversion tracking, attribution models, and a run
  - `canonical_tag`: MD=`https://ritwiksachdeva.in/performance-marketing-agencies-delhi-track-roi/` | Live=`(missing <link rel="canonical">)`
- **Heading Tag Level Shifts (5):** `h3→h2` Conversion Tracking: The Foundation Everything Else Sits On; `h4→h2` Attribution Models: Deciding Who Gets Credit; `h5→h2` CAC and LTV: The Numbers That Actually Decide If a Campaign Works; `h5→h2` What This Looks Like Month to Month; `h6→h2` FAQs
- **LINK MISMATCH (8):**
  - `destination_changed` — *performance marketing agency in Delhi*: MD=`https://ritwiksachdeva.in/performance-marketing-consultant-in-delhi/` | Live=`performance-marketing-consultant-in-delhi.php`
  - `missing_link_on_live` — *performance marketing agency's*: MD=`https://ritwiksachdeva.in/performance-marketing-consultant-in-delhi/` | Live=`(not found on live page)`
  - `missing_link_on_live` — *B2B or high-ticket sales cycles*: MD=`https://www.tumblr.com/ritwikk/824740915188056064/google-ads-or-meta-ads-decoding-the-best-paid?source=share` | Live=`(not found on live page)`
  - `destination_changed` — *Performance Marketing Consultant & Agency*: MD=`https://ritwiksachdeva.in/` | Live=`performance-marketing-consultant-in-delhi.php`
  - `live_file_extension` — *Home*: MD=`(expected clean URL)` | Live=`index.php`
  - `live_file_extension` — *Blogs*: MD=`(expected clean URL)` | Live=`blogs.php`
  - `live_file_extension` — *performance marketing agency in Delhi*: MD=`(expected clean URL)` | Live=`performance-marketing-consultant-in-delhi.php`
  - `live_file_extension` — *Performance Marketing Consultant & Agency*: MD=`(expected clean URL)` | Live=`performance-marketing-consultant-in-delhi.php`
- **Formatting Split/Merge (text present on both, split differently):** MD=0, Live=2

### 17. `blogs/performance-marketing-vs-traditional-advertising.md` ↔ `/what-is-performance-marketing-and-how-it-differs-from-traditional-advertising`
- **HTTP Status:** 200 | **Overall Status:** BODY MATCH (SEO/Links differ) | **MD Type:** `Blog` | **Blocks:** MD 71 / Live 48 (Matched exact/paired: 47)
- **WP Scrape Residue Excluded:** 24 related-post blocks, 12 related-post links, 0 breadcrumb/card overlaps, artifacts=['Scroll to Top']
- **SEO / Meta Differences:**
  - `title`:
    - **MD:** Performance Marketing vs Traditional Advertising: Key Differences
    - **Live:** What is Performance Marketing and How It Differs from Traditional Advertising \| Ritwik Sachdeva
  - `meta_description` (live len=206, md len=164):
    - **MD:** Learn how performance marketing differs from traditional advertising, including pay per action, data driven campaigns, measurable results, and ROI driven marketing.
    - **Live:** Performance marketing is a form of digital advertising where you pay only when a specific action happens - a click, a lead, a sale - instead of paying upfront for space or airtime regardless of the outcome.
  - `canonical_tag`: MD=`https://ritwiksachdeva.in/performance-marketing-vs-traditional-advertising/` | Live=`(missing <link rel="canonical">)`
- **Heading Tag Level Shifts (6):** `h3→h2` Why "Measurable" Isn't Just a Buzzword Here; `h4→h2` Pay Per Action: The Financial Logic Behind It; `h4→h2` Performance Marketing vs Traditional Advertising: A Practical Comparison; `h5→h2` Where This Gets Confusing for Most Businesses; `h6→h2` FAQs; `h6→h2` Getting Started
- **LINK MISMATCH (9):**
  - `destination_changed` — *performance marketing consultant in Delhi*: MD=`https://ritwiksachdeva.in/performance-marketing-consultant-in-delhi/` | Live=`performance-marketing-consultant-in-delhi.php`
  - `missing_link_on_live` — *roi driven marketing*: MD=`https://pin.it/5tB3CSs3U` | Live=`(not found on live page)`
  - `destination_changed` — *ritwiksachdeva.in*: MD=`https://ritwiksachdeva.in/` | Live=`index.php`
  - `destination_changed` — *Performance Marketing Consultant & Agency*: MD=`https://ritwiksachdeva.in/` | Live=`performance-marketing-consultant-in-delhi.php`
  - `live_file_extension` — *Home*: MD=`(expected clean URL)` | Live=`index.php`
  - `live_file_extension` — *Blogs*: MD=`(expected clean URL)` | Live=`blogs.php`
  - `live_file_extension` — *performance marketing consultant in Delhi*: MD=`(expected clean URL)` | Live=`performance-marketing-consultant-in-delhi.php`
  - `live_file_extension` — *ritwiksachdeva.in*: MD=`(expected clean URL)` | Live=`index.php`
  - `live_file_extension` — *Performance Marketing Consultant & Agency*: MD=`(expected clean URL)` | Live=`performance-marketing-consultant-in-delhi.php`

### 18. `blogs/product-photography-mistakes-online-sales.md` ↔ `/product-photography-mistakes-that-hurt-online-sales`
- **HTTP Status:** 200 | **Overall Status:** MINOR DIFFS (Punct/UI + SEO/Links) | **MD Type:** `Blog` | **Blocks:** MD 77 / Live 54 (Matched exact/paired: 52)
- **WP Scrape Residue Excluded:** 24 related-post blocks, 12 related-post links, 0 breadcrumb/card overlaps, artifacts=['Scroll to Top']
- **SEO / Meta Differences:**
  - `title`:
    - **MD:** Product Photography Mistakes That Hurt Online Sales
    - **Live:** Product Photography Mistakes That Hurt Online Sales \| Ritwik Sachdeva
  - `meta_description` (live len=269, md len=149):
    - **MD:** Discover common product photography mistakes that hurt online sales, from poor lighting and backgrounds to low resolution and missing product angles.
    - **Live:** Product Photography Mistakes can have a direct impact on how customers view your products and whether they decide to buy. Poor lighting, inconsistent backgrounds, low-quality images, and missing product angles can make even a high-quality product look less trustworthy.
  - `canonical_tag`: MD=`https://ritwiksachdeva.in/product-photography-mistakes-online-sales/` | Live=`(missing <link rel="canonical">)`
- **MODIFIED — Punctuation / UI Marker (1):**
  - `[p → p]` under *Inconsistent Backgrounds*: MD `📞 Call or WhatsApp: 9289626386 🌐 Visit:ritwiksachdeva.in` vs Live `📞 Call or WhatsApp: 9289626386 🌐 Visit: ritwiksachdeva.in`
- **Heading Tag Level Shifts (6):** `h3→h2` Inconsistent Backgrounds; `h4→h2` Low Resolution and Compression Damage; `h5→h2` Missing Angles That Leave Buyers Guessing; `h5→h2` How These Mistakes Compound Into Lost Sales; `h6→h2` FAQs; `h6→h2` Get Your Catalog Shot Right, Once
- **LINK MISMATCH (9):**
  - `missing_link_on_live` — *Product Photography Mistakes*: MD=`https://ritwiksachdeva.in/product-shoot-services-in-delhi/` | Live=`(not found on live page)`
  - `missing_link_on_live` — *D2C catalogs*: MD=`https://we-dream-we-create.mn.co/members/41394591` | Live=`(not found on live page)`
  - `missing_link_on_live` — *Missing-angle problems*: MD=`https://persuasive-horse-1279l50.mystrikingly.com/blog/top-5-google-ads-specialists-in-delhi-ncr-to-scale-your-revenue-in-2026` | Live=`(not found on live page)`
  - `destination_changed` — *Product Shoot Services*: MD=`https://ritwiksachdeva.in/product-shoot-services-in-delhi/` | Live=`product-shoot-services-in-delhi.php`
  - `destination_changed` — *ritwiksachdeva.in*: MD=`https://ritwiksachdeva.in/` | Live=`index.php`
  - `live_file_extension` — *Home*: MD=`(expected clean URL)` | Live=`index.php`
  - `live_file_extension` — *Blogs*: MD=`(expected clean URL)` | Live=`blogs.php`
  - `live_file_extension` — *Product Shoot Services*: MD=`(expected clean URL)` | Live=`product-shoot-services-in-delhi.php`
  - `live_file_extension` — *ritwiksachdeva.in*: MD=`(expected clean URL)` | Live=`index.php`

### 19. `blogs/professional-product-photography-ecommerce-sales.md` ↔ `/why-professional-product-photography-boosts-ecommerce-sales`
- **HTTP Status:** 200 | **Overall Status:** BODY MATCH (SEO/Links differ) | **MD Type:** `Blog` | **Blocks:** MD 75 / Live 52 (Matched exact/paired: 51)
- **WP Scrape Residue Excluded:** 24 related-post blocks, 13 related-post links, 0 breadcrumb/card overlaps, artifacts=['Scroll to Top']
- **SEO / Meta Differences:**
  - `title`:
    - **MD:** Professional Product Photography to Boost Ecommerce Sales
    - **Live:** Why Professional Product Photography Boosts Ecommerce Sales \| Ritwik Sachdeva
  - `meta_description` (live len=296, md len=162):
    - **MD:** Learn how professional product photography boosts ecommerce sales, builds customer trust, improves conversions, reduces returns, and strengthens product listings.
    - **Live:** A shopper can't touch, smell, or try on anything before they buy online. The photo is the entire pitch - and most sellers still treat it as an afterthought. That gap is exactly why professional product photography moves conversion rates more than almost any other single change on a product page.
  - `canonical_tag`: MD=`https://ritwiksachdeva.in/professional-product-photography-ecommerce-sales/` | Live=`(missing <link rel="canonical">)`
- **Heading Tag Level Shifts (5):** `h3→h2` What professional product photography actually changes; `h4→h2` What a professional product shoot actually involves; `h5→h2` Common mistakes sellers make with product images; `h6→h2` FAQs; `h6→h2` Get your products shot the right way
- **LINK MISMATCH (7):**
  - `missing_link_on_live` — *professional product photography*: MD=`https://ritwiksachdeva.in/e-commerce-management-services-in-delhi/` | Live=`(not found on live page)`
  - `destination_changed` — *Product Shoot Services*: MD=`https://ritwiksachdeva.in/e-commerce-management-services-in-delhi/` | Live=`product-shoot-services-in-delhi.php`
  - `destination_changed` — *ritwiksachdeva.in*: MD=`https://ritwiksachdeva.in/` | Live=`index.php`
  - `live_file_extension` — *Home*: MD=`(expected clean URL)` | Live=`index.php`
  - `live_file_extension` — *Blogs*: MD=`(expected clean URL)` | Live=`blogs.php`
  - `live_file_extension` — *Product Shoot Services*: MD=`(expected clean URL)` | Live=`product-shoot-services-in-delhi.php`
  - `live_file_extension` — *ritwiksachdeva.in*: MD=`(expected clean URL)` | Live=`index.php`

### 20. `blogs/professional-product-shoot-delhi.md` ↔ `/what-to-expect-from-a-professional-product-shoot-in-delhi`
- **HTTP Status:** 200 | **Overall Status:** MINOR DIFFS (Punct/UI + SEO/Links) | **MD Type:** `Blog` | **Blocks:** MD 89 / Live 66 (Matched exact/paired: 64)
- **WP Scrape Residue Excluded:** 24 related-post blocks, 13 related-post links, 0 breadcrumb/card overlaps, artifacts=['Scroll to Top']
- **SEO / Meta Differences:**
  - `title`:
    - **MD:** Professional Product Shoot in Delhi
    - **Live:** What to Expect From a Professional Product Shoot in Delhi \| Ritwik Sachdeva
  - `meta_description` (live len=320, md len=148):
    - **MD:** Discover what to expect from professional product Shoot in Delhi, from product preparation and lighting to styling, editing, and final deliverables.
    - **Live:** If you've never booked a professional product shoot before, the biggest surprise is usually how much happens before the camera even comes out. A proper product photography Delhi session isn't someone snapping a few shots against a white sheet - it's a structured process covering lighting, styling, angles, and post-prod
  - `canonical_tag`: MD=`https://ritwiksachdeva.in/professional-product-shoot-delhi/` | Live=`(missing <link rel="canonical">)`
- **MODIFIED — Punctuation / UI Marker (1):**
  - `[p → p]` under *Step 6: Deliverables*: MD `Ritwik Sachdeva \|ritwiksachdeva.in \| 9289626386` vs Live `Ritwik Sachdeva \| ritwiksachdeva.in \| 9289626386`
- **Heading Tag Level Shifts (9):** `h3→h2` Step 1: Pre-Shoot Brief and Product Prep; `h3→h2` Step 2: Lighting Setup; `h3→h2` Step 3: Styling and Composition; `h3→h2` Step 4: The Actual Shoot; `h3→h2` Step 5: Editing and Turnaround; `h3→h2` Step 6: Deliverables; … (+3 more)
- **LINK MISMATCH (10):**
  - `missing_link_on_live` — *professional product shoot*: MD=`https://ritwiksachdeva.in/product-shoot-services-in-delhi/` | Live=`(not found on live page)`
  - `destination_changed` — *product photography Delhi*: MD=`https://ritwiksachdeva.in/product-shoot-services-in-delhi/` | Live=`product-shoot-services-in-delhi.php`
  - `missing_link_on_live` — *white-background*: MD=`https://www.pikumil.com/blogs/154549/Why-Your-CRM-Data-Can-Change-the-Way-You-Manage` | Live=`(not found on live page)`
  - `destination_changed` — *Product Shoot Services*: MD=`https://ritwiksachdeva.in/product-shoot-services-in-delhi/` | Live=`product-shoot-services-in-delhi.php`
  - `destination_changed` — *ritwiksachdeva.in*: MD=`https://ritwiksachdeva.in/` | Live=`index.php`
  - `live_file_extension` — *Home*: MD=`(expected clean URL)` | Live=`index.php`
  - `live_file_extension` — *Blogs*: MD=`(expected clean URL)` | Live=`blogs.php`
  - `live_file_extension` — *product photography Delhi*: MD=`(expected clean URL)` | Live=`product-shoot-services-in-delhi.php`
  - `live_file_extension` — *Product Shoot Services*: MD=`(expected clean URL)` | Live=`product-shoot-services-in-delhi.php`
  - `live_file_extension` — *ritwiksachdeva.in*: MD=`(expected clean URL)` | Live=`index.php`

### 21. `blogs/professional-video-editing-for-brand-content.md` ↔ `/why-professional-video-editing-matters-for-brand-content`
- **HTTP Status:** 200 | **Overall Status:** DIFFS (Body + SEO/Links) | **MD Type:** `Blog` | **Blocks:** MD 68 / Live 45 (Matched exact/paired: 40)
- **WP Scrape Residue Excluded:** 22 related-post blocks, 14 related-post links, 1 breadcrumb/card overlaps, artifacts=['Scroll to Top']
- **SEO / Meta Differences:**
  - `title`:
    - **MD:** Professional Video Editing: 7 Benefits for Brand Content
    - **Live:** Why Professional Video Editing Matters for Brand Content \| Ritwik Sachdeva
  - `meta_description` (live len=236, md len=147):
    - **MD:** Learn how professional video editing improves brand content with better storytelling, pacing, color grading, sound design, and audience engagement.
    - **Live:** If your brand videos still feel flat even after a good shoot, the problem usually isn't the footage - it's the edit. Professional video editing turns raw clips into content that actually holds attention, builds trust, and drives action.
  - `canonical_tag`: MD=`https://ritwiksachdeva.in/professional-video-editing-for-brand-content/` | Live=`(missing <link rel="canonical">)`
- **MODIFIED — Wording / Stats / Labels (1):**
  - `[p → p]` under *Why Professional Video Editing Matters for Brand Content*:
    - **MD:** If your brand videos still feel flat even after a good shoot, the problem usually isn't the footage - it's the edit. Professional video editing turns raw clips into content that actually holds attention, builds trust, and drives action, which is exactly why more Delhi businesses are turning to video editing services delh i instead of trying to piece things together in-house.
    - **Live:** If your brand videos still feel flat even after a good shoot, the problem usually isn't the footage - it's the edit. Professional video editing turns raw clips into content that actually holds attention, builds trust, and drives action, which is exactly why more Delhi businesses are turning to video editing services delhi instead of trying to piece things together in-house.
- **MODIFIED — Punctuation / UI Marker (3):**
  - `[p → p]` under *Storytelling: The Edit Decides What the Viewer Feels*: MD `"Fine" and "consistent" aren't the same thing. Footage from different shoots, different lighting setups, or different days almost always has slight mismatches - grading is what makes a series of videos look like they belong to the same brand instead of looking stitched together.` vs Live `"Fine" and "consistent" aren't the same thing. Footage from different shoots, different lighting setups, or different days almost always has slight mismatches - grading is what makes a series of videos look like they belong to the same brand instead of looking stitched together`
  - `[p → p]` under *Storytelling: The Edit Decides What the Viewer Feels*: MD `Generally, more raw footage (including extra takes and B-roll) gives an editor more to work with for pacing and story structure - sending only the "best" clips upfront can actually limit how well the final edit flows.` vs Live `Generally, more raw footage (including extra takes and B-roll) gives an editor more to work with for pacing and story structure - sending only the "best" clips upfront can actually limit how well the final edit flows`
  - `[p → p]` under *Storytelling: The Edit Decides What the Viewer Feels*: MD `📞 9289626386🌐ritwiksachdeva.in` vs Live `📞 9289626386 🌐 ritwiksachdeva.in`
- **Heading Tag Level Shifts (7):** `h3→h2` Storytelling: The Edit Decides What the Viewer Feels; `h4→h2` Pacing: Why Most Brand Videos Lose People in the First 5 Seconds; `h4→h2` Color Grading: Consistency Is What Makes a Brand Look Like a Brand; `h5→h2` Sound Design: The Half of the Video People Notice Only When It's Missing; `h5→h2` What This Actually Means for Brand Content; `h6→h2` Common Questions About Professional Video Editing; … (+1 more)
- **LINK MISMATCH (7):**
  - `missing_link_on_live` — *interesting content*: MD=`https://www.4shared.com/office/b8HDWUh-fa/Best_Google_Ads_Campaign_Types.html` | Live=`(not found on live page)`
  - `destination_changed` — *Video Editing Services*: MD=`https://ritwiksachdeva.in/video-editing-services-in-delhi/` | Live=`video-editing-services-in-delhi.php`
  - `destination_changed` — *ritwiksachdeva.in*: MD=`https://ritwiksachdeva.in/` | Live=`index.php`
  - `live_file_extension` — *Home*: MD=`(expected clean URL)` | Live=`index.php`
  - `live_file_extension` — *Blogs*: MD=`(expected clean URL)` | Live=`blogs.php`
  - `live_file_extension` — *Video Editing Services*: MD=`(expected clean URL)` | Live=`video-editing-services-in-delhi.php`
  - `live_file_extension` — *ritwiksachdeva.in*: MD=`(expected clean URL)` | Live=`index.php`
- **Formatting Split/Merge (text present on both, split differently):** MD=1, Live=0

### 22. `blogs/reels-vs-long-form-video-brand-growth.md` ↔ `/reels-vs-long-form-video-what-works-better-for-brand-growth`
- **HTTP Status:** 200 | **Overall Status:** DIFFS (Body + SEO/Links) | **MD Type:** `Blog` | **Blocks:** MD 79 / Live 57 (Matched exact/paired: 55)
- **WP Scrape Residue Excluded:** 22 related-post blocks, 13 related-post links, 1 breadcrumb/card overlaps, artifacts=['Scroll to Top']
- **SEO / Meta Differences:**
  - `title`:
    - **MD:** Reels vs Long-Form Video: 7 Powerful Ways to Grow Your Brand
    - **Live:** Reels vs Long-Form Video: What Works Better for Brand Growth \| Ritwik Sachdeva
  - `meta_description` (live len=214, md len=156):
    - **MD:** Reels vs long-form video: discover which format works better for brand growth, including reach, trust, watch time, leads, conversions, and content strategy.
    - **Live:** If you're only going to remember one thing from this piece, remember this: reels drive reach, long-form video drives revenue. The real question isn't which format wins - it's which job you're hiring each one to do.
  - `canonical_tag`: MD=`https://ritwiksachdeva.in/reels-vs-long-form-video-brand-growth/` | Live=`(missing <link rel="canonical">)`
- **EXTRA on Live (1):**
  - `[figcaption]` under *Reels vs Long-Form Video: What Works Better for Brand Growth*: Reels vs long-form video showing how short-form content drives reach and long-form video builds trust and conversions
- **Heading Tag Level Shifts (6):** `h3→h2` What Reels Actually Do Well; `h4→h2` What Long-Form Video Actually Does Well; `h5→h2` So Which One Should Your Brand Actually Prioritize?; `h5→h2` Common Mistakes Brands Make With This Decision; `h5→h2` FAQs; `h6→h2` Bringing It Together
- **LINK MISMATCH (8):**
  - `destination_changed` — *Video Editing Services*: MD=`https://ritwiksachdeva.in/social-media-marketing-consultant-in-delhi/` | Live=`video-editing-services-in-delhi.php`
  - `destination_changed` — *Social Media Marketing Agency*: MD=`https://ritwiksachdeva.in/social-media-marketing-consultant-in-delhi/` | Live=`social-media-marketing-consultant-in-delhi.php`
  - `destination_changed` — *ritwiksachdeva.in*: MD=`https://ritwiksachdeva.in/` | Live=`index.php`
  - `live_file_extension` — *Home*: MD=`(expected clean URL)` | Live=`index.php`
  - `live_file_extension` — *Blogs*: MD=`(expected clean URL)` | Live=`blogs.php`
  - `live_file_extension` — *Video Editing Services*: MD=`(expected clean URL)` | Live=`video-editing-services-in-delhi.php`
  - `live_file_extension` — *Social Media Marketing Agency*: MD=`(expected clean URL)` | Live=`social-media-marketing-consultant-in-delhi.php`
  - `live_file_extension` — *ritwiksachdeva.in*: MD=`(expected clean URL)` | Live=`index.php`
- **Formatting Split/Merge (text present on both, split differently):** MD=1, Live=0

### 23. `blogs/signs-brand-identity-needs-redesign.md` ↔ `/signs-your-brand-identity-needs-a-redesign`
- **HTTP Status:** 200 | **Overall Status:** BODY MATCH (SEO/Links differ) | **MD Type:** `Blog` | **Blocks:** MD 72 / Live 49 (Matched exact/paired: 48)
- **WP Scrape Residue Excluded:** 24 related-post blocks, 12 related-post links, 0 breadcrumb/card overlaps, artifacts=['Scroll to Top']
- **SEO / Meta Differences:**
  - `title`:
    - **MD:** Signs Your Brand Identity Needs a Redesign
    - **Live:** Signs Your Brand Identity Needs a Redesign \| Ritwik Sachdeva
  - `meta_description` (live len=259, md len=157):
    - **MD:** Discover signs your brand identity redesign is overdue. Learn when a brand refresh or full rebrand can modernise your business and improve brand consistency.
    - **Live:** Your logo hasn't changed in eight years, but your business has changed completely. That gap - between what your brand looks like and what it actually does now - is usually the first real clue that a brand identity redesign is overdue, not a "someday" project.
  - `canonical_tag`: MD=`https://ritwiksachdeva.in/signs-brand-identity-needs-redesign/` | Live=`(missing <link rel="canonical">)`
- **Heading Tag Level Shifts (4):** `h3→h2` Brand Refresh vs Rebrand: Which One Do You Actually Need?; `h4→h2` What a Redesign Actually Involves; `h5→h2` When to Act, Not Just Notice; `h6→h2` FAQs
- **LINK MISMATCH (7):**
  - `missing_link_on_live` — *brand identity redesign*: MD=`https://ritwiksachdeva.in/freelance-graphic-designer-in-delhi/` | Live=`(not found on live page)`
  - `missing_link_on_live` — *brand refresh*: MD=`https://penzu.com/p/a8a2bcb41ceca553` | Live=`(not found on live page)`
  - `destination_changed` — *ritwiksachdeva.in*: MD=`https://ritwiksachdeva.in/` | Live=`index.php`
  - `live_file_extension` — *Home*: MD=`(expected clean URL)` | Live=`index.php`
  - `live_file_extension` — *Blogs*: MD=`(expected clean URL)` | Live=`blogs.php`
  - `live_file_extension` — *Graphic Designer & Branding Design Consultant*: MD=`(expected clean URL)` | Live=`freelance-graphic-designer-in-delhi.php`
  - `live_file_extension` — *ritwiksachdeva.in*: MD=`(expected clean URL)` | Live=`index.php`

### 24. `blogs/signs-website-needs-seo-expert-delh.md` ↔ `/signs-your-website-needs-an-seo-expert-not-a-diy-approach`
- **HTTP Status:** 200 | **Overall Status:** DIFFS (Body + SEO/Links) | **MD Type:** `Blog` | **Blocks:** MD 68 / Live 45 (Matched exact/paired: 43)
- **WP Scrape Residue Excluded:** 24 related-post blocks, 12 related-post links, 0 breadcrumb/card overlaps, artifacts=['Scroll to Top']
- **SEO / Meta Differences:**
  - `title`:
    - **MD:** SEO Expert in Delhi: 7 Bad Signs, Better SEO Results
    - **Live:** Signs Your Website Needs an SEO Expert, Not a DIY Approach \| Ritwik Sachdeva
  - `meta_description` (live len=205, md len=138):
    - **MD:** Discover the signs your website needs an SEO expert, from technical SEO issues to poor rankings, DIY limitations, and slow website growth.
    - **Live:** You installed an SEO plugin, filled in a few meta descriptions, added some keywords to your headings, and waited. Three months later, your traffic graph looks exactly the same as it did before you started.
  - `canonical_tag`: MD=`https://ritwiksachdeva.in/signs-website-needs-seo-expert-delhi/` | Live=`(missing <link rel="canonical">)`
- **MISSING on Live (1):**
  - `[p]` under *What Working With an Expert Actually Looks Like*: A proper audit will show this clearly - things like whether your site has a logical internal linking structure, whether old content is cannibalizing your own keywords, and whether backlinks built earlier are healthy or spammy. If no one has ever shown you a clear audit report, that's usually itself a sign the work wasn't as thorough as it should have been.
- **Heading Tag Level Shifts (3):** `h3→h2` What Working With an Expert Actually Looks Like; `h4→h2` Frequently Asked Questions; `h6→h2` If Your DIY Effort Has Plateaued, It's Worth a Real Conversation
- **LINK MISMATCH (8):**
  - `destination_changed` — *SEO expert in Delhi*: MD=`https://ritwiksachdeva.in/seo-expert-in-delhi/` | Live=`seo-expert-in-delhi.php`
  - `missing_link_on_live` — *When to hire an SEO consultant*: MD=`https://ritwiksachdeva.in/seo-expert-in-delhi/` | Live=`(not found on live page)`
  - `missing_link_on_live` — *DIY SEO limitations*: MD=`https://dhaniskingdom220024.mn.co/members/41393773` | Live=`(not found on live page)`
  - `destination_changed` — *ritwiksachdeva.in*: MD=`https://ritwiksachdeva.in/` | Live=`index.php`
  - `live_file_extension` — *Home*: MD=`(expected clean URL)` | Live=`index.php`
  - `live_file_extension` — *Blogs*: MD=`(expected clean URL)` | Live=`blogs.php`
  - `live_file_extension` — *SEO expert in Delhi*: MD=`(expected clean URL)` | Live=`seo-expert-in-delhi.php`
  - `live_file_extension` — *ritwiksachdeva.in*: MD=`(expected clean URL)` | Live=`index.php`
- **Formatting Split/Merge (text present on both, split differently):** MD=0, Live=1

### 25. `blogs/smo-services-improve-brand-visibility.md` ↔ `/how-smo-services-improve-brand-visibility-on-social-media`
- **HTTP Status:** 200 | **Overall Status:** BODY MATCH (SEO/Links differ) | **MD Type:** `Blog` | **Blocks:** MD 75 / Live 52 (Matched exact/paired: 51)
- **WP Scrape Residue Excluded:** 24 related-post blocks, 13 related-post links, 0 breadcrumb/card overlaps, artifacts=['Scroll to Top']
- **SEO / Meta Differences:**
  - `title`:
    - **MD:** 7 Powerful Ways SMO Services Improve Brand Visibility
    - **Live:** How SMO Services Improve Brand Visibility on Social Media \| Ritwik Sachdeva
  - `meta_description` (live len=320, md len=158):
    - **MD:** SMO Services in Delhi improve brand visibility with profile optimization, hashtag strategy, consistent posting, and engagement to increase social media reach.
    - **Live:** Most brands post on Instagram and Facebook for months and still look invisible next to competitors with half the budget. The gap usually isn't content quality - it's structure. Professional smo services in Delhi fix the parts of a social presence that founders rarely audit themselves: profile setup, posting rhythm, has
  - `canonical_tag`: MD=`https://ritwiksachdeva.in/smo-services-improve-brand-visibility/` | Live=`(missing <link rel="canonical">)`
- **Heading Tag Level Shifts (6):** `h3→h2` Profile Optimization: The Part Everyone Skips; `h4→h2` Building a Real Brand Visibility Strategy; `h5→h2` Where Delhi-Based Brands Specifically Lose Visibility; `h5→h2` Common Mistakes That Undo Good SMO Work; `h6→h2` FAQs; `h6→h2` Where This Fits in a Larger Social Strategy
- **LINK MISMATCH (9):**
  - `destination_changed` — *smo services in Delhi*: MD=`https://ritwiksachdeva.in/smo-services-in-delhi/` | Live=`smo-services-in-delhi.php`
  - `missing_link_on_live` — *social media optimization*: MD=`https://ritwiksachdeva.in/smo-services-in-delhi/` | Live=`(not found on live page)`
  - `destination_changed` — *SMO Services*: MD=`https://ritwiksachdeva.in/smo-services-in-delhi/` | Live=`smo-services-in-delhi.php`
  - `destination_changed` — *ritwiksachdeva.in*: MD=`https://ritwiksachdeva.in/` | Live=`index.php`
  - `live_file_extension` — *Home*: MD=`(expected clean URL)` | Live=`index.php`
  - `live_file_extension` — *Blogs*: MD=`(expected clean URL)` | Live=`blogs.php`
  - `live_file_extension` — *smo services in Delhi*: MD=`(expected clean URL)` | Live=`smo-services-in-delhi.php`
  - `live_file_extension` — *SMO Services*: MD=`(expected clean URL)` | Live=`smo-services-in-delhi.php`
  - `live_file_extension` — *ritwiksachdeva.in*: MD=`(expected clean URL)` | Live=`index.php`

### 26. `blogs/social-media-strategy-needs-professional-help.md` ↔ `/signs-your-social-media-strategy-needs-professional-help`
- **HTTP Status:** 200 | **Overall Status:** MINOR DIFFS (Punct/UI + SEO/Links) | **MD Type:** `Blog` | **Blocks:** MD 69 / Live 46 (Matched exact/paired: 44)
- **WP Scrape Residue Excluded:** 22 related-post blocks, 14 related-post links, 1 breadcrumb/card overlaps, artifacts=['Scroll to Top']
- **SEO / Meta Differences:**
  - `title`:
    - **MD:** 7 Signs Your Social Media Strategy Needs Professional Help
    - **Live:** Signs Your Social Media Strategy Needs Professional Help \| Ritwik Sachdeva
  - `meta_description` (live len=320, md len=151):
    - **MD:** Discover 7 signs your social media strategy needs professional help, from low engagement and stagnant growth to inconsistent branding and poor results.
    - **Live:** If your posts are going out on schedule but your follower count hasn't moved in months, that's not bad luck - it's a strategy problem. Stagnant growth, low engagement, and inconsistent branding are the three clearest signals that it's time to bring in a social media marketing agency in Delhi rather than keep patching t
  - `canonical_tag`: MD=`https://ritwiksachdeva.in/social-media-strategy-needs-professional-help/` | Live=`(missing <link rel="canonical">)`
- **MODIFIED — Punctuation / UI Marker (1):**
  - `[p → p]` under *Why This Happens to Otherwise Good Businesses*: MD `📞 Call or WhatsApp: 9289626386 🌐 Visit:ritwiksachdeva.in` vs Live `📞 Call or WhatsApp: 9289626386 🌐 Visit: ritwiksachdeva.in`
- **Heading Tag Level Shifts (5):** `h3→h2` Why This Happens to Otherwise Good Businesses; `h4→h2` What Changes When You Bring In Professional Help; `h5→h2` When Is the Right Time to Hire an SMM Agency?; `h6→h2` FAQs; `h6→h2` Ready to Fix Your Social Media Strategy?
- **LINK MISMATCH (7):**
  - `missing_link_on_live` — *no idea*: MD=`https://sites.google.com/view/ritwikk/home` | Live=`(not found on live page)`
  - `destination_changed` — *social media marketing agency*: MD=`https://ritwiksachdeva.in/social-media-marketing-consultant-in-delhi/` | Live=`social-media-marketing-consultant-in-delhi.php`
  - `destination_changed` — *ritwiksachdeva.in*: MD=`https://ritwiksachdeva.in/` | Live=`index.php`
  - `live_file_extension` — *Home*: MD=`(expected clean URL)` | Live=`index.php`
  - `live_file_extension` — *Blogs*: MD=`(expected clean URL)` | Live=`blogs.php`
  - `live_file_extension` — *social media marketing agency*: MD=`(expected clean URL)` | Live=`social-media-marketing-consultant-in-delhi.php`
  - `live_file_extension` — *ritwiksachdeva.in*: MD=`(expected clean URL)` | Live=`index.php`
- **Formatting Split/Merge (text present on both, split differently):** MD=1, Live=0

### 27. `blogs/video-editing-mistakes-that-reduce-engagement.md` ↔ `/common-video-editing-mistakes-that-reduce-engagement`
- **HTTP Status:** 200 | **Overall Status:** DIFFS (Body + SEO/Links) | **MD Type:** `Blog` | **Blocks:** MD 61 / Live 63 (Matched exact/paired: 61)
- **WP Scrape Residue Excluded:** 0 related-post blocks, 1 related-post links, 0 breadcrumb/card overlaps, artifacts=['Scroll to Top']
- **SEO / Meta Differences:**
  - `title`:
    - **MD:** Video Editing Mistakes: 7 Costly Errors That Hurt Engagement
    - **Live:** Common Video Editing Mistakes That Reduce Engagement \| Ritwik Sachdeva
  - `meta_description` (live len=195, md len=144):
    - **MD:** Video Editing Mistakes That Reduce Engagement can hurt watch time. Learn common editing errors in pacing, hooks, audio, captions, and structure.
    - **Live:** Video Editing Mistakes can make viewers leave even when the idea itself is strong. Most videos don't lose viewers because the idea was weak - they lose viewers because of how the footage was cut.
  - `canonical_tag`: MD=`https://ritwiksachdeva.in/video-editing-mistakes-that-reduce-engagement/` | Live=`(missing <link rel="canonical">)`
- **EXTRA on Live (1):**
  - `[figcaption]` under *Common Video Editing Mistakes That Reduce Engagement*: Common video editing mistakes affecting pacing, hooks, audio, captions, and video engagement
- **Heading Tag Level Shifts (7):** `h3→h2` 2. Weak Hooks in the First Few Seconds; `h4→h2` 3. Poor Audio Quality; `h5→h2` 4. No Captions or Poorly Timed Captions; `h5→h2` 5. Editing Without a Clear Structure; `h5→h2` How These Mistakes Add Up; `h6→h2` FAQs; … (+1 more)
- **LINK MISMATCH (5):**
  - `missing_link_on_live` — *energetic*: MD=`https://issuu.com/mukeshadsinsights/docs/untitled_document_2_` | Live=`(not found on live page)`
  - `destination_changed` — *ritwiksachdeva.in*: MD=`https://ritwiksachdeva.in/` | Live=`index.php`
  - `live_file_extension` — *Home*: MD=`(expected clean URL)` | Live=`index.php`
  - `live_file_extension` — *Blogs*: MD=`(expected clean URL)` | Live=`blogs.php`
  - `live_file_extension` — *ritwiksachdeva.in*: MD=`(expected clean URL)` | Live=`index.php`

### 28. `blogs/what-is-smo-and-how-is-it-different-from-seo.md` ↔ `/what-is-smo-and-how-its-different-from-seo`
- **HTTP Status:** 200 | **Overall Status:** DIFFS (Body + SEO/Links) | **MD Type:** `Blog` | **Blocks:** MD 73 / Live 50 (Matched exact/paired: 47)
- **WP Scrape Residue Excluded:** 24 related-post blocks, 12 related-post links, 0 breadcrumb/card overlaps, artifacts=['Scroll to Top']
- **SEO / Meta Differences:**
  - `title`:
    - **MD:** SMO vs SEO: 7 Powerful Benefits & Costly Mistakes to Avoid
    - **Live:** What is SMO and How It's Different from SEO \| Ritwik Sachdeva
  - `meta_description` (live len=272, md len=149):
    - **MD:** SMO vs SEO: Learn the key differences, benefits, and strategies to boost social media visibility, search rankings, organic traffic, and brand growth.
    - **Live:** Social Media Optimization (SMO) is the process of building your brand's visibility, engagement, and credibility on social platforms - Instagram, Facebook, LinkedIn, X - so that people discover, trust, and interact with your business without needing to search for it first.
  - `canonical_tag`: MD=`https://ritwiksachdeva.in/what-is-smo-and-how-is-it-different-from-seo/` | Live=`(missing <link rel="canonical">)`
- **MISSING on Live (1):**
  - `[p]` under *What Actually Falls Under SMO*: Social signals are the shares, likes, comments, and saves your content collects. They matter less as a direct ranking input and more as a trust indicator - content that gets widely shared tends to get discovered, linked to, and cited elsewhere, which is the part search engines do factor in.
- **MODIFIED — Punctuation / UI Marker (1):**
  - `[p → p]` under *What Actually Falls Under SMO*: MD `Yes - SMO is largely about strategy and consistency, not ad spend. A business posting sporadically with no plan will lose to a smaller competitor posting less often but with sharper, platform-specific content and faster engagement response.` vs Live `Yes - SMO is largely about strategy and consistency, not ad spend. A business posting sporadically with no plan will lose to a smaller competitor posting less often but with sharper, platform-specific content and faster engagement response`
- **Heading Tag Level Shifts (6):** `h3→h2` What Actually Falls Under SMO; `h4→h2` Where SEO and SMO Actually Overlap; `h5→h2` Which One Should You Prioritize?; `h5→h2` Common Mistakes Businesses Make With SMO; `h6→h2` FAQs; `h6→h2` Get Your SMO Strategy Set Up Right
- **LINK MISMATCH (9):**
  - `missing_link_on_live` — *Social Media Optimization*: MD=`https://ritwiksachdeva.in/smo-services-in-delhi/` | Live=`(not found on live page)`
  - `missing_link_on_live` — *best running shoes under 3000*: MD=`https://www.pikumil.com/blogs/154549/Why-Your-CRM-Data-Can-Change-the-Way-You-Manage` | Live=`(not found on live page)`
  - `missing_link_on_live` — *SEO*: MD=`https://ritwiksachdeva.in/seo-expert-in-delhi/` | Live=`(not found on live page)`
  - `destination_changed` — *SMO Services*: MD=`https://ritwiksachdeva.in/smo-services-in-delhi/` | Live=`smo-services-in-delhi.php`
  - `destination_changed` — *ritwiksachdeva.in*: MD=`https://ritwiksachdeva.in/` | Live=`index.php`
  - `live_file_extension` — *Home*: MD=`(expected clean URL)` | Live=`index.php`
  - `live_file_extension` — *Blogs*: MD=`(expected clean URL)` | Live=`blogs.php`
  - `live_file_extension` — *SMO Services*: MD=`(expected clean URL)` | Live=`smo-services-in-delhi.php`
  - `live_file_extension` — *ritwiksachdeva.in*: MD=`(expected clean URL)` | Live=`index.php`
- **Formatting Split/Merge (text present on both, split differently):** MD=0, Live=1

### 29. `case_studies/digital_marketing_ngo.md` ↔ `/digital-marketing-case-study-for-ngo`
- **HTTP Status:** 200 | **Overall Status:** DIFFS (Body + SEO/Links) | **MD Type:** `Blog` | **Blocks:** MD 49 / Live 48 (Matched exact/paired: 43)
- **WP Scrape Residue Excluded:** 0 related-post blocks, 0 related-post links, 0 breadcrumb/card overlaps, artifacts=['By asif / September 18, 2026', 'By asif / September 18, 2026']
- **SEO / Meta Differences:**
  - `title`:
    - **MD:** NGO Meta Ads Case Study
    - **Live:** Digital Marketing Case Study for NGO: Reaching 88,000+ People on a Small Ad Budget \| Ritwik Sachdeva
  - `meta_description` (live len=105, md len=152):
    - **MD:** Read this NGO Meta Ads Case Study by Ritwik Sachdeva to learn how a non-profit reached 88,000+ people with just ₹171 spend. See full strategy & results.
    - **Live:** When a nonprofit organization needed to spread its message to a wider audience, the biggest obstacle wasn
  - `canonical_tag`: MD=`https://ritwiksachdeva.in/case-studies/ngo-meta-ads-case-study/` | Live=`(missing <link rel="canonical">)`
- **MISSING on Live (2):**
  - `[p]` under *Results*: Total Reach
  - `[p]` under *Results*: ₹1.94
- **MODIFIED — Wording / Stats / Labels (3):**
  - `[p → text]` under *Results*:
    - **MD:** 88,520
    - **Live:** 88,520 Total Reach
  - `[p → text]` under *Results*:
    - **MD:** Cost Per Result
    - **Live:** ₹1.94 Cost Per Result
  - `[p → text]` under *Results*:
    - **MD:** ₹171.58
    - **Live:** ₹171.58 Total Ad Spend
- **EXTRA on Live (1):**
  - `[text]` under *(Top)*: Case Study • NGO / Non-Profit Organization • By Ritwik Sachdeva
- **LINK MISMATCH (2):**
  - `live_file_extension` — *Home*: MD=`(expected clean URL)` | Live=`index.php`
  - `live_file_extension` — *Case Studies*: MD=`(expected clean URL)` | Live=`case-studies.php`
- **Formatting Split/Merge (text present on both, split differently):** MD=1, Live=0

### 30. `case_studies/meta_ads.md` ↔ `/meta-ads-case-study-for-education`
- **HTTP Status:** 200 | **Overall Status:** DIFFS (Body + SEO/Links) | **MD Type:** `Blog` | **Blocks:** MD 73 / Live 71 (Matched exact/paired: 67)
- **WP Scrape Residue Excluded:** 0 related-post blocks, 0 related-post links, 0 breadcrumb/card overlaps, artifacts=['Scroll to Top']
- **SEO / Meta Differences:**
  - `title`:
    - **MD:** Meta Ads Case Study: 338 Conversations at ₹12.26 Each
    - **Live:** Meta Ads Case Study for Education: 338 Messaging Conversations at ₹12.26 Each \| Ritwik Sachdeva
  - `meta_description` (live len=250, md len=176):
    - **MD:** Explore this Meta Ads case study showcasing how an education institute generated 338 messaging conversations at ₹12.26 each through targeted Facebook and Instagram advertising.
    - **Live:** A coaching institute wanted a more predictable way to bring in student enquiries. This case study breaks down how a focused Meta Ads campaign delivered 338 messaging conversations at a cost of ₹12.26 per conversation, with a total spend of ₹4,144.39.
  - `canonical_tag`: MD=`https://ritwiksachdeva.in/case-studies/meta-ads-case-study-education-338-conversations/` | Live=`(missing <link rel="canonical">)`
- **MISSING on Live (3):**
  - `[p]` under *Conversations Started*: 338
  - `[p]` under *Cost Per Conversation*: ₹12.26
  - `[p]` under *Total Ad Spend*: ₹4,144.39
- **MODIFIED — Wording / Stats / Labels (3):**
  - `[h3 → text]` under *Meta Ads Case Study for Education: 338 Messaging Conversations at ₹12.26 Each*:
    - **MD:** Conversations Started
    - **Live:** Conversations Started 338
  - `[h3 → text]` under *Conversations Started*:
    - **MD:** Cost Per Conversation
    - **Live:** Cost Per Conversation ₹12.26
  - `[h3 → text]` under *Cost Per Conversation*:
    - **MD:** Total Ad Spend
    - **Live:** Total Ad Spend ₹4,144.39
- **LINK MISMATCH (2):**
  - `live_file_extension` — *Home*: MD=`(expected clean URL)` | Live=`index.php`
  - `live_file_extension` — *Case Studies*: MD=`(expected clean URL)` | Live=`case-studies.php`

### 31. `contact.md` ↔ `/contact`
- **HTTP Status:** 200 | **Overall Status:** DIFFS (Body + SEO/Links) | **MD Type:** `Contact and business enquiries` | **Blocks:** MD 22 / Live 22 (Matched exact/paired: 16)
- **WP Scrape Residue Excluded:** 0 related-post blocks, 0 related-post links, 0 breadcrumb/card overlaps, artifacts=['Scroll to Top']
- **SEO / Meta Differences:**
  - `title`:
    - **MD:** Contact Us - Ritiwk Sachdeva
    - **Live:** Contact Ritwik Sachdeva \| Let's Grow Your Brand
  - `meta_description` (live len=154, md len=130):
    - **MD:** Have a question, a project in mind, or want a second opinion on your current strategy? Reach out directly or send a message below.
    - **Live:** Contact Marketing Consultant Ritwik Sachdeva by phone, email, Instagram, or consulting inquiry form. Phone: 9289626986, Email: ritwiksachdeva47@gmail.com.
  - `canonical_tag`: MD=`https://ritwiksachdeva.in/contact-us/` | Live=`(missing <link rel="canonical">)`
- **MISSING on Live (4):**
  - `[p]` under *Location*: Facebook Instagram LinkedIn
  - `[p]` under *Send a Message*: Phone Email Text
  - `[p]` under *Send a Message*: Book a Call with Ritwik Sachdeva \| WhatsApp \| Call
  - `[p]` under *Send a Message*: Book a Call with Ritwik Sachdeva \| 💬 WhatsApp \| 📞 Call
- **MODIFIED — Punctuation / UI Marker (2):**
  - `[p → label]` under *Send a Message*: MD `Name` vs Live `Name *`
  - `[p → label]` under *Send a Message*: MD `Email` vs Live `Email *`
- **EXTRA on Live (4):**
  - `[p]` under *Send a Message*: Text Text Text
  - `[h2]` under *Send a Message*: Want to Talk About Your Marketing?
  - `[p]` under *Want to Talk About Your Marketing?*: Start with a short conversation about where things stand today.
  - `[text]` under *Want to Talk About Your Marketing?*: Book a Call
- **Heading Tag Level Shifts (4):** `h3→h2` Call; `h3→h2` WhatsApp; `h3→h2` Email; `h3→h2` Location
- **LINK MISMATCH (3):**
  - `in_footer_not_main` — *Facebook*: MD=`https://www.facebook.com/profile.php?id=61571461323750` | Live=`(present in global footer, not inside <main>)`
  - `in_footer_not_main` — *Instagram*: MD=`https://www.instagram.com/ritwik_sachdeva_official/` | Live=`(present in global footer, not inside <main>)`
  - `in_footer_not_main` — *LinkedIn*: MD=`https://www.linkedin.com/in/ritwik-sachdeva-3595081ba/` | Live=`(present in global footer, not inside <main>)`

### 32. `services/best-marketing-consultant.md` ↔ `/service/best-digital-marketing-consultant`
- **HTTP Status:** 200 | **Overall Status:** DIFFS (Body + SEO/Links) | **MD Type:** `Blog` | **Blocks:** MD 65 / Live 94 (Matched exact/paired: 54)
- **Warning:** MD contains `0` placeholder counter values (`0 M+`, `0 +`, `0`, `0 K`, `0 %`) likely exported from JS count-up animations; verify before modifying live stats.
- **SEO / Meta Differences:**
  - `title`:
    - **MD:** Delhi’s Most Trusted & Best Digital Marketing Consultant
    - **Live:** Best Marketing Consultant in Delhi \| Ritwik Sachdeva
  - `meta_description` (live len=179, md len=157):
    - **MD:** Looking for the best digital marketing consultant in Delhi? Ritwik Sachdeva delivers data-driven SEO, PPC & social media strategies. Book a free consultation
    - **Live:** Ritwik Sachdeva is a performance-focused best digital marketing consultant based in Delhi, helping brands grow through strategic SEO, social media marketing, and paid advertising.
  - `canonical_tag`: MD=`https://ritwiksachdeva.in/best-digital-marketing-consultant/` | Live=`(missing <link rel="canonical">)`
- **MISSING on Live (1):**
  - `[p]` under *Digital Marketing Results That Speak for Themselves*: 0
- **MODIFIED — Wording / Stats / Labels (8):**
  - `[p → p]` under *THE BEST MARKETING CONSULTANT IN DELHI*:
    - **MD:** Ritwik Sachdeva Digital Marketing Consultant
    - **Live:** Ritwik Sachdeva - best digital marketing consultant in Delhi
  - `[p → h3]` under *Proven Digital Impact*:
    - **MD:** 0 M+
    - **Live:** 100 M+
  - `[p → h3]` under *Proven Digital Impact*:
    - **MD:** 0 +
    - **Live:** 100 +
  - `[p → h3]` under *Proven Digital Impact*:
    - **MD:** 0 +
    - **Live:** 500 +
  - `[p → p]` under *Digital Marketing Results That Speak for Themselves*:
    - **MD:** 0 K
    - **Live:** 100 K
  - `[p → p]` under *Digital Marketing Results That Speak for Themselves*:
    - **MD:** 0 +
    - **Live:** 120 +
  - `[p → p]` under *Digital Marketing Results That Speak for Themselves*:
    - **MD:** 0 %
    - **Live:** 98 %
  - `[p → label]` under *Schedule Your Free Strategy Call Today*:
    - **MD:** Name Message Email
    - **Live:** Email Message
- **MODIFIED — Punctuation / UI Marker (2):**
  - `[p → label]` under *Schedule Your Free Strategy Call Today*: MD `Name` vs Live `Name *`
  - `[p → label]` under *Schedule Your Free Strategy Call Today*: MD `Email` vs Live `Email *`
- **EXTRA on Live (20):**
  - `[h3]` under *Trusted by Leading Brands*: Tracktripper Logo
  - `[h3]` under *Tracktripper Logo*: Raise India Foundation Logo
  - `[h3]` under *Raise India Foundation Logo*: Delhi-6 Restaurant Logo
  - `[h3]` under *Delhi-6 Restaurant Logo*: Printex Logo
  - `[h3]` under *Printex Logo*: Harichand Steel Logo
  - `[h3]` under *🚀 Our Results*: Client result 1
  - `[h3]` under *Client result 1*: Client result 2
  - `[h3]` under *Client result 2*: Client result 3
  - `[h3]` under *Client result 3*: Client result 4
  - `[h3]` under *Client result 4*: Client result 5
  - `[h3]` under *Client result 5*: Client result 6
  - `[h3]` under *Client result 6*: Client result 7
  - `[p]` under *Years of experience*: 6
  - `[h3]` under *05*: 01
  - `[h4]` under *01*: Who He Is
  - `[h3]` under *01*: 02
  - `[h3]` under *02*: 03
  - `[h4]` under *03*: Expertise
  - `[h3]` under *03*: 04
  - `[h3]` under *04*: 05
- **Heading Tag Level Shifts (6):** `h2→h3` About Ritwik Sachdeva; `h3→h4` Who He Is; `h3→h4` Why He Stands Out; `h3→h4` Expertise; `h3→h4` Client Benefit; `h3→h4` Client Trust
- **LINK MISMATCH (2):**
  - `destination_changed` — *Start Your Growth Plan*: MD=`https://ritwiksachdeva.in/contact-us/` | Live=`service/best-digital-marketing-consultant#strategy-call-form`
  - `live_file_extension` — *Schedule Your Free Strategy Call Today*: MD=`(expected clean URL)` | Live=`contact.php`
- **Formatting Split/Merge (text present on both, split differently):** MD=0, Live=10

### 33. `services/e-commerce.md` ↔ `/service/e-commerce-management-services-in-delhi`
- **HTTP Status:** 200 | **Overall Status:** DIFFS (Body + SEO/Links) | **MD Type:** `Blog` | **Blocks:** MD 71 / Live 69 (Matched exact/paired: 68)
- **WP Scrape Residue Excluded:** 0 related-post blocks, 0 related-post links, 0 breadcrumb/card overlaps, artifacts=['Scroll to Top']
- **SEO / Meta Differences:**
  - `title`:
    - **MD:** E-Commerce Management Services in Delhi
    - **Live:** E-Commerce Management Services in Delhi - Amazon, Flipkart & Shopify \| Ritwik Sachdeva
  - `meta_description` (live len=279, md len=145):
    - **MD:** E-commerce management services in Delhi for Amazon, Flipkart & Shopify sellers. Ritwik Sachdeva grows your store. Book a free consultation today!
    - **Live:** Running a seller account or online store well takes more than listing products and waiting for orders - cataloging accuracy, PPC management, inventory sync, account health, and store conversion all need ongoing attention, or growth stalls quietly without an obvious single cause.
  - `canonical_tag`: MD=`https://ritwiksachdeva.in/e-commerce-management-services-in-delhi/` | Live=`(missing <link rel="canonical">)`
- **MISSING on Live (2):**
  - `[h2]` under *Frequently Asked Questions*: Start Growing Your E-Commerce Business
  - `[p]` under *Start Growing Your E-Commerce Business*: If your Amazon, Flipkart, or Shopify store isn't converting the way it should - slow order growth, rising ad costs, or account health issues piling up - that's usually the right starting point for a conversation. Get in touch with Ritwik Sachdeva to talk through your e-commerce management needs.
- **Heading Tag Level Shifts (2):** `h2→h3` What End-to-End E-Commerce Account Management Includes; `h2→h3` Multi-Channel E-Commerce Management
- **LINK MISMATCH (3):**
  - `destination_changed` — *Book a Consultation*: MD=`https://ritwiksachdeva.in/contact-us/` | Live=`contact.php`
  - `destination_changed` — *Book a Consultation*: MD=`https://ritwiksachdeva.in/contact-us/` | Live=`contact.php`
  - `live_file_extension` — *Book a Consultation*: MD=`(expected clean URL)` | Live=`contact.php`
- **Formatting Split/Merge (text present on both, split differently):** MD=1, Live=1

### 34. `services/graphic-designer.md` ↔ `/service/freelance-graphic-designer-in-delhi`
- **HTTP Status:** 200 | **Overall Status:** BODY MATCH (SEO/Links differ) | **MD Type:** `Service` | **Blocks:** MD 64 / Live 64 (Matched exact/paired: 64)
- **Note:** This MD file was previously updated (with user approval) to match the live page; body matches 100%.
- **SEO / Meta Differences:**
  - `title`:
    - **MD:** Freelance Graphic Designer in Delhi
    - **Live:** Freelance Graphic Designer & Branding Design Consultant in Delhi - Ritwik Sachdeva
  - `canonical_tag`: MD=`https://ritwiksachdeva.in/service/freelance-graphic-designer-in-delhi` | Live=`(missing <link rel="canonical">)`
- **Heading Tag Level Shifts (3):** `h2→h3` Graphic Designer vs. Branding Design Consultant: What's the Difference?; `h3→h4` Graphic Designer; `h3→h4` Branding Design Consultant
- **LINK MISMATCH (2):**
  - `destination_changed` — *Book a Consultation →*: MD=`https://ritwiksachdeva.in/contact` | Live=`contact.php`
  - `live_file_extension` — *Book a Consultation →*: MD=`(expected clean URL)` | Live=`contact.php`

### 35. `services/performance-marketing-consultant-in-delhi.md` ↔ `/service/performance-marketing-consultant-in-delhi`
- **HTTP Status:** 200 | **Overall Status:** DIFFS (Body + SEO/Links) | **MD Type:** `Blog` | **Blocks:** MD 83 / Live 85 (Matched exact/paired: 58)
- **SEO / Meta Differences:**
  - `title`:
    - **MD:** Performance Marketing Consultant in Delhi
    - **Live:** Performance Marketing Consultant & Agency in Delhi - Ritwik Sachdeva
  - `meta_description` (live len=333, md len=146):
    - **MD:** Hire a performance marketing consultant in Delhi for ROI-focused Google Ads & Meta Ads campaigns. Ritwik Sachdeva. Book a free consultation today!
    - **Live:** Ritwik Sachdeva works as a performance marketing consultant in Delhi for D2C brands, B2B companies, and service businesses that want paid media judged by CAC, ROAS, and actual revenue - not impressions or reach. This covers strategy, media buying, and the tracking infrastructure behind it, across Meta, Google, LinkedIn, and beyond.
  - `canonical_tag`: MD=`https://ritwiksachdeva.in/performance-marketing-consultant-in-delhi/` | Live=`(missing <link rel="canonical">)`
- **MISSING on Live (2):**
  - `[h2]` under *Frequently Asked Questions*: Start Getting Measurable Returns From Your Ad Spend
  - `[p]` under *Start Getting Measurable Returns From Your Ad Spend*: If your campaigns are burning budget without a clear read on CAC or ROAS, that's usually the right starting point for a conversation. Get in touch with Ritwik Sachdeva to talk through your performance marketing strategy.
- **MODIFIED — Punctuation / UI Marker (16):**
  - `[p → li]` under *Who This Is For*: MD `D2C brands & digital-native startups needing full-funnel paid media management` vs Live `✓ D2C brands & digital-native startups needing full-funnel paid media management`
  - `[p → li]` under *Who This Is For*: MD `B2B SaaS & tech companies needing LinkedIn-led lead generation and account-based targeting` vs Live `✓ B2B SaaS & tech companies needing LinkedIn-led lead generation and account-based targeting`
  - `[p → li]` under *Who This Is For*: MD `EdTech, FinTech & HealthTech businesses needing compliant, conversion-focused paid campaigns` vs Live `✓ EdTech, FinTech & HealthTech businesses needing compliant, conversion-focused paid campaigns`
  - `[p → li]` under *Who This Is For*: MD `High-ticket service providers & healthcare clinics needing lead generation built around sales-qualified leads, not just form fills` vs Live `✓ High-ticket service providers & healthcare clinics needing lead generation built around sales-qualified leads, not just form fills`
  - `[p → li]` under *Who This Is For*: MD `South Delhi luxury lifestyle, fashion & jewellery brands needing paid media matched to a premium brand position` vs Live `✓ South Delhi luxury lifestyle, fashion & jewellery brands needing paid media matched to a premium brand position`
  - `[p → li]` under *Who This Is For*: MD `B2B manufacturers & exporters (Okhla and surrounding hubs) needing structured lead generation for longer sales cycles` vs Live `✓ B2B manufacturers & exporters (Okhla and surrounding hubs) needing structured lead generation for longer sales cycles`
  - `[p → button]` under *Frequently Asked Questions*: MD `How do I choose the best performance marketing consultant for my D2C brand in Delhi NCR? ⌄` vs Live `How do I choose the best performance marketing consultant for my D2C brand in Delhi NCR?⌄`
  - `[p → button]` under *Frequently Asked Questions*: MD `What does a performance marketing consultant charge per month in Delhi? ⌄` vs Live `What does a performance marketing consultant charge per month in Delhi?⌄`
  - `[p → button]` under *Frequently Asked Questions*: MD `What is the difference between a digital marketing agency and a performance marketing consultant? ⌄` vs Live `What is the difference between a digital marketing agency and a performance marketing consultant?⌄`
  - `[p → button]` under *Frequently Asked Questions*: MD `Can a performance marketing consultant help lower customer acquisition costs (CAC) for my e-commerce business? ⌄` vs Live `Can a performance marketing consultant help lower customer acquisition costs (CAC) for my e-commerce business?⌄`
  - `[p → button]` under *Frequently Asked Questions*: MD `What platforms do performance marketing consultants focus on in India? ⌄` vs Live `What platforms do performance marketing consultants focus on in India?⌄`
  - `[p → button]` under *Frequently Asked Questions*: MD `What is the average minimum ad budget required to hire a performance marketing consultant in Delhi? ⌄` vs Live `What is the average minimum ad budget required to hire a performance marketing consultant in Delhi?⌄`
  - `[p → button]` under *Frequently Asked Questions*: MD `Do performance marketing consultants handle creative ad design and copywriting? ⌄` vs Live `Do performance marketing consultants handle creative ad design and copywriting?⌄`
  - `[p → button]` under *Frequently Asked Questions*: MD `How do performance marketing agencies report ROI to clients? ⌄` vs Live `How do performance marketing agencies report ROI to clients?⌄`
  - `[p → button]` under *Frequently Asked Questions*: MD `What is a good ROAS benchmark for e-commerce brands in India? ⌄` vs Live `What is a good ROAS benchmark for e-commerce brands in India?⌄`
  - `[p → button]` under *Frequently Asked Questions*: MD `How does ROI-driven performance marketing reduce wasted ad spend? ⌄` vs Live `How does ROI-driven performance marketing reduce wasted ad spend?⌄`
- **EXTRA on Live (10):**
  - `[p]` under *Frequently Asked Questions*: Look for a consultant who audits your actual account data and funnel before proposing a plan, sets realistic ROAS and CAC expectations, and reports on metrics connected to profitability.
  - `[p]` under *Frequently Asked Questions*: Fees can be structured as a fixed monthly retainer, a percentage of ad spend, or a hybrid depending on account complexity, channels managed, and services included.
  - `[p]` under *Frequently Asked Questions*: A consultant typically provides more direct, hands-on strategic oversight, while a larger agency often delegates execution across a bigger team with more standardized processes.
  - `[p]` under *Frequently Asked Questions*: Usually, yes. Lowering CAC can come from tighter targeting, stronger creative, better landing page conversion, and fixing tracking gaps so campaigns optimize toward the right signals.
  - `[p]` under *Frequently Asked Questions*: Common platforms include Meta Ads, Google Ads, LinkedIn Campaign Manager, Amazon Advertising, Microsoft Advertising, and WhatsApp Business API marketing.
  - `[p]` under *Frequently Asked Questions*: There is no fixed minimum that applies universally. A useful starting point depends on your industry's CPC and CPL, target CAC, average order or deal value, and what the business can sustainably invest.
  - `[p]` under *Frequently Asked Questions*: Creative and copy can be part of the performance marketing process where required, particularly when testing creative fatigue, messaging, and conversion performance.
  - `[p]` under *Frequently Asked Questions*: Reporting should focus on metrics that connect to business outcomes, including ROAS, CAC, MER, revenue, conversion rate, and other metrics relevant to the account.
  - `[p]` under *Frequently Asked Questions*: A commonly cited range for healthy blended ROAS in e-commerce is roughly 3x to 5x, although the right benchmark depends heavily on margins and business economics.
  - `[p]` under *Frequently Asked Questions*: By continuously testing campaigns, audiences, creative, landing pages, bidding strategies, and tracking signals, underperforming spend can be identified and cut while stronger campaigns are scaled.
- **Heading Tag Level Shifts (26):** `h1→h2` Performance Marketing Consultant & Agency in Delhi - Ritwik Sachdeva; `h2→h3` What Performance Marketing Actually Means; `h2→h3` Platforms & Channels Managed; `h3→h4` Meta Ads Manager (Facebook & Instagram Ads); `h3→h4` Google Ads; `h3→h4` LinkedIn Campaign Manager; … (+20 more)
- **LINK MISMATCH (3):**
  - `destination_changed` — *Book a Consultation*: MD=`https://ritwiksachdeva.in/contact-us/` | Live=`contact.php`
  - `destination_changed` — *Book a Consultation*: MD=`https://ritwiksachdeva.in/contact-us/` | Live=`contact.php`
  - `live_file_extension` — *Book a Consultation*: MD=`(expected clean URL)` | Live=`contact.php`
- **Formatting Split/Merge (text present on both, split differently):** MD=1, Live=1

### 36. `services/ppc-expert-in-delhi.md` ↔ `/service/ppc-expert-in-delhi`
- **HTTP Status:** 200 | **Overall Status:** DIFFS (Body + SEO/Links) | **MD Type:** `Blog` | **Blocks:** MD 67 / Live 64 (Matched exact/paired: 63)
- **WP Scrape Residue Excluded:** 0 related-post blocks, 0 related-post links, 0 breadcrumb/card overlaps, artifacts=['Scroll to Top']
- **SEO / Meta Differences:**
  - `title`:
    - **MD:** PPC Expert in Delhi
    - **Live:** PPC Expert in Delhi \| Google Ads Consultant Delhi - Ritwik Sachdeva
  - `meta_description` (live len=399, md len=151):
    - **MD:** Hire a PPC expert in Delhi for Google Ads & Shopping campaigns focused on ROAS and scalable lead generation. Ritwik Sachdeva. Book a free consultation!
    - **Live:** Ritwik Sachdeva works as a PPC expert and Google Ads consultant for businesses across Delhi that want paid search to be judged by cost per acquisition and revenue, not just clicks and impressions. This covers Google Search, Shopping, Display, and YouTube advertising, along with the account structure and tracking work that determines whether a campaign can actually be optimized in the first place.
  - `canonical_tag`: MD=`https://ritwiksachdeva.in/ppc-expert-in-delhi/` | Live=`(missing <link rel="canonical">)`
- **MISSING on Live (3):**
  - `[p]` under *(Top)*: Maximizing return on ad spend (ROAS) and lowering acquisition costs through data-driven Google Ads management built for scalable lead generation, not just campaign activity.
  - `[h2]` under *Frequently Asked Questions*: Start Getting Better Returns From Google Ads
  - `[p]` under *Start Getting Better Returns From Google Ads*: If your campaigns are generating clicks but not qualified leads, or your cost per acquisition keeps creeping up without a clear reason, that's usually the right starting point for a conversation. Get in touch with Ritwik Sachdeva to talk through your PPC and Google Ads strategy.
- **Heading Tag Level Shifts (10):** `h1→h2` PPC Expert in Delhi \| Google Ads Consultant Delhi - Ritwik Sachdeva; `h2→h3` What a PPC / Google Ads Consultant Actually Does; `h2→h3` Campaign Types & Technical Setup; `h2→h3` Performance Metrics That Actually Matter; `h2→h3` Who This Is For; `h2→h3` PPC Consultant vs. Google Ads Agency: What's the Difference?; … (+4 more)
- **LINK MISMATCH (3):**
  - `destination_changed` — *Book a Consultation*: MD=`https://ritwiksachdeva.in/contact-us/` | Live=`contact.php`
  - `destination_changed` — *Book a Consultation*: MD=`https://ritwiksachdeva.in/contact-us/` | Live=`contact.php`
  - `live_file_extension` — *Book a Consultation*: MD=`(expected clean URL)` | Live=`contact.php`
- **Formatting Split/Merge (text present on both, split differently):** MD=1, Live=1

### 37. `services/product-shoot-service-in-delhi.md` ↔ `/service/product-shoot-services-in-delhi`
- **HTTP Status:** 200 | **Overall Status:** DIFFS (Body + SEO/Links) | **MD Type:** `Product information` | **Blocks:** MD 86 / Live 84 (Matched exact/paired: 83)
- **WP Scrape Residue Excluded:** 0 related-post blocks, 0 related-post links, 0 breadcrumb/card overlaps, artifacts=['Scroll to Top']
- **SEO / Meta Differences:**
  - `title`:
    - **MD:** Product Shoot Services in Delhi
    - **Live:** Product Photography & Product Shoot Services in Delhi - Ritwik Sachdeva
  - `meta_description` (live len=186, md len=149):
    - **MD:** Product shoot services in Delhi for Amazon, Flipkart & Shopify sellers. Ritwik Sachdeva delivers marketplace-ready photos. Book a free session today!
    - **Live:** Product images are often the single biggest factor in whether a listing converts - before a customer reads a description or a review, the photo has already shaped their first impression.
  - `canonical_tag`: MD=`https://ritwiksachdeva.in/product-shoot-services-in-delhi/` | Live=`(missing <link rel="canonical">)`
- **MISSING on Live (2):**
  - `[h2]` under *Frequently Asked Questions*: Start Getting Product Photos That Actually Convert
  - `[p]` under *Start Getting Product Photos That Actually Convert*: If your current product images aren't holding up on marketplaces or your Shopify store - inconsistent lighting, angles that don't match competitors, or shots that don't build trust - that's usually the right starting point for a conversation. Get in touch with Ritwik Sachdeva to talk through your product photography needs.
- **Heading Tag Level Shifts (19):** `h1→h2` Product Photography & Product Shoot Services in Delhi - Ritwik Sachdeva; `h2→h3` Types of Product Shoots; `h3→h4` Pure White Background E-Commerce Shots; `h3→h4` Ghost Mannequin / Invisible Neck-Joint Photography; `h3→h4` Flat Lay & Tabletop Styled Shoots; `h3→h4` Editorial & Lifestyle Model Shoots; … (+13 more)
- **LINK MISMATCH (3):**
  - `destination_changed` — *Book a Consultation*: MD=`https://ritwiksachdeva.in/contact-us/` | Live=`contact.php`
  - `destination_changed` — *Book a Consultation*: MD=`https://ritwiksachdeva.in/contact-us/` | Live=`contact.php`
  - `live_file_extension` — *Book a Consultation*: MD=`(expected clean URL)` | Live=`contact.php`
- **Formatting Split/Merge (text present on both, split differently):** MD=1, Live=1

### 38. `services/seo-expert-in-delhi.md` ↔ `/service/seo-expert-in-delhi`
- **HTTP Status:** 200 | **Overall Status:** BODY MATCH (SEO/Links differ) | **MD Type:** `Frequently asked questions` | **Blocks:** MD 73 / Live 74 (Matched exact/paired: 73)
- **SEO / Meta Differences:**
  - `title`:
    - **MD:** SEO Expert in Delhi
    - **Live:** SEO Expert in Delhi - Ritwik Sachdeva
  - `meta_description` (live len=216, md len=156):
    - **MD:** Hire an SEO expert in Delhi for technical SEO, local SEO & organic growth strategies. Ritwik Sachdeva delivers real results. Book a free consultation today!
    - **Live:** Ritwik Sachdeva works as an SEO consultant and specialist for businesses in Delhi that need organic search to actually produce something - rankings that hold up after a Google core update, not just a short-term bump.
  - `canonical_tag`: MD=`https://ritwiksachdeva.in/seo-expert-in-delhi/` | Live=`(missing <link rel="canonical">)`
- **Heading Tag Level Shifts (22):** `h1→h2` SEO Expert in Delhi - Ritwik Sachdeva; `h2→h3` Technical SEO & Auditing; `h3→h4` Crawlability & Indexability; `h3→h4` Site Architecture; `h3→h4` Structured Data; `h3→h4` Core Web Vitals; … (+16 more)
- **LINK MISMATCH (4):**
  - `destination_changed` — *Book a Consultation →*: MD=`https://ritwiksachdeva.in/contact-us/` | Live=`contact.php`
  - `destination_changed` — *Book a Consultation*: MD=`https://ritwiksachdeva.in/contact-us/` | Live=`contact.php`
  - `live_file_extension` — *Book a Consultation →*: MD=`(expected clean URL)` | Live=`contact.php`
  - `live_file_extension` — *Book a Consultation*: MD=`(expected clean URL)` | Live=`contact.php`
- **Formatting Split/Merge (text present on both, split differently):** MD=0, Live=1

### 39. `services/smo-service-in-delhi.md` ↔ `/service/smo-services-in-delhi`
- **HTTP Status:** 200 | **Overall Status:** MINOR DIFFS (Punct/UI + SEO/Links) | **MD Type:** `Blog` | **Blocks:** MD 71 / Live 72 (Matched exact/paired: 70)
- **WP Scrape Residue Excluded:** 0 related-post blocks, 0 related-post links, 0 breadcrumb/card overlaps, artifacts=['Scroll to Top']
- **SEO / Meta Differences:**
  - `title`:
    - **MD:** SMO Services in Delhi
    - **Live:** SMO Services in Delhi - Social Media Optimization Consultant \| Ritwik Sachdeva
  - `meta_description` (live len=208, md len=152):
    - **MD:** SMO Services in Delhi - Ritwik Sachdeva optimizes your social profiles for better visibility, engagement & organic reach. Get a free consultation today!
    - **Live:** Ritwik Sachdeva provides social media optimization (SMO) services in Delhi for businesses that want their social profiles to actually contribute to visibility, trust, and organic reach - not just look active.
  - `canonical_tag`: MD=`https://ritwiksachdeva.in/smo-services-in-delhi/` | Live=`(missing <link rel="canonical">)`
- **MODIFIED — Punctuation / UI Marker (1):**
  - `[p → p]` under *Frequently Asked Questions*: MD `Profile and branding fixes show up immediately; engagement improvements typically build over one to three months; meaningful organic reach and follower growth usually takes several months of consistent execution. Organic growth is inherently slower than paid - that's expected, not a red flag.` vs Live `Profile and branding fixes show up immediately; engagement improvements typically build over one to three months; meaningful organic reach and follower growth usually takes several months of consistent execution. Organic growth is inherently slower than paid - that's expected, not a red flag`
- **Heading Tag Level Shifts (17):** `h1→h2` SMO Services in Delhi - Social Media Optimization Consultant \| Ritwik Sachdeva; `h2→h3` What SMO Actually Means (And How It's Different From SMM); `h2→h3` How Social Media Optimization Helps SEO Ranking; `h2→h3` SMO Services in Delhi - Platform by Platform; `h3→h4` Instagram; `h3→h4` Facebook; … (+11 more)
- **LINK MISMATCH (4):**
  - `destination_changed` — *Book a Consultation*: MD=`https://ritwiksachdeva.in/contact-us/` | Live=`contact.php`
  - `destination_changed` — *Book a Consultation*: MD=`https://ritwiksachdeva.in/contact-us/` | Live=`contact.php`
  - `live_file_extension` — *Book a Consultation*: MD=`(expected clean URL)` | Live=`contact.php`
  - `live_file_extension` — *Book a Consultation*: MD=`(expected clean URL)` | Live=`contact.php`
- **Formatting Split/Merge (text present on both, split differently):** MD=0, Live=1

### 40. `services/social-media-marketing-agency-in-delhi.md` ↔ `/service/social-media-marketing-consultant-in-delhi`
- **HTTP Status:** 200 | **Overall Status:** MINOR DIFFS (Punct/UI + SEO/Links) | **MD Type:** `Blog` | **Blocks:** MD 102 / Live 104 (Matched exact/paired: 92)
- **SEO / Meta Differences:**
  - `title`:
    - **MD:** Social Media Marketing Consultant in Delhi
    - **Live:** Social Media Marketing (SMM) Consultant in Delhi - Ritwik Sachdeva
  - `meta_description` (live len=189, md len=149):
    - **MD:** Social Media Marketing Consultant in Delhi - Ritwik Sachdeva delivers performance-driven Meta Ads & content strategy. Book a free consultation today!
    - **Live:** Ritwik Sachdeva is a social media marketing consultant in Delhi built around one idea: social media should be judged by leads, conversions, and revenue - not just likes and follower counts.
  - `canonical_tag`: MD=`https://ritwiksachdeva.in/social-media-marketing-consultant-in-delhi/` | Live=`(missing <link rel="canonical">)`
- **MODIFIED — Punctuation / UI Marker (10):**
  - `[p → button]` under *Frequently Asked Questions*: MD `Which is the best social media marketing agency in Delhi?⌄` vs Live `Which is the best social media marketing agency in Delhi? ⌄`
  - `[p → button]` under *Frequently Asked Questions*: MD `How much does social media marketing (SMM) cost per month in Delhi?⌄` vs Live `How much does social media marketing (SMM) cost per month in Delhi? ⌄`
  - `[p → button]` under *Frequently Asked Questions*: MD `What services does a social media marketing agency provide?⌄` vs Live `What services does a social media marketing agency provide? ⌄`
  - `[p → button]` under *Frequently Asked Questions*: MD `Is hiring an SMM agency in Delhi worth it for small businesses?⌄` vs Live `Is hiring an SMM agency in Delhi worth it for small businesses? ⌄`
  - `[p → button]` under *Frequently Asked Questions*: MD `What is the difference between social media management and social media advertising?⌄` vs Live `What is the difference between social media management and social media advertising? ⌄`
  - `[p → button]` under *Frequently Asked Questions*: MD `How do I choose the right social media marketing consultant in Delhi?⌄` vs Live `How do I choose the right social media marketing consultant in Delhi? ⌄`
  - `[p → button]` under *Frequently Asked Questions*: MD `Does Ritwik Sachdeva SMM handle both organic content and paid advertising?⌄` vs Live `Does Ritwik Sachdeva SMM handle both organic content and paid advertising? ⌄`
  - `[p → button]` under *Frequently Asked Questions*: MD `Can social media marketing generate leads for B2B companies, not just B2C brands?⌄` vs Live `Can social media marketing generate leads for B2B companies, not just B2C brands? ⌄`
  - `[p → button]` under *Frequently Asked Questions*: MD `Do you offer influencer marketing as part of SMM services?⌄` vs Live `Do you offer influencer marketing as part of SMM services? ⌄`
  - `[p → button]` under *Frequently Asked Questions*: MD `How is success measured in a social media marketing engagement?⌄` vs Live `How is success measured in a social media marketing engagement? ⌄`
- **Heading Tag Level Shifts (27):** `h1→h2` Social Media Marketing (SMM) Consultant in Delhi - Ritwik Sachdeva; `h2→h3` Social Media Management vs. Social Media Advertising; `h3→h4` ▦ Social Media Management; `h3→h4` ↗ Social Media Advertising; `h2→h3` What Ritwik Sachdeva SMM Covers; `h3→h4` Social Media Management & Strategy; … (+21 more)
- **LINK MISMATCH (5):**
  - `destination_changed` — *Book a Consultation →*: MD=`https://ritwiksachdeva.in/contact-us/` | Live=`contact.php`
  - `missing_link_on_live` — *View Case Study →*: MD=`https://ritwiksachdeva.in/case-study/ngo-meta-ads-case-study/` | Live=`(not found on live page)`
  - `destination_changed` — *Book a Consultation*: MD=`https://ritwiksachdeva.in/contact-us/` | Live=`contact.php`
  - `live_file_extension` — *Book a Consultation →*: MD=`(expected clean URL)` | Live=`contact.php`
  - `live_file_extension` — *Book a Consultation*: MD=`(expected clean URL)` | Live=`contact.php`
- **Formatting Split/Merge (text present on both, split differently):** MD=0, Live=2

### 41. `services/video-editing-service-in-delhi.md` ↔ `/service/video-editing-services-in-delhi`
- **HTTP Status:** 200 | **Overall Status:** MINOR DIFFS (Punct/UI + SEO/Links) | **MD Type:** `Blog` | **Blocks:** MD 76 / Live 76 (Matched exact/paired: 63)
- **WP Scrape Residue Excluded:** 0 related-post blocks, 0 related-post links, 0 breadcrumb/card overlaps, artifacts=['Scroll to Top']
- **SEO / Meta Differences:**
  - `title`:
    - **MD:** Video Editing Services in Delhi
    - **Live:** Video Editing Services in Delhi \| Freelance Video Editor & Reels Editor - Ritwik Sachdeva
  - `meta_description` (live len=315, md len=158):
    - **MD:** Need a freelance Video Editing Services in Delhi? Ritwik Sachdeva creates scroll-stopping Reels, YouTube videos & ad creatives. Get a free consultation today!
    - **Live:** Ritwik Sachdeva provides freelance video editing services in Delhi for businesses and content creators who need video that's edited with a purpose - Instagram Reels and YouTube Shorts built for retention, corporate and promotional videos built for clarity, and ad creatives built to convert, not just look polished.
  - `canonical_tag`: MD=`https://ritwiksachdeva.in/video-editing-services-in-delhi/` | Live=`(missing <link rel="canonical">)`
- **MODIFIED — Punctuation / UI Marker (13):**
  - `[p → button]` under *Frequently Asked Questions*: MD `What video editing services do you provide in Delhi?` vs Live `What video editing services do you provide in Delhi? ⌄`
  - `[p → button]` under *Frequently Asked Questions*: MD `Do you edit Instagram Reels and YouTube Shorts?` vs Live `Do you edit Instagram Reels and YouTube Shorts? ⌄`
  - `[p → button]` under *Frequently Asked Questions*: MD `What video formats and platforms are supported?` vs Live `What video formats and platforms are supported? ⌄`
  - `[p → button]` under *Frequently Asked Questions*: MD `Which software do you use for video editing?` vs Live `Which software do you use for video editing? ⌄`
  - `[p → button]` under *Frequently Asked Questions*: MD `Can you edit videos specifically for Meta and Google Ads?` vs Live `Can you edit videos specifically for Meta and Google Ads? ⌄`
  - `[p → button]` under *Frequently Asked Questions*: MD `Do you provide captions, subtitles, B-roll and motion graphics?` vs Live `Do you provide captions, subtitles, B-roll and motion graphics? ⌄`
  - `[p → button]` under *Frequently Asked Questions*: MD `How long does video editing take?` vs Live `How long does video editing take? ⌄`
  - `[p → button]` under *Frequently Asked Questions*: MD `How much do video editing services cost in Delhi?` vs Live `How much do video editing services cost in Delhi? ⌄`
  - `[p → button]` under *Frequently Asked Questions*: MD `Is it better to hire a freelance video editor or a video editing agency?` vs Live `Is it better to hire a freelance video editor or a video editing agency? ⌄`
  - `[p → button]` under *Frequently Asked Questions*: MD `Do you provide e-commerce product video editing?` vs Live `Do you provide e-commerce product video editing? ⌄`
  - `[p → button]` under *Frequently Asked Questions*: MD `How do you make video editing focused on engagement and retention?` vs Live `How do you make video editing focused on engagement and retention? ⌄`
  - `[p → button]` under *Frequently Asked Questions*: MD `Why choose a video editor with performance marketing experience?` vs Live `Why choose a video editor with performance marketing experience? ⌄`
  - `[p → p]` under *Frequently Asked Questions*: MD `Video editing works better when the editor understands what the finished video needs to achieve. Performance marketing experience helps connect editing decisions with metrics such as view-through rate, conversion and brand recall, so Reels, ad creatives and campaign videos are edited with their actual use and objective in mind.` vs Live `Video editing works better when the editor understands what the finished video needs to achieve. Performance marketing experience helps connect editing decisions with metrics such as view-through rate, conversion and brand recall, so Reels, ad creatives and campaign videos are edited with their actual use and objective in mind`
- **Heading Tag Level Shifts (19):** `h1→h2` Video Editing Services in Delhi \| Freelance Video Editor & Reels Editor - Ritwik Sachdeva; `h2→h3` Video Editing Services in Delhi; `h3→h4` Instagram Reels & YouTube Shorts Editing; `h3→h4` Corporate Video Editing; `h3→h4` Podcast Video Editing; `h3→h4` E-Commerce Product Video Editing; … (+13 more)
- **LINK MISMATCH (4):**
  - `destination_changed` — *Book a Consultation →*: MD=`https://ritwiksachdeva.in/contact-us/` | Live=`contact.php`
  - `destination_changed` — *Book a Consultation*: MD=`https://ritwiksachdeva.in/contact-us/` | Live=`contact.php`
  - `live_file_extension` — *Book a Consultation →*: MD=`(expected clean URL)` | Live=`contact.php`
  - `live_file_extension` — *Book a Consultation*: MD=`(expected clean URL)` | Live=`contact.php`

### 42. `services/website-designer-in-delhi.md` ↔ `/service/website-designer-in-delhi`
- **HTTP Status:** 200 | **Overall Status:** BODY MATCH (SEO/Links differ) | **MD Type:** `Blog` | **Blocks:** MD 72 / Live 73 (Matched exact/paired: 72)
- **SEO / Meta Differences:**
  - `title`:
    - **MD:** Website Designer in Delhi
    - **Live:** Website Designer in Delhi \| Web Development Services - Ritwik Sachdeva
  - `meta_description` (live len=75, md len=157):
    - **MD:** Looking for a website designer in Delhi? Ritwik Sachdeva builds fast, SEO-friendly websites that turn visitors into customers. Get a free consultation today!
    - **Live:** Custom web design solutions that turn website visitors into paying clients.
  - `canonical_tag`: MD=`https://ritwiksachdeva.in/website-designer-in-delhi/` | Live=`(missing <link rel="canonical">)`
- **Heading Tag Level Shifts (18):** `h1→h2` Website Designer in Delhi \| Web Development Services - Ritwik Sachdeva; `h2→h3` What Good Web Design Actually Does for a Business; `h2→h3` Web Development Services in Delhi; `h3→h4` Custom Web Development; `h3→h4` WordPress Development & Custom Themes; `h3→h4` E-Commerce Development (Shopify / WooCommerce); … (+12 more)
- **LINK MISMATCH (4):**
  - `destination_changed` — *Book a Consultation*: MD=`https://ritwiksachdeva.in/contact-us/` | Live=`contact.php`
  - `destination_changed` — *Book a Consultation*: MD=`https://ritwiksachdeva.in/contact-us/` | Live=`contact.php`
  - `live_file_extension` — *Book a Consultation*: MD=`(expected clean URL)` | Live=`contact.php`
  - `live_file_extension` — *Book a Consultation*: MD=`(expected clean URL)` | Live=`contact.php`
- **Formatting Split/Merge (text present on both, split differently):** MD=0, Live=1

---

## C. Correction Priority

### Critical
- **Truncated `<meta name="description">` on 9 live DB pages:** `digital-marketing-case-study-for-ngo` (cuts off at 105 chars mid-word `"wasn"`) and 8 blogs cut at 320 chars (`choose-social-media-marketing-agency-delhi`, `how-to-choose-branding-consultant-delhi`, `how-to-choose-seo-expert-in-delhi`, `organic-vs-paid-social-media-marketing-strategy`, `performance-marketing-agencies-delhi-track-roi`, `professional-product-shoot-delhi`, `smo-services-improve-brand-visibility`, `social-media-strategy-needs-professional-help`).
- **Missing body paragraphs on 2 live blog pages:** `signs-your-website-needs-an-seo-expert-not-a-diy-approach` (1 paragraph missing under *What Working With an Expert Actually Looks Like*) and `what-is-smo-and-how-its-different-from-seo` (1 paragraph missing under *What Actually Falls Under SMO*).
- **Missing bottom CTA heading + paragraph on 4 live service pages:** `e-commerce-management-services-in-delhi`, `performance-marketing-consultant-in-delhi`, `ppc-expert-in-delhi` (also missing top hero intro paragraph!), and `product-shoot-services-in-delhi`.
- **Missing `View Case Study →` link on `/service/social-media-marketing-consultant-in-delhi`:** Verify and restore the case study CTA link pointing to `/digital-marketing-case-study-for-ngo` (note MD had `/case-study/ngo-meta-ads-case-study/`).
- **Shared phone typo `9289626386` (all 27 blogs, both MD & live):** Confirm and fix to `9289626986` if unintended (contact page/header/footer all use `9289626986`).

### High
- **Missing `<link rel="canonical">` on all 42/42 live pages:** Implement canonical tags using the **current clean live URLs** (`https://ritwiksachdeva.in/...`), not outdated pre-reorganization MD slugs.
- **SEO `<title>` & `<meta name="description">` mismatch across 41/42 pages:** Live service/blog/case study pages auto-populate `<title>` and `<meta name="description">` from body text/H1 instead of the shorter curated SEO titles & summaries in the MD files. (Exception: skip `about.md`'s `"01"` summary and `Ritiwk` typo in `about.md`/`contact.md` titles!)
- **`about.php` structural & content mismatches:** Extra `<h1>THE BEST MARKETING CONSULTANT IN DELHI</h1>` pushes `The Person Behind the Strategy` down to `<h3>`; missing `<h2>Brands He's Worked With</h2>`; extra `<h2>Client Video Testimonial</h2>`; numbered prefixes `01 - `..`04 - ` added to step H3 headings.
- **`contact.php` differences:** Missing inline social links block inside `<main>` (moved to global footer), extra `Want to Talk About Your Marketing?` CTA section, `Text Text Text` placeholder text inside form markup, missing bottom WhatsApp/Call line, email discrepancy in live `<meta name="description">` (`ritwiksachdeva47@gmail.com` vs `Info@ritwiksachdeva.in` on page).
- **Live `services/performance-marketing-consultant-in-delhi` FAQ answers:** All 10 FAQ answer `<p>` elements appear on live (`EXTRA`), whereas the MD file only exported the collapsed FAQ questions (no answers). Do **NOT** delete the live FAQ answers — update the MD reference instead after review.
- **Internal `.php` links triggering 301 redirects across service, blog, and case study pages:** Update `contact.php`, `index.php`, `blogs.php`, `case-studies.php`, and `{service}.php` hrefs to clean canonical paths (`/contact`, `/`, `/blogs`, `/case-studies`, `/service/{slug}`).

### Medium
- **Missing inline internal links in blogs** (e.g., `business profile`, `Common Performance Marketing Mistakes`, `PPC campaign mistakes`, `SEO Myths for Delhi Business Owners`, `Best ecommerce management`, `SEO Expert Delhi guide`, `social media optimization`, `ecommerce management`, `Meta Ads`, `performance marketing agency's`, `Product Photography Mistakes`, `professional product photography`, `professional product shoot`, `brand identity redesign`, `When to hire an SEO consultant`, `Social Media Optimization`, `SEO`).
- **Wrong/changed internal link destinations in blogs** (e.g., `choose-social-media-marketing-agency-delhi` links to `/smo-services-in-delhi/` in MD vs `/social-media-marketing-consultant-in-delhi` live; `google-ads-vs-meta-ads-delhi-businesses` links `PPC Expert` to `/performance-marketing-consultant-in-delhi/` in MD vs `ppc-expert-in-delhi.php` live; `reels-vs-long-form-video-brand-growth` links `Video Editing Services` to `/social-media-marketing-consultant-in-delhi/` in MD vs `video-editing-services-in-delhi.php` live; `professional-product-photography-ecommerce-sales` links `Product Shoot Services` to `/e-commerce-management-services-in-delhi/` in MD vs `product-shoot-services-in-delhi.php` live).
- **Heading tag hierarchy shift (`h1→h2`, `h2→h3`, `h3→h4`) on all 10 non-`best-marketing-consultant` service pages** and `contact.php` (`h3→h2`).
- **Minor wording edits on 4 blogs:** `how-to-choose-branding-consultant-delhi` (dropped `"to your business."` at end of sentence), `how-to-choose-right-ppc-expert-delhi` (live cleaned awkward wording `"If a hire a PPC specialist conversation"` → `"If a conversation about hiring a PPC specialist"`), `professional-video-editing-for-brand-content` (live fixed typo `"delh i"` → `"delhi"`), `common-performance-marketing-mistakes` (removed extra spaces around quotes `" campaign optimization "`).
- **Case studies metric card formatting & metadata:** `digital_marketing_ngo` & `meta_ads` combine value + label into one text block; `digital_marketing_ngo` adds `Case Study • NGO / Non-Profit Organization • By Ritwik Sachdeva`.
- **Review `services/best-marketing-consultant.md` `0` stats vs live stats:** Live has `100 M+`, `100 +`, `500 +`, `6`, `100 K`, `120 +`, `98 %` + `Trusted by Leading Brands` logos (`Tracktripper`, `Raise India Foundation`, `Delhi-6 Restaurant`, `Printex`, `Harichand Steel`) + `Client result 1..7` screenshots + `Email Message` label + `#strategy-call-form` CTA anchor.

### Low
- **Punctuation & UI-character differences:** Missing trailing periods on 4 live paragraphs (`smo-service-in-delhi`, `video-editing-service-in-delhi`, `what-is-smo-and-how-is-it-different-from-seo`, `professional-video-editing-for-brand-content` ×2); extra trailing period on `ecommerce-management-vs-ecommerce-marketing`; accordion chevron `⌄` spacing on `performance-marketing` / `social-media-marketing` / `video-editing`; `✓` bullet prefixes on `performance-marketing`; `*` required markers on `contact` / `best-marketing-consultant` form labels; missing space after globe emoji in MD vs live on 4 blogs.
- **Extra `<figcaption>` on 2 blogs:** `reels-vs-long-form-video-brand-growth` and `video-editing-mistakes-that-reduce-engagement`.
- **Third-party / Web 2.0 backlinks present in MD blogs but absent on live:** Review carefully before adding (especially irrelevant anchor `"best running shoes under 3000"` → `pikumil.com`).
- **Filename typo in MD repo:** `blogs/signs-website-needs-seo-expert-delh.md` (missing trailing `i`).

---

## D. Final Recommendation — Page-Wise Correction Checklist (NOT Executed)

Use the checklist below only **after** reviewing and approving which MD items represent genuine original copy vs WordPress export artifacts (`0` counters, `Scroll to Top`, Related Posts widget, `Ritiwk` typos, `"01"` summary, and third-party backlinks):

1. **All 42 live pages:** Add `<link rel="canonical" href="https://ritwiksachdeva.in/{current-clean-slug}">`. Replace `.php` internal links inside page bodies/breadcrumbs with clean URLs (`/`, `/blogs`, `/case-studies`, `/contact`, `/service/{slug}`).
2. **`about.php` (`about.md`):** Decide on removing extra `<h1>THE BEST MARKETING CONSULTANT IN DELHI</h1>` and restoring `<h1>The Person Behind the Strategy</h1>`; restore `<h2>Brands He's Worked With</h2>` if desired; review extra `<h2>Client Video Testimonial</h2>` and `01 - `..`04 - ` prefixes; fix SEO `<title>` / `<meta description>` (do **not** copy `Ritiwk` typo or `"01"`).
3. **`contact.php` (`contact.md`):** Remove stray `Text Text Text` inside form markup; decide whether to restore inline Facebook/Instagram/LinkedIn links inside `<main>` (already in footer), bottom WhatsApp/Call line, and whether to remove extra `Want to Talk About Your Marketing?` CTA section; reconcile `ritwiksachdeva47@gmail.com` in `<meta name="description">` vs `Info@ritwiksachdeva.in` on page.
4. **`best-digital-marketing-consultant.php` (`services/best-marketing-consultant.md`):** **Keep** real live stats (`100 M+`, `100 +`, `500 +`, `6`, `100 K`, `120 +`, `98 %`) unless you explicitly intend zeros; decide on `Email Message` vs `Name Message Email` label and `/contact` vs `#strategy-call-form` CTA; check SEO title & meta description.
5. **`e-commerce-management-services-in-delhi.php` (`services/e-commerce.md`):** Restore missing bottom CTA heading `Start Growing Your E-Commerce Business` and its paragraph; restore `<h1>`/`<h2>` hierarchy; update SEO title/meta; change `contact.php` → `/contact`.
6. **`freelance-graphic-designer-in-delhi.php` (`services/graphic-designer.md`):** Body already matches 100%; update SEO `<title>` if desired, add canonical tag, fix `contact.php` → `/contact`, and optionally normalize heading levels.
7. **`performance-marketing-consultant-in-delhi.php` (`services/performance-marketing-consultant-in-delhi.md`):** Restore missing bottom CTA heading `Start Getting Measurable Returns From Your Ad Spend` + paragraph; **preserve** the 10 live FAQ answers; update SEO title/meta; fix `contact.php` → `/contact`.
8. **`ppc-expert-in-delhi.php` (`services/ppc-expert-in-delhi.md`):** Restore missing top intro paragraph (`Maximizing return on ad spend (ROAS)...`) AND missing bottom CTA heading `Start Getting Better Returns From Google Ads` + paragraph; update SEO title/meta; fix `contact.php` → `/contact`.
9. **`product-shoot-services-in-delhi.php` (`services/product-shoot-service-in-delhi.md`):** Restore missing bottom CTA heading `Start Getting Product Photos That Actually Convert` + paragraph; update SEO title/meta; fix `contact.php` → `/contact`.
10. **`seo-expert-in-delhi.php`, `smo-services-in-delhi.php`, `video-editing-services-in-delhi.php`, `website-designer-in-delhi.php`:** Body already matches (except 1 missing trailing period each on SMO and Video Editing); update SEO title/meta, add canonical, fix `contact.php` → `/contact`, adjust heading levels if desired.
11. **`social-media-marketing-consultant-in-delhi.php` (`services/social-media-marketing-agency-in-delhi.md`):** Check/restore `View Case Study →` link pointing to `/digital-marketing-case-study-for-ngo`; update SEO title/meta; add canonical; fix `contact.php` → `/contact`.
12. **Case Studies (`digital-marketing-case-study-for-ngo`, `meta-ads-case-study-for-education`):** Urgently fix truncated `<meta name="description">` on NGO case study (105 chars → full summary); update `<title>` if desired; add canonical; fix breadcrumb `.php` links (`index.php`, `case-studies.php`).
13. **27 Blogs (MySQL CMS):**
    - Fix the **8 truncated `<meta name="description">`** values (currently cut at 320 chars mid-word) and set curated MD titles/summaries where desired.
    - Restore the **2 missing body paragraphs** (`signs-your-website-needs-an-seo-expert-not-a-diy-approach` and `what-is-smo-and-how-its-different-from-seo`).
    - Restore missing `"to your business."` on `how-to-choose-the-right-branding-consultant-in-delhi` and trailing periods on `what-is-smo-and-how-its-different-from-seo` / `why-professional-video-editing-matters-for-brand-content`.
    - **Keep** live typo/grammar cleanups (`delhi`, `conversation about hiring a PPC specialist`, quote spacing) rather than re-introducing MD typos.
    - Audit & fix **`9289626386` → `9289626986`** across all 27 blog DB entries (and MD files if approved).
    - Replace `.php` internal links inside blog bodies with clean URLs (`/`, `/service/{slug}`) and verify intended internal link targets where MD and live disagree. **Do not** re-add suspicious third-party/Web 2.0 backlinks (`pikumil.com`, `issuu.com`, etc.) without explicit review.

---

## Verification Confirmation

- All **42/42** `.md` files inside `page_content/` and all **42/42** corresponding live pages on `http://localhost/ritwik_portfolio/` were inspected and compared.
- **Zero** Markdown files, PHP/HTML/CSS/JS files, configuration files, database/CMS records, or Git commits were modified during this audit.
- All temporary audit scripts and raw JSON outputs were saved exclusively inside the conversation scratch directory.
