<?php
// seo/og-tags.php
// Purpose: Social Media Sharing Cards for Code Beautifier

$current_url = "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
$site_name = "Calculator Tools";
?>

<meta property="og:type" content="website">
<meta property="og:url" content="<?php echo $current_url; ?>">
<meta property="og:site_name" content="<?php echo $site_name; ?>">
<meta property="og:locale" content="en_US">

<meta property="og:title" content="💻 Code Beautifier | Format HTML, CSS, JavaScript Online">
<meta property="og:description" content="Beautify and format your code instantly! Free code beautifier for HTML, CSS, and JavaScript. Clean, prettify, and minify code online.">

<meta property="og:image" content="https://<?php echo $_SERVER['HTTP_HOST']; ?>/assets/images/code-beautifier-share.jpg">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="💻 Code Beautifier | Format Code Online">
<meta name="twitter:description" content="Beautify HTML, CSS, JavaScript code instantly. Free code formatter!">
