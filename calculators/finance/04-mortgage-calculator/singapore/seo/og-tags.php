<?php
// seo/og-tags.php
// Purpose: Social Media Cards for Singapore (WhatsApp/Facebook)

$current_url = "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
$site_name = "SG Property Tools";
?>

<meta property="og:type" content="website">
<meta property="og:url" content="<?php echo $current_url; ?>">
<meta property="og:site_name" content="<?php echo $site_name; ?>">
<meta property="og:locale" content="en_SG">

<meta property="og:title" content="🇸🇬 Singapore Mortgage Calculator | HDB & Private Loans (SGD)">
<meta property="og:description" content="Buying an HDB or Condo in Singapore? Calculate your monthly repayments, BSD, and ABSD instantly. Accurate SGD calculations.">

<meta property="og:image" content="https://<?php echo $_SERVER['HTTP_HOST']; ?>/assets/images/sg-mortgage-share.jpg">
<meta name="twitter:card" content="summary_large_image">