<?php
// Define calculator categories and their calculators
$categories = [
    'Converters' => [
        'unit-converter' => ['title' => 'Unit Converter', 'desc' => 'Convert between different units of measurement', 'flags' => []],
        'time-zone-converter' => ['title' => 'Time Zone Converter', 'desc' => 'Convert time between different time zones', 'flags' => []],
        'data-storage-calculator' => ['title' => 'Data Storage Calculator', 'desc' => 'Calculate data storage requirements', 'flags' => []],
        'fuel-cost-calculator' => ['title' => 'Fuel Cost Calculator', 'desc' => 'Calculate fuel costs for your trips', 'flags' => []]
    ],
    'Education' => [
        'gpa-calculator' => ['title' => 'GPA Calculator', 'desc' => 'Calculate your Grade Point Average', 'flags' => []],
        'percentage-calculator' => ['title' => 'Percentage Calculator', 'desc' => 'Calculate percentages easily', 'flags' => []],
        'age-calculator' => ['title' => 'Age Calculator', 'desc' => 'Calculate exact age in years, months, days', 'flags' => []],
        'grade-calculator' => ['title' => 'Grade Calculator', 'desc' => 'Calculate final grades', 'flags' => []],
        'study-planner' => ['title' => 'Study Planner', 'desc' => 'Plan your study schedule effectively', 'flags' => []]
    ],
    'Finance' => [
        'loan-emi-calculator' => ['title' => 'Loan EMI Calculator', 'desc' => 'Calculate monthly loan installments with interest rates', 'flags' => ['🇺🇸', '🇬🇧', '🇮🇳', '🇵🇰']],
        'currency-converter' => ['title' => 'Currency Converter', 'desc' => 'Convert between different world currencies', 'flags' => []],
        'mortgage-calculator' => ['title' => 'Mortgage Calculator', 'desc' => 'Calculate home mortgage payments and amortization', 'flags' => ['🇺🇸', '🇬🇧', '🇨🇦', '🇦🇺']],
        'compound-interest-calculator' => ['title' => 'Compound Interest Calculator', 'desc' => 'Calculate compound interest on investments and loans', 'flags' => []],
        'tax-calculator' => ['title' => 'Tax Calculator', 'desc' => 'Calculate income tax based on different tax brackets', 'flags' => []],
        'retirement-planner' => ['title' => 'Retirement Planner', 'desc' => 'Plan your retirement savings and investments', 'flags' => []],
        'investment-calculator' => ['title' => 'Investment Calculator', 'desc' => 'Calculate potential investment returns', 'flags' => []],
        'salary-calculator' => ['title' => 'Salary Calculator', 'desc' => 'Calculate net salary after deductions and taxes', 'flags' => []],
        'budget-planner' => ['title' => 'Budget Planner', 'desc' => 'Plan and track your monthly budget', 'flags' => []]
    ],
    'Health & Fitness' => [
        'bmi-calculator' => ['title' => 'BMI Calculator', 'desc' => 'Calculate Body Mass Index for health assessment', 'flags' => []],
        'calorie-calculator' => ['title' => 'Calorie Calculator', 'desc' => 'Calculate daily calorie needs for weight management', 'flags' => []],
        'body-fat-calculator' => ['title' => 'Body Fat Calculator', 'desc' => 'Calculate body fat percentage', 'flags' => []],
        'pregnancy-calculator' => ['title' => 'Pregnancy Calculator', 'desc' => 'Calculate due date and track pregnancy weeks', 'flags' => []],
        'water-intake-calculator' => ['title' => 'Water Intake Calculator', 'desc' => 'Calculate daily water intake requirements', 'flags' => []],
        'macro-calculator' => ['title' => 'Macro Calculator', 'desc' => 'Calculate macronutrient requirements', 'flags' => []],
        'heart-rate-calculator' => ['title' => 'Heart Rate Calculator', 'desc' => 'Calculate target heart rate zones', 'flags' => []],
        'medication-calculator' => ['title' => 'Medication Calculator', 'desc' => 'Calculate medication dosages', 'flags' => []]
    ],
    'Lifestyle' => [
        'tip-calculator' => ['title' => 'Tip Calculator', 'desc' => 'Calculate tips for services', 'flags' => []],
        'discount-calculator' => ['title' => 'Discount Calculator', 'desc' => 'Calculate discounts and sale prices', 'flags' => []],
        'age-difference-calculator' => ['title' => 'Age Difference Calculator', 'desc' => 'Calculate age difference between two dates', 'flags' => []],
        'base64-converter' => ['title' => 'Base64 Converter', 'desc' => 'Encode and decode Base64 strings', 'flags' => []],
        'carbon-footprint-calculator' => ['title' => 'Carbon Footprint Calculator', 'desc' => 'Calculate your environmental impact', 'flags' => []],
        'youtube-earnings-calculator' => ['title' => 'YouTube Earnings Calculator', 'desc' => 'Estimate YouTube channel earnings', 'flags' => []]
    ],
    'Math & Science' => [
        'scientific-calculator' => ['title' => 'Scientific Calculator', 'desc' => 'Advanced mathematical calculations with scientific functions', 'flags' => []],
        'api-calculator' => ['title' => 'API Calculator', 'desc' => 'API response time and rate calculations', 'flags' => []]
    ],
    'Programming Tools' => [
        'password-generator' => ['title' => 'Password Generator', 'desc' => 'Generate secure passwords', 'flags' => []],
        'password-strength-checker' => ['title' => 'Password Strength Checker', 'desc' => 'Check password security strength', 'flags' => []],
        'json-formatter' => ['title' => 'JSON Formatter', 'desc' => 'Format and validate JSON data', 'flags' => []],
        'regex-tester' => ['title' => 'Regex Tester', 'desc' => 'Test regular expressions', 'flags' => []],
        'code-beautifier' => ['title' => 'Code Beautifier', 'desc' => 'Format and beautify code', 'flags' => []],
        'md5-generator' => ['title' => 'MD5 Generator', 'desc' => 'Generate MD5 hash values', 'flags' => []],
        'url-encoder' => ['title' => 'URL Encoder', 'desc' => 'Encode and decode URLs', 'flags' => []],
        'character-counter' => ['title' => 'Character Counter', 'desc' => 'Count characters, words, and lines', 'flags' => []],
        'csv-to-json-converter' => ['title' => 'CSV to JSON Converter', 'desc' => 'Convert CSV to JSON format', 'flags' => []]
    ],
    'Time & Date' => [
        'website-load-time-calculator' => ['title' => 'Website Load Time Calculator', 'desc' => 'Calculate website loading time statistics', 'flags' => []],
        'time-duration-calculator' => ['title' => 'Time Duration Calculator', 'desc' => 'Calculate time differences', 'flags' => []],
        'date-calculator' => ['title' => 'Date Calculator', 'desc' => 'Add or subtract days from dates', 'flags' => []]
    ],
    'Utilities' => [
        'qr-code-generator' => ['title' => 'QR Code Generator', 'desc' => 'Generate QR codes for URLs and text', 'flags' => []],
        'file-size-converter' => ['title' => 'File Size Converter', 'desc' => 'Convert between different file size units', 'flags' => []],
        'color-code-converter' => ['title' => 'Color Code Converter', 'desc' => 'Convert between different color formats', 'flags' => []],
        'lorem-ipsum-generator' => ['title' => 'Lorem Ipsum Generator', 'desc' => 'Generate placeholder text', 'flags' => []]
    ]
];

