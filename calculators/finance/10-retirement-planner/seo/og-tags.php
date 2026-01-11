<?php
// seo/og-tags.php
// Purpose: Social Media Cards

$current_url = "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
$site_name = "Global Finance Tools";
?>

<meta property="og:type" content="website">
<meta property="og:url" content="<?php echo $current_url; ?>">
<meta property="og:site_name" content="<?php echo $site_name; ?>">
<meta property="og:locale" content="en_US">

<meta property="og:title" content="🏖️ Retirement Planner | Secure Your Future">
<meta property="og:description" content="Will you have enough to retire? Use our free professional planner to calculate your nest egg and estimated monthly income.">

<meta property="og:image" content="https://<?php echo $_SERVER['HTTP_HOST']; ?>/assets/images/retirement-calculator-share.jpg">
<meta name="twitter:card" content="summary_large_image">