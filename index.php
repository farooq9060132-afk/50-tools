<?php
// index.php - Main calculator listing page
session_start();

// Include header
include('header.php');

// Get list of actual calculators from folders
function getAvailableCalculators() {
    $calculators = [];
    $basePath = 'calculators/';
    
    // Check if calculators directory exists
    if (is_dir($basePath)) {
        $folders = scandir($basePath);
        foreach ($folders as $folder) {
            if ($folder !== '.' && $folder !== '..' && is_dir($basePath . $folder)) {
                // Remove numbering from folder names (e.g., 01-loan-emi-calculator -> loan-emi-calculator)
                $cleanName = preg_replace('/^\d+-/', '', $folder);
                $calculators[] = $cleanName;
            }
        }
    }
    
    return $calculators;
}

$availableCalculators = getAvailableCalculators();
?>

<!-- Hero Section with Search -->
<section class="hero-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <h1 class="hero-title">Free Online Calculators</h1>
                
                <!-- Search Bar -->
                <div class="search-container mb-4">
                    <div class="input-group" style="justify-content: center;">
                        <input type="text" class="form-control" placeholder="Search for calculators..." id="calculatorSearch">
                        <button class="btn btn-white" onclick="searchCalculators()" type="button">
                            <i class="fas fa-search"></i> Search
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Main Content -->
<main class="container">


    <!-- Calculator Display Section (FIRST - Scientific Calculator) -->
    <div class="calculator-main-section">
        <div class="scientific-calculator">
            <div class="calc-display">
                <div class="calc-formula" id="calcFormula"></div>
                <div class="calc-result" id="calcResult">0</div>
            </div>
            
            <div class="calc-buttons-grid">
                <!-- Row 1 -->
                <button onclick="handleButton('sin')">sin</button>
                <button onclick="handleButton('cos')">cos</button>
                <button onclick="handleButton('tan')">tan</button>
                <button onclick="toggleDegRad()" id="degRadBtn">Deg</button>
                <button onclick="handleButton('7')">7</button>
                <button onclick="handleButton('8')">8</button>
                <button onclick="handleButton('9')">9</button>
                <button onclick="handleButton('+')">+</button>
                <button onclick="backspace()">Back</button>
                
                <!-- Row 2 -->
                <button onclick="handleButton('sin⁻¹')">sin⁻¹</button>
                <button onclick="handleButton('cos⁻¹')">cos⁻¹</button>
                <button onclick="handleButton('tan⁻¹')">tan⁻¹</button>
                <button onclick="handleButton('π')">π</button>
                <button onclick="handleButton('e')">e</button>
                <button onclick="handleButton('4')">4</button>
                <button onclick="handleButton('5')">5</button>
                <button onclick="handleButton('6')">6</button>
                <button onclick="handleButton('-')">–</button>
                <button onclick="useAns()">Ans</button>
                
                <!-- Row 3 -->
                <button onclick="handleButton('^')">x^y</button>
                <button onclick="handleButton('x³')">x³</button>
                <button onclick="handleButton('x²')">x²</button>
                <button onclick="handleButton('e^x')">e^x</button>
                <button onclick="handleButton('10^x')">10^x</button>
                <button onclick="handleButton('1')">1</button>
                <button onclick="handleButton('2')">2</button>
                <button onclick="handleButton('3')">3</button>
                <button onclick="handleButton('*')">×</button>
                <button onclick="memoryAdd()">M+</button>
                
                <!-- Row 4 -->
                <button onclick="handleButton('y√x')">y√x</button>
                <button onclick="handleButton('³√x')">³√x</button>
                <button onclick="handleButton('√')">√x</button>
                <button onclick="handleButton('ln')">ln</button>
                <button onclick="handleButton('log')">log</button>
                <button onclick="handleButton('0')">0</button>
                <button onclick="handleButton('.')">.</button>
                <button onclick="handleButton('E')">EXP</button>
                <button onclick="handleButton('/')">/</button>
                <button onclick="memorySubtract()">M-</button>
                
                <!-- Row 5 -->
                <button onclick="handleButton('(')">(</button>
                <button onclick="handleButton(')')">)</button>
                <button onclick="handleButton('1/x')">1/x</button>
                <button onclick="handleButton('%')">%</button>
                <button onclick="handleButton('n!')">n!</button>
                <button onclick="toggleSign()">±</button>
                <button onclick="randomNumber()">RND</button>
                <button onclick="clearAll()">AC</button>
                <button onclick="calculate()" class="equals">=</button>
                <button onclick="memoryRecall()">MR</button>
            </div>
        </div>
    </div>

    <!-- SECOND - Calculator Categories Section -->
    <section class="calculators-section">
        <!-- 1. Converters Category -->
        <div class="category">
            <h2>Converters</h2>
            <p>Different units and values conversion calculators</p>
            <ul class="calculator-list">
                <li><a href="/unit-converter/">Unit Converter</a></li>
                <li><a href="/time-zone-converter/">Time Zone Converter</a></li>
                <li><a href="/data-storage-calculator/">Data Storage Calculator</a></li>
                <li><a href="/fuel-cost-calculator/">Fuel Cost Calculator</a></li>
            </ul>
        </div>

        <!-- 2. Education Category -->
        <div class="category">
            <h2>Education</h2>
            <p>Educational calculations</p>
            <ul class="calculator-list">
                <li><a href="/gpa-calculator/">GPA Calculator</a></li>
                <li><a href="/percentage-calculator/">Percentage Calculator</a></li>
                <li><a href="/age-calculator/">Age Calculator</a></li>
                <li><a href="/grade-calculator/">Grade Calculator</a></li>
                <li><a href="/study-planner/">Study Planner</a></li>
            </ul>
        </div>

        <!-- 3. Finance Category -->
        <div class="category">
            <h2>Finance</h2>
            <p>Financial calculations</p>
            <ul class="calculator-list">
                <li><a href="/loan-calculator/">Loan EMI Calculator</a></li>
                <li><a href="/mortgage-calculator/">Mortgage Calculator</a></li>
                <li><a href="/compound-interest-calculator/">Compound Interest Calculator</a></li>
                <li><a href="/tax-calculator/">Tax Calculator</a></li>
                <li><a href="/retirement-planner/">Retirement Planner</a></li>
                <li><a href="/investment-calculator/">Investment Calculator</a></li>
                <li><a href="/salary-calculator/">Salary Calculator</a></li>
                <li><a href="/budget-planner/">Budget Planner</a></li>
            </ul>
        </div>

        <!-- 4. Health & Fitness Category -->
        <div class="category">
            <h2>Health & Fitness</h2>
            <p>Health and fitness calculations</p>
            <ul class="calculator-list">
                <li><a href="/bmi-calculator/">BMI Calculator</a></li>
                <li><a href="/calorie-calculator/">Calorie Calculator</a></li>
                <li><a href="/body-fat-calculator/">Body Fat Calculator</a></li>
                <li><a href="/pregnancy-calculator/">Pregnancy Calculator</a></li>
                <li><a href="/water-intake-calculator/">Water Intake Calculator</a></li>
                <li><a href="/macro-calculator/">Macro Calculator</a></li>
                <li><a href="/heart-rate-calculator/">Heart Rate Calculator</a></li>
                <li><a href="/medication-calculator/">Medication Calculator</a></li>
            </ul>
        </div>

        <!-- 5. Lifestyle Category -->
        <div class="category">
            <h2>Lifestyle</h2>
            <p>Daily life calculations</p>
            <ul class="calculator-list">
                <li><a href="/tip-calculator/">Tip Calculator</a></li>
                <li><a href="/discount-calculator/">Discount Calculator</a></li>
                <li><a href="/age-difference-calculator/">Age Difference Calculator</a></li>
                <li><a href="/base64-converter/">Base64 Converter</a></li>
                <li><a href="/carbon-footprint-calculator/">Carbon Footprint Calculator</a></li>
                <li><a href="/youtube-earnings-calculator/">YouTube Earnings Calculator</a></li>
            </ul>
        </div>

        <!-- 6. Math & Science Category -->
        <div class="category">
            <h2>Math & Science</h2>
            <p>Mathematics and science calculations</p>
            <ul class="calculator-list">
                <li><a href="/scientific-calculator/">Scientific Calculator</a></li>
                <li><a href="/api-calculator/">API Calculator</a></li>
            </ul>
        </div>

        <!-- 7. Programming Tools Category -->
        <div class="category">
            <h2>Programming Tools</h2>
            <p>Useful tools for programming</p>
            <ul class="calculator-list">
                <li><a href="/password-generator/">Password Generator</a></li>
                <li><a href="/password-strength-checker/">Password Strength Checker</a></li>
                <li><a href="/json-formatter/">JSON Formatter</a></li>
                <li><a href="/regex-tester/">Regex Tester</a></li>
                <li><a href="/code-beautifier/">Code Beautifier</a></li>
                <li><a href="/md5-generator/">MD5 Generator</a></li>
                <li><a href="/url-encoder/">URL Encoder</a></li>
                <li><a href="/character-counter/">Character Counter</a></li>
                <li><a href="/csv-to-json-converter/">CSV to JSON Converter</a></li>
            </ul>
        </div>

        <!-- 8. Time & Date Category -->
        <div class="category">
            <h2>Time & Date</h2>
            <p>Time and date calculations</p>
            <ul class="calculator-list">
                <li><a href="/website-load-time-calculator/">Website Load Time Calculator</a></li>
                <li><a href="/time-duration-calculator/">Time Duration Calculator</a></li>
                <li><a href="/date-calculator/">Date Calculator</a></li>
            </ul>
        </div>

        <!-- 9. Utilities Category -->
        <div class="category">
            <h2>Utilities</h2>
            <p>Various useful tools</p>
            <ul class="calculator-list">
                <li><a href="/qr-code-generator/">QR Code Generator</a></li>
                <li><a href="/file-size-converter/">File Size Converter</a></li>
                <li><a href="/color-code-converter/">Color Code Converter</a></li>
                <li><a href="/lorem-ipsum-generator/">Lorem Ipsum Generator</a></li>
            </ul>
        </div>
    </section>
