<?php
// seo/schema.php
// Purpose: Structured Data (JSON-LD) for MD5 Generator

$schemaData = [
    "@context" => "https://schema.org",
    "@type" => "WebApplication",
    "name" => "MD5 Hash Generator - Create MD5 Checksums Online",
    "description" => "Free online MD5 hash generator for creating MD5 checksums from text and data. Generate secure MD5 hashes for verification and security purposes.",
    "url" => "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'],
    "applicationCategory" => "SecurityApplication",
    "operatingSystem" => "Any",
    "offers" => [
        "@type" => "Offer",
        "price" => "0",
        "priceCurrency" => "USD"
    ],
    "featureList" => [
        "MD5 Hash Generation",
        "Text to MD5",
        "Instant Hash Creation",
        "Copy to Clipboard",
        "Secure Hash Algorithm"
    ]
];
?>

<script type="application/ld+json">
    <?php echo json_encode($schemaData, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES); ?>
</script>
