<?php
// seo/schema.php
// Purpose: Structured Data (JSON-LD) for Tip Calculator

$schemaData = [
    "@context" => "https://schema.org",
    "@type" => "WebApplication",
    "name" => "Tip Calculator - Restaurant Gratuity & Bill Split Calculator",
    "description" => "Calculate tips for restaurants, delivery services, and more. Split bills among multiple people with automatic tip distribution.",
    "url" => "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'],
    "applicationCategory" => "FinanceApplication",
    "operatingSystem" => "Any",
    "offers" => [
        "@type" => "Offer",
        "price" => "0",
        "priceCurrency" => "USD"
    ],
    "featureList" => [
        "Tip Percentage Calculator",
        "Bill Splitting",
        "Custom Tip Amounts",
        "Total Cost Calculation",
        "Per Person Amount",
        "Multiple Currency Support"
    ]
];
?>

<script type="application/ld+json">
    <?php echo json_encode($schemaData, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES); ?>
</script>
