<?php
// seo/schema.php
// Purpose: JSON-LD for Singapore Real Estate (SGD Currency)

$schemaData = [
    "@context" => "https://schema.org",
    "@type" => "MortgageLoan",
    "name" => "Singapore Mortgage Repayment Calculator",
    "currency" => "SGD",
    "amount" => [
        "@type" => "MonetaryAmount",
        "currency" => "SGD"
    ],
    
    // Singapore Specific Loan Types
    "loanType" => "HDB Concessionary Loan, Bank Loan (Fixed/Floating)",
    
    "audience" => [
        "@type" => "Audience",
        "audienceType" => "Home Buyers in Singapore (HDB & Private)"
    ],

    // Key Features for Rich Snippets
    "featureList" => [
        "Calculate Monthly Repayments in SGD ($)",
        "Compare HDB vs Bank Loan Options",
        "Buyer's Stamp Duty (BSD) Calculation",
        "Additional Buyer's Stamp Duty (ABSD) Estimation",
        "TDSR (Total Debt Servicing Ratio) Check",
        "MSR (Mortgage Servicing Ratio) Check for HDB"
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