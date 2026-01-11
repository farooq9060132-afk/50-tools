<?php
$schema = [
  "@context" => "https://schema.org",
  "@type" => "WebApplication",
  "name" => "UAE Loan EMI Calculator",
  "description" => "Loan EMI Calculator for UAE using AED currency and UAE banking standards including Islamic finance.",
  "applicationCategory" => "FinanceApplication",
  "operatingSystem" => "All",
  "areaServed" => [
    "@type" => "Country",
    "name" => "United Arab Emirates"
  ],
  "countriesSupported" => [
    "Dubai",
    "Abu Dhabi",
    "Sharjah",
    "Ajman",
    "Ras Al Khaimah",
    "Fujairah",
    "Umm Al Quwain"
  ],
  "offers" => [
    "@type" => "Offer",
    "price" => "0",
    "priceCurrency" => "AED"
  ],
  "provider" => [
    "@type" => "Organization",
    "name" => "90StoreZon UAE Calculators"
  ],
  "keywords" => "UAE loan calculator, AED EMI calculator, Dubai loan EMI, UAE finance calculator"
];

echo '<script type="application/ld+json">' . json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>';
?>
