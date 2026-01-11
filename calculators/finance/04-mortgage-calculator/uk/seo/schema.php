<?php
// seo/og-tags.php
// Purpose: Social Media Cards (UK English)

$current_url = "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
$site_name = "UK Finance Tools";
?>

<meta property="og:type" content="website">
<meta property="og:url" content="<?php echo $current_url; ?>">
<meta property="og:site_name" content="<?php echo $site_name; ?>">
<meta property="og:locale" content="en_GB">

<meta property="og:title" content="🇬🇧 UK Mortgage Calculator (Stamp Duty & Help to Buy)">
<meta property="og:description" content="Buying a home in the UK? Calculate Stamp Duty, Help to Buy, and Monthly Repayments instantly. Supports Buy-to-Let.">

<meta property="og:image" content="https://<?php echo $_SERVER['HTTP_HOST']; ?>/assets/images/uk-mortgage-share.jpg">
<meta name="twitter:card" content="summary_large_image">