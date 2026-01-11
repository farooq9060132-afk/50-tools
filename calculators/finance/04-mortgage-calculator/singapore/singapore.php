<?php
// singapore.php
// Purpose: Singapore Mortgage Calculator (HDB/Bank Loans + Stamp Duty + TDSR/MSR)
?>
<!DOCTYPE html>
<html lang="en-SG">
<head>
    <?php 
    if(file_exists('seo/meta.php')) { include 'seo/meta.php'; } 
    else { echo '<title>Singapore Mortgage Calculator (SGD)</title>'; }
    
    if(file_exists('seo/og-tags.php')) { include 'seo/og-tags.php'; }
    ?>

    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root {
            /* Singapore Flag inspired colors */
            --primary-color: #EE2536; /* Singapore Red */
            --secondary-color: #333;
            --bg-color: #f5f5f5;
            --highlight: #EE2536;
        }

        body { font-family: 'Roboto', sans-serif; background-color: var(--bg-color); margin: 0; padding: 0; }
        
        .calculator-container { max-width: 1000px; margin: 40px auto; padding: 20px; }
        
        .header-section { text-align: center; margin-bottom: 30px; }
        .header-section h1 { color: var(--secondary-color); margin-bottom: 5px; }
        .sg-badge { background: var(--primary-color); color: white; padding: 5px 15px; border-radius: 20px; font-size: 0.8rem; font-weight: bold; }
        
        .calc-card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
        }

        .col-left, .col-right { flex: 1; min-width: 300px; }

        /* Inputs */
        .input-group { margin-bottom: 20px; }
        label { display: block; font-weight: 500; margin-bottom: 8px; color: var(--secondary-color); font-size: 0.95rem; }
        input, select {
            width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 8px; font-size: 16px; transition: border 0.3s;
        }
        input:focus { border-color: var(--primary-color); outline: none; }

        /* Loan Type Toggle */
        .loan-toggle { display: flex; gap: 10px; margin-bottom: 20px; }
        .toggle-btn { flex: 1; padding: 12px; border: 1px solid #ddd; background: #fff; cursor: pointer; border-radius: 8px; font-weight: 600; transition: 0.3s; }
        .toggle-btn.active { background: var(--primary-color); color: white; border-color: var(--primary-color); }

        .btn-calc {
            width: 100%; padding: 15px; background: var(--primary-color); color: white; border: none; border-radius: 8px; font-size: 1.1rem; font-weight: bold; cursor: pointer; transition: 0.3s; margin-top: 10px;
        }
        .btn-calc:hover { background: #c01e2c; }

        /* Results */
        .results-box {
            background: #fff0f1;
            padding: 25px;
            border-radius: 12px;
            text-align: center;
            border: 1px solid #ffdce0;
        }
        .monthly-val { font-size: 2.5rem; color: var(--primary-color); font-weight: bold; margin: 10px 0; }
        
        /* Costs Table */
        .costs-table { width: 100%; border-collapse: collapse; margin-top: 25px; }
        .costs-table td { padding: 12px 5px; border-bottom: 1px solid #eee; font-size: 0.95rem; }
        .costs-table tr:last-child td { border-bottom: none; font-weight: bold; color: var(--secondary-color); font-size: 1.1rem; }
        .cost-label { color: #555; }
        .cost-amount { text-align: right; font-weight: 600; }
        
        /* Ratios Section */
        .ratios-section { margin-top: 30px; padding-top: 20px; border-top: 1px solid #eee; }
        .ratio-box { display: flex; justify-content: space-between; margin-bottom: 10px; }
        .ratio-label { font-weight: 500; color: #555; }
        .ratio-value { font-weight: bold; }
        .status-pass { color: #28a745; }
        .status-fail { color: #dc3545; }

    </style>
</head>
<body>

    <?php if(file_exists('../../header.php')) { include '../../header.php'; } ?>

    <div class="calculator-container">
        <div class="header-section">
            <span class="sg-badge">Singapore</span>
            <h1><i class="fas fa-building"></i> SG Mortgage Calculator</h1>
            <p style="color:#666;">HDB & Bank Loans | BSD & Ratios</p>
        </div>

        <div class="calc-card">
            <div class="col-left">
                
                <label>Loan Type:</label>
                <div class="loan-toggle">
                    <button class="toggle-btn active" onclick="setLoanType('bank')" id="btnBank">Bank Loan</button>
                    <button class="toggle-btn" onclick="setLoanType('hdb')" id="btnHDB">HDB Loan</button>
                </div>

                <div class="input-group">
                    <label>Property Price (S$)</label>
                    <input type="number" id="purchasePrice" value="800000" oninput="calculateSG()">
                </div>

                <div class="input-group">
                    <label>Down Payment (S$) <span id="minDownInfo" style="font-size:0.8em; color:#EE2536;">(Min 25%)</span></label>
                    <input type="number" id="deposit" value="200000" oninput="calculateSG()">
                </div>

                <div class="input-group">
                    <label>Interest Rate (%)</label>
                    <input type="number" id="interestRate" value="3.5" step="0.1" oninput="calculateSG()">
                </div>

                <div class="input-group">
                    <label>Loan Tenure (Years)</label>
                    <select id="term" onchange="calculateSG()">
                        <option value="15">15 Years</option>
                        <option value="20">20 Years</option>
                        <option value="25" selected>25 Years</option>
                        <option value="30">30 Years (Bank Only)</option>
                    </select>
                </div>
                
                <div class="input-group" style="border-top:1px solid #eee; padding-top:20px;">
                    <label>Gross Monthly Income (S$) <span style="font-weight:normal; font-size:0.8em;">(For TDSR/MSR)</span></label>
                    <input type="number" id="income" value="8000" oninput="calculateSG()">
                </div>

                <button class="btn-calc" onclick="calculateSG()">Calculate Repayment</button>
            </div>

            <div class="col-right">
                <div class="results-box">
                    <div style="color:#555; font-size:0.9rem;">Estimated Monthly Repayment</div>
                    <div class="monthly-val" id="monthlyResult">S$ 0</div>
                    <div style="font-size:0.9rem; color:#666;">Loan Amount: <span id="totalLoan">0</span></div>
                </div>

                <h4 style="margin-top:25px; margin-bottom:10px; color:var(--secondary-color);">Estimated Upfront Costs</h4>
                
                <table class="costs-table">
                    <tr>
                        <td class="cost-label">Cash/CPF Down Payment</td>
                        <td class="cost-amount" id="resDeposit">S$ 0</td>
                    </tr>
                    <tr>
                        <td class="cost-label">Buyer's Stamp Duty (BSD)</td>
                        <td class="cost-amount" id="resBSD">S$ 0</td>
                    </tr>
                    <tr>
                        <td class="cost-label">Legal Fees (Est.)</td>
                        <td class="cost-amount" id="resLegal">S$ 2,500</td>
                    </tr>
                    <tr style="background-color:#f9f9f9;">
                        <td>TOTAL UPFRONT CASH/CPF</td>
                        <td class="cost-amount" style="color:#EE2536;" id="resTotalUpfront">S$ 0</td>
                    </tr>
                </table>
                <div style="font-size: 0.8rem; color: #666; margin-top: 5px; text-align: right;">* Excludes ABSD (if applicable)</div>

                <div class="ratios-section">
                    <h4 style="margin-bottom:15px; color:var(--secondary-color);">Affordability Ratios (Est.)</h4>
                    <div class="ratio-box">
                        <span class="ratio-label">TDSR (Limit 55%):</span>
                        <span class="ratio-value" id="tdsrResult">-</span>
                    </div>
                    <div class="ratio-box" id="msrBox" style="display:none;">
                        <span class="ratio-label">MSR (Limit 30%):</span>
                        <span class="ratio-value" id="msrResult">-</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php if(file_exists('seo/schema.php')) { include 'seo/schema.php'; } ?>

    <script>
        let loanType = 'bank';

        function setLoanType(type) {
            loanType = type;
            
            // Update UI buttons
            document.getElementById('btnBank').className = (type === 'bank') ? 'toggle-btn active' : 'toggle-btn';
            document.getElementById('btnHDB').className = (type === 'hdb') ? 'toggle-btn active' : 'toggle-btn';

            // Update Logic based on type
            const rateInput = document.getElementById('interestRate');
            const minDownInfo = document.getElementById('minDownInfo');
            const msrBox = document.getElementById('msrBox');
            const termSelect = document.getElementById('term');

            if (type === 'hdb') {
                rateInput.value = 2.6; // Current HDB Concessionary Rate
                minDownInfo.innerText = "(Min 20%)"; // HDB Loan Min Down
                msrBox.style.display = 'flex'; // Show MSR for HDB
                
                // HDB Loan max tenure is 25 years
                if (termSelect.value == 30) termSelect.value = 25;
                termSelect.options[3].disabled = true;

            } else {
                rateInput.value = 3.5; // Typical Bank floating rate example
                minDownInfo.innerText = "(Min 25%)"; // Bank Loan Min Down
                msrBox.style.display = 'none'; // Hide MSR for private/bank loan properties (usually)
                termSelect.options[3].disabled = false;
            }

            calculateSG();
        }

        function calculateSG() {
            // 1. Get Values
            let price = parseFloat(document.getElementById('purchasePrice').value) || 0;
            let deposit = parseFloat(document.getElementById('deposit').value) || 0;
            let rate = parseFloat(document.getElementById('interestRate').value) || 0;
            let years = parseFloat(document.getElementById('term').value) || 25;
            let income = parseFloat(document.getElementById('income').value) || 0;

            // 2. Loan Calculation
            let loanAmount = price - deposit;
            if (loanAmount < 0) loanAmount = 0;

            let monthlyRate = (rate / 100) / 12;
            let totalMonths = years * 12;
            let monthlyPayment = 0;

            if (loanAmount > 0 && monthlyRate > 0) {
                let x = Math.pow(1 + monthlyRate, totalMonths);
                monthlyPayment = (loanAmount * monthlyRate * x) / (x - 1);
            }

            // 3. Buyer's Stamp Duty (BSD) Calculation (Rates as of Feb 2023)
            // First $180k: 1%
            // Next $180k: 2%
            // Next $640k: 3%
            // Next $500k: 4%
            // Next $1.5m: 5%
            // Remaining: 6%
            
            let bsd = 0;
            let remainingPrice = price;

            if (remainingPrice > 0) {
                let tier = Math.min(remainingPrice, 180000);
                bsd += tier * 0.01;
                remainingPrice -= tier;
            }
            if (remainingPrice > 0) {
                let tier = Math.min(remainingPrice, 180000);
                bsd += tier * 0.02;
                remainingPrice -= tier;
            }
            if (remainingPrice > 0) {
                let tier = Math.min(remainingPrice, 640000);
                bsd += tier * 0.03;
                remainingPrice -= tier;
            }
             if (remainingPrice > 0) {
                let tier = Math.min(remainingPrice, 500000);
                bsd += tier * 0.04;
                remainingPrice -= tier;
            }
            if (remainingPrice > 0) {
                let tier = Math.min(remainingPrice, 1500000);
                bsd += tier * 0.05;
                remainingPrice -= tier;
            }
            if (remainingPrice > 0) {
                bsd += remainingPrice * 0.06;
            }

            let legalFees = 2500; // Estimated
            let totalUpfront = deposit + bsd + legalFees;

            // 4. Ratios Calculation
            let tdsr = 0;
            let msr = 0;
            
            if (income > 0) {
                // Simplified TDSR: Assuming this mortgage is the only debt
                tdsr = (monthlyPayment / income) * 100;
                // MSR: Only applicable for HDB or EC
                msr = (monthlyPayment / income) * 100;
            }

            // 5. Formatting & UI Updates
            const fmt = new Intl.NumberFormat('en-SG', { style: 'currency', currency: 'SGD', maximumFractionDigits: 0 });
            const fmtDec = new Intl.NumberFormat('en-SG', { style: 'currency', currency: 'SGD', maximumFractionDigits: 2 });

            document.getElementById('monthlyResult').innerText = fmtDec.format(monthlyPayment);
            document.getElementById('totalLoan').innerText = fmt.format(loanAmount);

            document.getElementById('resDeposit').innerText = fmt.format(deposit);
            document.getElementById('resBSD').innerText = fmt.format(bsd);
            document.getElementById('resTotalUpfront').innerText = fmt.format(totalUpfront);

            // Update Ratios UI
            const tdsrEl = document.getElementById('tdsrResult');
            tdsrEl.innerText = tdsr.toFixed(1) + '%';
            tdsrEl.className = 'ratio-value ' + (tdsr <= 55 ? 'status-pass' : 'status-fail');

            if (loanType === 'hdb') {
                const msrEl = document.getElementById('msrResult');
                msrEl.innerText = msr.toFixed(1) + '%';
                msrEl.className = 'ratio-value ' + (msr <= 30 ? 'status-pass' : 'status-fail');
            }
        }

        // Init
        window.onload = function() {
            setLoanType('bank'); // Default to Bank Loan
        };
    </script>

    <?php if(file_exists('../../footer.php')) { include '../../footer.php'; } ?>
</body>
</html>
