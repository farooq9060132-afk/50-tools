<?php
// seo/og-tags.php
// Purpose: Social Media Cards for Pakistan (WhatsApp/Facebook)

$current_url = "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
$site_name = "PK Property Tools";
?>

<meta property="og:type" content="website">
<meta property="og:url" content="<?php echo $current_url; ?>">
<meta property="og:site_name" content="<?php echo $site_name; ?>">
<meta property="og:locale" content="en_PK">

<meta property="og:title" content="🇵🇰 Pakistan Home Loan Calculator (Installments & Taxes)">
<meta property="og:description" content="Buying a house in Lahore, Karachi, or Islamabad? Calculate your monthly installment and government taxes (CVT/Stamp Duty) instantly.">

<meta property="og:image" content="https://<?php echo $_SERVER['HTTP_HOST']; ?>/assets/images/pk-mortgage-share.jpg">
<meta name="twitter:card" content="summary_large_image">