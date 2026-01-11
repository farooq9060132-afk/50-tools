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

<meta property="og:title" content="🚗 Auto Loan Calculator | Monthly Car Payment">
<meta property="og:description" content="Buying a new car? Calculate your monthly payment, interest, and tax instantly.">

<meta property="og:image" content="https://<?php echo $_SERVER['HTTP_HOST']; ?>/assets/images/auto-loan-calculator-share.jpg">
<meta name="twitter:card" content="summary_large_image">