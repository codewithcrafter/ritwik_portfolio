<?php
/** Public service routes share the production slugs without changing CMS data. */
const SERVICE_SLUGS = [
    'best-digital-marketing-consultant',
    'e-commerce-management-services-in-delhi',
    'freelance-graphic-designer-in-delhi',
    'performance-marketing-consultant-in-delhi',
    'ppc-expert-in-delhi',
    'product-shoot-services-in-delhi',
    'seo-expert-in-delhi',
    'smo-services-in-delhi',
    'social-media-marketing-consultant-in-delhi',
    'video-editing-services-in-delhi',
    'website-designer-in-delhi',
];
function siteBasePath(): string
{
    static $cached = null;
    if ($cached !== null) {
        return $cached;
    }

    $projectRoot = realpath(dirname(__DIR__));
    $docRoot = isset($_SERVER['DOCUMENT_ROOT']) ? realpath((string) $_SERVER['DOCUMENT_ROOT']) : false;

    if ($projectRoot !== false && $docRoot !== false) {
        $normProject = rtrim(str_replace('\\', '/', $projectRoot), '/');
        $normDoc = rtrim(str_replace('\\', '/', $docRoot), '/');
        $matches = DIRECTORY_SEPARATOR === '\\'
            ? stripos($normProject, $normDoc) === 0
            : strpos($normProject, $normDoc) === 0;

        if ($matches) {
            $suffix = substr($normProject, strlen($normDoc));
            if ($suffix === '' || $suffix[0] === '/') {
                $cached = rtrim($suffix, '/') . '/';
                return $cached;
            }
        }
    }

    $scriptDir = rtrim(str_replace('\\', '/', dirname((string) ($_SERVER['SCRIPT_NAME'] ?? ''))), '/');
    $cached = ($scriptDir === '' || $scriptDir === '.' ? '' : $scriptDir) . '/';
    return $cached;
}
function serviceSiteOrigin(): string
{
    // Allow only our known hosts; never reflect arbitrary Host headers into SEO URLs.
    $host = strtolower(explode(':', (string) ($_SERVER['HTTP_HOST'] ?? 'ritwiksachdeva.in'))[0]);
    return 'https://' . (in_array($host, ['demo.ritwiksachdeva.in', 'ritwiksachdeva.in', 'www.ritwiksachdeva.in'], true) ? $host : 'ritwiksachdeva.in');
}
function serviceUrl(string $slug): string
{
    if (!in_array($slug, SERVICE_SLUGS, true)) {
        throw new InvalidArgumentException('Unknown service slug');
    }
    return serviceSiteOrigin() . '/' . $slug . '/';
}

/* ==========================================================================
   SCHEMA.ORG JSON-LD MARKUP (SEPARATE INDEPENDENT SCRIPT BLOCKS)
   Always uses official production domain https://ritwiksachdeva.in/
   ========================================================================== */

const SCHEMA_SITE_ORIGIN = 'https://ritwiksachdeva.in';
const SCHEMA_ENABLE_LOCAL_REVIEW_FIXTURES = false;

const SERVICE_TYPES_MAP = [
    'best-digital-marketing-consultant'          => 'Digital Marketing Consulting',
    'e-commerce-management-services-in-delhi'    => 'E-Commerce Management Services',
    'freelance-graphic-designer-in-delhi'        => 'Graphic Design & Branding Design Consulting',
    'performance-marketing-consultant-in-delhi'  => 'Performance Marketing Consulting',
    'ppc-expert-in-delhi'                        => 'PPC & Google Ads Management',
    'product-shoot-services-in-delhi'            => 'Product Photography & Product Shoot Services',
    'seo-expert-in-delhi'                        => 'Search Engine Optimization (SEO)',
    'smo-services-in-delhi'                      => 'Social Media Optimization (SMO)',
    'social-media-marketing-consultant-in-delhi' => 'Social Media Marketing (SMM)',
    'video-editing-services-in-delhi'            => 'Video Editing Services',
    'website-designer-in-delhi'                  => 'Website Design & Web Development',
];

