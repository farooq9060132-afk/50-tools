<?php
// seo/og-tags.php
// Purpose: Social Media Sharing Cards for Water Intake Calculator

$current_url = "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
$site_name = "HealthCare & Wellness Tools";
?>

<meta property="og:type" content="website">
<meta property="og:url" content="<?php echo $current_url; ?>">
<meta property="og:site_name" content="<?php echo $site_name; ?>">
<meta property="og:locale" content="en_US">

<meta property="og:title" content="💧 Water Intake Calculator | Find Your Perfect Hydration Level">
<meta property="og:description" content="Are you drinking enough water? Discover your personalized daily water intake based on your body weight, activity level, and environment. Stay healthy and energized!">

<meta property="og:image" content="https://<?php echo $_SERVER['HTTP_HOST']; ?>/assets/images/water-intake-calculator-share.jpg">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="Water Intake Calculator - Daily Hydration Tracker">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="💧 Water Intake Calculator | Daily Hydration Tracker">
<meta name="twitter:description" content="Calculate how much water you should drink daily. Personalized recommendations based on your weight, activity, and climate. Free hydration calculator!">
<meta name="twitter:image" content="https://<?php echo $_SERVER['HTTP_HOST']; ?>/assets/images/water-intake-calculator-share.jpg">
