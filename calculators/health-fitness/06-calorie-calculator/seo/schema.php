<?php
// seo/schema.php
// Purpose: JSON-LD for Auto Finance

$schemaData = [
    "@context" => "https://schema.org",
    "@type" => "FinancialProduct",
    "name" => "Auto Loan Payment Calculator",
    "description" => "A tool to calculate monthly car loan payments including tax, trade-in, and interest.",
    "brand" => [
        "@type" => "Brand",
        "name" => "Your Business Name"
    ],
    "audience" => [
        "@type" => "Audience",
        "audienceType" => "Car Buyers"
    ],
    "featureList" => [
        "Trade-in Value Deduction",
        "Sales Tax Calculation",
        "Monthly Payment Estimation",
        "Total Interest Cost",
        "Loan Term Adjustment (Months)"
    ]
];
?>

<script type="application/ld+json">
    <?php echo json_encode($schemaData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE); ?>
</script>