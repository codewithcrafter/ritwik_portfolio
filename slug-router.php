<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/cms_public.php';

$slug = trim((string) ($_GET['slug'] ?? ''));
if ($slug === '' || !preg_match('/^[a-z0-9-]+$/', $slug)) {
    cmsRenderNotFound();
}

$pdo = cmsPublicPdo();
$blog = cmsFindPublishedBlogBySlug($pdo, $slug);
$cs = cmsFindPublishedCaseStudyBySlug($pdo, $slug);

if ($blog && $cs) {
    error_log('[slug-router] Ambiguous published slug matched both blog and case study: ' . $slug);
    cmsRenderNotFound();
}

if ($blog) {
    cmsRenderBlogDetailPage($blog);
    exit;
}

if ($cs) {
    cmsRenderCaseStudyDetailPage($cs);
    exit;
}

cmsRenderNotFound();
