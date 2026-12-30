<?php
declare(strict_types=1);

/**
 * Markdown URL support for the /demo website area.
 *
 * Serves a matching Markdown (.md) response for every public page so that,
 * for example, demo.ritwiksachdeva.in/about.md opens the About page's Markdown
 * content directly with a text/markdown content type.
 *
 * Existing page URLs, HTML/PHP rendering, design and content are untouched.
 * The .htaccess rewrite rule forwards *.md requests here as ?mdpath=<path>.
 */

/**
 * Explicit mapping of public page slugs to their Markdown files in page_content/.
 *
 * The existing Markdown files were sourced from the main site crawl and their
 * filenames do not always match the demo URL slugs, so the mapping is explicit.
 * For blog/case-study slugs added later via the CMS (whose Markdown is written by
 * content_sync using the slug itself as the filename), a direct-file fallback is
 * also tried below.
 */

const MD_PAGE_DIR = __DIR__ . '/page_content';

const MD_TOP_LEVEL_MAP = [
    ''            => 'home.md',
    'index'       => 'home.md',
    'about'       => 'about.md',
    'about-us'    => 'about.md',
    'contact'     => 'contact.md',
    'contact-us'  => 'contact.md',
    'services'    => 'services.md',
    'blogs'       => 'blogs.md',
    'case-studies' => 'case-studies.md',
    'projects'    => 'projects.md',
];

const MD_SERVICE_MAP = [
    'best-digital-marketing-consultant'          => 'best-marketing-consultant.md',
    'e-commerce-management-services-in-delhi'    => 'e-commerce.md',
    'freelance-graphic-designer-in-delhi'         => 'graphic-designer.md',
    'performance-marketing-consultant-in-delhi'  => 'performance-marketing-consultant-in-delhi.md',
    'ppc-expert-in-delhi'                         => 'ppc-expert-in-delhi.md',
    'product-shoot-services-in-delhi'             => 'product-shoot-service-in-delhi.md',
    'seo-expert-in-delhi'                         => 'seo-expert-in-delhi.md',
    'smo-services-in-delhi'                       => 'smo-service-in-delhi.md',
    'social-media-marketing-consultant-in-delhi'  => 'social-media-marketing-agency-in-delhi.md',
    'video-editing-services-in-delhi'             => 'video-editing-service-in-delhi.md',
    'website-designer-in-delhi'                   => 'website-designer-in-delhi.md',
];

const MD_BLOG_MAP = [
    'common-ecommerce-management-mistakes-delhi-brands-make'              => 'ecommerce-management-mistakes-delhi-brands-make.md',
    'common-performance-marketing-mistakes-that-waste-ad-budget'          => 'common-performance-marketing-mistakes.md',
    'common-ppc-campaign-mistakes-that-drain-your-budget'                  => 'common-ppc-campaign-mistakes.md',
    'common-seo-myths-delhi-business-owners-still-believe'                 => 'common-seo-myths-delhi-business-owners.md',
    'common-smo-mistakes-that-hurt-engagement-and-how-to-fix-them'        => 'common-smo-mistakes-hurt-engagement.md',
    'common-video-editing-mistakes-that-reduce-engagement'                => 'video-editing-mistakes-that-reduce-engagement.md',
    'ecommerce-management-vs-ecommerce-marketing-whats-the-difference'    => 'ecommerce-management-vs-ecommerce-marketing.md',
    'google-ads-vs-meta-ads-which-works-better-for-delhi-businesses'       => 'google-ads-vs-meta-ads-delhi-businesses.md',
    'how-ecommerce-management-services-help-online-stores-grow-in-delhi'   => 'ecommerce-management-services-guide-delhi.md',
    'how-performance-marketing-agencies-track-roi-for-delhi-businesses'    => 'performance-marketing-agencies-delhi-track-roi.md',
    'how-smo-services-improve-brand-visibility-on-social-media'            => 'smo-services-improve-brand-visibility.md',
    'how-to-choose-the-right-branding-consultant-in-delhi'                  => 'how-to-choose-branding-consultant-delhi.md',
    'how-to-choose-the-right-ppc-expert-for-your-business-in-delhi'         => 'how-to-choose-right-ppc-expert-delhi.md',
    'how-to-choose-the-right-seo-expert-in-delhi'                          => 'how-to-choose-seo-expert-in-delhi.md',
    'how-to-choose-the-right-social-media-marketing-agency-in-delhi'       => 'choose-social-media-marketing-agency-delhi.md',
    'organic-vs-paid-social-media-marketing-whats-the-right-mix'           => 'organic-vs-paid-social-media-marketing-strategy.md',
    'product-photography-mistakes-that-hurt-online-sales'                  => 'product-photography-mistakes-online-sales.md',
    'reels-vs-long-form-video-what-works-better-for-brand-growth'          => 'reels-vs-long-form-video-brand-growth.md',
    'signs-your-brand-identity-needs-a-redesign'                           => 'signs-brand-identity-needs-redesign.md',
    'signs-your-social-media-strategy-needs-professional-help'            => 'social-media-strategy-needs-professional-help.md',
    'signs-your-website-needs-an-seo-expert-not-a-diy-approach'           => 'signs-website-needs-seo-expert-delh.md',
    'what-is-performance-marketing-and-how-it-differs-from-traditional-advertising' => 'performance-marketing-vs-traditional-advertising.md',
    'what-is-smo-and-how-its-different-from-seo'                           => 'what-is-smo-and-how-is-it-different-from-seo.md',
    'what-to-expect-from-a-professional-product-shoot-in-delhi'           => 'professional-product-shoot-delhi.md',
    'why-branding-design-matters-more-than-a-logo-for-delhi-businesses'   => 'branding-design-for-delhi-businesses.md',
    'why-professional-product-photography-boosts-ecommerce-sales'         => 'professional-product-photography-ecommerce-sales.md',
    'why-professional-video-editing-matters-for-brand-content'            => 'professional-video-editing-for-brand-content.md',
];

