<?php
// seo/schema.php
// Purpose: JSON-LD Structured Data to tell Google this is an Indian Financial Tool

$schemaData = [
    "@context" => "https://schema.org",
    "@type" => "WebApplication",
    "name" => "India Loan EMI Calculator (भारत ऋण कैलकुलेटर)",
    "applicationCategory" => "FinanceApplication",
    "operatingSystem" => "All",
    "browserRequirements" => "Requires JavaScript",
    "url" => "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'],
    
    // Target Audience & Location
    "audience" => [
        "@type" => "Audience",
        "audienceType" => "Loan Seekers in India",
        "geographicArea" => [
            "@type" => "Country",
            "name" => "India",
            "address" => [
                "@type" => "PostalAddress",
                "addressCountry" => "IN"
            ]
        ]
    ],

    // Specific Offer Details
    "offers" => [
        "@type" => "Offer",
        "price" => "0",
        "priceCurrency" => "INR",
        "availability" => "https://schema.org/InStock"
    ],

    // Functional Features (SEO Rich Results)
    "featureList" => [
        "Calculate EMI in Indian Rupees (₹)",
        "Support for Home Loan (Section 24 & 80EE tax benefits)",
        "Support for SBI, HDFC, ICICI, Axis Bank Interest Rates",
        "GST calculation on processing fees",
        "Amortization schedule for Indian Financial Year (Apr-Mar)"
    ],

    // Keywords for Context
    "keywords" => "EMI Calculator India, Home Loan India, Personal Loan Tax Benefits",
    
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