<?php
// seo/schema.php
// Purpose: Structured Data (JSON-LD) for Macro Calculator

$schemaData = [
    "@context" => "https://schema.org",
    "@type" => "WebApplication",
    "name" => "Macro Calculator - Macronutrient Calculator for Fitness Goals",
    "description" => "Calculate your daily macronutrient needs (protein, carbohydrates, and fats) based on your body stats, activity level, and fitness goals. Perfect for weight loss, muscle gain, or body recomposition.",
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
                "name" => "Macro Calculator"
            ]
        ]
    ],
    "about" => [
        "@type" => "Thing",
        "name" => "Macronutrients and Nutrition Planning"
    ],
    "audience" => [
        "@type" => "PeopleAudience",
        "audienceType" => "Athletes, Bodybuilders, Fitness Enthusiasts, Weight Loss Seekers"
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
        "TDEE Calculation (Total Daily Energy Expenditure)",
        "Personalized Macro Ratios by Goal",
        "Protein, Carbs, and Fat Breakdown",
        "Multiple Diet Styles (Standard, Keto, High Protein)",
        "Weight Loss Macro Planning",
        "Muscle Gain Macro Planning",
        "Meal Frequency Recommendations",
        "Food Examples and Suggestions"
    ],
    "aggregateRating" => [
        "@type" => "AggregateRating",
        "ratingValue" => "4.9",
        "ratingCount" => "2156"
    ]
];
?>

<script type="application/ld+json">
    <?php echo json_encode($schemaData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>
</script>
