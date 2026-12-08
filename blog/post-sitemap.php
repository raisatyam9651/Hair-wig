<?php
// Dynamic XML sitemap of live blog posts. Scheduled (future-dated) posts are excluded by
// blog-data.php and appear here automatically on their publish date.
require_once __DIR__ . '/blog-data.php';

header('Content-Type: application/xml; charset=utf-8');
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($blog_posts as $sitemap_post) {
    // Publish time (7:00 AM IST by default) comes from blog-data.php; a post's 'modified' date wins if set.
    $sitemap_lastmod = !empty($sitemap_post['published_at']) ? $sitemap_post['published_at'] : null;
    if (!empty($sitemap_post['modified'])) {
        $sitemap_mod = DateTime::createFromFormat('!F j, Y H:i', $sitemap_post['modified'] . ' 07:00', new DateTimeZone('Asia/Kolkata'));
        if ($sitemap_mod) {
            $sitemap_lastmod = $sitemap_mod->format('c');
        }
    }
    echo "    <url>\n";
    echo '        <loc>https://growighairsolution.com/blog/' . htmlspecialchars($sitemap_post['slug'], ENT_XML1) . "</loc>\n";
    if ($sitemap_lastmod) {
        echo '        <lastmod>' . $sitemap_lastmod . "</lastmod>\n";
    }
    echo "        <priority>0.8</priority>\n";
    echo "    </url>\n";
}
echo "</urlset>\n";
