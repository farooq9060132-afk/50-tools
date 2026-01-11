<?php
// seo/og-tags.php
// Purpose: Social Media Cards for Canada (WhatsApp/Facebook)

$current_url = "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
$site_name = "Canada Property Tools";
?>

<meta property="og:type" content="website">
<meta property="og:url" content="<?php echo $current_url; ?>">
<meta property="og:site_name" content="<?php echo $site_name; ?>">
<meta property="og:locale" content="en_CA">
<meta property="og:locale:alternate" content="fr_CA">

<meta property="og:title" content="🇨🇦 Canada Mortgage Calculator (Stress Test & CMHC)">
<meta property="og:description" content="Buying a home in Toronto or Vancouver? Calculate your monthly payment, CMHC insurance, and see if you pass the Stress Test.">

<meta property="og:image" content="https://<?php echo $_SERVER['HTTP_HOST']; ?>/assets/images/canada-mortgage-share.jpg">
<meta name="twitter:card" content="summary_large_image">