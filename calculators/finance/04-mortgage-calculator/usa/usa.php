<?php
// index.php
// Purpose: US Mortgage Calculator (PITI + HOA + PMI)
?>
<!DOCTYPE html>
<html lang="en-US">
<head>
    <?php 
    if(file_exists('seo/meta.php')) { include 'seo/meta.php'; } 
    else { echo '<title>US Mortgage Calculator</title>'; }
    
    if(file_exists('seo/og-tags.php')) { include 'seo/og-tags.php'; }
    ?>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        :root {
            /* US Dollar Green */
            --primary-color: #2ecc71; 
            --dark-blue: #2c3e50;
            --bg-color: #f8f9fa;
        }

        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            margin: 0;
            background-color: var(--bg-color);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Transparency Headers */
        header, footer {
            background-color: var(--dark-blue);
            color: white;
            padding: 20px;
            text-align: center;
        }
        header { border-bottom: 4px solid var(--primary-color); }
        footer { margin-top: auto; }

        .container {
            max-width: 900px;
            margin: 40px auto;
            padding: 20px;
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }

        .header-title {
            width: 100%;
            text-align: center;
            margin-bottom: 20px;
            color: var(--dark-blue);
        }

        /* Columns */
        .col-inputs, .col-results {
            flex: 1;
            min-width: 300px;
        }

        /* Input Styling */
        .form-group { margin-bottom: 15px; }
        label { display: block; font-weight: bold; margin-bottom: 5px; color: #555; font-size: 0.9em; }
        
        .input-wrapper { position: relative; }
        .input-wrapper i {
            position: absolute;
            left: 10px;
            top: 50%;
            transform: translateY(-50%);
            color: #999;
        }
        input, select {
            width: 100%;
            padding: 10px 10px 10px 30px; /* Space for icon */
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
            font-size: 16px;
        }
        input:focus { border-color: var(--primary-color); outline: none; }

        /* Button */
        .btn-calc {
            width: 100%;
            padding: 15px;
            background-color: var(--dark-blue);
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 18px;
            cursor: pointer;
            transition: 0.3s;
        }
        .btn-calc:hover { background-color: #1a252f; }

        /* Results Box */
        .results-box {
            background: #f1f8e9;
            padding: 20px;
            border-radius: 8px;
            border: 1px solid #c8e6c9;
        }

        .total-payment {
            text-align: center;
            font-size: 2.5em;
            color: var(--primary-color);
            font-weight: bold;
            margin: 10px 0;
        }

        .breakdown-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #ddd;
            font-size: 0.95em;
        }
        .breakdown-row:last-child { border-bottom: none; }
        
        .pmi-warning {
            font-size: 0.8em;
            color: #e67e22;
            margin-top: 5px;
            text-align: center;
        }

    </style>
</head>
<body>

    <header>
        <h2>Your US Mortgage Brand</h2>
    </header>

    <div class="container">
        <div class="header-title">
            <h1><i class="fas fa-home"></i> US Mortgage Calculator</h1>
            <p>Calculate Monthly P&I, Taxes, Insurance & HOA</p>
        </div>

        <div class="col-inputs">
            
            <div class="form-group">
                <label>Home Price ($)</label>
                <div class="input-wrapper">
                    <i class="fas fa-dollar-sign"></i>
                    <input type="number" id="homePrice" value="400000" oninput="calculateUSMortgage()">
                </div>
            </div>

            <div class="form-group">
                <label>Down Payment ($)</label>
                <div class="input-wrapper">
                    <i class="fas fa-hand-holding-usd"></i>
                    <input type="number" id="downPayment" value="80000" oninput="calculateUSMortgage()">
                </div>
            </div>

            <div class="form-group">
                <label>Interest Rate (%)</label>
                <div class="input-wrapper">
                    <i class="fas fa-percent"></i>
                    <input type="number" id="interestRate" value="7.0" step="0.01" oninput="calculateUSMortgage()">
                </div>
            </div>

            <div class="form-group">
                <label>Loan Term</label>
                <div class="input-wrapper">
                    <i class="fas fa-calendar"></i>
                    <select id="loanTerm" onchange="calculateUSMortgage()">
                        <option value="30">30 Years</option>
                        <option value="15">15 Years</option>
                    </select>
                </div>
            </div>

            <hr style="border: 0; border-top: 1px solid #eee; margin: 20px 0;">
            <p style="font-size:0.9em; font-weight:bold; color:#666;">Tax & Insurance Estimates (Yearly)</p>

            <div class="form-group">
                <label>Property Tax ($ / Year)</label>
                <div class="input-wrapper">
                    <i class="fas fa-file-invoice-dollar"></i>
                    <input type="number" id="propertyTax" value="4800" oninput="calculateUSMortgage()">
                </div>
            </div>

            <div class="form-group">
                <label>Home Insurance ($ / Year)</label>
                <div class="input-wrapper">
                    <i class="fas fa-shield-alt"></i>
                    <input type="number" id="homeInsurance" value="1200" oninput="calculateUSMortgage()">
                </div>
            </div>

            <div class="form-group">
                <label>HOA Fees ($ / Month)</label>
                <div class="input-wrapper">
                    <i class="fas fa-building"></i>
                    <input type="number" id="hoaFees" value="0" oninput="calculateUSMortgage()">
                </div>
            </div>

        </div>

        <div class="col-results">
            <div class="results-box">
                <p style="text-align:center; margin:0; color:#666;">Estimated Monthly Payment</p>
                <div class="total-payment" id="totalMonthlyPayment">$0</div>
                
                <div class="breakdown-row">
                    <span>Principal & Interest</span>
                    <span id="piResult">$0</span>
                </div>
                <div class="breakdown-row">
                    <span>Property Tax</span>
                    <span id="taxResult">$0</span>
                </div>
                <div class="breakdown-row">
                    <span>Home Insurance</span>
                    <span id="insResult">$0</span>
                </div>
                <div class="breakdown-row" id="pmiRow">
                    <span>PMI (Mortgage Insurance)</span>
                    <span id="pmiResult">$0</span>
                </div>
                <div class="breakdown-row">
                    <span>HOA Fees</span>
                    <span id="hoaResult">$0</span>
                </div>

                <div id="pmiWarning" class="pmi-warning"></div>
            </div>
            
            <button class="btn-calc" onclick="calculateUSMortgage()" style="margin-top:20px;">
                Calculate Again
            </button>
        </div>
    </div>

    <footer>
        <p>&copy; 2024 Your Business Name. USA.</p>
    </footer>

    <?php if(file_exists('seo/schema.php')) { include 'seo/schema.php'; } ?>

    <script>
        window.onload = calculateUSMortgage;

        function calculateUSMortgage() {
            // 1. Get Inputs
            let price = parseFloat(document.getElementById('homePrice').value) || 0;
            let down = parseFloat(document.getElementById('downPayment').value) || 0;
            let rate = parseFloat(document.getElementById('interestRate').value) || 0;
            let years = parseFloat(document.getElementById('loanTerm').value) || 30;
            
            let taxYearly = parseFloat(document.getElementById('propertyTax').value) || 0;
            let insYearly = parseFloat(document.getElementById('homeInsurance').value) || 0;
            let hoaMonthly = parseFloat(document.getElementById('hoaFees').value) || 0;

            // 2. Core Math
            let loanAmount = price - down;
            let monthlyRate = (rate / 100) / 12;
            let numPayments = years * 12;

            // Principal & Interest (Standard Formula)
            let pi = 0;
            if (loanAmount > 0 && monthlyRate > 0) {
                let x = Math.pow(1 + monthlyRate, numPayments);
                pi = (loanAmount * monthlyRate * x) / (x - 1);
            }

            // 3. PMI Calculation (US Specific Logic)
            // Typically if Down Payment is < 20%, you pay PMI.
            // Avg PMI cost is about 0.5% to 1% of loan amount yearly.
            let pmiMonthly = 0;
            let pmiWarningText = "";
            
            if (price > 0) {
                let downPercent = (down / price) * 100;
                if (downPercent < 20) {
                    // Estimate PMI at 0.5% yearly
                    pmiMonthly = (loanAmount * 0.005) / 12; 
                    pmiWarningText = "* Includes estimated PMI (Down payment < 20%)";
                }
            }

            // 4. Monthly Breakdowns
            let taxMonthly = taxYearly / 12;
            let insMonthly = insYearly / 12;
            
            let total = pi + taxMonthly + insMonthly + pmiMonthly + hoaMonthly;

            // 5. Update UI
            let fmt = new Intl.NumberFormat('en-US', { style: 'currency', currency: 'USD' });

            document.getElementById('totalMonthlyPayment').innerText = fmt.format(total);
            document.getElementById('piResult').innerText = fmt.format(pi);
            document.getElementById('taxResult').innerText = fmt.format(taxMonthly);
            document.getElementById('insResult').innerText = fmt.format(insMonthly);
            document.getElementById('pmiResult').innerText = fmt.format(pmiMonthly);
            document.getElementById('hoaResult').innerText = fmt.format(hoaMonthly);

            document.getElementById('pmiWarning').innerText = pmiWarningText;

            // Visual Logic: Hide PMI row if 0
            if(pmiMonthly === 0) {
                document.getElementById('pmiRow').style.color = "#aaa";
            } else {
                document.getElementById('pmiRow').style.color = "#e67e22"; // Orange for warning
            }
        }
    </script>
</body>
</html>