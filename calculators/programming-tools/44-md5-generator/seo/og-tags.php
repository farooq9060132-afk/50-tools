<?php
// seo/og-tags.php
// Purpose: Social Media Sharing Cards for MD5 Generator

$current_url = "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
$site_name = "Calculator Tools";
?>

<meta property="og:type" content="website">
<meta property="og:url" content="<?php echo $current_url; ?>">
<meta property="og:site_name" content="<?php echo $site_name; ?>">
<meta property="og:locale" content="en_US">

<meta property="og:title" content="🔒 MD5 Hash Generator | Create MD5 Hashes Online">
<meta property="og:description" content="Generate MD5 hashes instantly! Free online MD5 generator for text and data verification. Secure hash creation tool.">

<meta property="og:image" content="https://<?php echo $_SERVER['HTTP_HOST']; ?>/assets/images/md5-generator-share.jpg">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="🔒 MD5 Hash Generator | Free Online Tool">
<meta name="twitter:description" content="Generate MD5 hashes instantly. Free MD5 generator online!">
