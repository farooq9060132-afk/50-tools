<?php
// seo/schema.php
// Purpose: JSON-LD for Australia Real Estate (AUD Currency)

$schemaData = [
    "@context" => "https://schema.org",
    "@type" => "MortgageLoan",
    "name" => "Australia Home Loan Calculator",
    "currency" => "AUD",
    "amount" => [
        "@type" => "MonetaryAmount",
        "currency" => "AUD"
    ],
    
    // Australia Specific Loan Types
    "loanType" => "Variable Rate, Fixed Rate, Interest Only",
    
    "audience" => [
        "@type" => "Audience",
        "audienceType" => "Home Buyers in Australia"
    ],

    // Key Features for Rich Snippets
    "featureList" => [
        "Calculate Repayments in AUD ($)",
        "Stamp Duty Calculation (All States: NSW, VIC, QLD, WA, SA)",
        "LMI (Lenders Mortgage Insurance) Estimation",
        "Weekly & Fortnightly Repayment Options",
        "Offset Account Savings Calculator"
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