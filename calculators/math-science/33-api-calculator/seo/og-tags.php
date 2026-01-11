<?php
// seo/og-tags.php
// Purpose: Social Media Sharing Cards for API Calculator

$current_url = "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
$site_name = "Calculator Tools";
?>

<meta property="og:type" content="website">
<meta property="og:url" content="<?php echo $current_url; ?>">
<meta property="og:site_name" content="<?php echo $site_name; ?>">
<meta property="og:locale" content="en_US">

<meta property="og:title" content="🔢 API Calculator | Math Expression Evaluator & REST API">
<meta property="og:description" content="Powerful online calculator API for developers. Evaluate mathematical expressions instantly. Free RESTful API for math calculations!">

<meta property="og:image" content="https://<?php echo $_SERVER['HTTP_HOST']; ?>/assets/images/api-calculator-share.jpg">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="🔢 API Calculator | Math Expression Evaluator">
<meta name="twitter:description" content="Free calculator API for developers. Evaluate math expressions instantly!">
