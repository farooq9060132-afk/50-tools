<?php
// seo/og-tags.php
// Purpose: Social Media Sharing Cards for Password Strength Checker

$current_url = "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
$site_name = "Calculator Tools";
?>

<meta property="og:type" content="website">
<meta property="og:url" content="<?php echo $current_url; ?>">
<meta property="og:site_name" content="<?php echo $site_name; ?>">
<meta property="og:locale" content="en_US">

<meta property="og:title" content="🛡️ Password Strength Checker | Test Password Security">
<meta property="og:description" content="Test your password strength instantly! Free password security checker with detailed analysis and recommendations. Keep your accounts safe!">

<meta property="og:image" content="https://<?php echo $_SERVER['HTTP_HOST']; ?>/assets/images/password-checker-share.jpg">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="🛡️ Password Strength Checker | Security Analyzer">
<meta name="twitter:description" content="Check your password strength instantly. Free password security analyzer!">
