<?php
// seo/schema.php
// Purpose: Structured Data (JSON-LD) for Time Duration Calculator

$schemaData = [
    "@context" => "https://schema.org",
    "@type" => "WebApplication",
    "name" => "Time Duration Calculator - Calculate Time Differences",
    "description" => "Free online calculator to find the difference between two times. Calculate time duration, hours, minutes, and seconds between start and end times.",
    "url" => "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'],
    "applicationCategory" => "UtilitiesApplication",
    "operatingSystem" => "Any",
    "offers" => [
        "@type" => "Offer",
        "price" => "0",
        "priceCurrency" => "USD"
    ],
    "featureList" => [
        "Time Difference Calculation",
        "Duration in Hours/Minutes/Seconds",
        "Start/End Time Input",
        "Real-time Calculations",
        "Time Format Support"
    ]
];
?>

<script type="application/ld+json">
    <?php echo json_encode($schemaData, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES); ?>
</script>
