<?php
// seo/schema.php
// Purpose: Structured Data (JSON-LD) for Age Difference Calculator

$schemaData = [
    "@context" => "https://schema.org",
    "@type" => "WebApplication",
    "name" => "Age Difference Calculator - Age Gap Between Two People",
    "description" => "Calculate the precise age difference between two people in years, months, and days. Perfect for relationship age gaps, sibling comparisons, and family age differences.",
    "url" => "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'],
    "applicationCategory" => "UtilitiesApplication",
    "operatingSystem" => "Any",
    "offers" => [
        "@type" => "Offer",
        "price" => "0",
        "priceCurrency" => "USD"
    ],
    "featureList" => [
        "Age Gap in Years",
        "Age Gap in Months",
        "Age Gap in Days",
        "Birth Date Comparison",
        "Detailed Age Breakdown"
    ]
];
?>

<script type="application/ld+json">
    <?php echo json_encode($schemaData, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES); ?>
</script>
