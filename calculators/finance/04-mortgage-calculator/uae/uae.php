<?php
// uae.php
// Purpose: UAE Mortgage Calculator (DLD Fees + Expat/National Rules)
?>
<!DOCTYPE html>
<html lang="en-AE">
<head>
    <?php 
    if(file_exists('seo/meta.php')) { include 'seo/meta.php'; } 
    else { echo '<title>UAE Mortgage Calculator (AED)</title>'; }
    
    if(file_exists('seo/og-tags.php')) { include 'seo/og-tags.php'; }
    ?>

    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root {
            /* UAE Colors: Black/Red/Green/White - Using Gold/Black for Luxury feel */
            --primary-color: #C5A059; /* Gold */
            --secondary-color: #1a1a1a; /* Black */
            --bg-color: #f9f9f9;
            --text-color: #333;
        }

        body { font-family: 'Tajawal', sans-serif; background-color: var(--bg-color); margin: 0; padding: 0; }
        
        .calculator-container { max-width: 900px; margin: 30px auto; padding: 20px; }
        
        .header-section { text-align: center; margin-bottom: 30px; }
        .header-section h1 { color: var(--secondary-color); margin-bottom: 5px; }
        .uae-badge { background: var(--secondary-color); color: var(--primary-color); padding: 5px 15px; border-radius: 20px; font-size: 0.8rem; font-weight: bold; text-transform: uppercase; letter-spacing: 1px; }

        .calc-card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
        }

        .col-left, .col-right { flex: 1; min-width: 300px; }

        /* Inputs */
        .input-group { margin-bottom: 20px; }
        label { display: block; font-weight: 600; margin-bottom: 8px; color: var(--secondary-color); font-size: 0.9rem; }
        input, select {
            width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; font-size: 16px; transition: border 0.3s;
        }
        input:focus { border-color: var(--primary-color); outline: none; }

        /* Status Toggle (Expat/National) */
        .status-toggle {
            display: flex; gap: 10px; margin-bottom: 20px;
        }
        .status-btn {
            flex: 1; padding: 10px; border: 1px solid #ddd; background: #fff; cursor: pointer; border-radius: 6px; font-weight: 600;
        }
        .status-btn.active {
            background: var(--secondary-color); color: var(--primary-color); border-color: var(--secondary-color);
        }

        /* Results Area */
        .results-box {
            background: #1a1a1a;
            color: white;
            padding: 25px;
            border-radius: 10px;
            text-align: center;
        }
        .monthly-val { font-size: 2.5rem; color: var(--primary-color); font-weight: bold; margin: 10px 0; }
        .result-label { color: #aaa; font-size: 0.9rem; }

        /* Breakdown Costs */
        .breakdown-list { margin-top: 25px; }
        .cost-item {
            display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #eee; font-size: 0.9rem;
        }
        .cost-item:last-child { border-bottom: none; font-weight: 700; color: var(--secondary-color); font-size: 1rem; margin-top: 10px; }
        .cost-val { font-weight: 600; }
        
        .dld-tag { font-size: 0.7rem; background: #eee; padding: 2px 6px; border-radius: 4px; color: #555; margin-left: 5px; }

        .btn-calc {
            width: 100%; padding: 15px; background: var(--primary-color); color: white; border: none; border-radius: 8px; font-size: 1.1rem; font-weight: bold; cursor: pointer; margin-top: 20px; transition: 0.3s;
        }
        .btn-calc:hover { background: #b08d4b; }

    </style>
</head>
<body>

    <?php if(file_exists('../../header.php')) { include '../../header.php'; } ?>

    <div class="calculator-container">
        <div class="header-section">
            <span class="uae-badge">United Arab Emirates</span>
            <h1><i class="fas fa-building"></i> UAE Mortgage Calculator</h1>
            <p style="color:#666;">Calculate Monthly Payments & Upfront Costs (DLD)</p>
        </div>

        <div class="calc-card">
            <div class="col-left">
                
                <label>I am a:</label>
                <div class="status-toggle">
                    <button class="status-btn active" onclick="setStatus('expat')" id="btnExpat">Expat</button>
                    <button class="status-btn" onclick="setStatus('national')" id="btnNational">UAE National</button>
                </div>

                <div class="input-group">
                    <label>Property Price (AED)</label>
                    <input type="number" id="propertyPrice" value="1500000" oninput="calculateUAE()">
                </div>

                <div class="input-group">
                    <label>Down Payment (AED) <span id="minDownInfo" style="font-size:0.8em; color:#C5A059;">(Min 20%)</span></label>
                    <input type="number" id="downPayment" value="300000" oninput="calculateUAE()">
                </div>

                <div class="input-group">
                    <label>Interest Rate (%)</label>
                    <input type="number" id="interestRate" value="4.5" step="0.1" oninput="calculateUAE()">
                </div>

                <div class="input-group">
                    <label>Loan Duration (Years)</label>
                    <select id="years" onchange="calculateUAE()">
                        <option value="5">5 Years</option>
                        <option value="10">10 Years</option>
                        <option value="15">15 Years</option>
                        <option value="20">20 Years</option>
                        <option value="25" selected>25 Years</option>
                    </select>
                </div>

                <button class="btn-calc" onclick="calculateUAE()">Calculate Details</button>
            </div>

            <div class="col-right">
                <div class="results-box">
                    <div class="result-label">Estimated Monthly Installment</div>
                    <div class="monthly-val" id="monthlyResult">AED 0</div>
                    <div class="result-label">Total Interest Payable: <span id="totalInterest" style="color:#fff;">0</span></div>
                </div>

                <h4 style="margin-top:25px; margin-bottom:10px; color:var(--secondary-color); border-bottom:2px solid var(--primary-color); display:inline-block; padding-bottom:5px;">Required Upfront Costs</h4>
                
                <div class="breakdown-list">
                    <div class="cost-item">
                        <span>Down Payment</span>
                        <span class="cost-val" id="resDown">0</span>
                    </div>
                    <div class="cost-item">
                        <span>DLD Fee (4% + Admin) <span class="dld-tag">Govt</span></span>
                        <span class="cost-val" id="resDLD">0</span>
                    </div>
                    <div class="cost-item">
                        <span>Real Estate Agent Fee (2%)</span>
                        <span class="cost-val" id="resAgent">0</span>
                    </div>
                    <div class="cost-item">
                        <span>Registration & Trustee Fees</span>
                        <span class="cost-val" id="resReg">0</span>
                    </div>
                    <div class="cost-item" style="background:#f0f0f0; padding:10px; margin-top:5px; border-radius:5px;">
                        <span>TOTAL CASH NEEDED</span>
                        <span class="cost-val" style="color:#C5A059;" id="resTotalCash">0</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php if(file_exists('seo/schema.php')) { include 'seo/schema.php'; } ?>

    <script>
        let isExpat = true;

        function setStatus(status) {
            isExpat = (status === 'expat');
            
            // Toggle UI classes
            document.getElementById('btnExpat').className = isExpat ? 'status-btn active' : 'status-btn';
            document.getElementById('btnNational').className = isExpat ? 'status-btn' : 'status-btn active';

            // Update Minimum Down Payment Text (UAE Central Bank Rules)
            // Expats: Min 20% for < 5M AED
            // Nationals: Min 15% for < 5M AED
            const info = document.getElementById('minDownInfo');
            info.innerText = isExpat ? "(Min 20%)" : "(Min 15%)";
            
            calculateUAE();
        }

        function calculateUAE() {
            // 1. Get Values
            let price = parseFloat(document.getElementById('propertyPrice').value) || 0;
            let down = parseFloat(document.getElementById('downPayment').value) || 0;
            let rate = parseFloat(document.getElementById('interestRate').value) || 0;
            let years = parseFloat(document.getElementById('years').value) || 25;

            // 2. Validate Down Payment Logic (Visual Warning)
            let minDownPercent = isExpat ? 0.20 : 0.15;
            let minDownAmt = price * minDownPercent;
            
            // If user enters less than min, calculate anyway but maybe we could show warning (optional)
            // For now, we just proceed with calculation.

            let loanAmount = price - down;
            if (loanAmount < 0) loanAmount = 0;

            // 3. Mortgage Formula
            // M = P [ i(1 + i)^n ] / [ (1 + i)^n – 1 ]
            let monthlyRate = (rate / 100) / 12;
            let totalMonths = years * 12;
            let monthlyPayment = 0;

            if (loanAmount > 0 && monthlyRate > 0) {
                let x = Math.pow(1 + monthlyRate, totalMonths);
                monthlyPayment = (loanAmount * monthlyRate * x) / (x - 1);
            }

            let totalPayment = monthlyPayment * totalMonths;
            let totalInterest = totalPayment - loanAmount;

            // 4. Calculate Upfront Costs (The "Professional" UAE Part)
            
            // DLD Fee: 4% of Price + approx 580 AED Admin fee
            let dldFee = (price * 0.04) + 580;

            // Agent Fee: Typically 2% + VAT (5% of that 2%)
            // 2% of price * 1.05 (for VAT)
            let agentFee = (price * 0.02) * 1.05;

            // Mortgage Registration Fee: 0.25% of LOAN amount + 290 AED
            let mortRegFee = (loanAmount * 0.0025) + 290;
            
            // Trustee Fee (approx standard): 4200 AED
            let trusteeFee = 4200;

            let totalRegFees = mortRegFee + trusteeFee;
            let totalCashNeeded = down + dldFee + agentFee + totalRegFees;

            // 5. Formatting
            const fmt = new Intl.NumberFormat('en-AE', { style: 'currency', currency: 'AED', maximumFractionDigits: 0 });

            document.getElementById('monthlyResult').innerText = fmt.format(monthlyPayment);
            document.getElementById('totalInterest').innerText = fmt.format(totalInterest);

            document.getElementById('resDown').innerText = fmt.format(down);
            document.getElementById('resDLD').innerText = fmt.format(dldFee);
            document.getElementById('resAgent').innerText = fmt.format(agentFee);
            document.getElementById('resReg').innerText = fmt.format(totalRegFees);
            document.getElementById('resTotalCash').innerText = fmt.format(totalCashNeeded);
        }

        // Run init
        window.onload = function() {
            setStatus('expat'); // Default
        };
    </script>

    <?php if(file_exists('../../footer.php')) { include '../../footer.php'; } ?>
</body>
</html>
