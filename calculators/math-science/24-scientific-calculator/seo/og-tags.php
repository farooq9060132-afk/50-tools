<?php
// seo/og-tags.php
// Purpose: Social Media Sharing Cards for Scientific Calculator

$current_url = "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
$site_name = "Calculator Tools";
?>

<meta property="og:type" content="website">
<meta property="og:url" content="<?php echo $current_url; ?>">
<meta property="og:site_name" content="<?php echo $site_name; ?>">
<meta property="og:locale" content="en_US">

<meta property="og:title" content="🔬 Scientific Calculator | Free Advanced Math Calculator Online">
<meta property="og:description" content="Powerful online scientific calculator with trigonometric functions, logarithms, and advanced operations. Free for students and professionals!">

<meta property="og:image" content="https://<?php echo $_SERVER['HTTP_HOST']; ?>/assets/images/scientific-calculator-share.jpg">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="🔬 Scientific Calculator | Advanced Math Calculator">
<meta name="twitter:description" content="Free online scientific calculator with advanced math functions. Perfect for students!">
