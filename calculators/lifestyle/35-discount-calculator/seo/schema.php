<?php
// seo/schema.php
// Purpose: Structured Data (JSON-LD) for Discount Calculator

$schemaData = [
    "@context" => "https://schema.org",
    "@type" => "WebApplication",
    "name" => "Discount Calculator - Sale Price & Savings Calculator",
    "description" => "Calculate discount percentages, final sale prices, and total savings. Perfect tool for shoppers to compare deals and find the best prices.",
    "url" => "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'],
    "applicationCategory" => "FinanceApplication",
    "operatingSystem" => "Any",
    "offers" => [
        "@type" => "Offer",
        "price" => "0",
        "priceCurrency" => "USD"
    ],
    "featureList" => [
        "Discount Percentage Calculation",
        "Final Price Calculation",
        "Savings Amount Display",
        "Multiple Discount Support",
        "Original Price Recovery"
    ]
];
?>

<script type="application/ld+json">
    <?php echo json_encode($schemaData, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES); ?>
</script>
