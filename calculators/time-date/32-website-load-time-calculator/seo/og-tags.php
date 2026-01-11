<?php
// seo/og-tags.php
// Purpose: Social Media Sharing Cards for Website Load Time Calculator

$current_url = "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
$site_name = "Calculator Tools";
?>

<meta property="og:type" content="website">
<meta property="og:url" content="<?php echo $current_url; ?>">
<meta property="og:site_name" content="<?php echo $site_name; ?>">
<meta property="og:locale" content="en_US">

<meta property="og:title" content="⏱️ Website Load Time Calculator | Measure Page Speed">
<meta property="og:description" content="Calculate website load time instantly! Free tool to measure page speed and performance. Perfect for web developers and site optimization.">

<meta property="og:image" content="https://<?php echo $_SERVER['HTTP_HOST']; ?>/assets/images/website-speed-calculator-share.jpg">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="⏱️ Website Load Time Calculator | Speed Test Tool">
<meta name="twitter:description" content="Calculate website load time instantly. Free page speed calculator!">
