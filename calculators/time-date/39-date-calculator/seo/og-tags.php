<?php
// seo/og-tags.php
// Purpose: Social Media Sharing Cards for Date Calculator

$current_url = "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
$site_name = "Calculator Tools";
?>

<meta property="og:type" content="website">
<meta property="og:url" content="<?php echo $current_url; ?>">
<meta property="og:site_name" content="<?php echo $site_name; ?>">
<meta property="og:locale" content="en_US">

<meta property="og:title" content="📅 Date Calculator | Add/Subtract Days & Calculate Date Differences">
<meta property="og:description" content="Calculate dates and date differences instantly! Free date calculator to add/subtract days and find calendar differences.">

<meta property="og:image" content="https://<?php echo $_SERVER['HTTP_HOST']; ?>/assets/images/date-calculator-share.jpg">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="📅 Date Calculator | Calendar Date Arithmetic Tool">
<meta name="twitter:description" content="Calculate dates and date differences instantly. Free date calculator!">
