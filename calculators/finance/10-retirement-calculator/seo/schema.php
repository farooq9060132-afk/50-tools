<?php
echo '<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "FinancialProduct",
    "name": "Retirement Calculator",
    "description": "Comprehensive retirement planning tool with 4 calculators: retirement planner, savings goal, withdrawal limit, and longevity calculator. Helps users plan for their financial future with compound interest and inflation considerations.",
    "provider": {
        "@type": "Organization",
        "name": "Calculator Pro"
    },
    "offers": {
        "@type": "Offer",
        "price": "0",
        "priceCurrency": "USD"
    },
    "mainEntityOfPage": {
        "@type": "WebPage",
        "@id": "' . (isset($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'] . '"
    },
    "dateModified": "' . date('Y-m-d') . '",
    "softwareVersion": "2025.1.0",
    "applicationCategory": "FinancialApplication",
    "operatingSystem": "Web Browser",
    "featureList": [
        "Retirement Planning",
        "Savings Goal Calculation",
        "Withdrawal Limit Estimation",
        "Longevity Analysis",
        "Compound Interest Calculations",
        "Inflation Adjustments"
    ]
}
</script>';
?>