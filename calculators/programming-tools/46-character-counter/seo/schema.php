<?php
// seo/schema.php
// Purpose: Structured Data (JSON-LD) for Character Counter

$schemaData = [
    "@context" => "https://schema.org",
    "@type" => "WebApplication",
    "name" => "Character Counter - Count Words, Letters & Characters Online",
    "description" => "Free online character counter and word counter. Count characters, words, sentences, paragraphs, and get detailed text statistics instantly.",
    "url" => "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'],
    "applicationCategory" => "UtilitiesApplication",
    "operatingSystem" => "Any",
    "offers" => [
        "@type" => "Offer",
        "price" => "0",
        "priceCurrency" => "USD"
    ],
    "featureList" => [
        "Character Counting",
        "Word Counting",
        "Sentence Counting",
        "Reading Time Estimation",
        "Real-time Statistics"
    ]
];
?>

<script type="application/ld+json">
    <?php echo json_encode($schemaData, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES); ?>
</script>
