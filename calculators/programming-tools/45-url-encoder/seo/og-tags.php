<?php
// seo/og-tags.php
// Purpose: Social Media Sharing Cards for URL Encoder

$current_url = "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
$site_name = "Calculator Tools";
?>

<meta property="og:type" content="website">
<meta property="og:url" content="<?php echo $current_url; ?>">
<meta property="og:site_name" content="<?php echo $site_name; ?>">
<meta property="og:locale" content="en_US">

<meta property="og:title" content="🔗 URL Encoder & Decoder | Encode URLs Online">
<meta property="og:description" content="Encode and decode URLs instantly! Free online URL encoder for safe URL transmission. Convert special characters easily.">

<meta property="og:image" content="https://<?php echo $_SERVER['HTTP_HOST']; ?>/assets/images/url-encoder-share.jpg">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="🔗 URL Encoder & Decoder | Free Online Tool">
<meta name="twitter:description" content="Encode and decode URLs instantly. Free URL encoder online!">
