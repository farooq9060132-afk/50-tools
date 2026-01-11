<?php
// seo/schema.php
// Purpose: JSON-LD for UAE Real Estate Market (AED Currency)

$schemaData = [
    "@context" => "https://schema.org",
    "@type" => "MortgageLoan",
    "name" => "UAE Mortgage Calculator",
    "currency" => "AED",
    "amount" => [
        "@type" => "MonetaryAmount",
        "currency" => "AED"
    ],
    
    // UAE Specifics
    "loanType" => "Fixed Rate, Variable (EIBOR)",
    
    "audience" => [
        "@type" => "Audience",
        "audienceType" => "Expats and Nationals in UAE"
    ],

    // Key Features for Rich Snippets
    "featureList" => [
        "Calculate Monthly Installments in AED",
        "Dubai Land Department (DLD) Fee Calculation (4%)",
        "Real Estate Trustee Fee Calculation",
        "Mortgage Registration Fees",
        "UAE Central Bank Down Payment Rules (20% vs 15%)",
        "Breakdown of Upfront Buying Costs"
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