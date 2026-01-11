<?php
$schema = [
  "@context" => "https://schema.org",
  "@type" => "WebApplication",
  "name" => "UK Loan EMI Calculator",
  "description" => "UK Loan EMI Calculator using British Pound (£), APR standards and FCA consumer credit regulations.",
  "applicationCategory" => "FinanceApplication",
  "operatingSystem" => "All",
  "areaServed" => [
    "@type" => "Country",
    "name" => "United Kingdom"
  ],
  "countriesSupported" => [
    "England",
    "Scotland",
    "Wales",
    "Northern Ireland"
  ],
  "offers" => [
    "@type" => "Offer",
    "price" => "0",
    "priceCurrency" => "GBP"
  ],
  "provider" => [
    "@type" => "Organization",
    "name" => "90StoreZon Calculators"
  ],
  "keywords" => "UK loan calculator, UK APR calculator, British EMI calculator, £ loan calculator UK"
];

echo '<script type="application/ld+json">' . json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>';
?>
