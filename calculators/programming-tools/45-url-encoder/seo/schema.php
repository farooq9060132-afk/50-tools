<?php
// seo/schema.php
// Purpose: Structured Data (JSON-LD) for URL Encoder

$schemaData = [
    "@context" => "https://schema.org",
    "@type" => "WebApplication",
    "name" => "URL Encoder & Decoder - Encode URLs Online",
    "description" => "Free online URL encoder and decoder. Encode special characters for safe URL transmission and decode percent-encoded URLs instantly.",
    "url" => "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'],
    "applicationCategory" => "DeveloperApplication",
    "operatingSystem" => "Any",
    "offers" => [
        "@type" => "Offer",
        "price" => "0",
        "priceCurrency" => "USD"
    ],
    "featureList" => [
        "URL Encoding",
        "URL Decoding",
        "Percent Encoding",
        "Special Character Conversion",
        "Copy to Clipboard"
    ]
];
?>

<script type="application/ld+json">
    <?php echo json_encode($schemaData, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES); ?>
</script>
