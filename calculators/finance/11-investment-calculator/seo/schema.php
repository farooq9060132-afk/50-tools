<?php
echo '<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "FinancialProduct",
    "name": "Investment Calculator",
    "description": "Comprehensive investment calculator with 4 tools: end amount, return rate, starting amount, and investment length. Calculate compound interest, contributions, and growth with detailed schedules and visualizations.",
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
        "End Amount Calculation",
        "Return Rate Calculation",
        "Starting Amount Calculation",
        "Investment Length Calculation",
        "Compound Interest Calculations",
        "Contribution Tracking",
        "Visual Charts and Graphs",
        "Detailed Annual Schedules"
    ]
}
</script>';
?>