<?php
// seo/og-tags.php
// Purpose: Social Media Cards for India (WhatsApp/Facebook)

$current_url = "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
$site_name = "India Finance Tools";
?>

<meta property="og:type" content="website">
<meta property="og:url" content="<?php echo $current_url; ?>">
<meta property="og:site_name" content="<?php echo $site_name; ?>">
<meta property="og:locale" content="en_IN">

<meta property="og:title" content="🇮🇳 India Home Loan EMI Calculator (₹)">
<meta property="og:description" content="Planning to buy a house in India? Calculate your exact monthly EMI, Interest, and Processing Fees. Supports SBI, HDFC, ICICI rates.">

<meta property="og:image" content="https://<?php echo $_SERVER['HTTP_HOST']; ?>/assets/images/india-mortgage-share.jpg">
<meta name="twitter:card" content="summary_large_image">
