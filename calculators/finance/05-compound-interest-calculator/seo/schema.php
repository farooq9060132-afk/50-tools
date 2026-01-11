<?php
// seo/schema.php
// Purpose: JSON-LD for Financial Calculation Tools

$schemaData = [
    "@context" => "https://schema.org",
    "@type" => "WebApplication",
    "name" => "Compound Interest Calculator",
    "applicationCategory" => "FinanceApplication",
    "operatingSystem" => "All",
    "browserRequirements" => "Requires JavaScript",
    
    "audience" => [
        "@type" => "Audience",
        "audienceType" => "Investors, Savers, Students"
    ],

    // Key Features for Rich Snippets
    "featureList" => [
        "Calculate Future Value of Investments",
        "Support for Monthly/Annual Contributions",
        "Compare Compounding Frequencies (Daily, Monthly, Yearly)",
        "Visual Breakdown of Principal vs. Interest",
        "Instant Calculation"
    ],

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