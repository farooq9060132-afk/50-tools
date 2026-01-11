<?php
// header-scripts.php
// Purpose: Global Header Scripts and Resources
?>

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<!-- Font Awesome Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<!-- Google Analytics (Replace with your tracking ID) -->
<!--
<script async src="https://www.googletagmanager.com/gtag/js?id=GA-TRACKING-ID"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', 'GA-TRACKING-ID');
</script>
-->

<!-- Google AdSense (Replace with your ad client ID) -->
<!--
<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-XXXXXXXXXX"
     crossorigin="anonymous"></script>
-->

<!-- Meta Tags for Social Media -->
<meta property="og:image" content="https://<?php echo $_SERVER['HTTP_HOST']; ?>/assets/images/og-image.jpg">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">

<!-- Structured Data Schema -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebSite",
  "name": "Calculator Tools",
  "url": "https://<?php echo $_SERVER['HTTP_HOST']; ?>",
  "description": "Free online calculators for finance, health, education, utilities, and more. Fast, accurate, and easy-to-use tools for all your calculation needs.",
  "potentialAction": {
    "@type": "SearchAction",
    "target": "https://<?php echo $_SERVER['HTTP_HOST']; ?>/search?q={search_term_string}",
    "query-input": "required name=search_term_string"
  }
}
</script>
