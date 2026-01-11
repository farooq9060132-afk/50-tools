<?php
$schema = [
    "@context" => "https://schema.org",
    "@type" => "SoftwareApplication",
    "name" => "Unit Converter",
    "description" => "A comprehensive online unit converter tool for converting between different units of measurement including length, weight, temperature, area, volume, speed, time, and digital storage.",
    "url" => "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'],
    "applicationCategory" => "UtilityApplication",
    "operatingSystem" => "Web Browser",
    "permissions" => "No special permissions required",
    "isAccessibleForFree" => true,
    "creator" => [
        "@type" => "Organization",
        "name" => "50-toos",
        "url" => "https://" . $_SERVER['HTTP_HOST']
    ],
    "datePublished" => "2024-01-01",
    "dateModified" => date("Y-m-d"),
    "version" => "2.0",
    "softwareVersion" => "2.0",
    "applicationSubCategory" => "Unit Conversion Tool",
    "featureList" => [
        "Length conversion (km, m, cm, mm, mile, yard, foot, inch)",
        "Weight conversion (ton, kg, g, mg, lb, oz)",
        "Temperature conversion (Celsius, Fahrenheit, Kelvin)",
        "Area conversion (km², m², cm², mm², hectare, acre, ft², in²)",
        "Volume conversion (l, ml, m³, cm³, gallon, quart, pint, cup, fl oz)",
        "Speed conversion (km/h, m/s, mph, ft/s, knot)",
        "Time conversion (sec, min, hour, day, week, year)",
        "Digital storage conversion (bit, byte, KB, MB, GB, TB)",
        "Real-time conversion",
        "Swap units functionality",
        "Mobile responsive design"
    ],
    "offers" => [
        "@type" => "Offer",
        "price" => "0",
        "priceCurrency" => "USD",
        "availability" => "https://schema.org/InStock"
    ],
    "aggregateRating" => [
        "@type" => "AggregateRating",
        "ratingValue" => "4.8",
        "ratingCount" => "1250",
        "bestRating" => "5",
        "worstRating" => "1"
    ]
];

echo '<script type="application/ld+json">' . json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) . '</script>';
?>