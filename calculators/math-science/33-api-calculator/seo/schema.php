<?php
// seo/schema.php
// Purpose: Structured Data (JSON-LD) for API Calculator

$schemaData = [
    "@context" => "https://schema.org",
    "@type" => "WebApplication",
    "name" => "API Calculator - Math Expression Evaluator & Calculator API",
    "description" => "Free online calculator API for developers. Evaluate mathematical expressions, perform complex calculations, and integrate math functions into your applications with our RESTful API.",
    "url" => "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'],
    "applicationCategory" => "DeveloperApplication",
    "operatingSystem" => "Any",
    "offers" => [
        "@type" => "Offer",
        "price" => "0",
        "priceCurrency" => "USD"
    ],
    "featureList" => [
        "Mathematical Expression Evaluation",
        "RESTful API Endpoints",
        "Complex Calculations",
        "JSON Response Format",
        "Developer-Friendly Documentation"
    ]
];
?>

<script type="application/ld+json">
    <?php echo json_encode($schemaData, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES); ?>
</script>
