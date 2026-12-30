<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';

function cmsEsc($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function cmsPublicPdo(): PDO
{
    return getDbConnection();
}

function cmsIncludeWithPage(string $includeFile, string $fallbackScriptName): void
{
    $orig = $_SERVER['SCRIPT_NAME'] ?? '';
    $base = basename($orig);
    if ($base === 'blog.php' || $base === 'case-study.php' || $base === 'slug-router.php' || $base === '') {
        $_SERVER['SCRIPT_NAME'] = '/' . ltrim($fallbackScriptName, '/');
    }
    include $includeFile;
    $_SERVER['SCRIPT_NAME'] = $orig;
}

function cmsRenderNotFound(): void
{
    http_response_code(404);
    $orig = $_SERVER['SCRIPT_NAME'] ?? '';
    $_SERVER['SCRIPT_NAME'] = '/404.php';
    require dirname(__DIR__) . '/404.php';
    $_SERVER['SCRIPT_NAME'] = $orig;
    exit;
}

function cmsBlogUrl(string $slug): string
{
    $clean = trim($slug);
    if ($clean !== '' && preg_match('/^[a-z0-9-]+$/', $clean)) {
        return $clean;
    }
    return 'blog.php?slug=' . rawurlencode($clean);
}

function cmsCaseStudyUrl(string $slug): string
{
    $clean = trim($slug);
    if ($clean !== '' && preg_match('/^[a-z0-9-]+$/', $clean)) {
        return $clean;
    }
    return 'case-study.php?slug=' . rawurlencode($clean);
}

function cmsPublishedCondition(string $alias = ''): string
{
    $p = $alias !== '' ? ($alias . '.') : '';
    return "{$p}`deleted_at` IS NULL
            AND (
              {$p}`status` = 'Published'
              OR (
                {$p}`status` = 'Scheduled'
                AND {$p}`publish_date` IS NOT NULL
                AND TIMESTAMP({$p}`publish_date`, COALESCE({$p}`publish_time`, '00:00:00')) <= NOW()
              )
            )";
}

function cmsGetPublishedBlogs(PDO $pdo): array
{
    $cond = cmsPublishedCondition('b');
    $sql = "SELECT b.*, c.name AS category_name, c.slug AS category_slug
            FROM `blogs` b
            LEFT JOIN `blog_categories` c ON b.category_id = c.id
            WHERE {$cond}
            ORDER BY CASE WHEN b.id > 27 THEN 0 ELSE 1 END ASC,
                     CASE WHEN b.id > 27 THEN -b.id ELSE b.id END ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll();
}

function cmsFindPublishedBlogBySlug(PDO $pdo, string $slug): ?array
{
    $cond = cmsPublishedCondition('b');
    $sql = "SELECT b.*, c.name AS category_name, c.slug AS category_slug
            FROM `blogs` b
            LEFT JOIN `blog_categories` c ON b.category_id = c.id
            WHERE b.slug = ?
              AND {$cond}
            LIMIT 1";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([trim($slug)]);
    $row = $stmt->fetch();
    return $row ?: null;
}

function cmsGetPublishedCaseStudies(PDO $pdo): array
{
    $cond = cmsPublishedCondition();
    $sql = "SELECT *
            FROM `case_studies`
            WHERE {$cond}
            ORDER BY CASE WHEN id > 2 THEN 0 ELSE 1 END ASC,
                     CASE WHEN id > 2 THEN -id ELSE id END ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll();
}

function cmsFindPublishedCaseStudyBySlug(PDO $pdo, string $slug): ?array
{
    $cond = cmsPublishedCondition();
    $sql = "SELECT *
            FROM `case_studies`
            WHERE slug = ?
              AND {$cond}
            LIMIT 1";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([trim($slug)]);
    $row = $stmt->fetch();
    return $row ?: null;
}

function cmsRenderFloatingDockAndScripts(): void
{
    ?>
  <aside class="floating-dock" aria-label="Quick Contact and Scroll Actions">
    <a href="tel:+918178501096" class="dock-btn dock-call" data-tooltip="Call" aria-label="Call Ritwik Sachdeva">
      <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
        <path
          d="M6.62 10.79a15.05 15.05 0 0 0 6.59 6.59l2.2-2.2a1 1 0 0 1 1.01-.24c1.12.37 2.33.57 3.58.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1C10.61 21 3 13.39 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.46.57 3.58a1 1 0 0 1-.25 1.01l-2.2 2.2z" />
      </svg>
    </a>
    <a href="https://wa.me/918178501096" target="_blank" rel="noopener noreferrer" class="dock-btn dock-whatsapp"
      data-tooltip="WhatsApp" aria-label="Chat on WhatsApp">
      <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
        <path
          d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2 22l5.26-1.38a9.88 9.88 0 0 0 4.78 1.22h.01c5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.82 9.82 0 0 0 12.04 2zm5.77 14.08c-.24.68-1.42 1.3-1.97 1.38-.52.08-1.18.11-1.91-.12-.44-.14-1.01-.33-1.74-.64-3.06-1.32-5.06-4.41-5.21-4.61-.15-.2-1.24-1.65-1.24-3.15s.79-2.23 1.07-2.54c.28-.31.61-.39.81-.39h.58c.19 0 .44-.07.69.53.24.6.84 2.06.91 2.21.08.15.13.33.03.53-.1.2-.15.33-.3.5-.15.17-.32.39-.45.52-.15.15-.31.31-.13.62.18.31.79 1.3 1.7 2.11 1.17 1.04 2.16 1.36 2.47 1.51.31.15.49.13.67-.08.18-.2.77-.9.98-1.21.2-.31.41-.26.69-.15.28.1 1.78.84 2.08.99.31.15.51.23.59.35.07.13.07.74-.17 1.42z" />
      </svg>
    </a>
    <a href="https://www.instagram.com/ritwik_sachdeva_official/" target="_blank" rel="noopener noreferrer"
      class="dock-btn dock-instagram" data-tooltip="Instagram" aria-label="Open Instagram Profile">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
        stroke-linejoin="round" aria-hidden="true">
        <rect x="2" y="2" width="20" height="20" rx="5" ry="5" />
        <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z" />
        <line x1="17.5" y1="6.5" x2="17.51" y2="6.5" />
      </svg>
    </a>
    <a href="https://www.linkedin.com/in/ritwik-sachdeva-3595081ba/" target="_blank" rel="noopener noreferrer"
      class="dock-btn dock-linkedin" data-tooltip="LinkedIn" aria-label="Open LinkedIn Profile">
      <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
        <path
          d="M6.94 8.5H3.56V19.5H6.94V8.5ZM5.25 3.5C4.14 3.5 3.25 4.39 3.25 5.5C3.25 6.6 4.14 7.5 5.25 7.5C6.35 7.5 7.25 6.6 7.25 5.5C7.25 4.39 6.35 3.5 5.25 3.5ZM20.44 13.02C20.44 9.88 18.76 8.22 16.16 8.22C14.37 8.22 13.48 9.2 13.02 9.93V8.5H9.65C9.7 9.48 9.65 19.5 9.65 19.5H13.02V13.36C13.02 13.02 13.05 12.69 13.15 12.45C13.42 11.78 14.03 11.09 15.07 11.09C16.41 11.09 17.06 12.11 17.06 13.6V19.5H20.44V13.02Z" />
      </svg>
    </a>
    <button type="button" id="dock-go-up" class="dock-btn dock-goup" data-tooltip="Go Up" aria-label="Scroll to top">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"
        stroke-linejoin="round" aria-hidden="true">
        <line x1="12" y1="19" x2="12" y2="5" />
        <polyline points="5 12 12 5 19 12" />
      </svg>
    </button>
  </aside>

  <script src="js/main.js"></script>
  <script src="js/forms.js?v=20261224"></script>
  <script src="js/popup.js?v=20261224"></script>
  <script src="js/chatbot.js"></script>
</body>

</html>
<?php
}

function cmsRenderFaqItems(array $faqs, string $prefix = 'faq-panel-'): void
{
    $filtered = [];
    foreach ($faqs as $faq) {
        if (!is_array($faq)) {
            continue;
        }
        $q = trim((string) ($faq['q'] ?? ($faq['question'] ?? '')));
        if ($q === '') {
            continue;
        }
        $filtered[] = [
            'q'      => $q,
            'a'      => (string) ($faq['a'] ?? ($faq['answer'] ?? '')),
            'spaced' => !empty($faq['spaced']),
        ];
    }

    if (!$filtered) {
        return;
    }

    echo '            <div class="faq-list">' . "\n";
    foreach ($filtered as $idx => $item) {
        $num = $idx + 1;
        $panelId = $prefix . $num;
        $styleAttr = $item['spaced'] ? ' style="margin-top: 10px;"' : '';
        ?>
              <div class="faq-item reveal"<?= $styleAttr ?>>
                <button type="button" class="faq-trigger" aria-expanded="false" aria-controls="<?= cmsEsc($panelId) ?>">
                  <span class="faq-question"><?= cmsEsc($item['q']) ?></span>
                  <svg class="faq-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
                </button>
                <div id="<?= cmsEsc($panelId) ?>" class="faq-panel" aria-hidden="true">
                  <div class="faq-panel-inner">
<?php if (trim($item['a']) !== ''):
    $paragraphs = preg_split("/\r?\n\r?\n/", $item['a']) ?: [$item['a']];
    foreach ($paragraphs as $para):
        if ($para === '') continue;
?>
                    <p><?= cmsEsc($para) ?></p>
<?php
    endforeach;
endif; ?>
                  </div>
                </div>
              </div>
<?php
    }
    echo '            </div>' . "\n";
}

function cmsRenderBlogDetailPage(array $blog): void
{
    $title = (string) ($blog['title'] ?? '');
    $seoTitle = trim((string) ($blog['seo_title'] ?? ''));
    $pageTitle = $seoTitle !== '' ? $seoTitle : ($title . ' | Ritwik Sachdeva');
    $metaDesc = trim((string) ($blog['meta_description'] ?? ''));
    if ($metaDesc === '') {
        $metaDesc = (string) ($blog['short_description'] ?? '');
    }
    $ogTitle = trim((string) ($blog['og_title'] ?? '')) ?: $pageTitle;
    $ogDesc = trim((string) ($blog['og_description'] ?? '')) ?: $metaDesc;
    $featuredImage = trim((string) ($blog['featured_image'] ?? ''));
    $imageAlt = trim((string) ($blog['image_alt'] ?? ''));
    if ($imageAlt === '') {
        $imageAlt = $title;
    }
    $ogImage = trim((string) ($blog['og_image'] ?? '')) ?: ($featuredImage !== '' ? $featuredImage : 'assets/images/project-creative.jpg');
    $canonicalUrl = trim((string) ($blog['canonical_url'] ?? ''));
    if ($canonicalUrl === '' && trim((string) ($blog['slug'] ?? '')) !== '') {
        $canonicalUrl = 'https://ritwiksachdeva.in/' . ltrim(trim((string) $blog['slug']), '/');
    }

    $normalizePhone = static function (string $html): string {
        $html = str_replace('href="tel:8178501096"', 'href="tel:+918178501096"', $html);
        return (string) preg_replace('/(?<!\+91\s)(?<!tel:\+91)(?<!wa\.me\/91)8178501096/', '+91 8178501096', $html);
    };

    $contentHtml = $normalizePhone((string) ($blog['content_html'] ?? ''));
    $faqHeading = trim((string) ($blog['faq_heading'] ?? ''));
    if ($faqHeading === '') {
        $faqHeading = 'FAQs';
    }
    $faqs = json_decode((string) ($blog['faqs_json'] ?? '[]'), true);
    if (!is_array($faqs)) {
        $faqs = [];
    }
    $afterFaqHtml = $normalizePhone(trim((string) ($blog['after_faq_html'] ?? '')));
    $hasEmbeddedImage = stripos($contentHtml, 'blog-featured-figure') !== false || stripos($contentHtml, '<img') !== false;
    ?>
<!DOCTYPE html>
<html lang="en" data-theme="light">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= cmsEsc($pageTitle) ?></title>
  <meta name="description"
    content="<?= cmsEsc($metaDesc) ?>">
<?php if ($canonicalUrl !== ''): ?>
  <link rel="canonical" href="<?= cmsEsc($canonicalUrl) ?>">
<?php endif; ?>
  <meta property="og:title" content="<?= cmsEsc($ogTitle) ?>">
  <meta property="og:description"
    content="<?= cmsEsc($ogDesc) ?>">
  <meta property="og:type" content="article">
  <meta property="og:image" content="<?= cmsEsc($ogImage) ?>">
  <link rel="icon" type="image/svg+xml" href="assets/icons/favicon.svg">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,400&family=Plus+Jakarta+Sans:wght@500;600;700&display=swap"
    rel="stylesheet">
  <link rel="stylesheet" href="css/style.css?v=20261228">
  <style>
    .blog-article-wrap {
      max-width: 860px;
      margin: 0 auto;
    }

    .blog-article-card {
      background-color: var(--bg-elevated);
      border: 1px solid rgba(49, 91, 85, 0.14);
      border-radius: var(--radius-lg);
      padding: clamp(24px, 4vw, 48px);
      box-shadow: var(--shadow-soft);
    }

    .blog-article-card h1 {
      font-size: clamp(1.8rem, 3.2vw, 2.55rem);
      line-height: 1.22;
      margin-bottom: 22px;
      color: var(--text-main);
    }

    .blog-article-card h2 {
      font-size: clamp(1.28rem, 2.2vw, 1.65rem);
      line-height: 1.3;
      margin: 34px 0 14px;
      color: var(--text-main);
    }

    .blog-article-card h3 {
      font-size: clamp(1.12rem, 1.8vw, 1.32rem);
      line-height: 1.35;
      margin: 24px 0 10px;
      color: var(--text-main);
    }

    .blog-article-card p {
      font-size: 1.02rem;
      line-height: 1.78;
      color: var(--text-muted);
      margin-bottom: 16px;
    }

    .blog-article-card a {
      color: var(--accent-primary);
      text-decoration: underline;
      text-underline-offset: 3px;
    }

    .blog-article-card a:hover {
      color: var(--accent-primary-hover);
    }

    .blog-article-card ul,
    .blog-article-list {
      list-style: disc;
      padding-left: 24px;
      margin: 10px 0 20px;
      display: grid;
      gap: 9px;
      color: var(--text-muted);
      font-size: 1.01rem;
      line-height: 1.72;
    }

    .blog-article-card ol {
      padding-left: 24px;
      margin: 10px 0 20px;
      display: grid;
      gap: 9px;
      color: var(--text-muted);
      font-size: 1.01rem;
      line-height: 1.72;
    }

    .blog-featured-figure {
      margin: 26px 0 30px;
      border-radius: var(--radius-md);
      overflow: hidden;
      border: 1px solid rgba(49, 91, 85, 0.14);
      background-color: var(--bg-secondary);
    }

    .blog-featured-figure img {
      width: 100%;
      aspect-ratio: 16 / 9;
      object-fit: cover;
      display: block;
    }

    .blog-featured-figure figcaption {
      padding: 12px 18px;
      font-size: 0.92rem;
      line-height: 1.55;
      color: var(--text-muted);
      border-top: 1px solid rgba(49, 91, 85, 0.12);
    }

    .blog-table-wrap {
      margin: 22px 0 26px;
      overflow-x: auto;
      border: 1px solid rgba(49, 91, 85, 0.16);
      border-radius: var(--radius-md);
      background-color: var(--bg-secondary);
    }

    .blog-comparison-table,
    .blog-article-card table {
      width: 100%;
      border-collapse: collapse;
      min-width: 520px;
      text-align: left;
      font-size: 0.96rem;
      line-height: 1.55;
    }

    .blog-comparison-table th,
    .blog-comparison-table td,
    .blog-article-card table th,
    .blog-article-card table td {
      padding: 13px 16px;
      border-bottom: 1px solid rgba(49, 91, 85, 0.12);
      color: var(--text-muted);
      vertical-align: top;
    }

    .blog-comparison-table thead th,
    .blog-article-card table thead th {
      background-color: rgba(49, 91, 85, 0.08);
      color: var(--text-main);
      font-weight: 600;
    }

    .blog-comparison-table tbody th {
      color: var(--text-main);
      font-weight: 600;
    }

    .blog-comparison-table tbody tr:last-child th,
    .blog-comparison-table tbody tr:last-child td {
      border-bottom: none;
    }

    .blog-article-card .faq-list {
      max-width: 100%;
      margin-top: 14px;
      margin-bottom: 28px;
      gap: 18px;
    }

    .faq-item.is-open .faq-panel {
      max-height: 600px;
    }

    .faq-panel-inner {
      padding: 16px 20px;
    }

    .faq-panel-inner p {
      margin: 0;
    }

    @media (max-width: 680px) {
      .blog-article-card {
        padding: 22px 18px;
        border-radius: var(--radius-md);
      }

      .blog-featured-figure figcaption {
        padding: 10px 14px;
        font-size: 0.88rem;
      }

      .faq-panel-inner {
        margin: 0 18px 18px;
        padding: 14px 16px;
      }
    }
  </style>
<?php require_once __DIR__ . '/service_urls.php'; renderCmsSchemaMarkup('blog', $blog); ?>
</head>

<body>
  <div id="site-preloader" class="preloader" aria-hidden="true">
    <div class="preloader-mark">
      <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="#FFF9F3" stroke-width="2"
        stroke-linecap="round" stroke-linejoin="round">
        <path d="M3 17l6-6 4 4 8-8" />
        <polyline points="17 7 21 7 21 11" />
      </svg>
    </div>
    <span class="preloader-text">Blogs</span>
  </div>

  <!-- Fixed Header -->
  <?php cmsIncludeWithPage(dirname(__DIR__) . '/includes/header.php', 'blogs.php'); ?>

  <main>
    <section class="page-banner">
      <div class="container">
        <nav class="breadcrumb" aria-label="Breadcrumb">
          <a href="./">Home</a> <span>/</span> <a href="blogs">Blogs</a> <span>/</span> <span><?= cmsEsc($title) ?></span>
        </nav>
      </div>
    </section>

    <section class="section-pad">
      <div class="container">
        <div class="blog-article-wrap">
          <article class="blog-article-card reveal">
            <h1><?= cmsEsc($title) ?></h1>
<?php if ($featuredImage !== '' && !$hasEmbeddedImage): ?>
            <figure class="blog-featured-figure">
              <img src="<?= cmsEsc($featuredImage) ?>" alt="<?= cmsEsc($imageAlt) ?>">
              <figcaption><?= cmsEsc($imageAlt) ?></figcaption>
            </figure>
<?php endif; ?>
<?= $contentHtml . "\n" ?>
<?php if (count($faqs) > 0): ?>
            <h2><?= cmsEsc($faqHeading) ?></h2>
<?php cmsRenderFaqItems($faqs, 'faq-panel-'); ?>
<?php endif; ?>
<?php if ($afterFaqHtml !== ''): ?>
<?= $afterFaqHtml . "\n" ?>
<?php endif; ?>
          </article>
        </div>
      </div>
    </section>

    <section class="section-pad">
      <div class="container">
        <div class="cta-banner reveal">
          <div class="cta-banner-content">
            <h2>Want to Talk About Your Marketing?</h2>
            <p class="cta-banner-desc">Start with a short conversation about where things stand today.</p>
          </div>
          <div class="cta-banner-actions">
            <a href="contact-us/" class="btn btn-primary">
              Book a Call
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round" aria-hidden="true">
                <path d="M5 12h14" />
                <path d="m12 5 7 7-7 7" />
              </svg>
            </a>
          </div>
        </div>
      </div>
    </section>
  </main>

  <!-- FOOTER -->
  <?php cmsIncludeWithPage(dirname(__DIR__) . '/includes/footer.php', 'blogs.php'); ?>

<?php
    cmsRenderFloatingDockAndScripts();
}

function cmsRenderCaseStudyDetailPage(array $cs): void
{
    $title = (string) ($cs['title'] ?? '');
    $seoTitle = trim((string) ($cs['seo_title'] ?? ''));
    $pageTitle = $seoTitle !== '' ? $seoTitle : ($title . ' | Ritwik Sachdeva');
    $metaDesc = trim((string) ($cs['meta_description'] ?? ''));
    if ($metaDesc === '') {
        $metaDesc = trim(strip_tags((string) ($cs['lead_intro_html'] ?? '')));
    }
    $ogTitle = trim((string) ($cs['og_title'] ?? '')) ?: $pageTitle;
    $ogDesc = trim((string) ($cs['og_description'] ?? '')) ?: $metaDesc;
    $ogImage = trim((string) ($cs['og_image'] ?? ''))
        ?: (trim((string) ($cs['featured_image'] ?? '')) ?: 'assets/images/project-ads.jpg');
    $canonicalUrl = trim((string) ($cs['canonical_url'] ?? ''));
    if ($canonicalUrl === '' && trim((string) ($cs['slug'] ?? '')) !== '') {
        $canonicalUrl = 'https://ritwiksachdeva.in/' . ltrim(trim((string) $cs['slug']), '/');
    }

    $metaBadge = trim((string) ($cs['meta_badge'] ?? ''));
    $topActionText = trim((string) ($cs['top_action_text'] ?? ''));
    $topActionUrl = trim((string) ($cs['top_action_url'] ?? ''));
    $leadIntroHtml = trim((string) ($cs['lead_intro_html'] ?? ''));
    $featuredImage = trim((string) ($cs['featured_image'] ?? ''));
    $imageAlt = trim((string) ($cs['image_alt'] ?? ''));
    $overviewHtml = trim((string) ($cs['overview_html'] ?? ''));
    $challengeHtml = trim((string) ($cs['challenge_html'] ?? ''));
    $approachHtml = trim((string) ($cs['approach_html'] ?? ''));
    $implementedHtml = trim((string) ($cs['implemented_html'] ?? ''));
    $resultsHtml = trim((string) ($cs['results_html'] ?? ''));
    $takeawaysHtml = trim((string) ($cs['takeaways_html'] ?? ''));
    $faqs = json_decode((string) ($cs['faqs_json'] ?? '[]'), true);
    if (!is_array($faqs)) {
        $faqs = [];
    }
    $ctaHeading = trim((string) ($cs['cta_heading'] ?? ''));
    $ctaText = trim((string) ($cs['cta_text'] ?? ''));
    $ctaBtnText = trim((string) ($cs['cta_btn_text'] ?? 'Contact Us'));
    $ctaBtnUrl = trim((string) ($cs['cta_btn_url'] ?? 'https://ritwiksachdeva.in/contact-us/'));
    if ($ctaBtnUrl === 'https://ritwiksachdeva.in/contact' || $ctaBtnUrl === 'https://ritwiksachdeva.in/contact/') {
        $ctaBtnUrl = 'https://ritwiksachdeva.in/contact-us/';
    }
    $hasLeadImage = stripos($leadIntroHtml, '<img') !== false;
    ?>
<!DOCTYPE html>
<html lang="en" data-theme="light">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= cmsEsc($pageTitle) ?></title>
  <meta name="description"
    content="<?= cmsEsc($metaDesc) ?>">
<?php if ($canonicalUrl !== ''): ?>
  <link rel="canonical" href="<?= cmsEsc($canonicalUrl) ?>">
<?php endif; ?>
  <meta property="og:title" content="<?= cmsEsc($ogTitle) ?>">
  <meta property="og:description"
    content="<?= cmsEsc($ogDesc) ?>">
  <meta property="og:type" content="article">
  <meta property="og:image" content="<?= cmsEsc($ogImage) ?>">
  <link rel="icon" type="image/svg+xml" href="assets/icons/favicon.svg">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,400&family=Plus+Jakarta+Sans:wght@500;600;700&display=swap"
    rel="stylesheet">
  <link rel="stylesheet" href="css/style.css?v=20261228">
  <style>
    .case-studies-stack {
      max-width: 920px;
      margin: 0 auto;
      display: grid;
      gap: 48px;
    }

    .case-study-card {
      background-color: var(--bg-elevated);
      border: 1px solid rgba(49, 91, 85, 0.14);
      border-radius: var(--radius-lg);
      padding: clamp(24px, 4vw, 48px);
      box-shadow: var(--shadow-soft);
    }

    .case-study-meta {
      display: inline-block;
      padding: 6px 14px;
      border-radius: var(--radius-pill);
      background-color: rgba(49, 91, 85, 0.08);
      border: 1px solid rgba(49, 91, 85, 0.16);
      color: var(--accent-primary);
      font-family: var(--font-display);
      font-size: 0.85rem;
      font-weight: 600;
      margin-bottom: 18px;
    }

    .case-study-card h1,
    .case-study-card .case-study-title {
      font-size: clamp(1.8rem, 3.2vw, 2.55rem);
      line-height: 1.22;
      margin-bottom: 18px;
      color: var(--text-main);
    }

    .case-study-card h2 {
      font-size: clamp(1.28rem, 2.2vw, 1.65rem);
      line-height: 1.3;
      margin: 34px 0 14px;
      color: var(--text-main);
    }

    .case-study-card h3 {
      font-size: clamp(1.12rem, 1.8vw, 1.32rem);
      line-height: 1.35;
      margin: 24px 0 10px;
      color: var(--text-main);
    }

    .case-study-card p {
      font-size: 1.02rem;
      line-height: 1.78;
      color: var(--text-muted);
      margin-bottom: 16px;
    }

    .case-study-card a:not(.btn) {
      color: var(--accent-primary);
      text-decoration: underline;
      text-underline-offset: 3px;
    }

    .case-study-card a:not(.btn):hover {
      color: var(--accent-primary-hover);
    }

    .case-study-top-action {
      margin-bottom: 24px;
    }

    .case-study-figure {
      margin: 26px 0 28px;
      border-radius: var(--radius-md);
      overflow: hidden;
      border: 1px solid rgba(49, 91, 85, 0.14);
      background-color: var(--bg-secondary);
    }

    .case-study-figure img {
      width: 100%;
      aspect-ratio: 16 / 9;
      object-fit: cover;
      display: block;
    }

    .case-study-caption {
      padding: 12px 16px;
      font-size: 0.92rem;
      line-height: 1.5;
      color: var(--text-muted);
      background-color: var(--bg-secondary);
      border-top: 1px solid rgba(49, 91, 85, 0.12);
    }

    .case-metrics-grid {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 16px;
      margin: 24px 0 28px;
    }

    .case-metric-card {
      background-color: var(--bg-secondary);
      border: 1px solid rgba(49, 91, 85, 0.16);
      border-radius: var(--radius-md);
      padding: 18px 20px;
      display: flex;
      flex-direction: column;
      gap: 6px;
    }

    .case-metric-label {
      font-size: 0.88rem;
      font-weight: 600;
      color: var(--text-muted);
    }

    .case-metric-value {
      font-family: var(--font-display);
      font-size: clamp(1.5rem, 2.5vw, 1.95rem);
      font-weight: 700;
      color: var(--accent-primary);
      line-height: 1.2;
    }

    .case-overview-box {
      background-color: var(--bg-secondary);
      border: 1px solid rgba(49, 91, 85, 0.14);
      border-radius: var(--radius-md);
      padding: 18px 20px;
      margin-bottom: 18px;
      display: grid;
      gap: 8px;
    }

    .case-overview-box p {
      margin: 0;
    }

    .case-study-card ul,
    .case-study-list {
      list-style: disc;
      padding-left: 24px;
      margin: 10px 0 20px;
      display: grid;
      gap: 9px;
      color: var(--text-muted);
      font-size: 1.01rem;
      line-height: 1.72;
    }

    .case-study-card table {
      width: 100%;
      border-collapse: collapse;
      margin: 18px 0;
      font-size: 0.96rem;
    }

    .case-study-card table th,
    .case-study-card table td {
      padding: 12px 14px;
      border: 1px solid rgba(49, 91, 85, 0.14);
      text-align: left;
      color: var(--text-muted);
    }

    .case-study-card .faq-list {
      max-width: 100%;
      margin-top: 14px;
      margin-bottom: 28px;
      gap: 16px;
    }

    .faq-item.is-open .faq-panel {
      max-height: 600px;
    }

    .faq-panel-inner {
      padding: 16px 20px;
    }

    .faq-panel-inner p {
      margin: 0;
    }

    .case-cta-actions {
      margin-top: 18px;
    }

    @media (max-width: 760px) {
      .case-metrics-grid {
        grid-template-columns: 1fr;
        gap: 12px;
      }
    }

    @media (max-width: 680px) {
      .case-study-card {
        padding: 22px 18px;
        border-radius: var(--radius-md);
      }

      .faq-panel-inner {
        margin: 0 18px 18px;
        padding: 14px 16px;
      }
    }
  </style>
<?php require_once __DIR__ . '/service_urls.php'; renderCmsSchemaMarkup('case_study', $cs); ?>
</head>

<body>
  <div id="site-preloader" class="preloader" aria-hidden="true">
    <div class="preloader-mark">
      <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="#FFF9F3" stroke-width="2"
        stroke-linecap="round" stroke-linejoin="round">
        <path d="M3 17l6-6 4 4 8-8" />
        <polyline points="17 7 21 7 21 11" />
      </svg>
    </div>
    <span class="preloader-text">Case Studies</span>
  </div>

  <!-- Fixed Header -->
  <?php cmsIncludeWithPage(dirname(__DIR__) . '/includes/header.php', 'case-studies.php'); ?>

  <main>
    <section class="page-banner">
      <div class="container">
        <nav class="breadcrumb" aria-label="Breadcrumb">
          <a href="./">Home</a> <span>/</span> <a href="case-studies">Case Studies</a> <span>/</span> <span><?= cmsEsc($title) ?></span>
        </nav>
      </div>
    </section>

    <section class="section-pad">
      <div class="container">
        <div class="case-studies-stack">
          <section class="case-study-card reveal">
<?php if ($metaBadge !== ''): ?>
            <span class="case-study-meta"><?= cmsEsc($metaBadge) ?></span>
<?php endif; ?>
            <h1 class="case-study-title"><?= cmsEsc($title) ?></h1>
<?php if ($topActionText !== '' && $topActionUrl !== ''): ?>
            <div class="case-study-top-action">
              <a href="<?= cmsEsc($topActionUrl) ?>" target="_blank" rel="noopener noreferrer"
                class="btn btn-outline btn-sm"><?= cmsEsc($topActionText) ?></a>
            </div>
<?php endif; ?>
<?php if ($featuredImage !== '' && !$hasLeadImage): ?>
            <figure class="case-study-figure">
              <img src="<?= cmsEsc($featuredImage) ?>" alt="<?= cmsEsc($imageAlt !== '' ? $imageAlt : $title) ?>">
            </figure>
<?php endif; ?>
<?php if ($leadIntroHtml !== ''): ?>
            <?= $leadIntroHtml . "\n" ?>
<?php endif; ?>
<?php if ($overviewHtml !== ''): ?>

            <h2>Project Overview</h2>
            <?= $overviewHtml . "\n" ?>
<?php endif; ?>
<?php if ($challengeHtml !== ''): ?>

            <h2>The Challenge</h2>
            <?= $challengeHtml . "\n" ?>
<?php endif; ?>
<?php if ($approachHtml !== ''): ?>

            <h2>Our Approach</h2>
            <?= $approachHtml . "\n" ?>
<?php endif; ?>
<?php if ($implementedHtml !== ''): ?>

            <h2>What We Implemented</h2>
            <?= $implementedHtml . "\n" ?>
<?php endif; ?>
<?php if ($resultsHtml !== ''): ?>

            <h2>Results</h2>
            <?= $resultsHtml . "\n" ?>
<?php endif; ?>
<?php if ($takeawaysHtml !== ''): ?>

            <h2>Key Takeaways</h2>
            <?= $takeawaysHtml . "\n" ?>
<?php endif; ?>
<?php if (count($faqs) > 0): ?>

            <h2>Frequently Asked Questions</h2>
<?php cmsRenderFaqItems($faqs, 'faq-panel-'); ?>
<?php endif; ?>
<?php if ($ctaHeading !== '' || $ctaText !== ''): ?>

<?php if ($ctaHeading !== ''): ?>
            <h2><?= cmsEsc($ctaHeading) ?></h2>
<?php endif; ?>
<?php if ($ctaText !== ''): ?>
            <p><?= cmsEsc($ctaText) ?></p>
<?php endif; ?>
            <div class="case-cta-actions">
              <a href="<?= cmsEsc($ctaBtnUrl) ?>" target="_blank" rel="noopener noreferrer"
                class="btn btn-primary"><?= cmsEsc($ctaBtnText) ?></a>
            </div>
<?php endif; ?>
          </section>
        </div>
      </div>
    </section>
  </main>

  <!-- FOOTER -->
  <?php cmsIncludeWithPage(dirname(__DIR__) . '/includes/footer.php', 'case-studies.php'); ?>

<?php
    cmsRenderFloatingDockAndScripts();
}
