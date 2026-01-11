<?php
// seo/schema.php
// Purpose: Structured Data (JSON-LD) for Scientific Calculator

$schemaData = [
    "@context" => "https://schema.org",
    "@type" => "WebApplication",
    "name" => "Scientific Calculator - Advanced Math Calculator Online",
    "description" => "Free online scientific calculator with trigonometric functions, logarithms, exponentials, square roots, and advanced mathematical operations. Perfect for students, engineers, and scientists.",
    "url" => "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'],
    "applicationCategory" => "EducationalApplication",
    "operatingSystem" => "Any",
    "offers" => [
        "@type" => "Offer",
        "price" => "0",
        "priceCurrency" => "USD"
    ],
    "featureList" => [
        "Basic Arithmetic Operations",
        "Trigonometric Functions (sin, cos, tan)",
        "Logarithmic Functions",
        "Exponential Functions",
        "Square Root & Power Functions",
        "Memory Functions"
    ]
];
?>

<script type="application/ld+json">
    <?php echo json_encode($schemaData, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES); ?>
</script>
