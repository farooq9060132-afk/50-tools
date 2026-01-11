<?php
// seo/og-tags.php
// Purpose: Social Media Sharing Cards for Regex Tester

$current_url = "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
$site_name = "Calculator Tools";
?>

<meta property="og:type" content="website">
<meta property="og:url" content="<?php echo $current_url; ?>">
<meta property="og:site_name" content="<?php echo $site_name; ?>">
<meta property="og:locale" content="en_US">

<meta property="og:title" content="🔍 Regex Tester | Test Regular Expressions Online">
<meta property="og:description" content="Test regular expressions instantly! Free regex tester with match highlighting and explanations. Debug and validate regex patterns online.">

<meta property="og:image" content="https://<?php echo $_SERVER['HTTP_HOST']; ?>/assets/images/regex-tester-share.jpg">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="🔍 Regex Tester | Regular Expression Tester">
<meta name="twitter:description" content="Test and validate regex patterns instantly. Free online regex tester!">
