<?php
// robots-config.php
// Purpose: Dynamic Robots.txt Configuration

// Set content type
header('Content-Type: text/plain');

// Get the base URL
$base_url = 'https://' . $_SERVER['HTTP_HOST'];

// Generate robots.txt content
echo "# robots.txt for $base_url\n";
echo "User-agent: *\n";
echo "Allow: /\n";
echo "Disallow: /admin/\n";
echo "Disallow: /auth/\n";
echo "Disallow: /includes/\n";
echo "Disallow: /assets/js/\n";
echo "Disallow: /assets/css/\n";
echo "\n";
echo "Sitemap: $base_url/sitemaps/sitemap-index.xml\n";
echo "Sitemap: $base_url/sitemaps/sitemap-calculators.xml\n";
echo "Sitemap: $base_url/sitemaps/sitemap-pages.xml\n";
echo "\n";
echo "# Crawl-delay for slower bots\n";
echo "Crawl-delay: 5\n";
echo "\n";
echo "# Allow important pages\n";
echo "User-agent: Googlebot\n";
echo "Allow: /\n";
echo "\n";
echo "User-agent: Bingbot\n";
echo "Allow: /\n";
echo "\n";
echo "User-agent: Slurp\n";
echo "Allow: /\n";
echo "\n";
echo "# Host directive\n";
echo "Host: $base_url\n";
?>