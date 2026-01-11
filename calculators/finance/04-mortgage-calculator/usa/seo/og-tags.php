<?php
// seo/og-tags.php
// Purpose: Social Media Cards (US English)

$current_url = "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
$site_name = "US Finance Tools";
?>

<meta property="og:type" content="website">
<meta property="og:url" content="<?php echo $current_url; ?>">
<meta property="og:site_name" content="<?php echo $site_name; ?>">
<meta property="og:locale" content="en_US">

<meta property="og:title" content="🇺🇸 US Mortgage Calculator (Includes Taxes & HOA)">
<meta property="og:description" content="Buying a home in the US? Calculate your total monthly payment including Tax, Insurance, PMI, and HOA fees. Free & Instant.">

<meta property="og:image" content="https://<?php echo $_SERVER['HTTP_HOST']; ?>/assets/images/us-mortgage-share.jpg">
<meta name="twitter:card" content="summary_large_image">