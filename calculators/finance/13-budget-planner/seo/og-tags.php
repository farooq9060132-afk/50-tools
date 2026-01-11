<?php
// Budget Planner Open Graph Tags
$pageUrl = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
$pageTitle = "Free Online Budget Planner | Personal Finance Management Tool";
$pageDescription = "Calculate and manage your personal budget with our free online budget planner. Track income, expenses, and visualize your financial situation with interactive charts.";

echo '<meta property="og:title" content="' . htmlspecialchars($pageTitle) . '">';
echo '<meta property="og:description" content="' . htmlspecialchars($pageDescription) . '">';
echo '<meta property="og:type" content="website">';
echo '<meta property="og:url" content="' . htmlspecialchars($pageUrl) . '">';
echo '<meta property="og:site_name" content="Calculator Site">';
echo '<meta name="twitter:card" content="summary_large_image">';
echo '<meta name="twitter:title" content="' . htmlspecialchars($pageTitle) . '">';
echo '<meta name="twitter:description" content="' . htmlspecialchars($pageDescription) . '">';
?>