<?php
// seo/schema.php
// Purpose: Structured Data (JSON-LD) for Password Strength Checker

$schemaData = [
    "@context" => "https://schema.org",
    "@type" => "WebApplication",
    "name" => "Password Strength Checker - Test Password Security",
    "description" => "Check and analyze password strength with detailed security metrics. Test password complexity, entropy, and get recommendations to improve your password security.",
    "url" => "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'],
    "applicationCategory" => "SecurityApplication",
    "operatingSystem" => "Any",
    "offers" => [
        "@type" => "Offer",
        "price" => "0",
        "priceCurrency" => "USD"
    ],
    "featureList" => [
        "Password Strength Analysis",
        "Security Score Calculation",
        "Entropy Measurement",
        "Common Password Detection",
        "Security Recommendations"
    ]
];
?>

<script type="application/ld+json">
    <?php echo json_encode($schemaData, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES); ?>
</script>
