<?php
$currentUrl = "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
$siteName = "50-toos";
$ogTitle = "Unit Converter - Convert Length, Weight, Temperature & More";
$ogDescription = "Free online unit converter tool. Instantly convert between length, weight, temperature, area, volume, speed, time, and digital storage units. Perfect for engineering, science, cooking, and daily use.";
$ogImage = "https://" . $_SERVER['HTTP_HOST'] . "/assets/images/unit-converter-og.jpg"; // Update with actual image path
?>

<!-- Open Graph Meta Tags -->
<meta property="og:title" content="<?php echo htmlspecialchars($ogTitle); ?>">
<meta property="og:description" content="<?php echo htmlspecialchars($ogDescription); ?>">
<meta property="og:type" content="website">
<meta property="og:url" content="<?php echo htmlspecialchars($currentUrl); ?>">
<meta property="og:image" content="<?php echo htmlspecialchars($ogImage); ?>">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="Unit Converter Tool - Convert between different units of measurement">
<meta property="og:site_name" content="<?php echo htmlspecialchars($siteName); ?>">
<meta property="og:locale" content="en_US">

<!-- Twitter Card Meta Tags -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?php echo htmlspecialchars($ogTitle); ?>">
<meta name="twitter:description" content="<?php echo htmlspecialchars($ogDescription); ?>">
<meta name="twitter:image" content="<?php echo htmlspecialchars($ogImage); ?>">
<meta name="twitter:image:alt" content="Unit Converter Tool - Convert between different units of measurement">

<!-- Additional Meta Tags -->
<meta name="robots" content="index, follow">
<meta name="googlebot" content="index, follow">
<meta name="author" content="<?php echo htmlspecialchars($siteName); ?>">
<meta name="generator" content="<?php echo htmlspecialchars($siteName); ?> Unit Converter">
<link rel="canonical" href="<?php echo htmlspecialchars($currentUrl); ?>">