</main>

<style>
/* Hero Section */
.hero-section {
    background: #ffffff;
    color: #333;
    padding: 40px 0;
    border-bottom: none;
}

.hero-title {
    font-family: 'Poppins', sans-serif;
    font-weight: 700;
    font-size: 2.2rem;
    color: #0052FF;
    margin-bottom: 15px;
}

.search-container .input-group {
    max-width: 500px;
    box-shadow: none;
}

.search-container .form-control {
    border: 1px solid #ddd;
    padding: 12px 15px;
    font-size: 1rem;
}

.search-container .btn-primary {
    background: #3498db;
    border-color: #3498db;
    padding: 12px 25px;
    font-size: 1rem;
}

.search-container .btn-primary:hover {
    background: #2980b9;
    border-color: #2980b9;
}

.search-container .btn-white {
    background: white;
    color: #0052FF;
    border-color: #0052FF;
    padding: 12px 25px;
    font-size: 1rem;
    font-family: 'Poppins', sans-serif;
    font-weight: 700;
}

.search-container .btn-white:hover {
    background: #0052FF;
    border-color: #0052FF;
    color: white;
}

/* Main Container */
.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}

/* Calculator Main Section */
.calculator-main-section {
    margin: 40px 0;
}

/* Scientific Calculator */
.scientific-calculator {
    background: #fff;
    border-radius: 8px;
    padding: 20px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.08);
    border: 1px solid #e0e0e0;
    max-width: 800px;
    margin: 30px auto 50px auto;
}

