<?php
// seo/schema.php
// Purpose: JSON-LD Structured Data for Canadian Financial Market

$schemaData = [
    "@context" => "https://schema.org",
    "@type" => "WebApplication",
    "name" => "Canada Loan Calculator (Calculateur de Prêt)",
    "applicationCategory" => "FinanceApplication",
    "operatingSystem" => "All",
    "browserRequirements" => "Requires JavaScript",
    "url" => "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'],
    
    // Target Audience & Location
    "audience" => [
        "@type" => "Audience",
        "audienceType" => "Loan Seekers in Canada",
        "geographicArea" => [
            "@type" => "Country",
            "name" => "Canada",
            "address" => [
                "@type" => "PostalAddress",
                "addressCountry" => "CA"
            ]
        ]
    ],

    // Specific Offer Details
    "offers" => [
        "@type" => "Offer",
        "price" => "0",
        "priceCurrency" => "CAD",
        "availability" => "https://schema.org/InStock"
    ],

    // Functional Features (SEO Rich Results)
    "featureList" => [
        "Calculate Monthly Payments in CAD ($)",
        "Support for Semi-Annual Compounding (Canadian Mortgages)",
        "Includes CMHC Insurance (High-ratio mortgages)",
        "Compare RBC, TD, BMO, CIBC, Scotiabank Interest Rates",
        "Amortization Schedule (Standard 25-30 years)",
        "B20 Stress Test Compliant"
    ],

    // Keywords for Context
    "keywords" => "Mortgage Calculator Canada, CMHC, Car Loan Canada, Amortization",
    
    // Creator Info
    "author" => [
        "@type" => "Organization",
        "name" => "Your Business Name",
        "url" => "https://" . $_SERVER['HTTP_HOST']
    ]
];
?>

<script type="application/ld+json">
    <?php echo json_encode($schemaData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE); ?>
</script>