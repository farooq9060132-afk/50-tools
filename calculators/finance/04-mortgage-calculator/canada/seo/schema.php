<?php
// seo/schema.php
// Purpose: JSON-LD for Canada Real Estate (CAD Currency)

$schemaData = [
    "@context" => "https://schema.org",
    "@type" => "MortgageLoan",
    "name" => "Canada Mortgage Payment Calculator",
    "currency" => "CAD",
    "amount" => [
        "@type" => "MonetaryAmount",
        "currency" => "CAD"
    ],
    
    // Canada Specific Loan Types
    "loanType" => "Fixed Rate, Variable Rate, High-Ratio Mortgage",
    
    "audience" => [
        "@type" => "Audience",
        "audienceType" => "Home Buyers in Canada"
    ],

    // Key Features for Rich Snippets
    "featureList" => [
        "Calculate Monthly Payments in CAD ($)",
        "CMHC Default Insurance Calculation (<20% Down)",
        "Mortgage Stress Test (Qualifying Rate)",
        "Land Transfer Tax Estimates",
        "Semi-Annual Compounding (Canadian Standard)",
        "Amortization up to 30 Years"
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