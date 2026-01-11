<?php
// seo/meta.php
// Purpose: Universal Sales Tax / VAT Calculator SEO

$page_url = "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
$site_name = "90storezon";
$site_description = "Free online calculators for finance, health, education, and more";
$site_type = "website";
$locale = "en_US";
?>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta http-equiv="X-UA-Compatible" content="IE=edge">

<title>Free Sales Tax Calculator | Add or Remove VAT/GST | 90storezon</title>
<meta name="title" content="Free Sales Tax Calculator | Add or Remove VAT/GST | 90storezon">
<meta name="description" content="Calculate Sales Tax, VAT, or GST instantly. Supports forward calculation (Add Tax) and reverse calculation (Remove Tax) for any rate. Free online tax calculator tool.">

<meta name="keywords" content="
    Sales tax calculator,
    VAT calculator,
    GST calculator,
    Reverse tax calculator,
    Remove VAT from price,
    Calculate tax on amount,
    Sales tax percentage calculator,
    Tax calculation tool,
    Online tax calculator,
    Free tax calculator
">

<link rel="canonical" href="<?php echo $page_url; ?>">
<meta name="robots" content="index, follow">
<meta name="author" content="<?php echo $site_name; ?>">
<meta name="publisher" content="<?php echo $site_name; ?>">
<meta name="generator" content="90storezon Calculator Suite">

<link rel="icon" type="image/x-icon" href="/assets/icons/favicon.png">

<!-- DNS Prefetch/Preconnect for external resources -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="preconnect" href="https://cdnjs.cloudflare.com">

<!-- Open Graph / Social Media Meta Tags (redundancy for compatibility) -->
<meta property="og:site_name" content="<?php echo $site_name; ?>">
<meta property="og:locale" content="<?php echo $locale; ?>">

<!-- Twitter Card Data -->
<meta name="twitter:site" content="@90storezon">
<meta name="twitter:creator" content="@90storezon">