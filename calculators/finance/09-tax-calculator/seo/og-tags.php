<?php
// seo/og-tags.php
// Purpose: Social Media Cards

$current_url = "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
$site_name = "90storezon";
$site_url = "https://" . $_SERVER['HTTP_HOST'];
$site_description = "Free online calculators for finance, health, education, and more";
$image_url = "https://" . $_SERVER['HTTP_HOST'] . "/assets/images/tax-calculator-share.jpg";
$locale = "en_US";
$author = "90storezon";
$keywords = "Sales tax calculator, VAT calculator, GST calculator, Reverse tax calculator";
?>

<!-- Open Graph / Facebook -->
<meta property="og:type" content="website">
<meta property="og:url" content="<?php echo $current_url; ?>">
<meta property="og:title" content="Free Sales Tax Calculator | Add or Remove VAT/GST | 90storezon">
<meta property="og:description" content="Calculate Sales Tax, VAT, or GST instantly. Supports forward calculation (Add Tax) and reverse calculation (Remove Tax) for any rate. Free online tax calculator tool.">
<meta property="og:image" content="<?php echo $image_url; ?>">
<meta property="og:image:alt" content="Sales Tax Calculator Interface">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:site_name" content="<?php echo $site_name; ?>">
<meta property="og:locale" content="<?php echo $locale; ?>">
<meta property="og:author" content="<?php echo $author; ?>">
<meta property="og:keywords" content="<?php echo $keywords; ?>">

<!-- Twitter -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:url" content="<?php echo $current_url; ?>">
<meta name="twitter:title" content="Free Sales Tax Calculator | Add or Remove VAT/GST | 90storezon">
<meta name="twitter:description" content="Calculate Sales Tax, VAT, or GST instantly. Supports forward calculation (Add Tax) and reverse calculation (Remove Tax) for any rate. Free online tax calculator tool.">
<meta name="twitter:image" content="<?php echo $image_url; ?>">
<meta name="twitter:image:alt" content="Sales Tax Calculator Interface">

<!-- Additional Social Media Tags -->
<meta name="application-name" content="90storezon Calculator">
<meta name="msapplication-TileColor" content="#0F766E">
<meta name="theme-color" content="#0F766E">