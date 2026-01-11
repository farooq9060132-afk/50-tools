<?php
// seo/schema.php
// Purpose: JSON-LD for Tax Tools

$schemaData = [
    "@context" => "https://schema.org",
    "@type" => "WebApplication",
    "name" => "Free Sales Tax Calculator | Add or Remove VAT/GST",
    "description" => "Calculate Sales Tax, VAT, or GST instantly. Supports forward calculation (Add Tax) and reverse calculation (Remove Tax) for any rate. Free online tax calculator tool.",
    "applicationCategory" => "FinanceApplication",
    "operatingSystem" => "All",
    "browserRequirements" => "Requires JavaScript",
    "softwareVersion" => "1.0",
    "applicationSubCategory" => ["Tax Calculator", "Finance Tool", "Online Calculator"],
    "offers" => [
        "@type" => "Offer",
        "price" => "0",
        "priceCurrency" => "USD"
    ],
    "audience" => [
        "@type" => "Audience",
        "audienceType" => "Business Owners, Shoppers, Freelancers, Accountants, Students"
    ],
    "creator" => [
        "@type" => "Organization",
        "name" => "90storezon",
        "url" => "https://" . $_SERVER['HTTP_HOST']
    ],
    "publisher" => [
        "@type" => "Organization",
        "name" => "90storezon"
    ],
    "featureList" => [
        "Calculate Final Price with Tax",
        "Remove Tax from Total (Reverse VAT)",
        "Custom Tax Rate Input",
        "Instant Results",
        "Works for VAT, GST, and Sales Tax",
        "Forward and Reverse Calculations",
        "User-Friendly Interface"
    ],
    "isAccessibleForFree" => true,
    "isFamilyFriendly" => true,
    "inLanguage" => "en-US",
    "dateModified" => date('c'),
    "datePublished" => "2024-01-01"
];
?>

<script type="application/ld+json">
    <?php echo json_encode($schemaData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE); ?>
</script>