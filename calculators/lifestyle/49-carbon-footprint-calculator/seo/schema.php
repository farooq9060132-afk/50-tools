<?php
// seo/schema.php
// Purpose: Structured Data (JSON-LD) for Carbon Footprint Calculator

$schemaData = [
    "@context" => "https://schema.org",
    "@type" => "WebApplication",
    "name" => "Carbon Footprint Calculator - CO2 Emissions Calculator",
    "description" => "Calculate your carbon footprint and environmental impact from transportation, home energy, diet, and lifestyle choices. Get personalized recommendations to reduce CO2 emissions.",
    "url" => "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'],
    "applicationCategory" => "UtilitiesApplication",
    "operatingSystem" => "Any",
    "offers" => [
        "@type" => "Offer",
        "price" => "0",
        "priceCurrency" => "USD"
    ],
    "featureList" => [
        "Transportation Carbon Calculation",
        "Home Energy Emissions",
        "Dietary Impact Assessment",
        "Lifestyle Carbon Tracking",
        "CO2 Reduction Tips"
    ]
];
?>

<script type="application/ld+json">
    <?php echo json_encode($schemaData, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES); ?>
</script>
