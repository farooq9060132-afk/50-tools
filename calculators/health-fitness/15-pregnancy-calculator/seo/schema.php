<?php
// seo/schema.php
// Purpose: Structured Data (JSON-LD) for Pregnancy Calculator

$schemaData = [
    "@context" => "https://schema.org",
    "@type" => "MedicalWebPage",
    "name" => "Pregnancy Due Date Calculator & Week-by-Week Tracker",
    "description" => "Calculate your pregnancy due date based on your last menstrual period (LMP). Track your baby's development week-by-week with trimester guidance and important milestones.",
    "url" => "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'],
    "mainEntity" => [
        "@type" => "MedicalCalculator",
        "name" => "Pregnancy Calculator",
        "description" => "A medical tool to estimate pregnancy due date and gestational age based on the first day of the last menstrual period.",
        "medicalSpecialty" => "Obstetrics and Gynecology"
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
                "name" => "Pregnancy Calculator"
            ]
        ]
    ],
    "about" => [
        "@type" => "MedicalCondition",
        "name" => "Pregnancy"
    ],
    "audience" => [
        "@type" => "PeopleAudience",
        "audienceType" => "Pregnant Women, Expecting Mothers, Healthcare Providers"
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
        "Due Date Calculation based on LMP",
        "Week-by-Week Pregnancy Progress",
        "Trimester Identification",
        "Baby Development Milestones",
        "Pregnancy Timeline Visualization",
        "Conception Date Estimation"
    ]
];
?>

<script type="application/ld+json">
    <?php echo json_encode($schemaData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>
</script>
