<?php
// seo/schema.php
// Purpose: JSON-LD for South African Real Estate (ZAR Currency)

$schemaData = [
    "@context" => "https://schema.org",
    "@type" => "MortgageLoan",
    "name" => "South Africa Bond Repayment Calculator",
    "currency" => "ZAR",
    "amount" => [
        "@type" => "MonetaryAmount",
        "currency" => "ZAR"
    ],
    
    "loanType" => "Bond, Home Loan",
    
    "audience" => [
        "@type" => "Audience",
        "audienceType" => "Property Buyers in South Africa"
    ],

    // Key Features for Rich Snippets
    "featureList" => [
        "Calculate Monthly Bond Repayments (R)",
        "Transfer Duty Tax Calculation (SARS Brackets)",
        "Bond Registration Cost Estimation",
        "Attorneys Transfer Fees",
        "Support for 20 and 30 Year Terms"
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