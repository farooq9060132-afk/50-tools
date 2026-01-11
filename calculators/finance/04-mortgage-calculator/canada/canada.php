<?php
// canada.php
// Purpose: Canada Mortgage Calculator (CMHC + Stress Test + Semi-Annual Compounding)
?>
<!DOCTYPE html>
<html lang="en-CA">
<head>
    <?php 
    if(file_exists('seo/meta.php')) { include 'seo/meta.php'; } 
    else { echo '<title>Canada Mortgage Calculator (CAD)</title>'; }
    
    if(file_exists('seo/og-tags.php')) { include 'seo/og-tags.php'; }
    ?>

    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root {
            /* Canada Red & White */
            --primary-color: #D80621; /* Canada Red */
            --secondary-color: #333;
            --bg-color: #fcfcfc;
            --highlight: #D80621;
        }

        body { font-family: 'Lato', sans-serif; background-color: var(--bg-color); margin: 0; padding: 0; }
        
        .calculator-container { max-width: 950px; margin: 40px auto; padding: 20px; }
        
        .header-section { text-align: center; margin-bottom: 30px; }
        .header-section h1 { color: var(--secondary-color); margin-bottom: 5px; }
        .ca-badge { background: var(--primary-color); color: white; padding: 5px 15px; border-radius: 20px; font-size: 0.8rem; font-weight: bold; }
        
        .calc-card {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
            border-top: 5px solid var(--primary-color);
        }

        .col-left, .col-right { flex: 1; min-width: 300px; }

        /* Inputs */
        .input-group { margin-bottom: 20px; }
        label { display: block; font-weight: 700; margin-bottom: 8px; color: var(--secondary-color); font-size: 0.95rem; }
        input, select {
            width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 4px; font-size: 16px; transition: border 0.3s;
        }
        input:focus { border-color: var(--primary-color); outline: none; }

        .btn-calc {
            width: 100%; padding: 15px; background: var(--secondary-color); color: white; border: none; border-radius: 4px; font-size: 1.1rem; font-weight: bold; cursor: pointer; transition: 0.3s; margin-top: 10px;
        }
        .btn-calc:hover { background: #000; }

        /* Results */
        .results-box {
            background: #fdf2f4; /* Light Red Tint */
            padding: 25px;
            border-radius: 8px;
            text-align: center;
            border: 1px solid #fadbd8;
        }
        .monthly-val { font-size: 2.5rem; color: var(--primary-color); font-weight: bold; margin: 10px 0; }
        
        /* Costs Table */
        .costs-table { width: 100%; border-collapse: collapse; margin-top: 25px; }
        .costs-table td { padding: 12px 5px; border-bottom: 1px solid #eee; font-size: 0.95rem; }
        .costs-table tr:last-child td { border-bottom: none; font-weight: bold; color: var(--secondary-color); font-size: 1.1rem; }
        .cost-label { color: #555; }
        .cost-amount { text-align: right; font-weight: 600; }
        
        /* Stress Test Badge */
        .stress-test-box { margin-top: 20px; padding: 15px; border-radius: 6px; text-align: center; font-weight: bold; font-size: 0.9rem; }
        .stress-pass { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .stress-fail { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }

    </style>
</head>
<body>

    <?php if(file_exists('../../header.php')) { include '../../header.php'; } ?>

    <div class="calculator-container">
        <div class="header-section">
            <span class="ca-badge">Canada</span>
            <h1><i class="fas fa-leaf"></i> Canada Mortgage Calculator</h1>
            <p style="color:#666;">Monthly Payments, CMHC & Stress Test</p>
        </div>

        <div class="calc-card">
            <div class="col-left">
                
                <div class="input-group">
                    <label>Home Price (CAD)</label>
                    <input type="number" id="homePrice" value="650000" oninput="calculateCanada()">
                </div>

                <div class="input-group">
                    <label>Down Payment (CAD) <span id="downPercentDisplay" style="font-weight:normal; color:#666;">(20%)</span></label>
                    <input type="number" id="downPayment" value="130000" oninput="calculateCanada()">
                    <div style="font-size:0.8rem; color:#D80621; margin-top:5px;" id="minDownError"></div>
                </div>

                <div class="input-group">
                    <label>Interest Rate (%)</label>
                    <input type="number" id="interestRate" value="5.5" step="0.1" oninput="calculateCanada()">
                </div>

                <div class="input-group">
                    <label>Amortization Period</label>
                    <select id="amortization" onchange="calculateCanada()">
                        <option value="15">15 Years</option>
                        <option value="20">20 Years</option>
                        <option value="25" selected>25 Years</option>
                        <option value="30">30 Years (If >20% Down)</option>
                    </select>
                </div>
                
                <div class="input-group">
                    <label>Annual Household Income (CAD) <span style="font-weight:normal; font-size:0.8em;">(For Stress Test)</span></label>
                    <input type="number" id="income" value="110000" oninput="calculateCanada()">
                </div>

                <button class="btn-calc" onclick="calculateCanada()">Calculate</button>
            </div>

            <div class="col-right">
                <div class="results-box">
                    <div style="color:#555; font-size:0.9rem;">Monthly Payment</div>
                    <div class="monthly-val" id="monthlyResult">$ 0</div>
                    <div style="font-size:0.9rem; color:#666;">Total Mortgage Required: <span id="totalLoan">0</span></div>
                </div>

                <h4 style="margin-top:25px; margin-bottom:10px; color:var(--secondary-color);">Cost Breakdown</h4>
                
                <table class="costs-table">
                    <tr>
                        <td class="cost-label">CMHC Insurance Premium</td>
                        <td class="cost-amount" id="resCMHC">$ 0</td>
                    </tr>
                    <tr>
                        <td class="cost-label">Land Transfer Tax (Est.)</td>
                        <td class="cost-amount" id="resLTT">$ 0</td>
                    </tr>
                    <tr>
                        <td class="cost-label">Total Interest (Over Term)</td>
                        <td class="cost-amount" id="resInterest">$ 0</td>
                    </tr>
                    <tr style="background-color:#f9f9f9;">
                        <td>CASH REQUIRED ON CLOSING</td>
                        <td class="cost-amount" style="color:#D80621;" id="resClosing">$ 0</td>
                    </tr>
                </table>
                <div style="font-size: 0.8rem; color: #666; margin-top: 5px; text-align: right;">* Closing cash includes Down Payment + LTT</div>

                <div id="stressTestBox" class="stress-test-box stress-pass">
                    STRESS TEST: PASSED<br>
                    <span style="font-weight:normal; font-size:0.8em;">Income qualifies for this loan amount.</span>
                </div>
            </div>
        </div>
    </div>

    <?php if(file_exists('seo/schema.php')) { include 'seo/schema.php'; } ?>

    <script>
        function calculateCanada() {
            // 1. Get Values
            let price = parseFloat(document.getElementById('homePrice').value) || 0;
            let down = parseFloat(document.getElementById('downPayment').value) || 0;
            let rate = parseFloat(document.getElementById('interestRate').value) || 0;
            let years = parseFloat(document.getElementById('amortization').value) || 25;
            let income = parseFloat(document.getElementById('income').value) || 0;

            // 2. Calculate Down Payment % and Minimum Check
            // Canada Rule: 5% on first 500k, 10% on remainder up to 1M. 20% if > 1M.
            let downPercent = 0;
            if(price > 0) downPercent = (down / price) * 100;
            
            document.getElementById('downPercentDisplay').innerText = "(" + downPercent.toFixed(1) + "%)";

            // 3. CMHC Calculation (Mandatory if Down < 20%)
            let cmhcRate = 0;
            if (downPercent < 5) {
                // Invalid usually, but logic
            } else if (downPercent < 10) cmhcRate = 0.04; // 4.0%
            else if (downPercent < 15) cmhcRate = 0.031; // 3.1%
            else if (downPercent < 20) cmhcRate = 0.028; // 2.8%
            else cmhcRate = 0; // 0 if >= 20%

            let loanBase = price - down;
            let cmhcPremium = 0;
            
            if (downPercent < 20 && price < 1000000) {
                cmhcPremium = loanBase * cmhcRate;
            }
            
            let totalLoan = loanBase + cmhcPremium;

            // 4. Canadian Mortgage Formula (Semi-Annual Compounding)
            // Effective Monthly Rate = (1 + Rate/200)^(1/6) - 1
            let semiAnnualRate = parseFloat(rate) / 100 / 2;
            let monthlyRate = Math.pow(1 + semiAnnualRate, 2 / 12) - 1;
            
            let totalMonths = years * 12;
            let monthlyPayment = 0;

            if (totalLoan > 0 && monthlyRate > 0) {
                let x = Math.pow(1 + monthlyRate, totalMonths);
                monthlyPayment = (totalLoan * monthlyRate * x) / (x - 1);
            }

            let totalInterest = (monthlyPayment * totalMonths) - totalLoan;

            // 5. Land Transfer Tax Estimate (Rough Avg for Ontario/BC mix)
            // 0.5% on first 55k, 1% to 250k, 1.5% to 400k, 2% > 400k
            let ltt = 0;
            if (price > 400000) ltt = ((price - 400000) * 0.02) + 4475;
            else if (price > 250000) ltt = ((price - 250000) * 0.015) + 2225;
            else if (price > 55000) ltt = ((price - 55000) * 0.01) + 275;
            else ltt = price * 0.005;

            let closingCash = down + ltt; // Simple closing cash view

            // 6. Stress Test Logic (GDS Ratio)
            // Qualifying Rate = Higher of Contract Rate + 2% OR 5.25%
            let qualifyRate = Math.max(rate + 2, 5.25);
            // Calc payment at qualify rate
            let qSemiAnnual = qualifyRate / 100 / 2;
            let qMonthlyRate = Math.pow(1 + qSemiAnnual, 2 / 12) - 1;
            let qPayment = (totalLoan * qMonthlyRate * Math.pow(1 + qMonthlyRate, totalMonths)) / (Math.pow(1 + qMonthlyRate, totalMonths) - 1);
            
            // Assume 250/mo heating + 100/mo condo fees estimate (simplified)
            let housingCosts = qPayment + 350 + (price * 0.01 / 12); // + property tax est
            let gdsRatio = 0;
            if (income > 0) gdsRatio = (housingCosts / (income / 12)) * 100;
            
            let passStress = gdsRatio <= 39; // 39% is standard GDS limit

            // 7. Update UI
            const fmt = new Intl.NumberFormat('en-CA', { style: 'currency', currency: 'CAD', maximumFractionDigits: 0 });

            document.getElementById('monthlyResult').innerText = fmt.format(monthlyPayment);
            document.getElementById('totalLoan').innerText = fmt.format(totalLoan);
            document.getElementById('resCMHC').innerText = fmt.format(cmhcPremium);
            document.getElementById('resLTT').innerText = fmt.format(ltt);
            document.getElementById('resInterest').innerText = fmt.format(totalInterest);
            document.getElementById('resClosing').innerText = fmt.format(closingCash);

            const stressBox = document.getElementById('stressTestBox');
            if(passStress) {
                stressBox.className = "stress-test-box stress-pass";
                stressBox.innerHTML = `STRESS TEST: PASSED<br><span style="font-weight:normal; font-size:0.8em;">Your income likely qualifies (GDS: ${gdsRatio.toFixed(1)}%).</span>`;
            } else {
                stressBox.className = "stress-test-box stress-fail";
                stressBox.innerHTML = `STRESS TEST: MIGHT FAIL<br><span style="font-weight:normal; font-size:0.8em;">Income may be too low (GDS: ${gdsRatio.toFixed(1)}% > 39%).</span>`;
            }
        }

        // Init
        window.onload = calculateCanada;
    </script>

    <?php if(file_exists('../../footer.php')) { include '../../footer.php'; } ?>
</body>
</html>