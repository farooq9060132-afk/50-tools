<?php
// seo/schema.php
// Purpose: JSON-LD for Financial Planning Tools

$schemaData = [
    "@context" => "https://schema.org",
    "@type" => "FinancialProduct",
    "name" => "Smart Monthly Budget Planner",
    "description" => "A tool to categorize income and expenses, visualizing financial health using the 50/30/20 budgeting rule.",
    "brand" => [
        "@type" => "Brand",
        "name" => "Your Business Name"
    ],
    "audience" => [
        "@type" => "Audience",
        "audienceType" => "Households, Individuals"
    ],
    "featureList" => [
        "Income vs Expense Tracking",
        "Needs vs Wants vs Savings Breakdown",
        "Visual Budget Charts",
        "Surplus/Deficit Calculation",
        "Customizable Expense Categories"
    ]
];
?>

<script type="application/ld+json">
    <?php echo json_encode($schemaData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE); ?>
</script>