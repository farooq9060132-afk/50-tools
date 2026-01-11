<?php
// seo/og-tags.php
// Purpose: Social Media Cards

$current_url = "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
$site_name = "Global Finance Tools";
?>

<meta property="og:type" content="website">
<meta property="og:url" content="<?php echo $current_url; ?>">
<meta property="og:site_name" content="<?php echo $site_name; ?>">
<meta property="og:locale" content="en_US">

<meta property="og:title" content="📊 Smart Budget Planner | Track Your Spending">
<meta property="og:description" content="Are you spending too much on wants? Use our free 50/30/20 rule calculator to balance your monthly budget instantly.">

<meta property="og:image" content="https://<?php echo $_SERVER['HTTP_HOST']; ?>/assets/images/budget-planner-share.jpg">
<meta name="twitter:card" content="summary_large_image">