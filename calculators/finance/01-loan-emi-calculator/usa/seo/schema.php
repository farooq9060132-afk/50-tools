<?php
$schema = [
  "@context" => "https://schema.org",
  "@type" => "FinancialProduct",
  "name" => "USA Loan EMI Calculator",
  "description" => "Personal Loan EMI Calculator for the United States using US Dollar ($) and American loan standards.",
  "areaServed" => [
    "@type" => "Country",
    "name" => "United States"
  ],
  "currenciesAccepted" => "USD",
  "provider" => [
    "@type" => "Organization",
    "name" => "90StoreZon Calculators"
  ]
];
echo '<script type="application/ld+json">'.json_encode($schema).'</script>';
?>
