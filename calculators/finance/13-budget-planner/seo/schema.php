<?php
// Budget Planner Schema Markup
$schemaData = [
    "@context" => "https://schema.org",
    "@type" => "SoftwareApplication",
    "name" => "Budget Planner",
    "description" => "Calculate and manage your personal budget with our free online budget planner. Track income, expenses, and visualize your financial situation with interactive charts.",
    "applicationCategory" => "FinanceApplication",
    "operatingSystem" => "Web Browser",
    "offers" => [
        "@type" => "Offer",
        "price" => "0",
        "priceCurrency" => "USD"
    ],
    "creator" => [
        "@type" => "Organization",
        "name" => "Calculator Site"
    ],
    "datePublished" => "2023-01-01",
    "dateModified" => date('Y-m-d'),
    "featureList" => [
        "Multi-step budget input wizard",
        "Income and expense tracking",
        "Interactive charts visualization",
        "Net disposable income calculation",
        "Multiple frequency options (weekly, monthly, etc.)"
    ],
    "softwareVersion" => "1.0"
];

echo '<script type="application/ld+json">' . json_encode($schemaData, JSON_UNESCAPED_SLASHES) . '</script>';
?>