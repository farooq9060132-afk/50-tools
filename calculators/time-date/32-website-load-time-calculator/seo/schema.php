<?php
// seo/schema.php
// Purpose: Structured Data (JSON-LD) for Website Load Time Calculator

$schemaData = [
    "@context" => "https://schema.org",
    "@type" => "WebApplication",
    "name" => "Website Load Time Calculator - Measure Page Speed Online",
    "description" => "Free online tool to calculate website load time and measure page loading performance. Calculate page load times and optimize website performance.",
    "url" => "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'],
    "applicationCategory" => "DeveloperApplication",
    "operatingSystem" => "Any",
    "offers" => [
        "@type" => "Offer",
        "price" => "0",
        "priceCurrency" => "USD"
    ],
    "featureList" => [
        "Page Load Time Calculation",
        "Performance Measurement",
        "Speed Optimization Tips",
        "Load Time Analysis",
        "Web Performance Metrics"
    ]
];
?>

<script type="application/ld+json">
    <?php echo json_encode($schemaData, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES); ?>
</script>
