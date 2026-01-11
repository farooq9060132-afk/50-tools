<?php
// seo/schema.php
// Purpose: Structured Data (JSON-LD) for YouTube Earnings Calculator

$schemaData = [
    "@context" => "https://schema.org",
    "@type" => "WebApplication",
    "name" => "YouTube Earnings Calculator - Revenue & Income Estimator",
    "description" => "Estimate YouTube earnings based on views, CPM rates, engagement, and subscriber count. Calculate potential revenue for YouTube creators and plan channel monetization.",
    "url" => "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'],
    "applicationCategory" => "FinanceApplication",
    "operatingSystem" => "Any",
    "offers" => [
        "@type" => "Offer",
        "price" => "0",
        "priceCurrency" => "USD"
    ],
    "featureList" => [
        "Daily/Monthly/Yearly Earnings",
        "CPM & RPM Calculation",
        "View-to-Revenue Conversion",
        "Engagement Rate Impact",
        "Revenue Projections"
    ]
];
?>

<script type="application/ld+json">
    <?php echo json_encode($schemaData, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES); ?>
</script>
