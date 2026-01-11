<?php
// sitemap-generator.php
// Purpose: Dynamic Sitemap Generator

// Set content type
header('Content-Type: application/xml; charset=utf-8');

// Get the base URL
$base_url = 'https://' . $_SERVER['HTTP_HOST'];

// Start XML output
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"' . "\n";
echo '      xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"' . "\n";
echo '      xsi:schemaLocation="http://www.sitemaps.org/schemas/sitemap/0.9' . "\n";
echo '            http://www.sitemaps.org/schemas/sitemap/0.9/sitemap.xsd">' . "\n";

// Home page
echo '  <url>' . "\n";
echo '    <loc>' . $base_url . '/' . '</loc>' . "\n";
echo '    <lastmod>' . date('Y-m-d') . '</lastmod>' . "\n";
echo '    <changefreq>daily</changefreq>' . "\n";
echo '    <priority>1.0</priority>' . "\n";
echo '  </url>' . "\n";

// Main pages
$pages = [
    'about' => ['priority' => '0.8', 'changefreq' => 'monthly'],
    'contact' => ['priority' => '0.8', 'changefreq' => 'monthly'],
    'privacy' => ['priority' => '0.6', 'changefreq' => 'yearly'],
    'terms' => ['priority' => '0.6', 'changefreq' => 'yearly']
];

foreach ($pages as $page => $config) {
    echo '  <url>' . "\n";
    echo '    <loc>' . $base_url . '/' . $page . '.php</loc>' . "\n";
    echo '    <lastmod>' . date('Y-m-d') . '</lastmod>' . "\n";
    echo '    <changefreq>' . $config['changefreq'] . '</changefreq>' . "\n";
    echo '    <priority>' . $config['priority'] . '</priority>' . "\n";
    echo '  </url>' . "\n";
}

// Calculator pages (example for a few)
$calculator_categories = [
    'finance',
    'health-fitness',
    'education',
    'utilities',
    'time-date',
    'lifestyle',
    'math-science',
    'programming-tools',
    'converters'
];

foreach ($calculator_categories as $category) {
    $dir = __DIR__ . '/../../calculators/' . $category;
    if (is_dir($dir)) {
        $files = scandir($dir);
        foreach ($files as $file) {
            if ($file !== '.' && $file !== '..' && is_dir($dir . '/' . $file)) {
                // Look for calculator.php in the subdirectory
                $calc_path = $dir . '/' . $file . '/calculator.php';
                if (file_exists($calc_path)) {
                    $url_path = str_replace('\\', '/', $dir . '/' . $file . '/calculator.php');
                    $relative_path = str_replace($_SERVER['DOCUMENT_ROOT'], '', $url_path);
                    $relative_path = str_replace('/public_html', '', $relative_path);
                    $relative_path = str_replace('/calculators/', '/calculators/', $relative_path);
                    
                    echo '  <url>' . "\n";
                    echo '    <loc>' . $base_url . '/calculators/' . $category . '/' . $file . '/calculator.php</loc>' . "\n";
                    echo '    <lastmod>' . date('Y-m-d') . '</lastmod>' . "\n";
                    echo '    <changefreq>weekly</changefreq>' . "\n";
                    echo '    <priority>0.9</priority>' . "\n";
                    echo '  </url>' . "\n";
                }
            }
        }
    }
}

// Close XML
echo '</urlset>';
?>