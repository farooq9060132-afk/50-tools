<?php
// seo/og-tags.php
// Purpose: Open Graph tags for Social Media Sharing (English/French support)

$current_url = "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
$site_name = "Canada Finance Tools"; // Replace with your actual site name
?>

<meta property="og:type" content="website">
<meta property="og:url" content="<?php echo $current_url; ?>">
<meta property="og:site_name" content="<?php echo $site_name; ?>">
<meta property="og:locale" content="en_CA">
<meta property="og:locale:alternate" content="fr_CA">

<meta property="og:title" content="🇨🇦 Free Loan Calculator Canada | Calculateur de Prêt ($)">
<meta property="og:description" content="Plan your Mortgage or Car Loan in Canada. Supports RBC, TD, & Scotiabank rates. Includes CMHC & Stress Test info. Try now! / Essayez maintenant!">

<meta property="og:image" content="https://<?php echo $_SERVER['HTTP_HOST']; ?>/assets/images/canada-loan-calculator-share.jpg">
<meta property="og:image:alt" content="Graph showing loan amortization in Canadian Dollars">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="Canada Loan Calculator (CAD $)">
<meta name="twitter:description" content="Calculate Home, Car, & Personal Loan payments instantly. 100% Free tool for Canada.">