function schemaCleanText(string $html): string
{
    $text = strip_tags($html);
    $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    return trim((string) preg_replace('/\s+/u', ' ', $text));
}

function schemaAbsoluteAssetUrl(string $path): string
{
    $path = trim($path);
    if ($path === '') {
        return '';
    }
    if (preg_match('#^https?://#i', $path)) {
        // Normalize any legacy/demo origin to official production origin
        return (string) preg_replace('#^https?://(?:demo\.|www\.)?ritwiksachdeva\.in(?=/|$)#i', SCHEMA_SITE_ORIGIN, $path);
    }
    return SCHEMA_SITE_ORIGIN . '/' . ltrim($path, '/');
}

function schemaEmitJsonLd(array $entity): void
{
    $type = (string) ($entity['@type'] ?? '');
    if (!empty($GLOBALS['__SCHEMA_WHITELIST__']) && is_array($GLOBALS['__SCHEMA_WHITELIST__'])) {
        if ($type === '' || !in_array($type, $GLOBALS['__SCHEMA_WHITELIST__'], true)) {
            return;
        }
    }
    if (!isset($entity['@context'])) {
        $entity = ['@context' => 'https://schema.org'] + $entity;
    }
    $json = json_encode(
        $entity,
        JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_PRETTY_PRINT
    );
    if ($json === false) {
        return;
    }
    echo "\n" . '<script type="application/ld+json">' . "\n" . $json . "\n" . '</script>' . "\n";
}

function schemaBaseEntities(): array
{
    $sameAs = [
        'https://www.facebook.com/profile.php?id=61571461323750',
        'https://www.instagram.com/ritwik_sachdeva_official/',
        'https://www.linkedin.com/in/ritwik-sachdeva-3595081ba/',
    ];

    $organization = [
        '@type'      => 'Organization',
        '@id'        => SCHEMA_SITE_ORIGIN . '/#organization',
        'name'       => 'Ritwik Sachdeva',
        'url'        => SCHEMA_SITE_ORIGIN . '/',
        'logo'       => SCHEMA_SITE_ORIGIN . '/assets/icons/favicon.svg',
        'email'      => 'work@ritwiksachdeva.in',
        'telephone'  => '+918178501096',
        'areaServed' => 'Delhi',
        'sameAs'     => $sameAs,
    ];

    $person = [
        '@type'     => 'Person',
        '@id'       => SCHEMA_SITE_ORIGIN . '/#person',
        'name'      => 'Ritwik Sachdeva',
        'jobTitle'  => 'Digital Marketing Consultant',
        'url'       => SCHEMA_SITE_ORIGIN . '/about-us/',
        'image'     => SCHEMA_SITE_ORIGIN . '/assets/images/about-developer.jpg',
        'email'     => 'work@ritwiksachdeva.in',
        'telephone' => '+918178501096',
        'sameAs'    => $sameAs,
    ];

    $website = [
        '@type' => 'WebSite',
        '@id'   => SCHEMA_SITE_ORIGIN . '/#website',
        'name'  => 'Ritwik Sachdeva',
        'url'   => SCHEMA_SITE_ORIGIN . '/',
    ];

    return [$organization, $person, $website];
}

function schemaBreadcrumbEntity(string $pageUrl, array $items): array
{
    $list = [];
    foreach (array_values($items) as $i => $item) {
        $list[] = [
            '@type'    => 'ListItem',
            'position' => $i + 1,
            'name'     => (string) $item['name'],
            'item'     => (string) $item['item'],
        ];
    }
    return [
        '@type'           => 'BreadcrumbList',
        '@id'             => $pageUrl . '#breadcrumb',
        'itemListElement' => $list,
    ];
}

