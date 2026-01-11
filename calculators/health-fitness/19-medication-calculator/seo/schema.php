<?php
// seo/schema.php
// Purpose: Structured Data (JSON-LD) for Medication Calculator

$schemaData = [
    "@context" => "https://schema.org",
    "@type" => "MedicalWebPage",
    "name" => "Medication Dosage Calculator - Drug Dose Calculator by Weight",
    "description" => "Calculate accurate medication dosages based on patient weight, age, and body surface area. Professional medical calculator for nurses, doctors, and healthcare providers. Supports pediatric and adult dose calculations.",
    "url" => "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'],
    "mainEntity" => [
        "@type" => "MedicalCalculator",
        "name" => "Medication Dosage Calculator",
        "description" => "A medical tool to calculate precise drug dosages based on patient parameters.",
        "medicalSpecialty" => ["Pharmacology", "Nursing", "Pediatrics"]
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
                "name" => "Medication Calculator"
            ]
        ]
    ],
    "audience" => [
        "@type" => "MedicalAudience",
        "audienceType" => "Nurses, Doctors, Pharmacists, Healthcare Professionals"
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
        "Weight-Based Dosage Calculation",
        "Body Surface Area (BSA) Calculator",
        "Pediatric Dose Calculations",
        "Adult Dose Calculations",
        "Multiple Unit Support (mg, mcg, mL)",
        "Dosing Frequency Calculator",
        "IV Drip Rate Calculator",
        "Safety Range Verification"
    ],
    "medicalAudience" => [
        "@type" => "MedicalAudience",
        "audienceType" => "Healthcare Professional"
    ]
];
?>

<script type="application/ld+json">
    <?php echo json_encode($schemaData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>
</script>
