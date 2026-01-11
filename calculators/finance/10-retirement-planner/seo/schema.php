<?php
// seo/schema.php
// Purpose: JSON-LD for Financial Planning Tools

$schemaData = [
    "@context" => "https://schema.org",
    "@type" => "FinancialProduct",
    "name" => "Retirement Savings Planner",
    "description" => "A tool to project retirement savings and estimated monthly income based on current contributions and interest rates.",
    "brand" => [
        "@type" => "Brand",
        "name" => "Your Business Name"
    ],
    "audience" => [
        "@type" => "Audience",
        "audienceType" => "Investors, Employees, Planners"
    ],
    "featureList" => [
        "Calculate Total Retirement Corpus",
        "Estimate Monthly Retirement Income (4% Rule)",
        "Visualize Principal vs Interest Growth",
        "Adjustable Retirement Age",
        "Inflation-adjusted projections (implicit)"
    ]
];
?>

<script type="application/ld+json">
    <?php echo json_encode($schemaData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE); ?>
</script>