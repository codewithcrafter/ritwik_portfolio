<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/cms_public.php';

$pdo = cmsPublicPdo();
$blogs = cmsGetPublishedBlogs($pdo);
$firstBlog = $blogs[0] ?? null;
$ogImage = ($firstBlog && trim((string) ($firstBlog['featured_image'] ?? '')) !== '')
    ? (string) $firstBlog['featured_image']
    : 'assets/images/project-creative.jpg';
$metaDesc = ($firstBlog && trim((string) ($firstBlog['short_description'] ?? '')) !== '')
    ? (string) $firstBlog['short_description']
    : 'Digital marketing insights on video editing, reels, social media strategy, SMO, SEO, PPC, product photography, performance marketing, and brand growth.';
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Blogs | Ritwik Sachdeva</title>
  <meta name="description"
    content="<?= cmsEsc($metaDesc) ?>">
  <link rel="canonical" href="https://ritwiksachdeva.in/blogs/">
  <meta property="og:title" content="Blogs | Ritwik Sachdeva">
  <meta property="og:description"
    content="<?= cmsEsc($metaDesc) ?>">
  <meta property="og:type" content="website">
  <meta property="og:image" content="<?= cmsEsc($ogImage) ?>">
  <link rel="icon" type="image/svg+xml" href="assets/icons/favicon.svg">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,400&family=Plus+Jakarta+Sans:wght@500;600;700&display=swap"
    rel="stylesheet">
  <link rel="stylesheet" href="css/style.css?v=20261228">
  <style>
    .blogs-grid {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 30px;
    }

    .blog-card {
      display: flex;
      flex-direction: column;
    }

    .blog-card .project-media a {
      display: block;
      width: 100%;
      height: 100%;
    }

    .blog-card .project-body {
      flex: 1;
    }

    .blog-card .project-body h2 {
      font-size: clamp(1.25rem, 2vw, 1.5rem);
      line-height: 1.32;
      margin-bottom: 12px;
    }

    .blog-card .project-body h2 a:hover {
      color: var(--accent-primary);
    }

    .blog-card .project-actions {
      margin-top: auto;
    }

    @media (max-width: 960px) {
      .blogs-grid {
        grid-template-columns: 1fr;
        gap: 22px;
      }
    }
  </style>
  <?php require_once __DIR__ . '/includes/service_urls.php'; renderSiteSchemaMarkup(basename(__FILE__)); ?>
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
  <?php include __DIR__ . '/includes/header.php'; ?>

  <main>
    <section class="page-banner">
      <div class="container">
        <nav class="breadcrumb" aria-label="Breadcrumb">
          <a href="./">Home</a> <span>/</span> <span>Blogs</span>
        </nav>
        <div class="page-banner-inner">
          <div>
            <h1>Blogs</h1>
          </div>
        </div>
      </div>
    </section>

    <section class="section-pad">
      <div class="container">
        <div class="blogs-grid">
<?php if (count($blogs) === 0): ?>
          <p style="grid-column: 1 / -1; color: var(--text-muted);">No published blog posts available yet.</p>
<?php else: ?>
<?php foreach ($blogs as $blog):
    $bSlug = (string) $blog['slug'];
    $bTitle = (string) $blog['title'];
    $bImg = trim((string) ($blog['featured_image'] ?? '')) ?: 'assets/images/project-creative.jpg';
    $bAlt = trim((string) ($blog['image_alt'] ?? '')) ?: $bTitle;
    $bDesc = trim((string) ($blog['short_description'] ?? ''));
    if ($bDesc === '') {
        $bDesc = mb_substr(trim(strip_tags((string) ($blog['content_html'] ?? ''))), 0, 220);
    }
    $bUrl = cmsBlogUrl($bSlug);
?>
          <article class="project-card blog-card reveal">
            <div class="project-media">
              <a href="<?= cmsEsc($bUrl) ?>" aria-label="<?= cmsEsc($bTitle) ?>">
                <img src="<?= cmsEsc($bImg) ?>" alt="<?= cmsEsc($bAlt) ?>">
              </a>
            </div>
            <div class="project-body">
              <h2>
                <a href="<?= cmsEsc($bUrl) ?>"><?= cmsEsc($bTitle) ?></a>
              </h2>
              <p><?= cmsEsc($bDesc) ?></p>
              <div class="project-actions">
                <a href="<?= cmsEsc($bUrl) ?>" class="btn btn-primary btn-sm">Read More</a>
              </div>
            </div>
          </article>

<?php endforeach; ?>
<?php endif; ?>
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
  <?php include __DIR__ . '/includes/footer.php'; ?>

<?php cmsRenderFloatingDockAndScripts(); ?>
