<?php
// seo/og-tags.php
// Purpose: Social Media Sharing Cards for Password Generator

$current_url = "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
$site_name = "Calculator Tools";
?>

<meta property="og:type" content="website">
<meta property="og:url" content="<?php echo $current_url; ?>">
<meta property="og:site_name" content="<?php echo $site_name; ?>">
<meta property="og:locale" content="en_US">

<meta property="og:title" content="🔐 Password Generator | Create Strong Random Passwords">
<meta property="og:description" content="Generate secure passwords instantly! Free password generator with customizable options. Create strong, random passwords for ultimate security.">

<meta property="og:image" content="https://<?php echo $_SERVER['HTTP_HOST']; ?>/assets/images/password-generator-share.jpg">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="🔐 Password Generator | Strong Password Creator">
<meta name="twitter:description" content="Create strong, secure passwords instantly. Free password generator online!">
