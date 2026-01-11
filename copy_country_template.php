<?php
// Script to copy country selection template to all calculator directories

$templatePath = __DIR__ . '/calculators/template-country-selector.html';

// Get all calculator directories
$categories = ['converters', 'education', 'finance', 'health-fitness', 'lifestyle', 'math-science', 'programming-tools', 'time-date', 'utilities'];

foreach ($categories as $category) {
    $categoryPath = __DIR__ . '/calculators/' . $category;
    
    if (is_dir($categoryPath)) {
        $calculatorDirs = scandir($categoryPath);
        
        foreach ($calculatorDirs as $dir) {
            if ($dir !== '.' && $dir !== '..' && is_dir($categoryPath . '/' . $dir)) {
                $targetPath = $categoryPath . '/' . $dir . '/index.html';
                
                // Copy template to calculator directory
                if (copy($templatePath, $targetPath)) {
                    echo "Copied template to: $dir\n";
                } else {
                    echo "Failed to copy template to: $dir\n";
                }
            }
        }
    }
}

echo "Country selection template copied to all calculator directories.\n";
?>