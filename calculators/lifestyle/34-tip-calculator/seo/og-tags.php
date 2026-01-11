<?php
// seo/og-tags.php
// Purpose: Social Media Sharing Cards for Tip Calculator

$current_url = "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
$site_name = "Calculator Tools";
?>

<meta property="og:type" content="website">
<meta property="og:url" content="<?php echo $current_url; ?>">
<meta property="og:site_name" content="<?php echo $site_name; ?>">
<meta property="og:locale" content="en_US">

<meta property="og:title" content="💵 Tip Calculator | Calculate Tips & Split Bills Easily">
<meta property="og:description" content="Never wonder how much to tip again! Calculate perfect tips for restaurants, delivery, and services. Split bills fairly among friends. Free and easy to use!">

<meta property="og:image" content="https://<?php echo $_SERVER['HTTP_HOST']; ?>/assets/images/tip-calculator-share.jpg">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="💵 Tip Calculator | Easy Tip & Bill Splitter">
<meta name="twitter:description" content="Calculate tips and split bills effortlessly. Free tip calculator for dining out!">
