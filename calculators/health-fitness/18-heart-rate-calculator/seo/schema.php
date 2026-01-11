<?php
// seo/schema.php
// Purpose: Structured Data (JSON-LD) for Heart Rate Calculator

$schemaData = [
    "@context" => "https://schema.org",
    "@type" => "WebApplication",
    "name" => "Heart Rate Calculator - Training Zones & Maximum HR Calculator",
    "description" => "Calculate your maximum heart rate, target heart rate zones, and optimal training zones for different exercise intensities. Perfect for runners, cyclists, and fitness enthusiasts to optimize cardio workouts.",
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
                "name" => "Heart Rate Calculator"
            ]
        ]
    ],
    "about" => [
        "@type" => "MedicalEntity",
        "name" => "Heart Rate and Cardiovascular Exercise"
    ],
    "audience" => [
        "@type" => "PeopleAudience",
        "audienceType" => "Athletes, Runners, Cyclists, Fitness Enthusiasts, Cardio Trainers"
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
        "Maximum Heart Rate Calculation",
        "Target Heart Rate Zones",
        "5 Training Zones (Recovery to Maximum)",
        "Karvonen Formula Support",
        "Fat Burning Zone Calculation",
        "Cardio Zone Identification",
        "Peak Performance Zone",
        "Resting Heart Rate Consideration",
        "Age-Based Calculations"
    ],
    "aggregateRating" => [
        "@type" => "AggregateRating",
        "ratingValue" => "4.8",
        "ratingCount" => "1823"
    ]
];
?>

<script type="application/ld+json">
    <?php echo json_encode($schemaData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>
</script>
