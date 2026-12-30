<?php
require_once __DIR__ . '/includes/service_urls.php';
header('Content-Type: application/xml; charset=UTF-8');
header('X-Content-Type-Options: nosniff');
$xml = file_get_contents(__DIR__ . '/sitemap.xml');
$xml = str_replace('https://ritwiksachdeva.in', serviceSiteOrigin(), $xml);
foreach (SERVICE_SLUGS as $slug) {
    $xml = preg_replace('#<loc>[^<]*/(?:service/)?' . preg_quote($slug, '#') . '/?</loc>#', '<loc>' . serviceUrl($slug) . '</loc>', $xml);
}
$xml = str_replace(serviceSiteOrigin() . '/services</loc>', serviceSiteOrigin() . '/services/</loc>', $xml);
echo $xml;
