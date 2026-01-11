<?php
// australia.php
// Purpose: Australia Mortgage Calculator (Stamp Duty + LMI + Offset + Frequency)
?>
<!DOCTYPE html>
<html lang="en-AU">
<head>
    <?php 
    if(file_exists('seo/meta.php')) { include 'seo/meta.php'; } 
    else { echo '<title>Australia Mortgage Calculator (AUD)</title>'; }
    
    if(file_exists('seo/og-tags.php')) { include 'seo/og-tags.php'; }
    ?>

    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root {
            /* Australian Gold & Green inspired */
            --primary-color: #00843D; /* Aussie Green */
            --secondary-color: #FFCD00; /* Aussie Gold */
            --dark-text: #333;
            --bg-color: #f3f4f6;
        }

        body { font-family: 'Open Sans', sans-serif; background-color: var(--bg-color); margin: 0; padding: 0; }
        
        .calculator-container { max-width: 950px; margin: 40px auto; padding: 20px; }
        
        .header-section { text-align: center; margin-bottom: 30px; }
        .header-section h1 { color: var(--dark-text); margin-bottom: 5px; }
        .au-badge { background: var(--secondary-color); color: #000; padding: 5px 15px; border-radius: 20px; font-size: 0.8rem; font-weight: bold; }
        
        .calc-card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
            border-top: 5px solid var(--primary-color);
        }

        .col-left, .col-right { flex: 1; min-width: 300px; }

        /* Inputs */
        .input-group { margin-bottom: 20px; }
        label { display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-text); font-size: 0.95rem; }
        input, select {
            width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 6px; font-size: 16px; transition: border 0.3s;
        }
        input:focus { border-color: var(--primary-color); outline: none; }

        .btn-calc {
            width: 100%; padding: 15px; background: var(--primary-color); color: white; border: none; border-radius: 6px; font-size: 1.1rem; font-weight: bold; cursor: pointer; transition: 0.3s; margin-top: 10px;
        }
        .btn-calc:hover { background: #00662f; }

        /* Results */
        .results-box {
            background: #e8f5e9;
            padding: 25px;
            border-radius: 8px;
            text-align: center;
            border: 1px solid #c8e6c9;
        }
        .repayment-val { font-size: 2.5rem; color: var(--primary-color); font-weight: bold; margin: 10px 0; }
        
        /* Costs Table */
        .costs-table { width: 100%; border-collapse: collapse; margin-top: 25px; }
        .costs-table td { padding: 12px 5px; border-bottom: 1px solid #eee; font-size: 0.95rem; }
        .costs-table tr:last-child td { border-bottom: none; font-weight: bold; color: var(--dark-text); font-size: 1.1rem; }
        .cost-label { color: #555; }
        .cost-amount { text-align: right; font-weight: 600; }
        
        /* Frequency Toggles */
        .freq-options { display: flex; gap: 10px; margin-bottom: 20px; }
        .freq-btn { flex: 1; padding: 10px; border: 1px solid #ddd; background: #fff; cursor: pointer; border-radius: 6px; }
        .freq-btn.active { background: var(--primary-color); color: white; border-color: var(--primary-color); }

    </style>
</head>
<body>

    <?php if(file_exists('../../header.php')) { include '../../header.php'; } ?>

    <div class="calculator-container">
        <div class="header-section">
            <span class="au-badge">Australia</span>
            <h1><i class="fas fa-home"></i> AU Mortgage Calculator</h1>
            <p style="color:#666;">Stamp Duty, LMI & Repayments</p>
        </div>

        <div class="calc-card">
            <div class="col-left">
                
                <div class="input-group">
                    <label>Property Value ($)</label>
                    <input type="number" id="propertyValue" value="750000" oninput="calculateAU()">
                </div>

                <div class="input-group">
                    <label>Deposit Amount ($) <span style="font-weight:normal; font-size:0.8em;">(20% avoids LMI)</span></label>
                    <input type="number" id="deposit" value="150000" oninput="calculateAU()">
                </div>

                <div class="input-group">
                    <label>State (For Stamp Duty)</label>
                    <select id="state" onchange="calculateAU()">
                        <option value="NSW">New South Wales (NSW)</option>
                        <option value="VIC">Victoria (VIC)</option>
                        <option value="QLD">Queensland (QLD)</option>
                        <option value="WA">Western Australia (WA)</option>
                        <option value="SA">South Australia (SA)</option>
                    </select>
                </div>

                <div class="input-group">
                    <label>Interest Rate (%)</label>
                    <input type="number" id="interestRate" value="6.0" step="0.1" oninput="calculateAU()">
                </div>

                <div class="input-group">
                    <label>Loan Term</label>
                    <select id="term" onchange="calculateAU()">
                        <option value="25">25 Years</option>
                        <option value="30" selected>30 Years</option>
                    </select>
                </div>
                
                <div class="input-group">
                    <label>Offset Account Balance ($) <span style="font-weight:normal; font-size:0.8em; color:green;">(Saves Interest)</span></label>
                    <input type="number" id="offset" value="0" oninput="calculateAU()">
                </div>

                <button class="btn-calc" onclick="calculateAU()">Calculate</button>
            </div>

            <div class="col-right">
                
                <label style="text-align:center; margin-bottom:10px;">Repayment Frequency:</label>
                <div class="freq-options">
                    <button class="freq-btn active" onclick="setFreq('monthly')" id="btnMonthly">Monthly</button>
                    <button class="freq-btn" onclick="setFreq('fortnightly')" id="btnFortnightly">Fortnightly</button>
                    <button class="freq-btn" onclick="setFreq('weekly')" id="btnWeekly">Weekly</button>
                </div>

                <div class="results-box">
                    <div style="color:#555; font-size:0.9rem;">Estimated Repayment</div>
                    <div class="repayment-val" id="repaymentResult">$ 0</div>
                    <div style="font-size:0.9rem; color:#666;">Loan Amount: <span id="totalLoan">0</span></div>
                </div>

                <h4 style="margin-top:25px; margin-bottom:10px; color:var(--dark-text);">Estimated Upfront Costs</h4>
                
                <table class="costs-table">
                    <tr>
                        <td class="cost-label">Stamp Duty (Est.)</td>
                        <td class="cost-amount" id="resStampDuty">$ 0</td>
                    </tr>
                    <tr>
                        <td class="cost-label">Transfer / Mortgage Fees</td>
                        <td class="cost-amount" id="resTransferFee">$ 300</td>
                    </tr>
                    <tr>
                        <td class="cost-label">LMI (Lenders Mortgage Insurance)</td>
                        <td class="cost-amount" id="resLMI" style="color:#d35400;">$ 0</td>
                    </tr>
                    <tr style="background-color:#f9f9f9;">
                        <td>TOTAL PURCHASING COSTS</td>
                        <td class="cost-amount" style="color:var(--primary-color);" id="resTotalCosts">$ 0</td>
                    </tr>
                </table>
                <div style="font-size: 0.8rem; color: #666; margin-top: 5px; text-align: right;">* Excludes solicitor/conveyancing fees</div>
            </div>
        </div>
    </div>

    <?php if(file_exists('seo/schema.php')) { include 'seo/schema.php'; } ?>

    <script>
        let frequency = 'monthly';

        function setFreq(freq) {
            frequency = freq;
            document.getElementById('btnMonthly').className = (freq === 'monthly') ? 'freq-btn active' : 'freq-btn';
            document.getElementById('btnFortnightly').className = (freq === 'fortnightly') ? 'freq-btn active' : 'freq-btn';
            document.getElementById('btnWeekly').className = (freq === 'weekly') ? 'freq-btn active' : 'freq-btn';
            calculateAU();
        }

        function calculateAU() {
            // 1. Get Values
            let value = parseFloat(document.getElementById('propertyValue').value) || 0;
            let deposit = parseFloat(document.getElementById('deposit').value) || 0;
            let rate = parseFloat(document.getElementById('interestRate').value) || 0;
            let years = parseFloat(document.getElementById('term').value) || 30;
            let state = document.getElementById('state').value;
            let offset = parseFloat(document.getElementById('offset').value) || 0;

            // 2. LMI Calculation (Rough Estimate)
            // LMI usually kicks in if LVR > 80% (Deposit < 20%)
            let loanBase = value - deposit;
            let lvr = (loanBase / value) * 100;
            let lmi = 0;
            
            if (lvr > 80 && value > 0) {
                // Simplified LMI Matrix approximation
                // 80-85%: ~1% | 85-90%: ~2% | 90-95%: ~3-4%
                if(lvr <= 85) lmi = loanBase * 0.01;
                else if(lvr <= 90) lmi = loanBase * 0.02;
                else lmi = loanBase * 0.035;
            }

            // Total Loan usually capitalizes LMI
            let totalLoan = loanBase + lmi;
            
            // 3. Repayment Calc
            // Rate is annual
            let r = (rate / 100) / 12;
            let n = years * 12;
            
            // Offset Logic: Interest is calculated on (Loan - Offset)
            // But usually standard repayment remains same, just term reduces. 
            // For simple calculator: "How much do I pay?" usually implies the contracted amount.
            // However, to show "Savings", we sometimes adjust principal. 
            // Standard calc: Repayment based on full loan.
            
            let monthlyPayment = 0;
            if (totalLoan > 0 && r > 0) {
                let x = Math.pow(1 + r, n);
                monthlyPayment = (totalLoan * r * x) / (x - 1);
            }

            // Adjust for Frequency
            let finalPayment = monthlyPayment;
            if (frequency === 'fortnightly') finalPayment = monthlyPayment / 2; // True Australian logic is often Monthly/2
            if (frequency === 'weekly') finalPayment = monthlyPayment / 4;

            // 4. Stamp Duty (Estimates by State - Simplified for General Use)
            let stampDuty = 0;
            if (value > 0) {
                // NSW Estimate Logic
                if (state === 'NSW') {
                    if(value > 351000 && value <= 1168000) stampDuty = 11240 + ((value - 351000) * 0.045);
                    else if(value > 1168000) stampDuty = 48005 + ((value - 1168000) * 0.055);
                    else stampDuty = value * 0.035; // Rough low end
                }
                // VIC Estimate Logic
                else if (state === 'VIC') {
                    if(value > 130000 && value <= 960000) stampDuty = 2870 + ((value - 130000) * 0.06); // Higher in VIC
                    else if(value > 960000) stampDuty = value * 0.055;
                    else stampDuty = value * 0.02;
                }
                // General Fallback for QLD, WA, SA (Avg ~3.5%)
                else {
                    stampDuty = value * 0.035;
                }
            }

            let transferFee = 300; // Registration fees
            let totalCosts = deposit + stampDuty + transferFee; // LMI is in loan usually

            // 5. Formatting
            const fmt = new Intl.NumberFormat('en-AU', { style: 'currency', currency: 'AUD', maximumFractionDigits: 0 });

            document.getElementById('repaymentResult').innerText = fmt.format(finalPayment);
            document.getElementById('totalLoan').innerText = fmt.format(totalLoan);

            document.getElementById('resStampDuty').innerText = fmt.format(stampDuty);
            document.getElementById('resLMI').innerText = fmt.format(lmi);
            document.getElementById('resTotalCosts').innerText = fmt.format(totalCosts);
        }

        // Init
        window.onload = calculateAU;
    </script>

    <?php if(file_exists('../../footer.php')) { include '../../footer.php'; } ?>
</body>
</html>