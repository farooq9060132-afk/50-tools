<?php
// seo/og-tags.php
// Purpose: Social Media Sharing Cards for Base64 Converter

$current_url = "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
$site_name = "Calculator Tools";
?>

<meta property="og:type" content="website">
<meta property="og:url" content="<?php echo $current_url; ?>">
<meta property="og:site_name" content="<?php echo $site_name; ?>">
<meta property="og:locale" content="en_US">

<meta property="og:title" content="🔐 Base64 Converter | Encode & Decode Base64 Instantly">
<meta property="og:description" content="Convert text to Base64 and back! Free online Base64 encoder and decoder. Fast, secure, and easy to use.">

<meta property="og:image" content="https://<?php echo $_SERVER['HTTP_HOST']; ?>/assets/images/base64-converter-share.jpg">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="🔐 Base64 Converter | Free Encoder & Decoder">
<meta name="twitter:description" content="Encode and decode Base64 strings instantly. Free online Base64 tool!">