.calc-display {
    background: #2c3e50;
    color: white;
    border-radius: 6px;
    padding: 15px;
    margin-bottom: 15px;
    font-family: 'Courier New', monospace;
    min-height: 100px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.calc-formula {
    font-size: 0.95rem;
    color: #95a5a6;
    min-height: 25px;
    word-wrap: break-word;
    text-align: right;
    padding-bottom: 5px;
    border-bottom: 1px solid #34495e;
}

.calc-result {
    font-size: 2.2rem;
    text-align: right;
    word-wrap: break-word;
    padding-top: 10px;
    font-weight: 300;
}

.calc-buttons-grid {
    display: grid;
    grid-template-columns: repeat(10, 1fr);
    gap: 6px;
}

.calc-buttons-grid button {
    background: #ecf0f1;
    border: 1px solid #ddd;
    color: #2c3e50;
    padding: 12px 3px;
    border-radius: 4px;
    font-size: 0.8rem;
    cursor: pointer;
    transition: all 0.2s;
    text-align: center;
    font-family: 'Arial', sans-serif;
}

.calc-buttons-grid button:hover {
    background: #d5dbdb;
    border-color: #bdc3c7;
}

.calc-buttons-grid .equals {
    background: #3498db;
    color: white;
    border-color: #2980b9;
    font-weight: bold;
}

.calc-buttons-grid .equals:hover {
    background: #2980b9;
}

/* Scientific function buttons */
.calc-buttons-grid button:nth-child(-n+5),
.calc-buttons-grid button:nth-child(11),
.calc-buttons-grid button:nth-child(12),
.calc-buttons-grid button:nth-child(13),
.calc-buttons-grid button:nth-child(14),
.calc-buttons-grid button:nth-child(15),
.calc-buttons-grid button:nth-child(21),
.calc-buttons-grid button:nth-child(22),
.calc-buttons-grid button:nth-child(23),
.calc-buttons-grid button:nth-child(24),
.calc-buttons-grid button:nth-child(25),
.calc-buttons-grid button:nth-child(31),
.calc-buttons-grid button:nth-child(32),
.calc-buttons-grid button:nth-child(33),
.calc-buttons-grid button:nth-child(34),
.calc-buttons-grid button:nth-child(35),
.calc-buttons-grid button:nth-child(41),
.calc-buttons-grid button:nth-child(42),
.calc-buttons-grid button:nth-child(43),
.calc-buttons-grid button:nth-child(44),
.calc-buttons-grid button:nth-child(45) {
    background: #d6eaf8;
    font-size: 0.75rem;
    color: #2c3e50;
}

/* Categories Styles */
.calculators-section {
    display: grid;
    grid-template-columns: 1fr;
    gap: 30px;
    margin-top: 60px;
}

@media (min-width: 768px) {
    .calculators-section {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (min-width: 1024px) {
    .calculators-section {
        grid-template-columns: repeat(3, 1fr);
    }
}

@media (min-width: 1200px) {
    .calculators-section {
        grid-template-columns: repeat(3, 1fr);
    }
}

.category {
    background: white;
    border-radius: 12px;
    padding: 25px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    border: 1px solid #e0e0e0;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.category:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.12);
}

.category h2 {
    margin: 0 0 15px 0;
    font-size: 22px;
    font-weight: 600;
    color: #202124;
    border-bottom: 2px solid #1a73e8;
    padding-bottom: 10px;
}

.category p {
    color: #5f6368;
    margin-bottom: 20px;
    font-size: 14px;
}

.calculator-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.calculator-list li {
    margin-bottom: 10px;
    border-radius: 6px;
    transition: background-color 0.2s ease;
}

.calculator-list li:hover {
    background-color: #f8f9fa;
}

.calculator-list a {
    color: #1a73e8;
    text-decoration: none;
    font-size: 15px;
    display: block;
    padding: 8px 12px;
    border-radius: 6px;
    transition: all 0.2s ease;
}

.calculator-list a:hover {
    color: #1558d6;
    background-color: #e8f0fe;
    text-decoration: none;
    padding-left: 16px;
}

.seo-heading {
    font-size: 32px;
    color: #202124;
    margin-bottom: 15px;
    text-align: center;
}

.intro-text {
    text-align: center;
    color: #5f6368;
    font-size: 16px;
    max-width: 800px;
    margin: 0 auto 30px;
    line-height: 1.6;
}

/* Responsive */
@media (max-width: 1200px) {
    .calc-buttons-grid {
        grid-template-columns: repeat(5, 1fr);
    }
}

@media (max-width: 768px) {
    .hero-title {
        font-size: 1.8rem;
    }
    
    .calc-buttons-grid button {
        padding: 10px 2px;
        font-size: 0.75rem;
    }
    
    .calc-result {
        font-size: 1.8rem;
    }
    
    .scientific-calculator {
        padding: 15px;
    }
    
    .seo-heading {
        font-size: 26px;
    }
}

@media (max-width: 576px) {
    .calc-buttons-grid {
        grid-template-columns: repeat(4, 1fr);
    }
    
    .search-container .input-group {
        flex-direction: column;
    }
    
    .search-container .form-control,
    .search-container .btn {
        width: 100%;
        margin-bottom: 10px;
    }
}
</style>

<script>
// Calculator Logic - Complete Version
let currentInput = '0';
let formula = '';
let isDegreeMode = true;
let memory = 0;
let ans = 0;
let lastResult = null;

const formulaDisplay = document.getElementById('calcFormula');
const resultDisplay = document.getElementById('calcResult');
const degRadBtn = document.getElementById('degRadBtn');

function handleButton(value) {
    switch(value) {
        case 'π':
            appendToInput(Math.PI.toString());
            break;
        case 'e':
            appendToInput(Math.E.toString());
            break;
        case 'sin':
            calculateTrig('sin');
            break;
        case 'cos':
            calculateTrig('cos');
            break;
        case 'tan':
            calculateTrig('tan');
            break;
        case 'sin⁻¹':
            calculateInverseTrig('asin');
            break;
        case 'cos⁻¹':
            calculateInverseTrig('acos');
            break;
        case 'tan⁻¹':
            calculateInverseTrig('atan');
            break;
        case 'x^y':
            appendToInput('^');
            break;
        case 'x³':
            calculatePower(3);
            break;
        case 'x²':
            calculatePower(2);
            break;
        case 'e^x':
            calculateExponential('exp');
            break;
        case '10^x':
            calculateExponential('10^x');
            break;
        case 'y√x':
            appendToInput('**(1/');
            break;
        case '³√x':
            calculateRoot(3);
            break;
        case '√':
            calculateRoot(2);
            break;
        case 'ln':
            calculateLog('ln');
            break;
        case 'log':
            calculateLog('log');
            break;
        case '1/x':
            calculateReciprocal();
            break;
        case 'n!':
            calculateFactorial();
            break;
        case 'E':
            appendToInput('E');
            break;
        case '%':
            appendToInput('%');
            break;
        default:
            appendToInput(value);
    }
    
    updateDisplay();
}

function appendToInput(value) {
    if (currentInput === '0' && !isOperator(value) && value !== '.' && value !== '(' && !['π', 'e'].includes(value)) {
        currentInput = value.toString();
    } else {
        currentInput += value.toString();
    }
    formula = currentInput;
}

function isOperator(value) {
    return ['+', '-', '*', '/', '^', '%'].includes(value);
}

function calculateTrig(func) {
    try {
        let value = parseFloat(currentInput);
        if (isNaN(value)) return;
        
        let radians = isDegreeMode ? value * Math.PI / 180 : value;
        let result;
        
        switch(func) {
            case 'sin': result = Math.sin(radians); break;
            case 'cos': result = Math.cos(radians); break;
            case 'tan': result = Math.tan(radians); break;
        }
        
        formula = func + '(' + currentInput + (isDegreeMode ? '°' : '') + ')';
        currentInput = result.toString();
        updateDisplay();
    } catch (e) {
        showError('Error');
    }
}

function calculateInverseTrig(func) {
    try {
        let value = parseFloat(currentInput);
        if (isNaN(value)) return;
        
        let result;
        switch(func) {
            case 'asin': result = Math.asin(value); break;
            case 'acos': result = Math.acos(value); break;
            case 'atan': result = Math.atan(value); break;
        }
        
        result = isDegreeMode ? result * 180 / Math.PI : result;
        formula = func + '(' + currentInput + ')';
        currentInput = result.toString();
        updateDisplay();
    } catch (e) {
        showError('Error');
    }
}

function calculatePower(power) {
    try {
        let value = parseFloat(currentInput);
        if (isNaN(value)) return;
        
        let result = Math.pow(value, power);
        formula = currentInput + '^' + power;
        currentInput = result.toString();
        updateDisplay();
    } catch (e) {
        showError('Error');
    }
}

function calculateExponential(type) {
    try {
        let value = parseFloat(currentInput);
        if (isNaN(value)) return;
        
        let result;
        switch(type) {
            case 'exp': result = Math.exp(value); break;
            case '10^x': result = Math.pow(10, value); break;
        }
        
        formula = type + '(' + currentInput + ')';
        currentInput = result.toString();
        updateDisplay();
    } catch (e) {
        showError('Error');
    }
}

function calculateRoot(root) {
    try {
        let value = parseFloat(currentInput);
        if (isNaN(value)) return;
        
        let result = Math.pow(value, 1/root);
        formula = root + '√(' + currentInput + ')';
        currentInput = result.toString();
        updateDisplay();
    } catch (e) {
        showError('Error');
    }
}

function calculateLog(type) {
    try {
        let value = parseFloat(currentInput);
        if (isNaN(value) || value <= 0) {
            showError('Error');
            return;
        }
        
        let result = type === 'ln' ? Math.log(value) : Math.log10(value);
        formula = type + '(' + currentInput + ')';
        currentInput = result.toString();
        updateDisplay();
    } catch (e) {
        showError('Error');
    }
}

function calculateReciprocal() {
    try {
        let value = parseFloat(currentInput);
        if (isNaN(value) || value === 0) {
            showError('Error');
            return;
        }
        
        let result = 1 / value;
        formula = '1/(' + currentInput + ')';
        currentInput = result.toString();
        updateDisplay();
    } catch (e) {
        showError('Error');
    }
}

function calculateFactorial() {
    try {
        let value = parseInt(currentInput);
        if (isNaN(value) || value < 0 || value > 100) {
            showError('Error');
            return;
        }
        
        let result = 1;
        for (let i = 2; i <= value; i++) {
            result *= i;
        }
        
        formula = currentInput + '!';
        currentInput = result.toString();
        updateDisplay();
    } catch (e) {
        showError('Error');
    }
}

function calculate() {
    try {
        if (currentInput === 'Error' || formula === '') {
            return;
        }
        
        let expression = currentInput
            .replace(/×/g, '*')
            .replace(/–/g, '-')
            .replace(/÷/g, '/')
            .replace(/π/g, Math.PI.toString())
            .replace(/e/g, Math.E.toString())
            .replace(/%/g, '/100')
            .replace(/\^/g, '**')
            .replace(/E/g, 'e');
        
        // Handle parentheses
        let openParen = (expression.match(/\(/g) || []).length;
        let closeParen = (expression.match(/\)/g) || []).length;
        if (openParen > closeParen) {
            expression += ')'.repeat(openParen - closeParen);
        }
        
        let result = eval(expression);
        
        if (isNaN(result) || !isFinite(result)) {
            throw new Error('Invalid result');
        }
        
        ans = result;
        lastResult = result;
        formulaDisplay.textContent = formula + ' =';
        resultDisplay.textContent = formatNumber(result);
        currentInput = result.toString();
        
    } catch (error) {
        console.error("Calculation error:", error);
        showError('Error');
    }
}

function formatNumber(num) {
    if (isNaN(num) || !isFinite(num)) {
        return 'Error';
    }
    
    if (Math.abs(num) > 1e10 || (Math.abs(num) < 1e-6 && num !== 0)) {
        return num.toExponential(6);
    }
    
    let str = num.toString();
    if (str.includes('.')) {
        str = str.replace(/\.?0+$/, '');
    }
    
    if (str.includes('.') && str.split('.')[1].length > 8) {
        return parseFloat(num.toFixed(8)).toString();
    }
    
    return str;
}

function showError(message) {
    currentInput = message;
    formula = '';
    updateDisplay();
    setTimeout(() => {
        currentInput = '0';
        formula = '';
        updateDisplay();
    }, 1500);
}

function toggleDegRad() {
    isDegreeMode = !isDegreeMode;
    degRadBtn.textContent = isDegreeMode ? 'Deg' : 'Rad';
}

function clearAll() {
    currentInput = '0';
    formula = '';
    lastResult = null;
    updateDisplay();
}

function backspace() {
    if (currentInput.length > 1 && currentInput !== 'Error') {
        currentInput = currentInput.slice(0, -1);
        formula = formula.slice(0, -1);
    } else {
        currentInput = '0';
        formula = '';
    }
    updateDisplay();
}

function toggleSign() {
    if (currentInput !== '0' && currentInput !== 'Error') {
        if (currentInput.charAt(0) === '-') {
            currentInput = currentInput.slice(1);
        } else {
            currentInput = '-' + currentInput;
        }
        formula = currentInput;
        updateDisplay();
    }
}

function useAns() {
    if (lastResult !== null) {
        currentInput = lastResult.toString();
        formula = lastResult.toString();
        updateDisplay();
    }
}

function randomNumber() {
    currentInput = (Math.random()).toFixed(6);
    formula = 'RND';
    updateDisplay();
}

function memoryAdd() {
    let num = parseFloat(currentInput);
    if (!isNaN(num)) {
        memory += num;
    }
}

function memorySubtract() {
    let num = parseFloat(currentInput);
    if (!isNaN(num)) {
        memory -= num;
    }
}

function memoryRecall() {
    currentInput = memory.toString();
    formula = 'MR';
    updateDisplay();
}

function updateDisplay() {
    formulaDisplay.textContent = formula;
    resultDisplay.textContent = currentInput;
}

// Search functionality
function searchCalculators() {
    const searchTerm = document.getElementById('calculatorSearch').value.toLowerCase().trim();
    if (searchTerm === '') {
        alert('Please enter a search term');
        return;
    }
    
    const availableCalculators = <?php echo json_encode($availableCalculators); ?>;
    
    if (availableCalculators.length === 0) {
        alert('No calculators available yet. Please check back later.');
        return;
    }
    
    const matchingResults = availableCalculators.filter(calc => {
        const searchWords = searchTerm.toLowerCase().split(/\s+/);
        const calcName = calc.replace(/-/g, ' ').toLowerCase();
        return searchWords.some(word => calcName.includes(word));
    });
    
    if (matchingResults.length > 0) {
        window.location.href = 'calculators/' + matchingResults[0] + '/';
    } else {
        let message = 'No calculators found for: "' + searchTerm + '"\n\n';
        message += 'Available calculators:\n';
        
        const suggestions = availableCalculators.slice(0, 5);
        suggestions.forEach(calc => {
            const displayName = calc.replace(/-/g, ' ').replace(/\b\w/g, l => l.toUpperCase());
            message += '• ' + displayName + '\n';
        });
        
        if (availableCalculators.length > 5) {
            message += '• ... and ' + (availableCalculators.length - 5) + ' more\n';
        }
        
        alert(message);
    }
}

// Enter key support for search
document.getElementById('calculatorSearch').addEventListener('keyup', function(e) {
    if (e.key === 'Enter') {
        searchCalculators();
    }
});

// Keyboard support for calculator
document.addEventListener('keydown', (event) => {
    const key = event.key;
    
    if (key >= '0' && key <= '9') handleButton(key);
    else if (key === '.') handleButton('.');
    else if (key === '+') handleButton('+');
    else if (key === '-') handleButton('-');
    else if (key === '*') handleButton('*');
    else if (key === '/') handleButton('/');
    else if (key === '(') handleButton('(');
    else if (key === ')') handleButton(')');
    else if (key === 'Enter' || key === '=') calculate();
    else if (key === 'Escape') clearAll();
    else if (key === 'Backspace') backspace();
});

// Initialize
updateDisplay();
</script>

<?php
// Include footer
include('footer.php');
?>