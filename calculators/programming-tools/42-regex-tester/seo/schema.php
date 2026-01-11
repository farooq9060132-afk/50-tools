<?php
// seo/schema.php
// Purpose: Structured Data (JSON-LD) for Regex Tester

$schemaData = [
    "@context" => "https://schema.org",
    "@type" => "WebApplication",
    "name" => "Regex Tester - Test Regular Expressions Online",
    "description" => "Free online regular expression tester and validator. Test regex patterns, highlight matches, and debug regular expressions with real-time feedback.",
    "url" => "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'],
    "applicationCategory" => "DeveloperApplication",
    "operatingSystem" => "Any",
    "offers" => [
        "@type" => "Offer",
        "price" => "0",
        "priceCurrency" => "USD"
    ],
    "featureList" => [
        "Real-time Pattern Testing",
        "Match Highlighting",
        "Group Capture Display",
        "Multiple Flags Support",
        "Common Regex Patterns"
    ]
];
?>

<script type="application/ld+json">
    <?php echo json_encode($schemaData, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES); ?>
</script>