// Function to get calculator name from folder name
function getCalculatorName($folderName) {
    $name = str_replace('-calculator', '', $folderName);
    $name = str_replace('-', ' ', $name);
    $name = ucwords($name);
    return $name;
}

// Mapping of clean names to actual folder names with numbers
$folderMap = [
    'unit-converter' => '23-unit-converter',
    'time-zone-converter' => '30-time-zone-converter',
    'data-storage-calculator' => '31-data-storage-calculator',
    'fuel-cost-calculator' => '36-fuel-cost-calculator',
    'gpa-calculator' => '20-gpa-calculator',
    'percentage-calculator' => '21-percentage-calculator',
    'age-calculator' => '22-age-calculator',
    'grade-calculator' => '25-grade-calculator',
    'study-planner' => '26-study-planner',
    'loan-emi-calculator' => '01-loan-emi-calculator',
    'currency-converter' => '03-currency-converter',
    'mortgage-calculator' => '04-mortgage-calculator',
    'compound-interest-calculator' => '05-compound-interest-calculator',
    'tax-calculator' => '09-tax-calculator',
    'retirement-planner' => '10-retirement-planner',
    'investment-calculator' => '11-investment-calculator',
    'salary-calculator' => '12-salary-calculator',
    'budget-planner' => '13-budget-planner',
    'bmi-calculator' => '02-bmi-calculator',
    'calorie-calculator' => '06-calorie-calculator',
    'body-fat-calculator' => '14-body-fat-calculator',
    'pregnancy-calculator' => '15-pregnancy-calculator',
    'water-intake-calculator' => '16-water-intake-calculator',
    'macro-calculator' => '17-macro-calculator',
    'heart-rate-calculator' => '18-heart-rate-calculator',
    'medication-calculator' => '19-medication-calculator',
    'tip-calculator' => '34-tip-calculator',
    'discount-calculator' => '35-discount-calculator',
    'age-difference-calculator' => '38-age-difference-calculator',
    'base64-converter' => '40-base64-converter',
    'carbon-footprint-calculator' => '49-carbon-footprint-calculator',
    'youtube-earnings-calculator' => '50-youtube-earnings-calculator',
    'scientific-calculator' => '24-scientific-calculator',
    'api-calculator' => '33-api-calculator',
    'password-generator' => '07-password-generator',
    'password-strength-checker' => '27-password-strength-checker',
    'json-formatter' => '41-json-formatter',
    'regex-tester' => '42-regex-tester',
    'code-beautifier' => '43-code-beautifier',
    'md5-generator' => '44-md5-generator',
    'url-encoder' => '45-url-encoder',
    'character-counter' => '46-character-counter',
    'csv-to-json-converter' => '48-csv-to-json-converter',
    'website-load-time-calculator' => '32-website-load-time-calculator',
    'time-duration-calculator' => '37-time-duration-calculator',
    'date-calculator' => '39-date-calculator',
    'qr-code-generator' => '08-qr-code-generator',
    'file-size-converter' => '28-file-size-converter',
    'color-code-converter' => '29-color-code-converter',
    'lorem-ipsum-generator' => '47-lorem-ipsum-generator'
];

