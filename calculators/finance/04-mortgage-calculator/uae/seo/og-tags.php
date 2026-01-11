<?php
// seo/og-tags.php
// Purpose: Social Media Cards for UAE (WhatsApp/Facebook)

$current_url = "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
$site_name = "UAE Finance Tools";
?>

<meta property="og:type" content="website">
<meta property="og:url" content="<?php echo $current_url; ?>">
<meta property="og:site_name" content="<?php echo $site_name; ?>">
<meta property="og:locale" content="en_AE">

<meta property="og:title" content="🇦🇪 UAE Mortgage Calculator | Calculate DLD & Monthly Pay (AED)">
<meta property="og:description" content="Buying property in Dubai or Abu Dhabi? Calculate your total upfront costs (DLD, Fees) and monthly mortgage payments instantly. For Expats & Nationals.">

<meta property="og:image" content="https://<?php echo $_SERVER['HTTP_HOST']; ?>/assets/images/uae-mortgage-share.jpg">
<meta name="twitter:card" content="summary_large_image">