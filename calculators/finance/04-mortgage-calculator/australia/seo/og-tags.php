<?php
// seo/og-tags.php
// Purpose: Social Media Cards for Australia (WhatsApp/Facebook)

$current_url = "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
$site_name = "AU Property Tools";
?>

<meta property="og:type" content="website">
<meta property="og:url" content="<?php echo $current_url; ?>">
<meta property="og:site_name" content="<?php echo $site_name; ?>">
<meta property="og:locale" content="en_AU">

<meta property="og:title" content="🇦🇺 Australia Mortgage Calculator (Stamp Duty & LMI)">
<meta property="og:description" content="Buying in Sydney, Melbourne, or Brisbane? Calculate Stamp Duty, LMI, and Fortnightly Repayments instantly. Accurate AUD calculations.">

<meta property="og:image" content="https://<?php echo $_SERVER['HTTP_HOST']; ?>/assets/images/au-mortgage-share.jpg">
<meta name="twitter:card" content="summary_large_image">