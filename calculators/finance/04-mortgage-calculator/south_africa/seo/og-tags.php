<?php
// seo/og-tags.php
// Purpose: Social Media Cards for SA (WhatsApp/Facebook)

$current_url = "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
$site_name = "SA Property Tools";
?>

<meta property="og:type" content="website">
<meta property="og:url" content="<?php echo $current_url; ?>">
<meta property="og:site_name" content="<?php echo $site_name; ?>">
<meta property="og:locale" content="en_ZA">

<meta property="og:title" content="🇿🇦 Bond Calculator South Africa (Repayments & Costs)">
<meta property="og:description" content="Buying a house in SA? Calculate your monthly bond repayment and Transfer Duty fees instantly. Accurate ZAR calculations.">

<meta property="og:image" content="https://<?php echo $_SERVER['HTTP_HOST']; ?>/assets/images/sa-bond-share.jpg">
<meta name="twitter:card" content="summary_large_image">