const MD_CASE_STUDY_MAP = [
    'digital-marketing-case-study-for-ngo' => 'digital_marketing_ngo.md',
    'meta-ads-case-study-for-education'    => 'meta_ads.md',
];

function mdRouterResolvePath(): string
{
    // Prefer the path captured by the .htaccess rewrite rule.
    $path = isset($_GET['mdpath']) ? ltrim((string) $_GET['mdpath'], '/') : '';
    if ($path === '') {
        $uri = (string) ($_SERVER['REQUEST_URI'] ?? '');
        $uri = preg_replace('/\?.*$/', '', $uri) ?? '';
        $uri = rawurldecode($uri);
        $path = ltrim($uri, '/');
    }
    return $path;
}

function mdRouterSafeSlug(string $slug): bool
{
    return $slug !== '' && preg_match('/^[a-z0-9-]+$/', $slug) === 1;
}

function mdRouterSendFile(string $absolutePath): void
{
    if (!is_file($absolutePath)) {
        mdRouterNotFound();
    }
    $content = (string) file_get_contents($absolutePath);
    header('Content-Type: text/markdown; charset=UTF-8');
    header('Content-Length: ' . strlen($content));
    header('Cache-Control: public, max-age=3600');
    header('X-Content-Type-Options: nosniff');
    http_response_code(200);
    echo $content;
    exit;
}

function mdRouterNotFound(): void
{
    http_response_code(404);
    header('Content-Type: text/markdown; charset=UTF-8');
    header('X-Content-Type-Options: nosniff');
    echo "# 404 - Not Found\n\nNo Markdown representation is available for this page.\n";
    exit;
}

function mdRouterServe(): void
{
    $path = mdRouterResolvePath();

    // Only handle *.md requests.
    if (!preg_match('/\.md$/i', $path)) {
        mdRouterNotFound();
    }

    $slug = preg_replace('/\.md$/i', '', $path);

    // Root-level service Markdown; retain legacy Markdown aliases.
    if (isset(MD_SERVICE_MAP[$slug])) {
        mdRouterSendFile(MD_PAGE_DIR . '/services/' . MD_SERVICE_MAP[$slug]);
    }

    // 1. Legacy service detail pages: /service/{slug}.md
    if (preg_match('#^service/(.+)$#i', $slug, $m)) {
        $serviceSlug = strtolower($m[1]);
        if (!mdRouterSafeSlug($serviceSlug)) {
            mdRouterNotFound();
        }
        if (isset(MD_SERVICE_MAP[$serviceSlug])) {
            mdRouterSendFile(MD_PAGE_DIR . '/services/' . MD_SERVICE_MAP[$serviceSlug]);
        }
        // Direct-file fallback for CMS-synced service Markdown (filename == slug).
        mdRouterSendFile(MD_PAGE_DIR . '/services/' . $serviceSlug . '.md');
    }

    // 2. Top-level pages (home, about, contact, services, blogs, case-studies, projects)
    if (isset(MD_TOP_LEVEL_MAP[$slug])) {
        mdRouterSendFile(MD_PAGE_DIR . '/' . MD_TOP_LEVEL_MAP[$slug]);
    }

    // 3. Blog and case-study detail pages served at the root: /{slug}.md
    if (mdRouterSafeSlug($slug)) {
        if (isset(MD_BLOG_MAP[$slug])) {
            mdRouterSendFile(MD_PAGE_DIR . '/blogs/' . MD_BLOG_MAP[$slug]);
        }
        if (isset(MD_CASE_STUDY_MAP[$slug])) {
            mdRouterSendFile(MD_PAGE_DIR . '/case_studies/' . MD_CASE_STUDY_MAP[$slug]);
        }
        // Direct-file fallback for CMS-synced Markdown (filename == slug).
        $directBlog = MD_PAGE_DIR . '/blogs/' . $slug . '.md';
        if (is_file($directBlog)) {
            mdRouterSendFile($directBlog);
        }
        $directCs = MD_PAGE_DIR . '/case_studies/' . $slug . '.md';
        if (is_file($directCs)) {
            mdRouterSendFile($directCs);
        }
    }

    mdRouterNotFound();
}

mdRouterServe();