include '../header.php';
?>

<!-- Main Content -->
<main class="container">


    <!-- Calculators List -->
    <section class="calculators-section">
        <?php foreach ($categories as $category => $calculators): ?>
        <!-- <?php echo $category; ?> Calculators -->
        <div class="category">
            <h2><?php echo $category; ?> Tools</h2>
            <p>Our <?php echo strtolower($category); ?> calculators help you with <?php echo strtolower($category); ?> tasks with precision.</p>
            <div class="calculator-grid">
                <?php foreach ($calculators as $calc => $data): ?>
                <div class="calculator-card">
                    <h3><?php echo $data['title']; ?></h3>
                    <p><?php echo $data['desc']; ?></p>
                    <?php if (!empty($data['flags'])): ?>
                    <div class="country-flags">
                        <?php echo implode(' ', $data['flags']); ?>
                    </div>
                    <?php endif; ?>
                    <a href="/<?php echo $calc; ?>/">Use Calculator</a>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </section>
</main>

<style>
    .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 20px;
    }

    .seo-heading {
        font-family: 'Poppins', sans-serif;
        font-weight: bold;
        text-align: center;
        margin-bottom: 15px;
    }

    .intro-text {
        text-align: center;
        margin-bottom: 30px;
        color: #555;
    }

    /* Categories Styles */
    .calculators-section {
        display: flex;
        flex-direction: column;
        gap: 30px;
    }

    .category {
        background: white;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }

    .category h2 {
        font-family: 'Poppins', sans-serif;
        font-weight: bold;
        margin-top: 0;
        margin-bottom: 10px;
        color: #333;
    }

    .category p {
        color: #666;
        margin-bottom: 20px;
    }

    .calculator-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 15px;
    }

    @media (min-width: 768px) {
        .calculator-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (min-width: 1024px) {
        .calculator-grid {
            grid-template-columns: repeat(3, 1fr);
        }
    }

    @media (min-width: 1200px) {
        .calculator-grid {
            grid-template-columns: repeat(4, 1fr);
        }
    }

    .calculator-card {
        background: #f8f9fa;
        border: 1px solid #e9ecef;
        border-radius: 8px;
        padding: 15px;
        text-align: center;
        transition: all 0.3s ease;
    }

    .calculator-card:hover {
        background: #e9ecef;
        transform: translateY(-3px);
        box-shadow: 0 6px 12px rgba(0,0,0,0.1);
    }

    .calculator-card h3 {
        font-family: 'Poppins', sans-serif;
        font-weight: bold;
        margin: 0 0 10px 0;
        font-size: 16px;
        color: #333;
    }

    .calculator-card a {
        display: inline-block;
        background: #007bff;
        color: white;
        padding: 8px 16px;
        text-decoration: none;
        border-radius: 5px;
        font-weight: 500;
        transition: background 0.3s ease;
    }

    .calculator-card a:hover {
        background: #0056b3;
    }
</style>

<?php include '../footer.php'; ?>