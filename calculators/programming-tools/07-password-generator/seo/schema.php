<?php
// seo/schema.php
// Purpose: Structured Data (JSON-LD) for Password Generator

$schemaData = [
    "@context" => "https://schema.org",
    "@type" => "WebApplication",
    "name" => "Password Generator - Create Strong Random Passwords",
    "description" => "Generate strong, secure, and random passwords with customizable length and character options. Create unbreakable passwords for your accounts and applications.",
    "url" => "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'],
    "applicationCategory" => "SecurityApplication",
    "operatingSystem" => "Any",
    "offers" => [
        "@type" => "Offer",
        "price" => "0",
        "priceCurrency" => "USD"
    ],
    "featureList" => [
        "Customizable Password Length",
        "Uppercase & Lowercase Letters",
        "Numbers & Symbols",
        "Exclude Similar Characters",
        "Copy to Clipboard"
    ]
];
?>

<script type="application/ld+json">
    <?php echo json_encode($schemaData, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES); ?>
</script>
