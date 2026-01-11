<?php
// seo/og-tags.php
// Purpose: Social Media Sharing Cards for Pregnancy Calculator

$current_url = "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
$site_name = "HealthCare & Pregnancy Tools";
?>

<meta property="og:type" content="website">
<meta property="og:url" content="<?php echo $current_url; ?>">
<meta property="og:site_name" content="<?php echo $site_name; ?>">
<meta property="og:locale" content="en_US">

<meta property="og:title" content="🤰 Pregnancy Calculator | Track Your Baby's Journey Week-by-Week">
<meta property="og:description" content="Expecting a miracle? Calculate your due date, discover your baby's development milestones, and get trimester-wise guidance. Free, accurate, and trusted by millions of moms!">

<meta property="og:image" content="https://<?php echo $_SERVER['HTTP_HOST']; ?>/assets/images/pregnancy-calculator-share.jpg">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="Pregnancy Due Date Calculator - Track Your Baby's Growth">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="🤰 Pregnancy Calculator | Free Due Date & Baby Tracker">
<meta name="twitter:description" content="Find out when your baby will arrive! Track pregnancy weeks, trimester progress, and baby development. Simple, accurate, and free.">
<meta name="twitter:image" content="https://<?php echo $_SERVER['HTTP_HOST']; ?>/assets/images/pregnancy-calculator-share.jpg">
