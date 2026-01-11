<?php
// seo/schema.php
// Purpose: JSON-LD for US Real Estate/Finance

$schemaData = [
    "@context" => "https://schema.org",
    "@type" => "MortgageLoan",
    "name" => "US Mortgage Payment Calculator",
    "currency" => "USD",
    "amount" => [
        "@type" => "MonetaryAmount",
        "currency" => "USD"
    ],
    
    // US Specific Loan Types
    "loanType" => "Fixed-rate mortgage, FHA, VA",
    
    "audience" => [
        "@type" => "Audience",
        "audienceType" => "Home Buyers in USA"
    ],

    // Key Features for Rich Snippets
    "featureList" => [
        "Calculate Monthly P&I (Principal & Interest)",
        "Includes Property Tax Estimation",
        "Includes Homeowners Insurance (HOI)",
        "Includes PMI (Private Mortgage Insurance) logic",
        "Includes HOA (Home Owners Association) fees",
        "30-Year and 15-Year Fixed Options"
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