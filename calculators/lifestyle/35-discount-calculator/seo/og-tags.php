<?php
// seo/og-tags.php
// Purpose: Social Media Sharing Cards for Discount Calculator

$current_url = "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
$site_name = "Calculator Tools";
?>

<meta property="og:type" content="website">
<meta property="og:url" content="<?php echo $current_url; ?>">
<meta property="og:site_name" content="<?php echo $site_name; ?>">
<meta property="og:locale" content="en_US">

<meta property="og:title" content="🏷️ Discount Calculator | Calculate Sale Prices & Savings">
<meta property="og:description" content="Find out how much you save! Calculate discounts, sale prices, and percentage off instantly. Perfect for smart shopping!">

<meta property="og:image" content="https://<?php echo $_SERVER['HTTP_HOST']; ?>/assets/images/discount-calculator-share.jpg">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="🏷️ Discount Calculator | Sale Price Calculator">
<meta name="twitter:description" content="Calculate discounts and savings instantly. Free discount calculator for smart shopping!">
