<?php
// seo/og-tags.php
// Purpose: Social Media Cards (WhatsApp/Facebook)

$current_url = "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
$site_name = "Global Finance Tools";
?>

<meta property="og:type" content="website">
<meta property="og:url" content="<?php echo $current_url; ?>">
<meta property="og:site_name" content="<?php echo $site_name; ?>">
<meta property="og:locale" content="en_US">

<meta property="og:title" content="📈 Compound Interest Calculator | See Your Money Grow">
<meta property="og:description" content="The 8th Wonder of the World. Calculate how much your savings will be worth in 10, 20, or 30 years with our free Compound Interest tool.">

<meta property="og:image" content="https://<?php echo $_SERVER['HTTP_HOST']; ?>/assets/images/compound-interest-share.jpg">
<meta name="twitter:card" content="summary_large_image">