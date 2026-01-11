<?php
// seo/og-tags.php
// Purpose: Social Media Sharing Cards for Medication Calculator

$current_url = "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
$site_name = "HealthCare & Medical Tools";
?>

<meta property="og:type" content="website">
<meta property="og:url" content="<?php echo $current_url; ?>">
<meta property="og:site_name" content="<?php echo $site_name; ?>">
<meta property="og:locale" content="en_US">

<meta property="og:title" content="💊 Medication Dosage Calculator | Accurate Drug Dose by Weight">
<meta property="og:description" content="Calculate precise medication dosages for patients. Free medical calculator for healthcare professionals. Weight-based dosing, BSA calculations, and pediatric doses!">

<meta property="og:image" content="https://<?php echo $_SERVER['HTTP_HOST']; ?>/assets/images/medication-calculator-share.jpg">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="Medication Dosage Calculator - Medical Tool">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="💊 Medication Calculator | Drug Dosage by Weight">
<meta name="twitter:description" content="Calculate accurate medication doses for patients. Free tool for nurses and healthcare professionals. Weight-based dosing made easy!">
<meta name="twitter:image" content="https://<?php echo $_SERVER['HTTP_HOST']; ?>/assets/images/medication-calculator-share.jpg">
