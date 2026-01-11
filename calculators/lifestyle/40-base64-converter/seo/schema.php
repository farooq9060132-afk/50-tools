<?php
// seo/schema.php
// Purpose: Structured Data (JSON-LD) for Base64 Converter

$schemaData = [
    "@context" => "https://schema.org",
    "@type" => "WebApplication",
    "name" => "Base64 Encoder & Decoder - Online Base64 Converter",
    "description" => "Free online tool to encode text to Base64 or decode Base64 strings back to plain text. Supports UTF-8 encoding and real-time conversion.",
    "url" => "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'],
    "applicationCategory" => "DeveloperApplication",
    "operatingSystem" => "Any",
    "offers" => [
        "@type" => "Offer",
        "price" => "0",
        "priceCurrency" => "USD"
    ],
    "featureList" => [
        "Base64 Encoding",
        "Base64 Decoding",
        "UTF-8 Support",
        "Real-time Conversion",
        "Copy to Clipboard"
    ]
];
?>

<script type="application/ld+json">
    <?php echo json_encode($schemaData, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES); ?>
</script>
