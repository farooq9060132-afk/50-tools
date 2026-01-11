<?php
// seo/og-tags.php
// Purpose: Social Media Sharing Cards for Macro Calculator

$current_url = "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
$site_name = "HealthCare & Fitness Tools";
?>

<meta property="og:type" content="website">
<meta property="og:url" content="<?php echo $current_url; ?>">
<meta property="og:site_name" content="<?php echo $site_name; ?>">
<meta property="og:locale" content="en_US">

<meta property="og:title" content="🥗 Macro Calculator | Calculate Your Perfect Protein, Carbs & Fats">
<meta property="og:description" content="Reach your fitness goals faster! Calculate personalized macronutrient targets for weight loss, muscle gain, or maintenance. Free IIFYM macro calculator with meal planning tips!">

<meta property="og:image" content="https://<?php echo $_SERVER['HTTP_HOST']; ?>/assets/images/macro-calculator-share.jpg">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="Macro Calculator - Protein, Carbs, Fat Calculator">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="🥗 Macro Calculator | Find Your Perfect Macros">
<meta name="twitter:description" content="Calculate your ideal protein, carbs, and fats for any fitness goal. Free macronutrient calculator with personalized recommendations!">
<meta name="twitter:image" content="https://<?php echo $_SERVER['HTTP_HOST']; ?>/assets/images/macro-calculator-share.jpg">
