<?php
// seo/og-tags.php
// Purpose: Social Media Sharing Cards for JSON Formatter

$current_url = "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
$site_name = "Calculator Tools";
?>

<meta property="og:type" content="website">
<meta property="og:url" content="<?php echo $current_url; ?>">
<meta property="og:site_name" content="<?php echo $site_name; ?>">
<meta property="og:locale" content="en_US">

<meta property="og:title" content="📋 JSON Formatter | Beautify & Validate JSON Online">
<meta property="og:description" content="Format and validate JSON instantly! Free JSON formatter with syntax highlighting. Beautify, minify, and validate JSON data online.">

<meta property="og:image" content="https://<?php echo $_SERVER['HTTP_HOST']; ?>/assets/images/json-formatter-share.jpg">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="📋 JSON Formatter | Beautify & Validate JSON">
<meta name="twitter:description" content="Format, validate, and beautify JSON online. Free JSON formatter for developers!">
