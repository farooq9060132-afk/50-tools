<?php
// pakistan.php
// Purpose: Pakistan Home Loan Calculator (Installments + CVT + Stamp Duty)
?>
<!DOCTYPE html>
<html lang="en-PK">
<head>
    <?php 
    // We look inside the 'seo' folder for these files
    if(file_exists('seo/meta.php')) { include 'seo/meta.php'; } 
    else { echo '<title>Pakistan Home Loan Calculator (PKR)</title>'; }
    
    if(file_exists('seo/og-tags.php')) { include 'seo/og-tags.php'; }
    ?>

    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root {
            /* Pakistan Flag Colors */
            --primary-color: #115740; /* Pakistan Green */
            --secondary-color: #333;
            --bg-color: #f0fdf4; /* Light Green Tint */
            --highlight: #115740;
        }

        body { font-family: 'Roboto', sans-serif; background-color: var(--bg-color); margin: 0; padding: 0; }
        
        .calculator-container { max-width: 900px; margin: 40px auto; padding: 20px; }
        
        .header-section { text-align: center; margin-bottom: 30px; }
        .header-section h1 { color: var(--secondary-color); margin-bottom: 5px; }
        .pk-badge { background: var(--primary-color); color: white; padding: 5px 15px; border-radius: 20px; font-size: 0.8rem; font-weight: bold; border: 1px solid white; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        
        .calc-card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
        }

        .col-left, .col-right { flex: 1; min-width: 300px; }

        /* Inputs */
        .input-group { margin-bottom: 20px; }
        label { display: block; font-weight: 500; margin-bottom: 8px; color: var(--secondary-color); font-size: 0.95rem; }
        input, select {
            width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 6px; font-size: 16px; transition: border 0.3s;
        }
        input:focus { border-color: var(--primary-color); outline: none; }

        .btn-calc {
            width: 100%; padding: 15px; background: var(--primary-color); color: white; border: none; border-radius: 6px; font-size: 1.1rem; font-weight: bold; cursor: pointer; transition: 0.3s; margin-top: 10px;
        }
        .btn-calc:hover { background: #0c3e2e; }

        /* Results */
        .results-box {
            background: #e6fffa;
            padding: 25px;
            border-radius: 12px;
            text-align: center;
            border: 1px solid #b2f5ea;
        }
        .monthly-val { font-size: 2.5rem; color: var(--primary-color); font-weight: bold; margin: 10px 0; }
        
        /* Costs Table */
        .costs-table { width: 100%; border-collapse: collapse; margin-top: 25px; }
        .costs-table td { padding: 12px 5px; border-bottom: 1px solid #eee; font-size: 0.95rem; }
        .costs-table tr:last-child td { border-bottom: none; font-weight: bold; color: var(--secondary-color); font-size: 1.1rem; }
        .cost-label { color: #555; }
        .cost-amount { text-align: right; font-weight: 600; }
        
        /* Crescent Icon */
        .crescent-icon { color: var(--primary-color); font-size: 1.2rem; margin-right: 5px; }

    </style>
</head>
<body>

    <?php if(file_exists('../../header.php')) { include '../../header.php'; } ?>

    <div class="calculator-container">
        <div class="header-section">
            <span class="pk-badge">Pakistan</span>
            <h1><i class="fas fa-mosque"></i> Pakistan Home Finance</h1>
            <p style="color:#666;">Monthly Installment & Government Taxes</p>
        </div>

        <div class="calc-card">
            <div class="col-left">
                
                <div class="input-group">
                    <label>Property Value (PKR)</label>
                    <input type="number" id="propertyValue" value="15000000" oninput="calculatePK()">
                </div>

                <div class="input-group">
                    <label>Down Payment (PKR) <span style="font-size:0.8em; color:#115740;">(Min 15-30%)</span></label>
                    <input type="number" id="downPayment" value="4500000" oninput="calculatePK()">
                </div>

                <div class="input-group">
                    <label>Profit / Interest Rate (%) <span style="font-size:0.8em; color:#666;">(KIBOR + Spread)</span></label>
                    <input type="number" id="interestRate" value="22.0" step="0.5" oninput="calculatePK()">
                </div>

                <div class="input-group">
                    <label>Tenure (Years)</label>
                    <select id="tenure" onchange="calculatePK()">
                        <option value="5">5 Years</option>
                        <option value="10">10 Years</option>
                        <option value="15">15 Years</option>
                        <option value="20" selected>20 Years</option>
                        <option value="25">25 Years</option>
                    </select>
                </div>

                <button class="btn-calc" onclick="calculatePK()">Calculate Installment</button>
            </div>

            <div class="col-right">
                <div class="results-box">
                    <div style="color:#555; font-size:0.9rem;">Estimated Monthly Installment</div>
                    <div class="monthly-val" id="monthlyResult">Rs 0</div>
                    <div style="font-size:0.9rem; color:#666;">Financing Amount: <span id="totalLoan">0</span></div>
                </div>

                <h4 style="margin-top:25px; margin-bottom:10px; color:var(--secondary-color);">Estimated Government Taxes & Fees</h4>
                
                <table class="costs-table">
                    <tr>
                        <td class="cost-label">Stamp Duty (~3% of Value)</td>
                        <td class="cost-amount" id="resStamp">Rs 0</td>
                    </tr>
                    <tr>
                        <td class="cost-label">CVT (Capital Value Tax ~2%)</td>
                        <td class="cost-amount" id="resCVT">Rs 0</td>
                    </tr>
                    <tr>
                        <td class="cost-label">Registration / Legal Fees (Est.)</td>
                        <td class="cost-amount" id="resLegal">Rs 50,000</td>
                    </tr>
                    <tr style="background-color:#f9f9f9;">
                        <td>TOTAL UPFRONT CASH</td>
                        <td class="cost-amount" style="color:#115740;" id="resTotalUpfront">Rs 0</td>
                    </tr>
                </table>
                <div style="font-size: 0.8rem; color: #666; margin-top: 5px; text-align: right;">* Tax rates vary by province (Punjab/Sindh)</div>
            </div>
        </div>
    </div>

    <?php if(file_exists('seo/schema.php')) { include 'seo/schema.php'; } ?>

    <script>
        function calculatePK() {
            // 1. Get Values
            let value = parseFloat(document.getElementById('propertyValue').value) || 0;
            let down = parseFloat(document.getElementById('downPayment').value) || 0;
            let rate = parseFloat(document.getElementById('interestRate').value) || 0;
            let years = parseFloat(document.getElementById('tenure').value) || 20;

            // 2. Loan Calculation
            let loanAmount = value - down;
            if (loanAmount < 0) loanAmount = 0;

            let monthlyRate = (rate / 100) / 12;
            let totalMonths = years * 12;
            let monthlyPayment = 0;

            if (loanAmount > 0 && monthlyRate > 0) {
                let x = Math.pow(1 + monthlyRate, totalMonths);
                monthlyPayment = (loanAmount * monthlyRate * x) / (x - 1);
            }

            // 3. Government Taxes (Estimates)
            // Stamp Duty varies by province (e.g., Sindh 2%, Punjab 3%). We use 3% as a safe estimate.
            let stampDuty = value * 0.03;
            
            // CVT (Capital Value Tax) is roughly 2%
            let cvt = value * 0.02;

            // Legal/Registration Fees (Estimate flat or percentage)
            let legalFees = 50000 + (value * 0.005); // Base fee + 0.5% estimate

            let totalUpfront = down + stampDuty + cvt + legalFees;

            // 4. Formatting
            const fmt = new Intl.NumberFormat('en-PK', { style: 'currency', currency: 'PKR', maximumFractionDigits: 0 });

            document.getElementById('monthlyResult').innerText = fmt.format(monthlyPayment);
            document.getElementById('totalLoan').innerText = fmt.format(loanAmount);

            document.getElementById('resStamp').innerText = fmt.format(stampDuty);
            document.getElementById('resCVT').innerText = fmt.format(cvt);
            document.getElementById('resLegal').innerText = fmt.format(legalFees);
            document.getElementById('resTotalUpfront').innerText = fmt.format(totalUpfront);
        }

        // Init
        window.onload = calculatePK;
    </script>

    <?php if(file_exists('../../footer.php')) { include '../../footer.php'; } ?>
</body>
</html>