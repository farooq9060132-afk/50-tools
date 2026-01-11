<?php
// seo/schema.php
// Purpose: JSON-LD for India Real Estate (INR Currency)

$schemaData = [
    "@context" => "https://schema.org",
    "@type" => "MortgageLoan",
    "name" => "India Home Loan EMI Calculator",
    "currency" => "INR",
    "amount" => [
        "@type" => "MonetaryAmount",
        "currency" => "INR"
    ],
    
    // India Specific Loan Types
    "loanType" => "Home Loan, Plot Loan, Home Improvement Loan",
    
    "audience" => [
        "@type" => "Audience",
        "audienceType" => "Home Buyers in India"
    ],

    // Key Features for Rich Snippets
    "featureList" => [
        "Calculate Monthly EMI in Rupees (₹)",
        "Amortization Schedule (Principal vs Interest)",
        "Processing Fee & GST Calculation",
        "Support for Floating & Fixed Interest Rates",
        "Pre-payment options"
    ],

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