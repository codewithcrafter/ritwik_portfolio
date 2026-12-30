<?php
declare(strict_types=1);

/**
 * Automatic Markdown, llms.txt, and sitemap.xml synchronization
 * for published CMS blogs and case studies.
 *
 * - Atomic temp-file + rename writes (UTF-8 without BOM).
 * - Deduplicates URLs in llms.txt and sitemap.xml.
 * - Never modifies existing unrelated files or deletes historical .md files.
 * - Logs failures for safe retry without breaking DB save responses.
 */

if (!defined('CMS_SYNC_SITE_ORIGIN')) {
    define('CMS_SYNC_SITE_ORIGIN', 'https://ritwiksachdeva.in');
}

function cmsSyncRootDir(): string
{
    return dirname(__DIR__);
}

function cmsSyncLogError(string $context, string $message, array $extra = []): void
{
    $entry = [
        'ts' => date('c'),
        'context' => $context,
        'message' => $message,
        'extra' => $extra,
    ];
    $line = json_encode($entry, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . PHP_EOL;
    $logDir = cmsSyncRootDir() . '/admin/logs';
    if (!is_dir($logDir)) {
        @mkdir($logDir, 0755, true);
    }
    $logFile = $logDir . '/content_sync.log';
    $written = @file_put_contents($logFile, $line, FILE_APPEND | LOCK_EX);
    if ($written === false) {
        error_log('[content_sync] ' . trim($line));
    }
}

function cmsSyncAtomicWrite(string $targetPath, string $content): void
{
    $dir = dirname($targetPath);
    if (!is_dir($dir) && !@mkdir($dir, 0755, true) && !is_dir($dir)) {
        throw new RuntimeException("Unable to create directory: $dir");
    }
    $tmpPath = $dir . '/.' . basename($targetPath) . '.tmp.' . getmypid() . '.' . bin2hex(random_bytes(4));
    $bytes = @file_put_contents($tmpPath, $content, LOCK_EX);
    if ($bytes === false) {
        @unlink($tmpPath);
        throw new RuntimeException("Failed writing temp file: $tmpPath");
    }
    if (!@rename($tmpPath, $targetPath)) {
        // Windows fallback if destination is briefly locked
        @unlink($targetPath);
        if (!@rename($tmpPath, $targetPath)) {
            @unlink($tmpPath);
            throw new RuntimeException("Failed renaming temp file to: $targetPath");
        }
    }
}

function cmsSyncSafeSlugFilename(string $slug): string
{
    $clean = strtolower(trim($slug));
    $clean = preg_replace('/[^a-z0-9\-]+/', '-', $clean) ?? '';
    $clean = trim($clean, '-');
    return $clean;
}

function cmsSyncCanonicalUrl(array $row): string
{
    $canon = trim((string) ($row['canonical_url'] ?? ''));
    if ($canon !== '' && preg_match('#^https?://#i', $canon)) {
        $canon = preg_replace('/[?#].*$/', '', $canon) ?? $canon;
        $canon = preg_replace('#^http://(www\.)?ritwiksachdeva\.in#i', 'https://$1ritwiksachdeva.in', $canon) ?? $canon;
        return rtrim($canon, '/');
    }
    $slug = trim((string) ($row['slug'] ?? ''));
    return CMS_SYNC_SITE_ORIGIN . '/' . ltrim($slug, '/');
}

function cmsSyncPageTitle(array $row): string
{
    $seo = trim((string) ($row['seo_title'] ?? ''));
    if ($seo !== '') {
        return $seo;
    }
    return trim((string) ($row['title'] ?? ''));
}

function cmsSyncIsPubliclyPublished(array $row): bool
{
    $deletedAt = $row['deleted_at'] ?? null;
    if ($deletedAt !== null && trim((string) $deletedAt) !== '') {
        return false;
    }
    return trim((string) ($row['status'] ?? '')) === 'Published';
}

/* ---------------- HTML -> Clean Markdown Converter ---------------- */

function cmsSyncInlineNodeToMd(DOMNode $node): string
{
    if ($node->nodeType === XML_TEXT_NODE) {
        return $node->nodeValue ?? '';
    }
    if ($node->nodeType !== XML_ELEMENT_NODE) {
        return '';
    }
    /** @var DOMElement $node */
    $tag = strtolower($node->tagName);
    if ($tag === 'br') {
        return "\n";
    }
    if ($tag === 'img') {
        $src = trim($node->getAttribute('src'));
        $alt = trim($node->getAttribute('alt'));
        return $src !== '' ? '![' . $alt . '](' . $src . ')' : $alt;
    }

    $inner = '';
    foreach ($node->childNodes as $child) {
        $inner .= cmsSyncInlineNodeToMd($child);
    }

    if ($tag === 'strong' || $tag === 'b') {
        $t = trim($inner);
        return $t !== '' ? '**' . $t . '**' : '';
    }
    if ($tag === 'em' || $tag === 'i') {
        $t = trim($inner);
        return $t !== '' ? '*' . $t . '*' : '';
    }
    if ($tag === 'code') {
        return '`' . $inner . '`';
    }
    if ($tag === 'a') {
        $href = trim($node->getAttribute('href'));
        $t = trim($inner);
        if ($href !== '' && $t !== '') {
            return '[' . $t . '](' . $href . ')';
        }
        return $t;
    }
    return $inner;
}

function cmsSyncBlockNodeToMd(DOMNode $node): string
{
    if ($node->nodeType === XML_TEXT_NODE) {
        $t = preg_replace('/\s+/u', ' ', trim($node->nodeValue ?? '')) ?? '';
        return $t;
    }
    if ($node->nodeType !== XML_ELEMENT_NODE) {
        return '';
    }
    /** @var DOMElement $node */
    $tag = strtolower($node->tagName);
    if (in_array($tag, ['script', 'style', 'noscript'], true)) {
        return '';
    }
    if (preg_match('/^h([1-6])$/', $tag, $m)) {
        $txt = trim(preg_replace('/\s+/u', ' ', cmsSyncInlineNodeToMd($node)) ?? '');
        return $txt !== '' ? str_repeat('#', (int) $m[1]) . ' ' . $txt : '';
    }
    if ($tag === 'p') {
        $txt = trim(preg_replace('/[ \t]+/u', ' ', cmsSyncInlineNodeToMd($node)) ?? '');
        return $txt;
    }
    if ($tag === 'figure') {
        $parts = [];
        foreach ($node->childNodes as $c) {
            $b = cmsSyncBlockNodeToMd($c);
            if ($b !== '') {
                $parts[] = $b;
            }
        }
        return implode("\n\n", $parts);
    }
    if ($tag === 'figcaption') {
        $txt = trim(preg_replace('/\s+/u', ' ', cmsSyncInlineNodeToMd($node)) ?? '');
        return $txt !== '' ? '*' . $txt . '*' : '';
    }
    if ($tag === 'img') {
        return cmsSyncInlineNodeToMd($node);
    }
    if ($tag === 'blockquote') {
        $lines = [];
        foreach ($node->childNodes as $c) {
            $b = cmsSyncBlockNodeToMd($c);
            if ($b !== '') {
                foreach (explode("\n", $b) as $bl) {
                    $lines[] = '> ' . $bl;
                }
            }
        }
        return implode("\n", $lines);
    }
    if ($tag === 'ul' || $tag === 'ol') {
        $items = [];
        $num = 1;
        foreach ($node->childNodes as $c) {
            if ($c->nodeType === XML_ELEMENT_NODE && strtolower($c->nodeName) === 'li') {
                $txt = trim(preg_replace('/\s+/u', ' ', cmsSyncInlineNodeToMd($c)) ?? '');
                if ($txt !== '') {
                    $prefix = $tag === 'ol' ? ($num++ . '. ') : '- ';
                    $items[] = $prefix . $txt;
                }
            }
        }
        return implode("\n", $items);
    }
    if ($tag === 'table') {
        $rows = [];
        foreach ($node->getElementsByTagName('tr') as $tr) {
            $cells = [];
            foreach ($tr->childNodes as $cell) {
                if ($cell->nodeType === XML_ELEMENT_NODE && in_array(strtolower($cell->nodeName), ['th', 'td'], true)) {
                    $cells[] = trim(preg_replace('/\s+/u', ' ', cmsSyncInlineNodeToMd($cell)) ?? '');
                }
            }
            if ($cells) {
                $rows[] = '| ' . implode(' | ', $cells) . ' |';
            }
        }
        if (count($rows) >= 1) {
            $colCount = substr_count($rows[0], '|') - 1;
            if ($colCount > 0) {
                $sep = '| ' . implode(' | ', array_fill(0, $colCount, '---')) . ' |';
                array_splice($rows, 1, 0, [$sep]);
            }
        }
        return implode("\n", $rows);
    }

    // Generic container (div, section, article, etc.)
    $blocks = [];
    foreach ($node->childNodes as $c) {
        $b = cmsSyncBlockNodeToMd($c);
        if ($b !== '') {
            $blocks[] = $b;
        }
    }
    return implode("\n\n", $blocks);
}

function cmsSyncHtmlToMarkdown(string $html): string
{
    $html = trim($html);
    if ($html === '') {
        return '';
    }
    if (!class_exists('DOMDocument')) {
        return trim(html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    }
    $prevErrors = libxml_use_internal_errors(true);
    $dom = new DOMDocument('1.0', 'UTF-8');
    $wrapped = '<?xml encoding="UTF-8"><div id="__cms_md_root__">' . $html . '</div>';
    $dom->loadHTML($wrapped, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
    libxml_clear_errors();
    libxml_use_internal_errors($prevErrors);

    $root = null;
    foreach ($dom->getElementsByTagName('div') as $d) {
        if ($d->getAttribute('id') === '__cms_md_root__') {
            $root = $d;
            break;
        }
    }
    if (!$root) {
        return trim(html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    }
    $blocks = [];
    foreach ($root->childNodes as $child) {
        $b = cmsSyncBlockNodeToMd($child);
        if ($b !== '') {
            $blocks[] = $b;
        }
    }
    return implode("\n\n", $blocks);
}

/* ---------------- Markdown Builders ---------------- */

function cmsSyncBuildBlogMarkdown(array $row): string
{
    $canon = cmsSyncCanonicalUrl($row);
    $seoTitle = cmsSyncPageTitle($row);
    $title = trim((string) ($row['title'] ?? ''));
    $summary = trim((string) ($row['meta_description'] ?? ''));
    if ($summary === '') {
        $summary = trim((string) ($row['short_description'] ?? ''));
    }
    $featuredImg = trim((string) ($row['featured_image'] ?? ''));
    $imageAlt = trim((string) ($row['image_alt'] ?? ''));
    $contentMd = cmsSyncHtmlToMarkdown((string) ($row['content_html'] ?? ''));
    $faqHeading = trim((string) ($row['faq_heading'] ?? '')) ?: 'FAQs';
    $faqs = json_decode((string) ($row['faqs_json'] ?? '[]'), true);
    $afterFaqMd = cmsSyncHtmlToMarkdown((string) ($row['after_faq_html'] ?? ''));

    $lines = [];
    $lines[] = '# ' . $seoTitle;
    $lines[] = '';
    $lines[] = '* Original page: ' . $canon;
    $lines[] = '* Page type: Blog';
    $lines[] = '';
    $lines[] = '## Summary';
    $lines[] = '';
    $lines[] = $summary;
    $lines[] = '';
    $lines[] = '## Content';
    $lines[] = '';
    if ($title !== '') {
        $lines[] = '# ' . $title;
        $lines[] = '';
    }
    if ($featuredImg !== '' && stripos((string) ($row['content_html'] ?? ''), '<img') === false) {
        $lines[] = '![' . $imageAlt . '](' . $featuredImg . ')';
        $lines[] = '';
    }
    if ($contentMd !== '') {
        $lines[] = $contentMd;
        $lines[] = '';
    }
    if (is_array($faqs) && count($faqs) > 0) {
        $lines[] = '## ' . $faqHeading;
        $lines[] = '';
        foreach ($faqs as $f) {
            if (!is_array($f)) {
                continue;
            }
            $q = trim((string) ($f['q'] ?? ''));
            $a = trim((string) ($f['a'] ?? ''));
            if ($q !== '') {
                $lines[] = $q;
                $lines[] = '';
            }
            if ($a !== '') {
                $lines[] = $a;
                $lines[] = '';
            }
        }
    }
    if ($afterFaqMd !== '') {
        $lines[] = $afterFaqMd;
        $lines[] = '';
    }
    $lines[] = '## Canonical URL';
    $lines[] = '';
    $lines[] = $canon;

    return implode("\n", $lines) . "\n";
}

function cmsSyncBuildCaseStudyMarkdown(array $row): string
{
    $canon = cmsSyncCanonicalUrl($row);
    $seoTitle = cmsSyncPageTitle($row);
    $title = trim((string) ($row['title'] ?? ''));
    $summary = trim((string) ($row['meta_description'] ?? ''));
    $metaBadge = trim((string) ($row['meta_badge'] ?? ''));
    $industry = trim((string) ($row['industry'] ?? ''));
    $service = trim((string) ($row['service'] ?? ''));
    $keyResults = trim((string) ($row['key_results'] ?? ''));
    $featuredImg = trim((string) ($row['featured_image'] ?? ''));
    $imageAlt = trim((string) ($row['image_alt'] ?? ''));
    $leadMd = cmsSyncHtmlToMarkdown((string) ($row['lead_intro_html'] ?? ''));
    $overviewMd = cmsSyncHtmlToMarkdown((string) ($row['overview_html'] ?? ''));
    $challengeMd = cmsSyncHtmlToMarkdown((string) ($row['challenge_html'] ?? ''));
    $approachMd = cmsSyncHtmlToMarkdown((string) ($row['approach_html'] ?? ''));
    $implMd = cmsSyncHtmlToMarkdown((string) ($row['implemented_html'] ?? ''));
    $resultsMd = cmsSyncHtmlToMarkdown((string) ($row['results_html'] ?? ''));
    $takeawaysMd = cmsSyncHtmlToMarkdown((string) ($row['takeaways_html'] ?? ''));
    $faqs = json_decode((string) ($row['faqs_json'] ?? '[]'), true);
    $ctaHeading = trim((string) ($row['cta_heading'] ?? ''));
    $ctaText = trim((string) ($row['cta_text'] ?? ''));
    $ctaBtnText = trim((string) ($row['cta_btn_text'] ?? ''));
    $ctaBtnUrl = trim((string) ($row['cta_btn_url'] ?? ''));

    $lines = [];
    $lines[] = '# ' . $seoTitle;
    $lines[] = '';
    $lines[] = '* Original page: ' . $canon;
    $lines[] = '* Page type: Case Study';
    $lines[] = '';
    $lines[] = '## Summary';
    $lines[] = '';
    $lines[] = $summary;
    $lines[] = '';
    $lines[] = '## Content';
    $lines[] = '';
    if ($metaBadge !== '') {
        $lines[] = $metaBadge;
        $lines[] = '';
    }
    if ($title !== '') {
        $lines[] = '# ' . $title;
        $lines[] = '';
    }
    if ($featuredImg !== '' && stripos((string) ($row['lead_intro_html'] ?? ''), '<img') === false) {
        $lines[] = '![' . $imageAlt . '](' . $featuredImg . ')';
        $lines[] = '';
    }
    if ($leadMd !== '') {
        $lines[] = $leadMd;
        $lines[] = '';
    }

    $ovBullets = [];
    if ($industry !== '') $ovBullets[] = '- **Industry:** ' . $industry;
    if ($service !== '') $ovBullets[] = '- **Service:** ' . $service;
    if ($keyResults !== '') $ovBullets[] = '- **Key Results:** ' . $keyResults;
    if ($ovBullets || $overviewMd !== '') {
        $lines[] = '## Project Overview';
        $lines[] = '';
        if ($ovBullets) {
            $lines[] = implode("\n", $ovBullets);
            $lines[] = '';
        }
        if ($overviewMd !== '') {
            $lines[] = $overviewMd;
            $lines[] = '';
        }
    }

    $sections = [
        ['The Challenge', $challengeMd],
        ['Our Approach', $approachMd],
        ['What We Implemented', $implMd],
        ['Results', $resultsMd],
        ['Key Takeaways', $takeawaysMd],
    ];
    foreach ($sections as [$heading, $md]) {
        if ($md !== '') {
            $lines[] = '## ' . $heading;
            $lines[] = '';
            $lines[] = $md;
            $lines[] = '';
        }
    }

    if (is_array($faqs) && count($faqs) > 0) {
        $lines[] = '## Frequently Asked Questions';
        $lines[] = '';
        foreach ($faqs as $f) {
            if (!is_array($f)) continue;
            $q = trim((string) ($f['q'] ?? ''));
            $a = trim((string) ($f['a'] ?? ''));
            if ($q !== '') {
                $lines[] = $q;
                $lines[] = '';
            }
            if ($a !== '') {
                $lines[] = $a;
                $lines[] = '';
            }
        }
    }

    if ($ctaHeading !== '' || $ctaText !== '' || ($ctaBtnText !== '' && $ctaBtnUrl !== '')) {
        if ($ctaHeading !== '') {
            $lines[] = '## ' . $ctaHeading;
            $lines[] = '';
        }
        if ($ctaText !== '') {
            $lines[] = $ctaText;
            $lines[] = '';
        }
        if ($ctaBtnText !== '' && $ctaBtnUrl !== '') {
            $lines[] = '[' . $ctaBtnText . '](' . $ctaBtnUrl . ')';
            $lines[] = '';
        }
    }

    $lines[] = '## Canonical URL';
    $lines[] = '';
    $lines[] = $canon;

    return implode("\n", $lines) . "\n";
}

/* ---------------- llms.txt Updater ---------------- */

function cmsSyncUpsertLlmsTxt(string $section, string $title, string $url, ?string $oldUrl = null): void
{
    $path = cmsSyncRootDir() . '/llms.txt';
    if (!is_file($path)) {
        throw new RuntimeException('llms.txt not found.');
    }
    $raw = (string) file_get_contents($path);
    $nl = strpos($raw, "\r\n") !== false ? "\r\n" : "\n";
    $lines = preg_split("/\r\n|\n/", $raw) ?: [];
    $entryLine = '- [' . str_replace(["\r", "\n"], ' ', $title) . '](' . $url . ')';

    // Remove existing occurrences of $url and $oldUrl (prevents duplicates & handles slug renames)
    $matchUrls = array_unique(array_filter([$url, $oldUrl]));
    $filtered = [];
    foreach ($lines as $line) {
        $isMatch = false;
        foreach ($matchUrls as $mu) {
            if (preg_match('/\]\(' . preg_quote($mu, '/') . '\/?\)\s*$/', $line)) {
                $isMatch = true;
                break;
            }
        }
        if (!$isMatch) {
            $filtered[] = $line;
        }
    }

    // Insert inside the right section, just before its closing blank line / next section heading
    $sectionHeader = $section === 'case_studies' ? '## Case Studies' : '## Blogs';
    $secIdx = array_search($sectionHeader, array_map('trim', $filtered), true);
    if ($secIdx === false) {
        throw new RuntimeException("Section '$sectionHeader' not found in llms.txt");
    }
    $insertAt = count($filtered);
    for ($i = $secIdx + 1; $i < count($filtered); $i++) {
        if (strpos(trim($filtered[$i]), '## ') === 0) {
            $insertAt = $i;
            while ($insertAt > $secIdx + 1 && trim($filtered[$insertAt - 1]) === '') {
                $insertAt--;
            }
            break;
        }
    }
    array_splice($filtered, $insertAt, 0, [$entryLine]);
    cmsSyncAtomicWrite($path, implode($nl, $filtered));
}

function cmsSyncRemoveFromLlmsTxt(array $urls): void
{
    $urls = array_values(array_unique(array_filter(array_map('trim', $urls))));
    if (!$urls) {
        return;
    }
    $path = cmsSyncRootDir() . '/llms.txt';
    if (!is_file($path)) {
        return;
    }
    $raw = (string) file_get_contents($path);
    $nl = strpos($raw, "\r\n") !== false ? "\r\n" : "\n";
    $lines = preg_split("/\r\n|\n/", $raw) ?: [];
    $filtered = [];
    $changed = false;
    foreach ($lines as $line) {
        $isMatch = false;
        foreach ($urls as $u) {
            $uNoSlash = rtrim($u, '/');
            if (preg_match('/\]\(' . preg_quote($uNoSlash, '/') . '\/?\)\s*$/', $line)) {
                $isMatch = true;
                break;
            }
        }
        if ($isMatch) {
            $changed = true;
        } else {
            $filtered[] = $line;
        }
    }
    if ($changed) {
        cmsSyncAtomicWrite($path, implode($nl, $filtered));
    }
}

/* ---------------- sitemap.xml Updater ---------------- */

function cmsSyncValidateXml(string $xml): void
{
    if (!class_exists('DOMDocument')) {
        return;
    }
    $prev = libxml_use_internal_errors(true);
    $dom = new DOMDocument();
    $ok = $dom->loadXML($xml);
    $err = libxml_get_last_error();
    libxml_clear_errors();
    libxml_use_internal_errors($prev);
    if (!$ok) {
        throw new RuntimeException('Generated sitemap.xml failed XML validation: ' . ($err ? trim($err->message) : 'unknown error'));
    }
}

function cmsSyncUpsertSitemapXml(string $section, string $url, string $lastmod, ?string $oldUrl = null): void
{
    $path = cmsSyncRootDir() . '/sitemap.xml';
    if (!is_file($path)) {
        throw new RuntimeException('sitemap.xml not found.');
    }
    $raw = (string) file_get_contents($path);
    $nl = strpos($raw, "\r\n") !== false ? "\r\n" : "\n";

    // Remove existing <url> blocks matching $url or $oldUrl
    $matchUrls = array_unique(array_filter([rtrim($url, '/'), $oldUrl ? rtrim($oldUrl, '/') : null]));
    foreach ($matchUrls as $mu) {
        $esc = preg_quote(htmlspecialchars($mu, ENT_XML1 | ENT_QUOTES, 'UTF-8'), '#');
        $raw = preg_replace('#[ \t]*<url>\s*<loc>' . $esc . '/?</loc>.*?</url>\r?\n?#s', '', $raw) ?? $raw;
    }

    $locEsc = htmlspecialchars($url, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    $dateStr = preg_match('/^\d{4}-\d{2}-\d{2}$/', $lastmod) ? $lastmod : date('Y-m-d');
    $block = "  <url>{$nl}"
        . "    <loc>{$locEsc}</loc>{$nl}"
        . "    <lastmod>{$dateStr}</lastmod>{$nl}"
        . "    <changefreq>monthly</changefreq>{$nl}"
        . "    <priority>0.7</priority>{$nl}"
        . "  </url>{$nl}";

    // Place blogs before /case-studies; case studies before /contact-us/; fallback before </urlset>
    $anchorLoc = $section === 'case_studies'
        ? CMS_SYNC_SITE_ORIGIN . '/contact-us/'
        : CMS_SYNC_SITE_ORIGIN . '/case-studies';
    $anchorRx = '#([ \t]*<url>\s*<loc>' . preg_quote($anchorLoc, '#') . '</loc>)#';
    if (preg_match($anchorRx, $raw)) {
        $raw = preg_replace($anchorRx, $block . '$1', $raw, 1) ?? $raw;
    } else {
        $raw = str_replace('</urlset>', $block . '</urlset>', $raw);
    }

    cmsSyncValidateXml($raw);
    cmsSyncAtomicWrite($path, $raw);
}

function cmsSyncRemoveFromSitemapXml(array $urls): void
{
    $urls = array_values(array_unique(array_filter(array_map('trim', $urls))));
    if (!$urls) {
        return;
    }
    $path = cmsSyncRootDir() . '/sitemap.xml';
    if (!is_file($path)) {
        return;
    }
    $raw = (string) file_get_contents($path);
    $orig = $raw;
    foreach ($urls as $u) {
        $uNoSlash = rtrim($u, '/');
        $esc = preg_quote(htmlspecialchars($uNoSlash, ENT_XML1 | ENT_QUOTES, 'UTF-8'), '#');
        $raw = preg_replace('#[ \t]*<url>\s*<loc>' . $esc . '/?</loc>.*?</url>\r?\n?#s', '', $raw) ?? $raw;
    }
    if ($raw !== $orig) {
        cmsSyncValidateXml($raw);
        cmsSyncAtomicWrite($path, $raw);
    }
}

/* ---------------- Public Entrypoints ---------------- */

function cmsSyncRecord(PDO $pdo, string $type, int $id, ?string $oldSlug = null): array
{
    $result = ['ok' => true, 'type' => $type, 'id' => $id, 'actions' => [], 'error' => null];
    try {
        $isCs = ($type === 'case_study' || $type === 'case_studies');
        $table = $isCs ? 'case_studies' : 'blogs';
        $section = $isCs ? 'case_studies' : 'blogs';
        $mdDir = cmsSyncRootDir() . '/page_content/' . $section;

        $stmt = $pdo->prepare("SELECT * FROM `$table` WHERE `id` = ? LIMIT 1");
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            if ($oldSlug) {
                $oldUrl = CMS_SYNC_SITE_ORIGIN . '/' . ltrim($oldSlug, '/');
                cmsSyncRemoveFromLlmsTxt([$oldUrl]);
                cmsSyncRemoveFromSitemapXml([$oldUrl]);
                $result['actions'][] = 'removed_deleted_urls';
            }
            return $result;
        }

        $slug = trim((string) ($row['slug'] ?? ''));
        $canon = cmsSyncCanonicalUrl($row);
        $oldUrl = ($oldSlug !== null && $oldSlug !== '' && $oldSlug !== $slug)
            ? (CMS_SYNC_SITE_ORIGIN . '/' . ltrim($oldSlug, '/'))
            : null;

        if (!cmsSyncIsPubliclyPublished($row)) {
            $toRemove = array_filter([$canon, $oldUrl]);
            cmsSyncRemoveFromLlmsTxt($toRemove);
            cmsSyncRemoveFromSitemapXml($toRemove);
            $result['actions'][] = 'removed_unpublished_urls';
            return $result;
        }

        // Write Markdown file (never deletes historical MD on slug rename)
        $safeFile = cmsSyncSafeSlugFilename($slug);
        if ($safeFile === '') {
            throw new RuntimeException("Invalid slug for MD filename: $slug");
        }
        $mdPath = $mdDir . '/' . $safeFile . '.md';
        $mdContent = $isCs ? cmsSyncBuildCaseStudyMarkdown($row) : cmsSyncBuildBlogMarkdown($row);
        cmsSyncAtomicWrite($mdPath, $mdContent);
        $result['actions'][] = 'wrote_md:' . $section . '/' . $safeFile . '.md';

        // Update llms.txt & sitemap.xml (deduplicated)
        $pageTitle = cmsSyncPageTitle($row);
        $lastmod = substr((string) ($row['updated_at'] ?? date('Y-m-d')), 0, 10);
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $lastmod)) {
            $lastmod = date('Y-m-d');
        }
        cmsSyncUpsertLlmsTxt($section, $pageTitle, $canon, $oldUrl);
        $result['actions'][] = 'updated_llms_txt';

        cmsSyncUpsertSitemapXml($section, $canon, $lastmod, $oldUrl);
        $result['actions'][] = 'updated_sitemap_xml';
    } catch (Throwable $e) {
        $result['ok'] = false;
        $result['error'] = $e->getMessage();
        cmsSyncLogError("sync:$type:$id", $e->getMessage(), ['old_slug' => $oldSlug]);
    }
    return $result;
}

function cmsSyncRemovePublicUrls(array $urls): array
{
    $result = ['ok' => true, 'removed' => array_values($urls), 'error' => null];
    try {
        cmsSyncRemoveFromLlmsTxt($urls);
        cmsSyncRemoveFromSitemapXml($urls);
    } catch (Throwable $e) {
        $result['ok'] = false;
        $result['error'] = $e->getMessage();
        cmsSyncLogError('remove_urls', $e->getMessage(), ['urls' => $urls]);
    }
    return $result;
}
