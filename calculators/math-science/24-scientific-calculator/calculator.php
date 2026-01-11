<?php
// calculator.php
// Purpose: Scientific Calculator with Advanced Math Functions
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php 
    if(file_exists('seo/meta.php')) { include 'seo/meta.php'; } 
    else { echo '<title>Scientific Calculator</title>'; }
    
    if(file_exists('seo/og-tags.php')) { include 'seo/og-tags.php'; }
    ?>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root {
            --primary-color: #6366F1;
            --secondary-color: #4F46E5;
            --bg-gradient: linear-gradient(135deg, #EEF2FF 0%, #E0E7FF 100%);
            --text-dark: #1E293B;
            --text-light: #64748B;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--bg-gradient);
            min-height: 100vh;
            padding: 20px;
        }
        
        .calculator-container { max-width: 800px; margin: 40px auto; }
        
        .header-section { text-align: center; margin-bottom: 40px; }
        .header-section h1 { color: var(--text-dark); margin: 15px 0; font-weight: 800; font-size: 2.5rem; }
        .header-section p { color: var(--text-light); font-size: 1.1rem; }

        .calculator {
            background: white;
            padding: 30px;
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(99, 102, 241, 0.2);
        }

        .display-container {
            background: linear-gradient(135deg, #1E293B, #334155);
            padding: 30px 20px;
            border-radius: 16px;
            margin-bottom: 25px;
            min-height: 120px;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
        }

        .expression {
            color: #94A3B8;
            font-size: 1rem;
            margin-bottom: 10px;
            min-height: 24px;
            text-align: right;
            word-wrap: break-word;
        }

        .result {
            color: white;
            font-size: 2.5rem;
            font-weight: 700;
            text-align: right;
            word-wrap: break-word;
        }

        .mode-toggle {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }

        .mode-btn {
            flex: 1;
            padding: 12px;
            border: 2px solid #E0E7FF;
            background: white;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .mode-btn.active {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            border-color: var(--secondary-color);
        }

        .buttons {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 10px;
        }

        /* Mobile view - 4 columns */
        @media (max-width: 768px) {
            .buttons {
                grid-template-columns: repeat(4, 1fr);
            }
            
            .btn-equals {
                grid-column: span 2;
            }
        }

        /* Mobile compact view - 3 columns */
        @media (max-width: 480px) {
            .buttons {
                grid-template-columns: repeat(3, 1fr);
            }
            
            .btn-equals {
                grid-column: span 3;
            }
        }

        button {
            padding: 20px;
            border: none;
            border-radius: 12px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            font-family: 'Poppins', sans-serif;
        }

        .btn-number {
            background: #F1F5F9;
            color: var(--text-dark);
        }

        .btn-number:hover { background: #E2E8F0; transform: translateY(-2px); }

        .btn-operator {
            background: #E0E7FF;
            color: var(--primary-color);
        }

        .btn-operator:hover { background: #C7D2FE; transform: translateY(-2px); }

        .btn-function {
            background: #DBEAFE;
            color: #2563EB;
            font-size: 0.95rem;
        }

        .btn-function:hover { background: #BFDBFE; transform: translateY(-2px); }

        .btn-clear {
            background: #FEE2E2;
            color: #DC2626;
        }

        .btn-clear:hover { background: #FECACA; transform: translateY(-2px); }

        .btn-equals {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
        }

        .btn-equals:hover { transform: translateY(-2px); box-shadow: 0 10px 25px rgba(99, 102, 241, 0.3); }

        .advanced-row { display: none; }
        .scientific-mode .advanced-row { display: contents; }

        @media (max-width: 600px) {
            .buttons { gap: 8px; }
            button { padding: 15px; font-size: 1rem; }
            .current { font-size: 2rem; }
        }
    </style>
</head>
<body>

    <?php if(file_exists('../../header.php')) { include '../../header.php'; } ?>

    <div class="calculator-container">
        <div class="header-section">
            <h1>🔬 Scientific Calculator</h1>
            <p>Advanced mathematical calculations made easy</p>
        </div>

        <div class="calculator" id="calculator">
            <div class="display-container">
                <div class="expression" id="expression">0</div>
                <div class="result" id="result">0</div>
            </div>

            <div class="mode-toggle">
                <button class="mode-btn active" onclick="setMode('basic')">Basic</button>
                <button class="mode-btn" onclick="setMode('scientific')">Scientific</button>
                <button class="mode-btn" onclick="toggleAngleMode()" id="angle-mode">Deg</button>
            </div>

            <div class="buttons">
                <!-- Advanced Functions Row 1 -->
                <button class="btn-function advanced-row" onclick="addFunction('sin(')">sin</button>
                <button class="btn-function advanced-row" onclick="addFunction('cos(')">cos</button>
                <button class="btn-function advanced-row" onclick="addFunction('tan(')">tan</button>
                <button class="btn-function advanced-row" onclick="addFunction('asin(')">sin⁻¹</button>
                <button class="btn-function advanced-row" onclick="addFunction('acos(')">cos⁻¹</button>
                <button class="btn-function advanced-row" onclick="addFunction('atan(')">tan⁻¹</button>

                <!-- Advanced Functions Row 2 -->
                <button class="btn-function advanced-row" onclick="addFunction('pow(')">x³</button>
                <button class="btn-function advanced-row" onclick="addFunction('pow(')">x²</button>
                <button class="btn-function advanced-row" onclick="addFunction('pow(')">eˣ</button>
                <button class="btn-function advanced-row" onclick="addFunction('pow(10,')">10ˣ</button>
                <button class="btn-function advanced-row" onclick="addFunction('cbrt(')">³√x</button>
                <button class="btn-function advanced-row" onclick="addFunction('sqrt(')">√x</button>

                <!-- Advanced Functions Row 3 -->
                <button class="btn-function advanced-row" onclick="addFunction('log(')">log</button>
                <button class="btn-function advanced-row" onclick="addFunction('ln(')">ln</button>
                <button class="btn-function advanced-row" onclick="addFunction('exp(')">eˣ</button>
                <button class="btn-function advanced-row" onclick="addValue('Math.PI')">π</button>
                <button class="btn-function advanced-row" onclick="addValue('Math.E')">e</button>

                <!-- Advanced Functions Row 4 -->
                <button class="btn-function advanced-row" onclick="addOperator('(')">(</button>
                <button class="btn-function advanced-row" onclick="addOperator(')')">)</button>
                <button class="btn-function advanced-row" onclick="addFunction('1/x')">1/x</button>
                <button class="btn-function advanced-row" onclick="addOperator('%')">%</button>
                <button class="btn-function advanced-row" onclick="factorial()">n!</button>

                <!-- Additional Functions Row 5 -->
                <button class="btn-function advanced-row" onclick="addFunction('round(')">RND</button>
                <button class="btn-function advanced-row" onclick="addValue('0')">±</button>
                <button class="btn-clear advanced-row" onclick="clearAll()">AC</button>
                <button class="btn-operator advanced-row" onclick="backspace()">⌫</button>
                <button class="btn-function advanced-row" onclick="addFunction('abs(')">|x|</button>

                <!-- Main Calculator Rows -->
                <button class="btn-clear" onclick="clearAll()">AC</button>
                <button class="btn-clear" onclick="clearEntry()">CE</button>
                <button class="btn-operator" onclick="backspace()">⌫</button>
                <button class="btn-operator" onclick="addOperator('/')">/</button>
                <button class="btn-operator advanced-row" onclick="addOperator('(')">(</button>

                <button class="btn-number" onclick="addNumber('7')">7</button>
                <button class="btn-number" onclick="addNumber('8')">8</button>
                <button class="btn-number" onclick="addNumber('9')">9</button>
                <button class="btn-operator" onclick="addOperator('*')">×</button>
                <button class="btn-operator advanced-row" onclick="addOperator(')')">)</button>

                <button class="btn-number" onclick="addNumber('4')">4</button>
                <button class="btn-number" onclick="addNumber('5')">5</button>
                <button class="btn-number" onclick="addNumber('6')">6</button>
                <button class="btn-operator" onclick="addOperator('-')">-</button>
                <button class="btn-function advanced-row" onclick="factorial()">n!</button>

                <button class="btn-number" onclick="addNumber('1')">1</button>
                <button class="btn-number" onclick="addNumber('2')">2</button>
                <button class="btn-number" onclick="addNumber('3')">3</button>
                <button class="btn-operator" onclick="addOperator('+')">+</button>
                <button class="btn-function advanced-row" onclick="addFunction('abs(')">|x|</button>

                <button class="btn-number" onclick="addNumber('0')">0</button>
                <button class="btn-number" onclick="addNumber('.')">.</button>
                <button class="btn-equals" onclick="calculate()">=</button>
            </div>
        </div>
    </div>

    <?php if(file_exists('seo/schema.php')) { include 'seo/schema.php'; } ?>

    <script>
        let expression = '0';
        let result = '0';
        let isCalculated = false;

        let isRadians = false;
        
        function setMode(mode) {
            document.querySelectorAll('.mode-btn').forEach(btn => btn.classList.remove('active'));
            event.target.classList.add('active');
            
            const calc = document.getElementById('calculator');
            if (mode === 'scientific') {
                calc.classList.add('scientific-mode');
                calc.classList.remove('basic-mode');
            } else {
                calc.classList.remove('scientific-mode');
                calc.classList.add('basic-mode');
            }
        }
        
        function toggleAngleMode() {
            isRadians = !isRadians;
            const modeBtn = document.getElementById('angle-mode');
            modeBtn.textContent = isRadians ? 'Rad' : 'Deg';
            modeBtn.classList.toggle('active', isRadians);
        }
        
        function getTrigFunction(func, value) {
            // Convert degrees to radians if needed
            if (!isRadians && (func === 'sin' || func === 'cos' || func === 'tan' || 
                              func === 'asin' || func === 'acos' || func === 'atan')) {
                if (func === 'sin') return Math.sin(value * Math.PI / 180);
                if (func === 'cos') return Math.cos(value * Math.PI / 180);
                if (func === 'tan') return Math.tan(value * Math.PI / 180);
            } else {
                if (func === 'sin') return Math.sin(value);
                if (func === 'cos') return Math.cos(value);
                if (func === 'tan') return Math.tan(value);
            }
            
            // For inverse functions
            if (!isRadians && (func === 'asin' || func === 'acos' || func === 'atan')) {
                let result;
                if (func === 'asin') result = Math.asin(value);
                if (func === 'acos') result = Math.acos(value);
                if (func === 'atan') result = Math.atan(value);
                return result * 180 / Math.PI; // Convert back to degrees
            } else {
                if (func === 'asin') return Math.asin(value);
                if (func === 'acos') return Math.acos(value);
                if (func === 'atan') return Math.atan(value);
            }
        }

        function updateDisplay() {
            document.getElementById('expression').textContent = expression;
            document.getElementById('result').textContent = result;
        }

        function addNumber(num) {
            if (expression === '0' || expression === 'Error') {
                expression = num;
            } else {
                expression += num;
            }
            updateDisplay();
        }

        function addOperator(op) {
            if (expression === 'Error') expression = '0';
            expression += op;
            updateDisplay();
        }

        function addFunction(func) {
            if (expression === '0' || expression === 'Error') {
                if (func === '1/x') {
                    expression = '1/';
                } else {
                    expression = func;
                }
            } else {
                if (func === '1/x') {
                    expression = '1/(' + expression + ')';
                } else {
                    expression += func;
                }
            }
            updateDisplay();
        }

        function addValue(value) {
            if (expression === '0' || expression === 'Error') {
                if (value === '0') {
                    // Handle sign change (±)
                    if (expression !== '0' && expression !== 'Error') {
                        expression = expression.startsWith('-') ? expression.slice(1) : '-' + expression;
                    } else {
                        expression = value;
                    }
                } else {
                    expression = value;
                }
            } else {
                if (value === '0') {
                    // Handle sign change (±)
                    expression = expression.startsWith('-') ? expression.slice(1) : '-' + expression;
                } else {
                    expression += value;
                }
            }
            updateDisplay();
        }

        function clearAll() {
            expression = '0';
            result = '0';
            isCalculated = false;
            updateDisplay();
        }

        function clearEntry() {
            expression = '0';
            updateDisplay();
        }

        function backspace() {
            if (expression.length > 1) {
                expression = expression.slice(0, -1);
            } else {
                expression = '0';
            }
            updateDisplay();
        }

        function factorial() {
            try {
                let num = parseFloat(expression);
                if (num < 0 || !Number.isInteger(num)) {
                    expression = 'Error';
                    result = 'Error';
                } else {
                    let calcResult = 1;
                    for (let i = 2; i <= num; i++) {
                        calcResult *= i;
                    }
                    result = calcResult.toString();
                }
            } catch (e) {
                expression = 'Error';
                result = 'Error';
            }
            updateDisplay();
        }

        function calculate() {
            try {
                // Replace operators and functions for evaluation
                let exprToEvaluate = expression
                    .replace(/×/g, '*')
                    .replace(/÷/g, '/')
                    .replace(/\^/g, '**')
                    .replace(/sin\(/g, 'Math.sin(')
                    .replace(/cos\(/g, 'Math.cos(')
                    .replace(/tan\(/g, 'Math.tan(')
                    .replace(/asin\(/g, 'Math.asin(')
                    .replace(/acos\(/g, 'Math.acos(')
                    .replace(/atan\(/g, 'Math.atan(')
                    .replace(/log\(/g, 'Math.log10(')
                    .replace(/ln\(/g, 'Math.log(')
                    .replace(/sqrt\(/g, 'Math.sqrt(')
                    .replace(/cbrt\(/g, 'Math.cbrt(')
                    .replace(/exp\(/g, 'Math.exp(')
                    .replace(/abs\(/g, 'Math.abs(')
                    .replace(/round\(/g, 'Math.round(')
                    .replace(/pow\(/g, 'Math.pow(');

                let calcResult = eval(exprToEvaluate);
                
                // Round to 10 decimal places to avoid floating point errors
                calcResult = Math.round(calcResult * 10000000000) / 10000000000;
                
                result = calcResult.toString();
                isCalculated = true;
            } catch (e) {
                expression = 'Error';
                result = 'Error';
            }
            updateDisplay();
        }

        // Keyboard support
        document.addEventListener('keydown', function(e) {
            if (e.key >= '0' && e.key <= '9') addNumber(e.key);
            else if (e.key === '.') addNumber('.');
            else if (e.key === '+') addOperator('+');
            else if (e.key === '-') addOperator('-');
            else if (e.key === '*') addOperator('*');
            else if (e.key === '/') addOperator('/');
            else if (e.key === 'Enter') calculate();
            else if (e.key === 'Escape') clearAll();
            else if (e.key === 'Backspace') backspace();
        });
    </script>

    <?php if(file_exists('../../footer.php')) { include '../../footer.php'; } ?>
</body>
</html>