function schemaExtractPageMeta(string $filePath): array
{
    $raw = is_file($filePath) ? (string) file_get_contents($filePath) : '';
    $title = '';
    $desc = '';
    $ogImage = '';

    if (preg_match('#<title>(.*?)</title>#is', $raw, $m)) {
        $title = schemaCleanText($m[1]);
    }
    if (preg_match('#<meta\s+name=["\']description["\']\s+content=["\'](.*?)["\']#is', $raw, $m)) {
        $desc = schemaCleanText($m[1]);
    } elseif (preg_match('#<meta\s+content=["\'](.*?)["\']\s+name=["\']description["\']#is', $raw, $m)) {
        $desc = schemaCleanText($m[1]);
    }
    if (preg_match('#<meta\s+property=["\']og:image["\']\s+content=["\'](.*?)["\']#is', $raw, $m)) {
        $ogImage = trim($m[1]);
    }

    return [
        'title'       => $title,
        'description' => $desc,
        'og_image'    => $ogImage,
    ];
}

function schemaExtractVisibleFaqsFromFile(string $filePath): array
{
    $raw = is_file($filePath) ? (string) file_get_contents($filePath) : '';
    if ($raw === '' || stripos($raw, 'faq-item') === false) {
        return [];
    }

    $entities = [];
    if (preg_match_all('#<div\s+class="faq-item[^"]*">(.*?)</div>\s*</div>\s*</div>#is', $raw, $blocks)) {
        foreach ($blocks[1] as $block) {
            $qHtml = '';
            if (preg_match('#<span\s+class="faq-question">(.*?)</span>#is', $block, $qm)) {
                $qHtml = $qm[1];
            } elseif (preg_match('#<button[^>]*class="faq-trigger"[^>]*>(.*?)</button>#is', $block, $qm)) {
                $qHtml = preg_replace('#<svg\b[^>]*>.*?</svg>#is', '', $qm[1]);
            }
            if ($qHtml === '' || !preg_match('#<div\s+class="faq-panel-inner">(.*)#is', $block, $am)) {
                continue;
            }
            $q = schemaCleanText($qHtml);
            $a = schemaCleanText($am[1]);
            if ($q !== '' && $a !== '') {
                $entities[] = [
                    '@type'          => 'Question',
                    'name'           => $q,
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text'  => $a,
                    ],
                ];
            }
        }
    }
    return $entities;
}

function schemaBuildFaqEntityFromPairs(string $pageUrl, array $faqs): ?array
{
    $mainEntity = [];
    foreach ($faqs as $faq) {
        $q = schemaCleanText((string) ($faq['question'] ?? $faq['q'] ?? ''));
        $a = schemaCleanText((string) ($faq['answer'] ?? $faq['a'] ?? ''));
        if ($q !== '' && $a !== '') {
            $mainEntity[] = [
                '@type'          => 'Question',
                'name'           => $q,
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text'  => $a,
                ],
            ];
        }
    }
    if (!$mainEntity) {
        return null;
    }
    return [
        '@type'      => 'FAQPage',
        '@id'        => $pageUrl . '#faq',
        'url'        => $pageUrl,
        'mainEntity' => $mainEntity,
    ];
}

