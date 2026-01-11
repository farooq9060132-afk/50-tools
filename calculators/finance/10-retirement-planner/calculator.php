<?php
// calculator.php
// Purpose: Retirement Planner (Accumulation & Income Est.)
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php 
    if(file_exists('seo/meta.php')) { include 'seo/meta.php'; } 
    else { echo '<title>Retirement Planner</title>'; }
    
    if(file_exists('seo/og-tags.php')) { include 'seo/og-tags.php'; }
    ?>

    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root {
            /* Emerald Green Theme - Symbolizing Wealth & Stability */
            --primary-color: #059669; /* Emerald 600 */
            --secondary-color: #064E3B; /* Emerald 900 */
            --bg-color: #ECFDF5;
            --highlight: #10B981;
            --text-color: #333;
        }

        body {
            font-family: 'Lato', sans-serif;
            background-color: var(--bg-color);
            margin: 0;
            padding: 0;
            /* Applying your custom background */
            /* background-image: url('../../assets/images/background.png'); */
            /* background-size: cover; background-attachment: fixed; */
        }
        
        .calculator-container { max-width: 1000px; margin: 40px auto; padding: 20px; }
        
        .header-section { text-align: center; margin-bottom: 40px; }
        .header-section h1 { color: var(--secondary-color); margin-bottom: 10px; font-weight: 900; }
        .retire-badge { background: var(--secondary-color); color: #fff; padding: 5px 15px; border-radius: 20px; font-size: 0.8rem; font-weight: bold; text-transform: uppercase; letter-spacing: 1px; }

        .calc-card {
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 20px 40px rgba(5, 150, 105, 0.1);
            display: flex;
            flex-wrap: wrap;
            gap: 40px;
        }

        .col-left, .col-right { flex: 1; min-width: 300px; }

        /* Inputs */
        .input-group { margin-bottom: 25px; }
        label { display: block; font-weight: 700; margin-bottom: 8px; color: var(--secondary-color); font-size: 0.95rem; }
        
        .input-wrapper { position: relative; }
        .input-wrapper i { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #9CA3AF; }
        
        input {
            width: 100%; padding: 14px 14px 14px 45px; border: 1px solid #D1D5DB; border-radius: 8px; font-size: 16px; transition: all 0.2s; background: #F9FAFB; box-sizing: border-box;
        }
        input:focus { border-color: var(--primary-color); outline: none; background: white; box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2); }

        .btn-calc {
            width: 100%; padding: 16px; background: var(--secondary-color); color: white; border: none; border-radius: 8px; font-size: 1.1rem; font-weight: bold; cursor: pointer; transition: 0.3s; margin-top: 10px;
        }
        .btn-calc:hover { background: var(--primary-color); }

        /* Results */
        .results-box {
            background: #F0FDF4; /* Very light green */
            padding: 30px;
            border-radius: 12px;
            text-align: center;
            border: 1px solid #A7F3D0;
        }
        
        .result-title { font-size: 0.9rem; color: #6B7280; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 5px; }
        .big-val { font-size: 2.5rem; color: var(--secondary-color); font-weight: 900; margin-bottom: 5px; }
        .sub-val { font-size: 1.1rem; color: var(--primary-color); font-weight: 700; }
        
        .income-box {
            margin-top: 20px;
            background: white;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }

        /* Breakdown Bar */
        .breakdown-section { margin-top: 30px; }
        .bar-container { display: flex; height: 16px; border-radius: 8px; overflow: hidden; margin-top: 10px; background: #E5E7EB; }
        .bar-principal { background: #6EE7B7; height: 100%; }
        .bar-interest { background: var(--secondary-color); height: 100%; }
        
        .legend { display: flex; justify-content: space-between; margin-top: 10px; font-size: 0.85rem; color: #4B5563; }
        .dot { display: inline-block; width: 10px; height: 10px; border-radius: 50%; margin-right: 5px; }

    </style>
</head>
<body>

    <?php if(file_exists('../../header.php')) { include '../../header.php'; } ?>

    <div class="calculator-container">
        <div class="header-section">
            <span class="retire-badge">Financial Planning</span>
            <h1>Retirement Planner</h1>
            <p style="color:#666;">Secure your future with the power of compound interest</p>
        </div>

        <div class="calc-card">
            
            <div class="col-left">
                <div class="input-group">
                    <label>Current Age</label>
                    <div class="input-wrapper">
                        <i class="fas fa-user"></i>
                        <input type="number" id="currentAge" value="30" oninput="calculateRetirement()">
                    </div>
                </div>

                <div class="input-group">
                    <label>Retirement Age</label>
                    <div class="input-wrapper">
                        <i class="fas fa-glass-cheers"></i>
                        <input type="number" id="retireAge" value="65" oninput="calculateRetirement()">
                    </div>
                </div>

                <div class="input-group">
                    <label>Current Savings</label>
                    <div class="input-wrapper">
                        <i class="fas fa-wallet"></i>
                        <input type="number" id="currentSavings" value="25000" oninput="calculateRetirement()">
                    </div>
                </div>

                <div class="input-group">
                    <label>Monthly Contribution</label>
                    <div class="input-wrapper">
                        <i class="fas fa-piggy-bank"></i>
                        <input type="number" id="monthlyContribution" value="500" oninput="calculateRetirement()">
                    </div>
                </div>

                <div class="input-group">
                    <label>Expected Annual Return (%)</label>
                    <div class="input-wrapper">
                        <i class="fas fa-chart-line"></i>
                        <input type="number" id="interestRate" value="7.0" step="0.1" oninput="calculateRetirement()">
                    </div>
                </div>

                <button class="btn-calc" onclick="calculateRetirement()">Update Projection</button>
            </div>

            <div class="col-right">
                <div class="results-box">
                    <div class="result-title">Projected Nest Egg</div>
                    <div class="big-val" id="totalSavings">0</div>
                    <div style="font-size:0.9rem; color:#6B7280;">at age <span id="displayRetireAge">65</span></div>
                </div>

                <div class="income-box">
                    <div class="result-title">Est. Monthly Income (4% Rule)</div>
                    <div class="sub-val" id="monthlyIncome">0</div>
                    <div style="font-size:0.8rem; color:#6B7280; margin-top:5px;">Safe withdrawal rate to last 30 years</div>
                </div>

                <div class="breakdown-section">
                    <div class="legend">
                        <div><span class="dot" style="background:#6EE7B7;"></span>Your Contributions</div>
                        <div><span class="dot" style="background:var(--secondary-color);"></span>Interest Earned</div>
                    </div>
                    
                    <div class="bar-container">
                        <div class="bar-principal" id="barPrincipal" style="width: 30%;"></div>
                        <div class="bar-interest" id="barInterest" style="width: 70%;"></div>
                    </div>

                    <div style="display:flex; justify-content:space-between; margin-top:5px; font-weight:bold; font-size:0.9rem;">
                        <span id="txtPrincipal">0</span>
                        <span id="txtInterest">0</span>
                    </div>
                </div>
                
                <p style="margin-top:20px; font-size:0.85rem; color:#6B7280; line-height:1.5;">
                    <i class="fas fa-info-circle"></i> <strong>Pro Tip:</strong> Starting just 5 years earlier can often double your interest earned due to compounding.
                </p>
            </div>
        </div>
    </div>

    <?php if(file_exists('seo/schema.php')) { include 'seo/schema.php'; } ?>

    <script>
        window.onload = calculateRetirement;

        function calculateRetirement() {
            // 1. Get Inputs
            let currentAge = parseFloat(document.getElementById('currentAge').value) || 0;
            let retireAge = parseFloat(document.getElementById('retireAge').value) || 0;
            let savings = parseFloat(document.getElementById('currentSavings').value) || 0;
            let monthly = parseFloat(document.getElementById('monthlyContribution').value) || 0;
            let rate = parseFloat(document.getElementById('interestRate').value) || 0;

            // Update Text
            document.getElementById('displayRetireAge').innerText = retireAge;

            if (retireAge <= currentAge) {
                // Handle edge case
                document.getElementById('totalSavings').innerText = "---";
                return;
            }

            // 2. Calculation
            let years = retireAge - currentAge;
            let months = years * 12;
            let monthlyRate = (rate / 100) / 12;

            // Formula: FV = P * (1+r)^n + PMT * [ ((1+r)^n - 1) / r ]
            
            // Part A: Growth of Initial Savings
            let fv_initial = savings * Math.pow(1 + monthlyRate, months);

            // Part B: Growth of Contributions
            let fv_contrib = 0;
            if (monthlyRate > 0) {
                fv_contrib = monthly * (Math.pow(1 + monthlyRate, months) - 1) / monthlyRate;
            } else {
                fv_contrib = monthly * months;
            }

            let total = fv_initial + fv_contrib;
            let totalContributed = savings + (monthly * months);
            let totalInterest = total - totalContributed;

            // Monthly Income Estimate (4% Rule / 12)
            let income = (total * 0.04) / 12;

            // 3. Update UI
            // Use generic currency format (no symbol hardcoded in JS, allows flexibility)
            const fmt = new Intl.NumberFormat('en-US', { minimumFractionDigits: 0, maximumFractionDigits: 0 });

            document.getElementById('totalSavings').innerText = fmt.format(total);
            document.getElementById('monthlyIncome').innerText = fmt.format(income);
            document.getElementById('txtPrincipal').innerText = fmt.format(totalContributed);
            document.getElementById('txtInterest').innerText = fmt.format(totalInterest);

            // Update Bars
            let pctPrincipal = (totalContributed / total) * 100;
            if (pctPrincipal > 100) pctPrincipal = 100;
            let pctInterest = 100 - pctPrincipal;

            document.getElementById('barPrincipal').style.width = pctPrincipal + '%';
            document.getElementById('barInterest').style.width = pctInterest + '%';
        }
    </script>

    <?php if(file_exists('../../footer.php')) { include '../../footer.php'; } ?>
</body>
</html>