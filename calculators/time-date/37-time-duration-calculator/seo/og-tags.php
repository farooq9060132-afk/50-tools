<?php
// seo/og-tags.php
// Purpose: Social Media Sharing Cards for Time Duration Calculator

$current_url = "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
$site_name = "Calculator Tools";
?>

<meta property="og:type" content="website">
<meta property="og:url" content="<?php echo $current_url; ?>">
<meta property="og:site_name" content="<?php echo $site_name; ?>">
<meta property="og:locale" content="en_US">

<meta property="og:title" content="⏰ Time Duration Calculator | Calculate Time Differences">
<meta property="og:description" content="Calculate time differences instantly! Free time duration calculator to find the difference between two times. Perfect for scheduling.">

<meta property="og:image" content="https://<?php echo $_SERVER['HTTP_HOST']; ?>/assets/images/time-duration-calculator-share.jpg">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="⏰ Time Duration Calculator | Time Difference Tool">
<meta name="twitter:description" content="Calculate time differences instantly. Free time duration calculator!">
