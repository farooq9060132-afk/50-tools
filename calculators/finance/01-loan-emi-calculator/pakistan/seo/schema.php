<?php
$schema = [
  "@context" => "https://schema.org",
  "@type" => "WebApplication",
  "name" => "Pakistan Loan EMI Calculator",
  "description" => "Loan EMI Calculator for Pakistan using PKR currency, KIBOR-based rates and State Bank of Pakistan regulations.",
  "applicationCategory" => "FinanceApplication",
  "operatingSystem" => "All",
  "areaServed" => [
    "@type" => "Country",
    "name" => "Pakistan"
  ],
  "countriesSupported" => [
    "Punjab",
    "Sindh",
    "Khyber Pakhtunkhwa",
    "Balochistan",
    "Islamabad"
  ],
  "offers" => [
    "@type" => "Offer",
    "price" => "0",
    "priceCurrency" => "PKR"
  ],
  "provider" => [
    "@type" => "Organization",
    "name" => "90StoreZon Pakistan Calculators"
  ],
  "keywords" => "Pakistan loan calculator, PKR EMI calculator, KIBOR loan calculator, Pakistan finance tool"
];

echo '<script type="application/ld+json">' . json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>';
?>