function renderSiteSchemaMarkup(string $currentPage): void
{
    if (!empty($GLOBALS['__SCHEMA_HANDLED__']) || $currentPage === '404.php' || $currentPage === '') {
        return;
    }

    $rootDir = dirname(__DIR__);
    $filePath = $rootDir . DIRECTORY_SEPARATOR . $currentPage;
    if (!is_file($filePath)) {
        return;
    }

    $GLOBALS['__SCHEMA_HANDLED__'] = true;
    $meta = schemaExtractPageMeta($filePath);
    $slug = basename($currentPage, '.php');

    if ($currentPage === 'index.php') {
        $GLOBALS['__SCHEMA_WHITELIST__'] = ['WebSite', 'Person', 'FAQPage'];
    } elseif ($currentPage === 'about.php') {
        $GLOBALS['__SCHEMA_WHITELIST__'] = ['AboutPage', 'BreadcrumbList', 'VideoObject', 'Person'];
    } elseif ($currentPage === 'services.php') {
        $GLOBALS['__SCHEMA_WHITELIST__'] = ['WebPage', 'BreadcrumbList', 'Service', 'Person'];
    } elseif (in_array($slug, SERVICE_SLUGS, true)) {
        $GLOBALS['__SCHEMA_WHITELIST__'] = ['WebPage', 'BreadcrumbList', 'Service', 'Review', 'Person'];
    } elseif ($currentPage === 'blogs.php') {
        $GLOBALS['__SCHEMA_WHITELIST__'] = ['WebPage', 'BreadcrumbList', 'Blog', 'Person'];
    } elseif ($currentPage === 'case-studies.php') {
        $GLOBALS['__SCHEMA_WHITELIST__'] = ['CollectionPage', 'BreadcrumbList', 'ItemList', 'Person'];
    } elseif ($currentPage === 'contact.php') {
        $GLOBALS['__SCHEMA_WHITELIST__'] = ['ContactPage', 'BreadcrumbList', 'Person'];
    } elseif ($currentPage === 'common-video-editing-mistakes-that-reduce-engagement.php') {
        $GLOBALS['__SCHEMA_WHITELIST__'] = ['WebPage', 'BreadcrumbList', 'BlogPosting', 'FAQPage', 'Person'];
    } elseif ($currentPage === 'meta-ads-case-study-for-education.php') {
        $GLOBALS['__SCHEMA_WHITELIST__'] = ['WebPage', 'BreadcrumbList', 'Article', 'Person'];
    }

    foreach (schemaBaseEntities() as $baseEntity) {
        schemaEmitJsonLd($baseEntity);
    }

    // 1. Homepage
    if ($currentPage === 'index.php') {
        $pageUrl = SCHEMA_SITE_ORIGIN . '/';
        $imgUrl = SCHEMA_SITE_ORIGIN . '/assets/images/about-developer.jpg';
        schemaEmitJsonLd([
            '@type'       => 'WebPage',
            '@id'         => $pageUrl . '#webpage',
            'url'         => $pageUrl,
            'name'        => $meta['title'],
            'description' => $meta['description'],
        ]);
        schemaEmitJsonLd([
            '@type'      => 'ImageObject',
            '@id'        => $pageUrl . '#primaryimage',
            'url'        => $imgUrl,
            'contentUrl' => $imgUrl,
            'width'      => 1024,
            'height'     => 1024,
            'caption'    => 'Ritwik Sachdeva, Digital Marketing Consultant',
        ]);
        $faqEntities = schemaExtractVisibleFaqsFromFile($filePath);
        if ($faqEntities) {
            schemaEmitJsonLd([
                '@type'      => 'FAQPage',
                '@id'        => $pageUrl . '#faq',
                'url'        => $pageUrl,
                'mainEntity' => $faqEntities,
            ]);
        }
        return;
    }

    // 2. About Us
    if ($currentPage === 'about.php') {
        $pageUrl = SCHEMA_SITE_ORIGIN . '/about-us/';
        $imgUrl = SCHEMA_SITE_ORIGIN . '/assets/images/about-developer.jpg';
        schemaEmitJsonLd([
            '@type'       => 'AboutPage',
            '@id'         => $pageUrl . '#webpage',
            'url'         => $pageUrl,
            'name'        => $meta['title'],
            'description' => $meta['description'],
        ]);
        schemaEmitJsonLd(schemaBreadcrumbEntity($pageUrl, [
            ['name' => 'Home', 'item' => SCHEMA_SITE_ORIGIN . '/'],
            ['name' => 'About Us', 'item' => $pageUrl],
        ]));
        schemaEmitJsonLd([
            '@type'      => 'ImageObject',
            '@id'        => $pageUrl . '#primaryimage',
            'url'        => $imgUrl,
            'contentUrl' => $imgUrl,
            'width'      => 1024,
            'height'     => 1024,
            'caption'    => 'Ritwik Sachdeva, Digital Marketing Consultant',
        ]);
        schemaEmitJsonLd([
            '@type'        => 'VideoObject',
            '@id'          => $pageUrl . '#video',
            'name'         => 'Client Video Testimonial — Ritwik Sachdeva',
            'description'  => 'Client video testimonial featured on the About Ritwik Sachdeva page.',
            'contentUrl'   => SCHEMA_SITE_ORIGIN . '/assets/videos/testimonial_video.mp4',
            'thumbnailUrl' => $imgUrl,
            'uploadDate'   => '2026-12-29T05:09:30+00:00',
        ]);
        return;
    }

    // 3. Contact Us
    if ($currentPage === 'contact.php') {
        $pageUrl = SCHEMA_SITE_ORIGIN . '/contact-us/';
        schemaEmitJsonLd([
            '@type'       => 'ContactPage',
            '@id'         => $pageUrl . '#webpage',
            'url'         => $pageUrl,
            'name'        => $meta['title'],
            'description' => $meta['description'],
        ]);
        schemaEmitJsonLd(schemaBreadcrumbEntity($pageUrl, [
            ['name' => 'Home', 'item' => SCHEMA_SITE_ORIGIN . '/'],
            ['name' => 'Contact Us', 'item' => $pageUrl],
        ]));
        return;
    }

    // 4. Services Listing
    if ($currentPage === 'services.php') {
        $pageUrl = SCHEMA_SITE_ORIGIN . '/services/';
        $listItems = [];
        foreach (SERVICE_SLUGS as $i => $svcSlug) {
            $svcMeta = schemaExtractPageMeta($rootDir . DIRECTORY_SEPARATOR . $svcSlug . '.php');
            $listItems[] = [
                '@type'    => 'ListItem',
                'position' => $i + 1,
                'name'     => $svcMeta['title'] !== '' ? $svcMeta['title'] : $svcSlug,
                'url'      => SCHEMA_SITE_ORIGIN . '/' . $svcSlug . '/',
            ];
        }
        schemaEmitJsonLd([
            '@type'       => 'WebPage',
            '@id'         => $pageUrl . '#webpage',
            'url'         => $pageUrl,
            'name'        => $meta['title'],
            'description' => $meta['description'],
        ]);
        schemaEmitJsonLd(schemaBreadcrumbEntity($pageUrl, [
            ['name' => 'Home', 'item' => SCHEMA_SITE_ORIGIN . '/'],
            ['name' => 'Services', 'item' => $pageUrl],
        ]));
        schemaEmitJsonLd([
            '@type'       => 'Service',
            '@id'         => $pageUrl . '#service',
            'name'        => $meta['title'],
            'serviceType' => 'Digital Marketing Consulting Services',
            'description' => $meta['description'],
            'url'         => $pageUrl,
            'provider'    => ['@id' => SCHEMA_SITE_ORIGIN . '/#person'],
            'areaServed'  => 'Delhi',
        ]);
        schemaEmitJsonLd([
            '@type'           => 'ItemList',
            '@id'             => $pageUrl . '#itemlist',
            'name'            => 'Marketing Consulting Services',
            'itemListElement' => $listItems,
        ]);
        return;
    }

    // 5. Blogs Listing
    if ($currentPage === 'blogs.php') {
        $pageUrl = SCHEMA_SITE_ORIGIN . '/blogs';
        $blogs = isset($GLOBALS['blogs']) && is_array($GLOBALS['blogs']) ? $GLOBALS['blogs'] : [];
        $listItems = [];
        foreach (array_values($blogs) as $i => $b) {
            $bSlug = trim((string) ($b['slug'] ?? ''));
            if ($bSlug === '') {
                continue;
            }
            $listItems[] = [
                '@type'    => 'ListItem',
                'position' => $i + 1,
                'name'     => (string) ($b['title'] ?? $bSlug),
                'url'      => SCHEMA_SITE_ORIGIN . '/' . ltrim($bSlug, '/'),
            ];
        }
        schemaEmitJsonLd([
            '@type'       => 'Blog',
            '@id'         => $pageUrl . '#blog',
            'url'         => $pageUrl,
            'name'        => $meta['title'],
            'description' => $meta['description'],
        ]);
        schemaEmitJsonLd([
            '@type'       => 'WebPage',
            '@id'         => $pageUrl . '#webpage',
            'url'         => $pageUrl,
            'name'        => $meta['title'],
            'description' => $meta['description'],
        ]);
        schemaEmitJsonLd(schemaBreadcrumbEntity($pageUrl, [
            ['name' => 'Home', 'item' => SCHEMA_SITE_ORIGIN . '/'],
            ['name' => 'Blogs', 'item' => $pageUrl],
        ]));
        if ($listItems) {
            schemaEmitJsonLd([
                '@type'           => 'ItemList',
                '@id'             => $pageUrl . '#itemlist',
                'name'            => 'Blogs',
                'itemListElement' => $listItems,
            ]);
        }
        return;
    }

    // 6. Case Studies Listing
    if ($currentPage === 'case-studies.php') {
        $pageUrl = SCHEMA_SITE_ORIGIN . '/case-studies';
        $cases = isset($GLOBALS['caseStudies']) && is_array($GLOBALS['caseStudies']) ? $GLOBALS['caseStudies'] : [];
        $listItems = [];
        foreach (array_values($cases) as $i => $cs) {
            $cSlug = trim((string) ($cs['slug'] ?? ''));
            if ($cSlug === '') {
                continue;
            }
            $listItems[] = [
                '@type'    => 'ListItem',
                'position' => $i + 1,
                'name'     => (string) ($cs['title'] ?? $cSlug),
                'url'      => SCHEMA_SITE_ORIGIN . '/' . ltrim($cSlug, '/'),
            ];
        }
        schemaEmitJsonLd([
            '@type'       => 'CollectionPage',
            '@id'         => $pageUrl . '#webpage',
            'url'         => $pageUrl,
            'name'        => $meta['title'],
            'description' => $meta['description'],
        ]);
        schemaEmitJsonLd(schemaBreadcrumbEntity($pageUrl, [
            ['name' => 'Home', 'item' => SCHEMA_SITE_ORIGIN . '/'],
            ['name' => 'Case Studies', 'item' => $pageUrl],
        ]));
        if ($listItems) {
            schemaEmitJsonLd([
                '@type'           => 'ItemList',
                '@id'             => $pageUrl . '#itemlist',
                'name'            => 'Case Studies',
                'itemListElement' => $listItems,
            ]);
        }
        return;
    }

    // 7. Projects Showcase
    if ($currentPage === 'projects.php') {
        $pageUrl = SCHEMA_SITE_ORIGIN . '/projects';
        schemaEmitJsonLd([
            '@type'       => 'WebPage',
            '@id'         => $pageUrl . '#webpage',
            'url'         => $pageUrl,
            'name'        => $meta['title'],
            'description' => $meta['description'],
        ]);
        schemaEmitJsonLd(schemaBreadcrumbEntity($pageUrl, [
            ['name' => 'Home', 'item' => SCHEMA_SITE_ORIGIN . '/'],
            ['name' => 'Projects', 'item' => $pageUrl],
        ]));
        return;
    }

    // 8. Individual Service Pages (11 pages)
    if (in_array($slug, SERVICE_SLUGS, true)) {
        $pageUrl = SCHEMA_SITE_ORIGIN . '/' . $slug . '/';
        $serviceType = SERVICE_TYPES_MAP[$slug] ?? $meta['title'];

        schemaEmitJsonLd([
            '@type'       => 'WebPage',
            '@id'         => $pageUrl . '#webpage',
            'url'         => $pageUrl,
            'name'        => $meta['title'],
            'description' => $meta['description'],
        ]);

        schemaEmitJsonLd([
            '@type'       => 'Service',
            '@id'         => $pageUrl . '#service',
            'name'        => $meta['title'],
            'serviceType' => $serviceType,
            'description' => $meta['description'],
            'url'         => $pageUrl,
            'provider'    => ['@id' => SCHEMA_SITE_ORIGIN . '/#person'],
            'areaServed'  => 'Delhi',
        ]);

        schemaEmitJsonLd(schemaBreadcrumbEntity($pageUrl, [
            ['name' => 'Home', 'item' => SCHEMA_SITE_ORIGIN . '/'],
            ['name' => 'Services', 'item' => SCHEMA_SITE_ORIGIN . '/services/'],
            ['name' => $meta['title'], 'item' => $pageUrl],
        ]));

        $host = strtolower(explode(':', (string) ($_SERVER['HTTP_HOST'] ?? ''))[0]);
        $isLocalhost = in_array($host, ['localhost', '127.0.0.1'], true);
        if (SCHEMA_ENABLE_LOCAL_REVIEW_FIXTURES && $isLocalhost) {
            schemaEmitJsonLd([
                '@type'        => 'Review',
                '@id'          => $pageUrl . '#review-qa-fixture',
                'itemReviewed' => ['@id' => $pageUrl . '#service'],
                'author'       => ['@type' => 'Person', 'name' => 'QA Test Reviewer'],
                'reviewBody'   => 'Localhost QA test fixture for ' . $serviceType . '.',
                'reviewRating' => ['@type' => 'Rating', 'ratingValue' => 5, 'bestRating' => 5],
            ]);
        }

        $faqEntities = schemaExtractVisibleFaqsFromFile($filePath);
        if ($faqEntities) {
            schemaEmitJsonLd([
                '@type'      => 'FAQPage',
                '@id'        => $pageUrl . '#faq',
                'url'        => $pageUrl,
                'mainEntity' => $faqEntities,
            ]);
        }
        return;
    }

    // 7. Standalone Blog Detail
    if ($currentPage === 'common-video-editing-mistakes-that-reduce-engagement.php') {
        $pageUrl = SCHEMA_SITE_ORIGIN . '/' . $slug;
        schemaEmitJsonLd([
            '@type'       => 'WebPage',
            '@id'         => $pageUrl . '#webpage',
            'url'         => $pageUrl,
            'name'        => $meta['title'],
            'description' => $meta['description'],
        ]);
        schemaEmitJsonLd(schemaBreadcrumbEntity($pageUrl, [
            ['name' => 'Home', 'item' => SCHEMA_SITE_ORIGIN . '/'],
            ['name' => 'Blogs', 'item' => SCHEMA_SITE_ORIGIN . '/blogs/'],
            ['name' => $meta['title'], 'item' => $pageUrl],
        ]));
        schemaEmitJsonLd([
            '@type'            => 'BlogPosting',
            '@id'              => $pageUrl . '#blogposting',
            'headline'         => $meta['title'],
            'description'      => $meta['description'],
            'url'              => $pageUrl,
            'mainEntityOfPage' => ['@id' => $pageUrl . '#webpage'],
            'author'           => ['@id' => SCHEMA_SITE_ORIGIN . '/#person'],
            'publisher'        => ['@id' => SCHEMA_SITE_ORIGIN . '/#organization'],
        ]);
        $faqEntities = schemaExtractVisibleFaqsFromFile($filePath);
        if ($faqEntities) {
            schemaEmitJsonLd([
                '@type'      => 'FAQPage',
                '@id'        => $pageUrl . '#faq',
                'url'        => $pageUrl,
                'mainEntity' => $faqEntities,
            ]);
        }
        return;
    }

    // 8. Standalone Case Study Detail
    if ($currentPage === 'meta-ads-case-study-for-education.php') {
        $pageUrl = SCHEMA_SITE_ORIGIN . '/' . $slug;
        schemaEmitJsonLd([
            '@type'       => 'WebPage',
            '@id'         => $pageUrl . '#webpage',
            'url'         => $pageUrl,
            'name'        => $meta['title'],
            'description' => $meta['description'],
        ]);
        schemaEmitJsonLd(schemaBreadcrumbEntity($pageUrl, [
            ['name' => 'Home', 'item' => SCHEMA_SITE_ORIGIN . '/'],
            ['name' => 'Case Studies', 'item' => SCHEMA_SITE_ORIGIN . '/case-studies/'],
            ['name' => $meta['title'], 'item' => $pageUrl],
        ]));
        schemaEmitJsonLd([
            '@type'            => 'Article',
            '@id'              => $pageUrl . '#article',
            'headline'         => $meta['title'],
            'description'      => $meta['description'],
            'url'              => $pageUrl,
            'mainEntityOfPage' => ['@id' => $pageUrl . '#webpage'],
            'author'           => ['@id' => SCHEMA_SITE_ORIGIN . '/#person'],
            'publisher'        => ['@id' => SCHEMA_SITE_ORIGIN . '/#organization'],
        ]);
        return;
    }
}

