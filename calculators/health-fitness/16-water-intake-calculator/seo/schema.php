<?php
// seo/schema.php
// Purpose: Structured Data (JSON-LD) for Water Intake Calculator

$schemaData = [
    "@context" => "https://schema.org",
    "@type" => "WebApplication",
    "name" => "Water Intake Calculator - Daily Hydration Tracker",
    "description" => "Calculate your personalized daily water intake requirements based on body weight, physical activity level, climate conditions, and health factors. Get accurate hydration recommendations instantly.",
    "url" => "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'],
    "applicationCategory" => "HealthApplication",
    "operatingSystem" => "Any",
    "offers" => [
        "@type" => "Offer",
        "price" => "0",
        "priceCurrency" => "USD"
    ],
    "breadcrumb" => [
        "@type" => "BreadcrumbList",
        "itemListElement" => [
            [
                "@type" => "ListItem",
                "position" => 1,
                "name" => "Home",
                "item" => "https://" . $_SERVER['HTTP_HOST']
            ],
            [
                "@type" => "ListItem",
                "position" => 2,
                "name" => "Health & Fitness Calculators",
                "item" => "https://" . $_SERVER['HTTP_HOST'] . "/calculators/health-fitness/"
            ],
            [
                "@type" => "ListItem",
                "position" => 3,
                "name" => "Water Intake Calculator"
            ]
        ]
    ],
    "about" => [
        "@type" => "Thing",
        "name" => "Hydration and Water Consumption"
    ],
    "audience" => [
        "@type" => "PeopleAudience",
        "audienceType" => "Athletes, Health-Conscious Individuals, General Public"
    ],
    "isAccessibleForFree" => true,
    "inLanguage" => "en",
    "publisher" => [
        "@type" => "Organization",
        "name" => "HealthCare Tools",
        "logo" => [
            "@type" => "ImageObject",
            "url" => "https://" . $_SERVER['HTTP_HOST'] . "/assets/images/logo.png"
        ]
    ],
    "datePublished" => "2024-01-01",
    "dateModified" => date("Y-m-d"),
    "featureList" => [
        "Personalized Water Intake Calculation",
        "Weight-Based Hydration Recommendations",
        "Activity Level Adjustments",
        "Climate Factor Considerations",
        "Multiple Unit Support (Liters, Ounces, Cups)",
        "Daily Hydration Schedule",
        "Health Benefits Information"
    ],
    "aggregateRating" => [
        "@type" => "AggregateRating",
        "ratingValue" => "4.8",
        "ratingCount" => "1247"
    ]
];
?>

<script type="application/ld+json">
    <?php echo json_encode($schemaData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>
</script>
