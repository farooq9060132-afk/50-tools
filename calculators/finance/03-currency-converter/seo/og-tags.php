<?php
// seo/og-tags.php
// Purpose: Social Media Cards for sharing (WhatsApp, Facebook, Twitter)

$current_url = "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
$site_name = "Finance Tools Global"; // Replace with your site name
?>

<meta property="og:type" content="website">
<meta property="og:url" content="<?php echo $current_url; ?>">
<meta property="og:site_name" content="<?php echo $site_name; ?>">
<meta property="og:locale" content="en_US">

<meta property="og:title" content="💱 Live Currency Converter | Check Rates Instantly">
<meta property="og:description" content="Traveling or sending money? Convert USD, EUR, INR, GBP, and more with our free real-time calculator. Accurate market rates.">

<meta property="og:image" content="https://<?php echo $_SERVER['HTTP_HOST']; ?>/assets/images/currency-converter-share.jpg">
<meta property="og:image:alt" content="Currency exchange rate calculator interface">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="Free Currency Converter (Live Rates)">
<meta name="twitter:description" content="Convert 150+ currencies instantly. Real-time FX rates for travelers and businesses.">