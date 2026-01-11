<?php
// seo/schema.php
// Purpose: Structured Data (JSON-LD) for JSON Formatter

$schemaData = [
    "@context" => "https://schema.org",
    "@type" => "WebApplication",
    "name" => "JSON Formatter & Validator - Beautify & Minify JSON Online",
    "description" => "Free online JSON formatter and validator. Format, beautify, minify, and validate JSON data with syntax highlighting and error detection.",
    "url" => "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'],
    "applicationCategory" => "DeveloperApplication",
    "operatingSystem" => "Any",
    "offers" => [
        "@type" => "Offer",
        "price" => "0",
        "priceCurrency" => "USD"
    ],
    "featureList" => [
        "JSON Formatting & Beautification",
        "JSON Validation",
        "JSON Minification",
        "Syntax Highlighting",
        "Error Detection"
    ]
];
?>

<script type="application/ld+json">
    <?php echo json_encode($schemaData, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES); ?>
</script>
