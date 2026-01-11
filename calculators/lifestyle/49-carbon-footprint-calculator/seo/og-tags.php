<?php
// seo/og-tags.php
// Purpose: Social Media Sharing Cards for Carbon Footprint Calculator

$current_url = "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
$site_name = "Calculator Tools";
?>

<meta property="og:type" content="website">
<meta property="og:url" content="<?php echo $current_url; ?>">
<meta property="og:site_name" content="<?php echo $site_name; ?>">
<meta property="og:locale" content="en_US">

<meta property="og:title" content="🌍 Carbon Footprint Calculator | Calculate Your CO2 Emissions">
<meta property="og:description" content="Measure your environmental impact! Calculate carbon emissions from home, travel, and lifestyle. Get tips to reduce your carbon footprint.">

<meta property="og:image" content="https://<?php echo $_SERVER['HTTP_HOST']; ?>/assets/images/carbon-calculator-share.jpg">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="🌍 Carbon Footprint Calculator | CO2 Calculator">
<meta name="twitter:description" content="Calculate your carbon emissions and environmental impact. Free carbon footprint calculator!">
