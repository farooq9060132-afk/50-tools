<?php
// seo/schema.php
// Purpose: JSON-LD Structured Data for a Financial Tool

$schemaData = [
    "@context" => "https://schema.org",
    "@type" => "WebApplication",
    "name" => "Live Currency Converter",
    "applicationCategory" => "FinanceApplication",
    "operatingSystem" => "All",
    "browserRequirements" => "Requires JavaScript",
    "url" => "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'],
    
    // Target Audience
    "audience" => [
        "@type" => "Audience",
        "audienceType" => "Travelers, Investors, Online Shoppers"
    ],

    // Software Details
    "offers" => [
        "@type" => "Offer",
        "price" => "0",
        "priceCurrency" => "USD",
        "availability" => "https://schema.org/InStock"
    ],

    // Key Features Google looks for
    "featureList" => [
        "Real-time Exchange Rates",
        "Support for 160+ World Currencies",
        "Instant Conversion Calculation",
        "Mobile Friendly Interface",
        "Historical Rate Data"
    ],

    "keywords" => "Currency Converter, Forex Rates, Exchange Calculator",
    
    // Creator Info
    "author" => [
        "@type" => "Organization",
        "name" => "Your Business Name",
        "url" => "https://" . $_SERVER['HTTP_HOST']
    ]
];
?>

<script type="application/ld+json">
    <?php echo json_encode($schemaData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE); ?>
</script>