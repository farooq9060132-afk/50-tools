<?php
// index.php
// Purpose: South Africa Bond Calculator (Transfer Duty + Repayments)
?>
<!DOCTYPE html>
<html lang="en-ZA">
<head>
    <?php 
    if(file_exists('seo/meta.php')) { include 'seo/meta.php'; } 
    else { echo '<title>Bond Calculator South Africa (ZAR)</title>'; }
    
    if(file_exists('seo/og-tags.php')) { include 'seo/og-tags.php'; }
    ?>

    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root {
            /* SA Flag Inspired but Professional */
            --primary-color: #007749; /* SA Green */
            --secondary-color: #333;
            --bg-color: #f5f5f5;
            --highlight: #E03C31; /* SA Red for costs */
        }

        body { font-family: 'Roboto', sans-serif; background-color: var(--bg-color); margin: 0; padding: 0; }
        
        .calculator-container { max-width: 900px; margin: 40px auto; padding: 20px; }
        
        .header-section { text-align: center; margin-bottom: 30px; }
        .header-section h1 { color: var(--secondary-color); margin-bottom: 5px; }
        
        .calc-card {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
        }

        .col-left, .col-right { flex: 1; min-width: 300px; }

        /* Inputs */
        .input-group { margin-bottom: 20px; }
        label { display: block; font-weight: 500; margin-bottom: 8px; color: var(--secondary-color); font-size: 0.95rem; }
        input, select {
            width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 4px; font-size: 16px; transition: border 0.3s;
        }
        input:focus { border-color: var(--primary-color); outline: none; }

        .btn-calc {
            width: 100%; padding: 15px; background: var(--primary-color); color: white; border: none; border-radius: 4px; font-size: 1.1rem; font-weight: bold; cursor: pointer; transition: 0.3s;
        }
        .btn-calc:hover { background: #005c38; }

        /* Results */
        .results-box {
            background: #e8f5e9;
            padding: 20px;
            border-radius: 8px;
            border: 1px solid #c8e6c9;
            text-align: center;
        }
        .monthly-val { font-size: 2.2rem; color: var(--primary-color); font-weight: bold; margin: 10px 0; }
        
        /* Costs Table */
        .costs-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .costs-table td { padding: 10px; border-bottom: 1px solid #eee; font-size: 0.9rem; }
        .costs-table tr:last-child td { border-bottom: none; font-weight: bold; color: var(--secondary-color); }
        .cost-label { color: #555; }
        .cost-amount { text-align: right; font-weight: 500; }
        .tax-warning { font-size: 0.8rem; color: #E03C31; margin-top: 5px; text-align: right; }

    </style>
</head>
<body>

    <?php if(file_exists('../../header.php')) { include '../../header.php'; } ?>

    <div class="calculator-container">
        <div class="header-section">
            <h1><i class="fas fa-home"></i> SA Bond Calculator</h1>
            <p style="color:#666;">Monthly Repayments & Transfer Costs (SARS)</p>
        </div>

        <div class="calc-card">
            <div class="col-left">
                
                <div class="input-group">
                    <label>Purchase Price (R)</label>
                    <input type="number" id="purchasePrice" value="1500000" oninput="calculateSA()">
                </div>

                <div class="input-group">
                    <label>Deposit Amount (R)</label>
                    <input type="number" id="deposit" value="150000" oninput="calculateSA()">
                </div>

                <div class="input-group">
                    <label>Interest Rate (Prime is approx 11.5%)</label>
                    <input type="number" id="interestRate" value="11.50" step="0.1" oninput="calculateSA()">
                </div>

                <div class="input-group">
                    <label>Bond Term</label>
                    <select id="term" onchange="calculateSA()">
                        <option value="20" selected>20 Years</option>
                        <option value="25">25 Years</option>
                        <option value="30">30 Years</option>
                    </select>
                </div>

                <button class="btn-calc" onclick="calculateSA()">Calculate Repayment</button>
            </div>

            <div class="col-right">
                <div class="results-box">
                    <div style="color:#555; font-size:0.9rem;">Monthly Repayment</div>
                    <div class="monthly-val" id="monthlyResult">R 0</div>
                    <div style="font-size:0.9rem; color:#666;">Total Loan: <span id="totalLoan">0</span></div>
                </div>

                <h4 style="margin-top:25px; margin-bottom:10px; color:var(--secondary-color);">Estimated One-off Costs</h4>
                
                <table class="costs-table">
                    <tr>
                        <td class="cost-label">Transfer Duty (Tax)</td>
                        <td class="cost-amount" id="resTransferDuty">R 0</td>
                    </tr>
                    <tr>
                        <td class="cost-label">Bond Registration Fees</td>
                        <td class="cost-amount" id="resBondFees">R 0</td>
                    </tr>
                    <tr>
                        <td class="cost-label">Transfer Attorney Fees</td>
                        <td class="cost-amount" id="resTransferFees">R 0</td>
                    </tr>
                    <tr style="background-color:#f9f9f9;">
                        <td>TOTAL EXTRA CASH</td>
                        <td class="cost-amount" style="color:#E03C31;" id="resTotalCosts">R 0</td>
                    </tr>
                </table>
                <div class="tax-warning">* Excludes VAT on attorney fees</div>
            </div>
        </div>
    </div>

    <?php if(file_exists('seo/schema.php')) { include 'seo/schema.php'; } ?>

    <script>
        window.onload = calculateSA;

        function calculateSA() {
            // 1. Get Values
            let price = parseFloat(document.getElementById('purchasePrice').value) || 0;
            let deposit = parseFloat(document.getElementById('deposit').value) || 0;
            let rate = parseFloat(document.getElementById('interestRate').value) || 0;
            let years = parseFloat(document.getElementById('term').value) || 20;

            // 2. Bond Calculation
            let loanAmount = price - deposit;
            if (loanAmount < 0) loanAmount = 0;

            let monthlyRate = (rate / 100) / 12;
            let totalMonths = years * 12;
            let monthlyPayment = 0;

            if (loanAmount > 0 && monthlyRate > 0) {
                let x = Math.pow(1 + monthlyRate, totalMonths);
                monthlyPayment = (loanAmount * monthlyRate * x) / (x - 1);
            }

            // 3. SARS Transfer Duty Calculation (2025 Rates Approx)
            // 0 - 1.1m: 0%
            // 1.1m - 1.5125m: 3% of value above 1.1m
            // 1.5125m - 2.1175m: 12,375 + 6% of value above 1.5125m
            // 2.1175m - 2.7225m: 48,675 + 8% of value above 2.1175m
            // 2.7225m - 12.1m: 97,075 + 11% of value above 2.7225m
            // 12.1m+: 1,128,600 + 13% of value above 12.1m
            
            let duty = 0;
            if (price > 1100000) {
                if (price <= 1512500) {
                    duty = (price - 1100000) * 0.03;
                } else if (price <= 2117500) {
                    duty = 12375 + (price - 1512500) * 0.06;
                } else if (price <= 2722500) {
                    duty = 48675 + (price - 2117500) * 0.08;
                } else if (price <= 12100000) {
                    duty = 97075 + (price - 2722500) * 0.11;
                } else {
                    duty = 1128600 + (price - 12100000) * 0.13;
                }
            }

            // 4. Estimation of Attorney Fees (Rough Scale based on Price)
            // These are estimations as attorneys vary
            let bondRegFee = 0;
            let transferFee = 0;
            
            // Simplified estimation logic for calculator
            if (price > 0) {
                bondRegFee = 3500 + (loanAmount * 0.012); 
                transferFee = 3500 + (price * 0.012);
            }

            let totalCosts = duty + bondRegFee + transferFee;

            // 5. Formatting
            const fmt = new Intl.NumberFormat('en-ZA', { style: 'currency', currency: 'ZAR', maximumFractionDigits: 0 });

            document.getElementById('monthlyResult').innerText = fmt.format(monthlyPayment);
            document.getElementById('totalLoan').innerText = fmt.format(loanAmount);

            document.getElementById('resTransferDuty').innerText = fmt.format(duty);
            document.getElementById('resBondFees').innerText = fmt.format(bondRegFee);
            document.getElementById('resTransferFees').innerText = fmt.format(transferFee);
            document.getElementById('resTotalCosts').innerText = fmt.format(totalCosts);
        }
    </script>

    <?php if(file_exists('../../footer.php')) { include '../../footer.php'; } ?>
</body>
</html>