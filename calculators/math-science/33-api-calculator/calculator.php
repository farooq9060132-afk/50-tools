<?php
// calculator.php
// Purpose: API Calculator - Math Expression Evaluator with API Documentation
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php 
    if(file_exists('seo/meta.php')) { include 'seo/meta.php'; } 
    else { echo '<title>API Calculator</title>'; }
    
    if(file_exists('seo/og-tags.php')) { include 'seo/og-tags.php'; }
    ?>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root {
            --primary-color: #14B8A6;
            --secondary-color: #0D9488;
            --bg-gradient: linear-gradient(135deg, #F0FDFA 0%, #CCFBF1 100%);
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
        
        .calculator-container { max-width: 1200px; margin: 40px auto; }
        
        .header-section { text-align: center; margin-bottom: 40px; }
        .header-section h1 { color: var(--text-dark); margin: 15px 0; font-weight: 800; font-size: 2.5rem; }
        .header-section p { color: var(--text-light); font-size: 1.1rem; }

        .calc-card {
            background: white;
            padding: 50px;
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(20, 184, 166, 0.15);
            display: flex;
            gap: 50px;
            flex-wrap: wrap;
        }

        .col-left, .col-right { flex: 1; min-width: 320px; }

        .input-section {
            background: linear-gradient(135deg, #F0FDFA, #CCFBF1);
            padding: 35px;
            border-radius: 20px;
            border: 2px solid #99F6E4;
            margin-bottom: 25px;
        }

        .section-title { color: var(--secondary-color); font-size: 1.3rem; font-weight: 700; margin-bottom: 20px; }
        
        textarea, input {
            width: 100%;
            padding: 15px;
            border: 2px solid #99F6E4;
            border-radius: 12px;
            font-size: 1rem;
            font-family: 'Courier New', monospace;
            background: white;
            color: var(--text-dark);
            resize: vertical;
        }

        textarea { min-height: 120px; }
        textarea:focus, input:focus { border-color: var(--primary-color); outline: none; }

        .btn {
            padding: 15px 30px;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            font-size: 1rem;
            transition: all 0.3s ease;
            margin-top: 15px;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            width: 100%;
        }

        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 10px 25px rgba(20, 184, 166, 0.3); }

        .results-display {
            background: linear-gradient(135deg, #14B8A6, #0D9488);
            padding: 40px;
            border-radius: 20px;
            color: white;
            margin-bottom: 30px;
            text-align: center;
        }

        .result-value { font-size: 3.5rem; font-weight: 800; margin: 15px 0; word-wrap: break-word; }
        .result-label { font-size: 0.9rem; text-transform: uppercase; opacity: 0.9; }

        .api-docs {
            background: #F8FAFC;
            padding: 30px;
            border-radius: 16px;
            border-left: 5px solid var(--primary-color);
            margin-top: 30px;
        }

        .api-docs h3 { color: var(--secondary-color); margin-bottom: 15px; font-size: 1.2rem; }
        .api-docs code {
            background: #1E293B;
            color: #10B981;
            padding: 2px 8px;
            border-radius: 4px;
            font-family: 'Courier New', monospace;
        }

        .api-docs pre {
            background: #1E293B;
            color: #E2E8F0;
            padding: 20px;
            border-radius: 12px;
            overflow-x: auto;
            margin: 15px 0;
            font-family: 'Courier New', monospace;
            line-height: 1.6;
        }

        .example-section {
            background: #FEF3C7;
            border-left: 5px solid #F59E0B;
            padding: 25px;
            border-radius: 16px;
            margin-bottom: 20px;
        }

        .example-section h4 { color: #D97706; margin-bottom: 15px; }
        .example-section ul { margin-left: 20px; }
        .example-section li { margin-bottom: 10px; color: var(--text-dark); line-height: 1.6; }

        .copy-btn {
            background: #E0E7FF;
            color: var(--primary-color);
            padding: 8px 16px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            font-size: 0.9rem;
            margin-top: 10px;
        }

        .copy-btn:hover { background: #C7D2FE; }

        @media (max-width: 768px) {
            .calc-card { padding: 30px 20px; }
        }
    </style>
</head>
<body>

    <?php if(file_exists('../../header.php')) { include '../../header.php'; } ?>

    <div class="calculator-container">
        <div class="header-section">
            <h1>🔢 API Calculator</h1>
            <p>Evaluate mathematical expressions with our powerful API</p>
        </div>

        <div class="calc-card">
            <div class="col-left">
                <div class="input-section">
                    <div class="section-title">Expression Evaluator</div>
                    <textarea id="expression" placeholder="Enter mathematical expression...
Examples:
2 + 2
(10 * 5) - 3
sqrt(16) + pow(2, 3)
sin(45) * cos(30)">2 + 2 * 3</textarea>
                    
                    <button class="btn btn-primary" onclick="evaluateExpression()">
                        <i class="fas fa-calculator"></i> Calculate
                    </button>
                </div>

                <div class="example-section">
                    <h4>📝 Supported Operations</h4>
                    <ul>
                        <li><code>+</code> <code>-</code> <code>*</code> <code>/</code> - Basic arithmetic</li>
                        <li><code>sqrt(x)</code> - Square root</li>
                        <li><code>pow(x, y)</code> - Power (x^y)</li>
                        <li><code>sin(x)</code> <code>cos(x)</code> <code>tan(x)</code> - Trigonometry</li>
                        <li><code>log(x)</code> - Logarithm (base 10)</li>
                        <li><code>abs(x)</code> - Absolute value</li>
                        <li><code>PI</code> <code>E</code> - Mathematical constants</li>
                    </ul>
                </div>
            </div>

            <div class="col-right">
                <div class="results-display">
                    <div class="result-label">Result</div>
                    <div class="result-value" id="result">0</div>
                </div>

                <div class="api-docs">
                    <h3>🚀 API Documentation</h3>
                    <p style="margin-bottom: 20px; color: var(--text-dark);">Use our RESTful API to evaluate expressions programmatically:</p>
                    
                    <h4 style="color: var(--text-dark); margin-bottom: 10px;">Endpoint</h4>
                    <pre>POST /api-calculator/api.php</pre>

                    <h4 style="color: var(--text-dark); margin: 20px 0 10px;">Request Body</h4>
                    <pre>{
  "expression": "2 + 2 * 3"
}</pre>

                    <h4 style="color: var(--text-dark); margin: 20px 0 10px;">Response</h4>
                    <pre>{
  "success": true,
  "expression": "2 + 2 * 3",
  "result": 8,
  "timestamp": "2025-12-26T18:58:01Z"
}</pre>

                    <h4 style="color: var(--text-dark); margin: 20px 0 10px;">Example (JavaScript)</h4>
                    <pre>fetch('/calculators/math-science/33-api-calculator/api.php', {
  method: 'POST',
  headers: { 'Content-Type': 'application/json' },
  body: JSON.stringify({ expression: '2 + 2' })
})
.then(res => res.json())
.then(data => console.log(data.result));</pre>

                    <button class="copy-btn" onclick="copyAPIExample()">
                        <i class="fas fa-copy"></i> Copy Example
                    </button>
                </div>
            </div>
        </div>
    </div>

    <?php if(file_exists('seo/schema.php')) { include 'seo/schema.php'; } ?>

    <script>
        function evaluateExpression() {
            const expression = document.getElementById('expression').value.trim();
            
            if (!expression) {
                document.getElementById('result').textContent = 'Error: Empty expression';
                return;
            }

            try {
                // Replace common math functions
                let evalExpr = expression
                    .replace(/sqrt\(/g, 'Math.sqrt(')
                    .replace(/pow\(/g, 'Math.pow(')
                    .replace(/sin\(/g, 'Math.sin(')
                    .replace(/cos\(/g, 'Math.cos(')
                    .replace(/tan\(/g, 'Math.tan(')
                    .replace(/log\(/g, 'Math.log10(')
                    .replace(/ln\(/g, 'Math.log(')
                    .replace(/abs\(/g, 'Math.abs(')
                    .replace(/PI/g, 'Math.PI')
                    .replace(/E/g, 'Math.E');

                // Evaluate the expression
                let result = eval(evalExpr);
                
                // Round to avoid floating point errors
                result = Math.round(result * 100000000) / 100000000;
                
                document.getElementById('result').textContent = result;
            } catch (error) {
                document.getElementById('result').textContent = 'Error: Invalid expression';
            }
        }

        function copyAPIExample() {
            const example = `fetch('/calculators/math-science/33-api-calculator/api.php', {
  method: 'POST',
  headers: { 'Content-Type': 'application/json' },
  body: JSON.stringify({ expression: '2 + 2' })
})
.then(res => res.json())
.then(data => console.log(data.result));`;

            navigator.clipboard.writeText(example).then(() => {
                const btn = event.target.closest('.copy-btn');
                const originalText = btn.innerHTML;
                btn.innerHTML = '<i class="fas fa-check"></i> Copied!';
                setTimeout(() => {
                    btn.innerHTML = originalText;
                }, 2000);
            });
        }

        // Auto-evaluate on load
        window.onload = function() {
            evaluateExpression();
        };

        // Enter key to calculate
        document.getElementById('expression').addEventListener('keydown', function(e) {
            if (e.key === 'Enter' && e.ctrlKey) {
                evaluateExpression();
            }
        });
    </script>

    <?php if(file_exists('../../footer.php')) { include '../../footer.php'; } ?>
</body>
</html>
