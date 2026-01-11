<?php
// seo/og-tags.php
// Purpose: Social Media Sharing Cards for Character Counter

$current_url = "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
$site_name = "Calculator Tools";
?>

<meta property="og:type" content="website">
<meta property="og:url" content="<?php echo $current_url; ?>">
<meta property="og:site_name" content="<?php echo $site_name; ?>">
<meta property="og:locale" content="en_US">

<meta property="og:title" content="📝 Character Counter | Count Words & Characters Online">
<meta property="og:description" content="Count characters, words, sentences instantly! Free online character counter with detailed text analysis for writers and students.">

<meta property="og:image" content="https://<?php echo $_SERVER['HTTP_HOST']; ?>/assets/images/character-counter-share.jpg">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="📝 Character Counter | Free Word Counter Tool">
<meta name="twitter:description" content="Count characters and words instantly. Free character counter online!">
