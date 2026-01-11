<?php
// seo/og-tags.php
// Purpose: Social Media Sharing Cards for Age Difference Calculator

$current_url = "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
$site_name = "Calculator Tools";
?>

<meta property="og:type" content="website">
<meta property="og:url" content="<?php echo $current_url; ?>">
<meta property="og:site_name" content="<?php echo $site_name; ?>">
<meta property="og:locale" content="en_US">

<meta property="og:title" content="📅 Age Difference Calculator | Calculate Age Gap Instantly">
<meta property="og:description" content="Find the exact age difference between two people! Calculate age gap in years, months, and days. Free and accurate age comparison tool.">

<meta property="og:image" content="https://<?php echo $_SERVER['HTTP_HOST']; ?>/assets/images/age-difference-calculator-share.jpg">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="📅 Age Difference Calculator | Age Gap Calculator">
<meta name="twitter:description" content="Calculate exact age difference between two people. Free age gap calculator!">
