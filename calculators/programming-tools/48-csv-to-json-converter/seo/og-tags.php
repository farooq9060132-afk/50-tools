<?php
// seo/og-tags.php
// Purpose: Social Media Sharing Cards for CSV to JSON Converter

$current_url = "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
$site_name = "Calculator Tools";
?>

<meta property="og:type" content="website">
<meta property="og:url" content="<?php echo $current_url; ?>">
<meta property="og:site_name" content="<?php echo $site_name; ?>">
<meta property="og:locale" content="en_US">

<meta property="og:title" content="📊 CSV to JSON Converter | Convert CSV Files Online">
<meta property="og:description" content="Convert CSV to JSON instantly! Free online converter for developers and data analysts. Fast, easy, and accurate conversion.">

<meta property="og:image" content="https://<?php echo $_SERVER['HTTP_HOST']; ?>/assets/images/csv-to-json-share.jpg">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="📊 CSV to JSON Converter | Free Online Tool">
<meta name="twitter:description" content="Convert CSV to JSON instantly. Free CSV to JSON converter!">
