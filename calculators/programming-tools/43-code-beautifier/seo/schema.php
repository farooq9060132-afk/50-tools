<?php
// seo/schema.php
// Purpose: Structured Data (JSON-LD) for Code Beautifier

$schemaData = [
    "@context" => "https://schema.org",
    "@type" => "WebApplication",
    "name" => "Code Beautifier - Format HTML, CSS, JavaScript Online",
    "description" => "Free online code beautifier and formatter. Beautify, minify, and format HTML, CSS, and JavaScript code with syntax highlighting and indentation options.",
    "url" => "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'],
    "applicationCategory" => "DeveloperApplication",
    "operatingSystem" => "Any",
    "offers" => [
        "@type" => "Offer",
        "price" => "0",
        "priceCurrency" => "USD"
    ],
    "featureList" => [
        "HTML Formatting",
        "CSS Beautification",
        "JavaScript Formatting",
        "Code Minification",
        "Syntax Highlighting"
    ]
];
?>

<script type="application/ld+json">
    <?php echo json_encode($schemaData, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES); ?>
</script>