function renderCmsSchemaMarkup(string $kind, array $record): void
{
    $slug = trim((string) ($record['slug'] ?? ''));
    if ($slug === '') {
        return;
    }

    $GLOBALS['__SCHEMA_HANDLED__'] = true;
    $GLOBALS['__SCHEMA_WHITELIST__'] = ($kind === 'blog')
        ? ['WebPage', 'BreadcrumbList', 'BlogPosting', 'FAQPage', 'Person']
        : ['WebPage', 'BreadcrumbList', 'Article', 'Person'];

    $pageUrl = SCHEMA_SITE_ORIGIN . '/' . ltrim($slug, '/');
    $title = schemaCleanText((string) ($record['title'] ?? ''));
    $desc = schemaCleanText((string) ($record['meta_description'] ?? ''));
    if ($desc === '') {
        $desc = schemaCleanText((string) ($record['short_description'] ?? $record['lead_intro_html'] ?? ''));
    }
    $imgUrl = schemaAbsoluteAssetUrl((string) ($record['featured_image'] ?? ''));
    $imgAlt = schemaCleanText((string) ($record['image_alt'] ?? ''));
    if ($imgAlt === '') {
        $imgAlt = $title;
    }

    $pubDate = trim((string) ($record['publish_date'] ?? ''));
    $updRaw = trim((string) ($record['updated_at'] ?? ''));
    $modDate = $updRaw !== '' ? substr($updRaw, 0, 10) : $pubDate;

    foreach (schemaBaseEntities() as $baseEntity) {
        schemaEmitJsonLd($baseEntity);
    }

    schemaEmitJsonLd([
        '@type'       => 'WebPage',
        '@id'         => $pageUrl . '#webpage',
        'url'         => $pageUrl,
        'name'        => $title,
        'description' => $desc,
    ]);

    if ($imgUrl !== '') {
        schemaEmitJsonLd([
            '@type'      => 'ImageObject',
            '@id'        => $pageUrl . '#primaryimage',
            'url'        => $imgUrl,
            'contentUrl' => $imgUrl,
            'caption'    => $imgAlt,
        ]);
    }

    $isBlog = ($kind === 'blog');
    $articleType = $isBlog ? 'BlogPosting' : 'Article';
    $article = [
        '@type'       => $articleType,
        '@id'         => $pageUrl . ($isBlog ? '#blogposting' : '#article'),
        'headline'    => $title,
        'description' => $desc,
        'url'         => $pageUrl,
    ];
    if ($pubDate !== '') {
        $article['datePublished'] = $pubDate;
    }
    if ($modDate !== '') {
        $article['dateModified'] = $modDate;
    }
    if ($imgUrl !== '') {
        $article['image'] = $imgUrl;
    }
    schemaEmitJsonLd($article);

    schemaEmitJsonLd(schemaBreadcrumbEntity($pageUrl, [
        ['name' => 'Home', 'item' => SCHEMA_SITE_ORIGIN . '/'],
        ['name' => $isBlog ? 'Blogs' : 'Case Studies', 'item' => SCHEMA_SITE_ORIGIN . ($isBlog ? '/blogs' : '/case-studies')],
        ['name' => $title, 'item' => $pageUrl],
    ]));

    $faqs = json_decode((string) ($record['faqs_json'] ?? '[]'), true);
    if (is_array($faqs) && count($faqs) > 0) {
        $faqEntity = schemaBuildFaqEntityFromPairs($pageUrl, $faqs);
        if ($faqEntity !== null) {
            schemaEmitJsonLd($faqEntity);
        }
    }
}
