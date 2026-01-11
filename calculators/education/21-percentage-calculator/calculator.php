<div class="percentage-calculator-wrapper">
    <style>
        .percentage-calculator-wrapper {
            max-width: 800px;
            margin: 0 auto;
            font-family: 'Inter', sans-serif;
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            padding: 24px;
        }

        .calculator-tabs {
            display: flex;
            gap: 8px;
            margin-bottom: 24px;
            flex-wrap: wrap;
        }

        .tab-button {
            padding: 12px 20px;
            background: #f5f7fa;
            border: 1px solid #e1e5eb;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 500;
            color: #4b5563;
            transition: all 0.2s ease;
        }

        .tab-button:hover {
            background: #eef2f7;
        }

        .tab-button.active {
            background: #3b82f6;
            color: white;
            border-color: #3b82f6;
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }

        .calculator-card {
            background: #f8fafc;
            border-radius: 10px;
            padding: 24px;
            margin-bottom: 20px;
            border: 1px solid #e2e8f0;
        }

        .calculator-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 16px;
        }

        .input-group {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 16px;
            flex-wrap: wrap;
        }

        .input-group input {
            padding: 12px 16px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 1rem;
            min-width: 120px;
            transition: border-color 0.2s;
        }

        .input-group input:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .input-label {
            font-weight: 500;
            color: #334155;
        }

        .btn-calculate {
            background: #3b82f6;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.2s;
        }

        .btn-calculate:hover {
            background: #2563eb;
        }

        .result {
            margin-top: 20px;
            padding: 16px;
            background: #eff6ff;
            border-radius: 8px;
            border-left: 4px solid #3b82f6;
            font-weight: 500;
            color: #1e40af;
        }

        .sub-calculator {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
        }

        .sub-calculator-title {
            font-size: 1rem;
            font-weight: 600;
            color: #334155;
            margin-bottom: 12px;
        }

        @media (max-width: 640px) {
            .input-group {
                flex-direction: column;
                align-items: stretch;
            }
            
            .input-group input {
                width: 100%;
            }
            
            .calculator-tabs {
                flex-direction: column;
            }
        }
    </style>

    <h2 class="calculator-title">Percentage Calculator</h2>
    <p>Calculate percentages, differences, and changes with our advanced calculator</p>

    <!-- Tabs -->
    <div class="calculator-tabs">
        <button class="tab-button active" data-tab="general">General Percentage</button>
        <button class="tab-button" data-tab="phrases">Common Phrases</button>
        <button class="tab-button" data-tab="difference">Percentage Difference</button>
        <button class="tab-button" data-tab="change">Percentage Change</button>
    </div>

    <!-- Tab Contents -->
    <div class="tab-content active" id="general-tab">
        <div class="calculator-card">
            <h3 class="calculator-title">General Percentage</h3>
            <p>Calculate X% of Y</p>
            
            <div class="input-group">
                <span class="input-label">What is</span>
                <input type="number" id="general-percent" placeholder="25" oninput="calculateGeneral()">
                <span class="input-label">% of</span>
                <input type="number" id="general-value" placeholder="200" oninput="calculateGeneral()">
            </div>
            
            <div id="general-result" class="result"></div>
        </div>
    </div>

    <div class="tab-content" id="phrases-tab">
        <div class="calculator-card">
            <h3 class="calculator-title">Common Phrases</h3>
            <p>Three common percentage calculations</p>
            
            <div class="sub-calculator">
                <h4 class="sub-calculator-title">What is X% of Y?</h4>
                <div class="input-group">
                    <input type="number" id="phrase-x1" placeholder="25" oninput="calculatePhrase1()">
                    <span class="input-label">% of</span>
                    <input type="number" id="phrase-y1" placeholder="200" oninput="calculatePhrase1()">
                </div>
                <div id="phrase-result-1" class="result"></div>
            </div>
            
            <div class="sub-calculator">
                <h4 class="sub-calculator-title">X is what % of Y?</h4>
                <div class="input-group">
                    <input type="number" id="phrase-v1" placeholder="50" oninput="calculatePhrase2()">
                    <span class="input-label">is what % of</span>
                    <input type="number" id="phrase-v2" placeholder="200" oninput="calculatePhrase2()">
                </div>
                <div id="phrase-result-2" class="result"></div>
            </div>
            
            <div class="sub-calculator">
                <h4 class="sub-calculator-title">X is Y% of what?</h4>
                <div class="input-group">
                    <input type="number" id="phrase-v3" placeholder="50" oninput="calculatePhrase3()">
                    <span class="input-label">is</span>
                    <input type="number" id="phrase-p3" placeholder="25" oninput="calculatePhrase3()">
                    <span class="input-label">% of what?</span>
                </div>
                <div id="phrase-result-3" class="result"></div>
            </div>
        </div>
    </div>

    <div class="tab-content" id="difference-tab">
        <div class="calculator-card">
            <h3 class="calculator-title">Percentage Difference</h3>
            <p>Difference between two values</p>
            
            <div class="input-group">
                <input type="number" id="diff-value1" placeholder="Value 1" oninput="calculateDifference()">
                <span class="input-label">and</span>
                <input type="number" id="diff-value2" placeholder="Value 2" oninput="calculateDifference()">
            </div>
            
            <div id="difference-result" class="result"></div>
        </div>
    </div>

    <div class="tab-content" id="change-tab">
        <div class="calculator-card">
            <h3 class="calculator-title">Percentage Change</h3>
            <p>Calculate increase or decrease from Value 1 to Value 2</p>
            
            <div class="input-group">
                <input type="number" id="change-value1" placeholder="Initial Value" oninput="calculateChange()">
                <span class="input-label">to</span>
                <input type="number" id="change-value2" placeholder="Final Value" oninput="calculateChange()">
            </div>
            
            <div id="change-result" class="result"></div>
        </div>
    </div>

    <script>
        // Tab switching functionality
        document.querySelectorAll('.tab-button').forEach(button => {
            button.addEventListener('click', () => {
                // Remove active class from all buttons and tabs
                document.querySelectorAll('.tab-button').forEach(btn => btn.classList.remove('active'));
                document.querySelectorAll('.tab-content').forEach(tab => tab.classList.remove('active'));
                
                // Add active class to clicked button
                button.classList.add('active');
                
                // Show corresponding tab content
                const tabId = button.getAttribute('data-tab');
                document.getElementById(`${tabId}-tab`).classList.add('active');
            });
        });

        // General Percentage Calculator: X% of Y
        function calculateGeneral() {
            const percent = parseFloat(document.getElementById('general-percent').value);
            const value = parseFloat(document.getElementById('general-value').value);
            
            if (!isNaN(percent) && !isNaN(value)) {
                const result = (percent / 100) * value;
                document.getElementById('general-result').innerHTML = `${percent}% of ${value} = <strong>${result.toFixed(2)}</strong>`;
            } else {
                document.getElementById('general-result').innerHTML = '';
            }
        }

        // Phrase 1: What is X% of Y?
        function calculatePhrase1() {
            const x = parseFloat(document.getElementById('phrase-x1').value);
            const y = parseFloat(document.getElementById('phrase-y1').value);
            
            if (!isNaN(x) && !isNaN(y)) {
                const result = (x / 100) * y;
                document.getElementById('phrase-result-1').innerHTML = `What is ${x}% of ${y}? <strong>${result.toFixed(2)}</strong>`;
            } else {
                document.getElementById('phrase-result-1').innerHTML = '';
            }
        }

        // Phrase 2: X is what % of Y?
        function calculatePhrase2() {
            const v1 = parseFloat(document.getElementById('phrase-v1').value);
            const v2 = parseFloat(document.getElementById('phrase-v2').value);
            
            if (!isNaN(v1) && !isNaN(v2) && v2 !== 0) {
                const result = (v1 / v2) * 100;
                document.getElementById('phrase-result-2').innerHTML = `${v1} is what % of ${v2}? <strong>${result.toFixed(2)}%</strong>`;
            } else if (v2 === 0) {
                document.getElementById('phrase-result-2').innerHTML = 'Cannot divide by zero';
            } else {
                document.getElementById('phrase-result-2').innerHTML = '';
            }
        }

        // Phrase 3: X is Y% of what?
        function calculatePhrase3() {
            const v3 = parseFloat(document.getElementById('phrase-v3').value);
            const p3 = parseFloat(document.getElementById('phrase-p3').value);
            
            if (!isNaN(v3) && !isNaN(p3) && p3 !== 0) {
                const result = v3 / (p3 / 100);
                document.getElementById('phrase-result-3').innerHTML = `${v3} is ${p3}% of what? <strong>${result.toFixed(2)}</strong>`;
            } else if (p3 === 0) {
                document.getElementById('phrase-result-3').innerHTML = 'Cannot divide by zero';
            } else {
                document.getElementById('phrase-result-3').innerHTML = '';
            }
        }

        // Percentage Difference Calculator: |V1 - V2| / ((V1 + V2)/2) * 100
        function calculateDifference() {
            const val1 = parseFloat(document.getElementById('diff-value1').value);
            const val2 = parseFloat(document.getElementById('diff-value2').value);
            
            if (!isNaN(val1) && !isNaN(val2)) {
                const average = (val1 + val2) / 2;
                if (average !== 0) {
                    const difference = Math.abs(val1 - val2) / Math.abs(average) * 100;
                    document.getElementById('difference-result').innerHTML = `Percentage difference between ${val1} and ${val2}: <strong>${difference.toFixed(2)}%</strong>`;
                } else {
                    document.getElementById('difference-result').innerHTML = 'Average of values is zero, cannot calculate difference';
                }
            } else {
                document.getElementById('difference-result').innerHTML = '';
            }
        }

        // Percentage Change Calculator: (V2 - V1) / |V1| * 100
        function calculateChange() {
            const val1 = parseFloat(document.getElementById('change-value1').value);
            const val2 = parseFloat(document.getElementById('change-value2').value);
            
            if (!isNaN(val1) && !isNaN(val2)) {
                if (val1 !== 0) {
                    const change = ((val2 - val1) / Math.abs(val1)) * 100;
                    const changeType = val2 >= val1 ? 'Increase' : 'Decrease';
                    document.getElementById('change-result').innerHTML = `From ${val1} to ${val2}: <strong>${change.toFixed(2)}% ${changeType}</strong>`;
                } else {
                    document.getElementById('change-result').innerHTML = 'Initial value is zero, cannot calculate change';
                }
            } else {
                document.getElementById('change-result').innerHTML = '';
            }
        }

        // Initialize calculations on page load
        window.onload = function() {
            calculateGeneral();
            calculatePhrase1();
            calculatePhrase2();
            calculatePhrase3();
            calculateDifference();
            calculateChange();
        };
    </script>
</div>