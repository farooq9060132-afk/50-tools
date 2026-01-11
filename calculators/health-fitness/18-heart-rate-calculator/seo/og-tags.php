<?php
// seo/og-tags.php
// Purpose: Social Media Sharing Cards for Heart Rate Calculator

$current_url = "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
$site_name = "HealthCare & Fitness Tools";
?>

<meta property="og:type" content="website">
<meta property="og:url" content="<?php echo $current_url; ?>">
<meta property="og:site_name" content="<?php echo $site_name; ?>">
<meta property="og:locale" content="en_US">

<meta property="og:title" content="❤️ Heart Rate Calculator | Find Your Perfect Training Zones">
<meta property="og:description" content="Optimize your workouts! Calculate maximum heart rate, target zones for fat burn, cardio, and peak performance. Free heart rate zone calculator with training recommendations!">

<meta property="og:image" content="https://<?php echo $_SERVER['HTTP_HOST']; ?>/assets/images/heart-rate-calculator-share.jpg">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="Heart Rate Calculator - Training Zones">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="❤️ Heart Rate Calculator | Training Zones & Max HR">
<meta name="twitter:description" content="Calculate your personalized heart rate zones for optimal training. Free calculator for runners, cyclists, and fitness enthusiasts!">
<meta name="twitter:image" content="https://<?php echo $_SERVER['HTTP_HOST']; ?>/assets/images/heart-rate-calculator-share.jpg">
