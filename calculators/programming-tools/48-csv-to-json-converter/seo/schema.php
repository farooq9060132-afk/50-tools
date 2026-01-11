<?php
// seo/schema.php
// Purpose: Structured Data (JSON-LD) for CSV to JSON Converter

$schemaData = [
    "@context" => "https://schema.org",
    "@type" => "WebApplication",
    "name" => "CSV to JSON Converter - Convert CSV Files to JSON Online",
    "description" => "Free online CSV to JSON converter. Convert CSV data to JSON format instantly with customizable delimiter and formatting options.",
    "url" => "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'],
    "applicationCategory" => "DeveloperApplication",
    "operatingSystem" => "Any",
    "offers" => [
        "@type" => "Offer",
        "price" => "0",
        "priceCurrency" => "USD"
    ],
    "featureList" => [
        "CSV to JSON Conversion",
        "Custom Delimiter Support",
        "Header Row Detection",
        "Formatted Output",
        "Copy to Clipboard"
    ]
];
?>

<script type="application/ld+json">
    <?php echo json_encode($schemaData, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES); ?>
</script>
