<?php
// seo/schema.php
// Purpose: Structured Data (JSON-LD) for Date Calculator

$schemaData = [
    "@context" => "https://schema.org",
    "@type" => "WebApplication",
    "name" => "Date Calculator - Add/Subtract Days & Calculate Date Differences",
    "description" => "Free online date calculator to add/subtract days from dates and calculate date differences. Perfect for calendar calculations and date arithmetic.",
    "url" => "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'],
    "applicationCategory" => "UtilitiesApplication",
    "operatingSystem" => "Any",
    "offers" => [
        "@type" => "Offer",
        "price" => "0",
        "priceCurrency" => "USD"
    ],
    "featureList" => [
        "Date Addition/Subtraction",
        "Date Difference Calculation",
        "Calendar Arithmetic",
        "Day Counting",
        "Date Format Support"
    ]
];
?>

<script type="application/ld+json">
    <?php echo json_encode($schemaData, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES); ?>
</script>
