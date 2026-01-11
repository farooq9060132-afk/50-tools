<?php
// calculator.php
// Purpose: Compound Interest Calculator (Future Value + Contributions)
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php 
    if(file_exists('seo/meta.php')) { include 'seo/meta.php'; } 
    else { echo '<title>Compound Interest Calculator</title>'; }
    
    if(file_exists('seo/og-tags.php')) { include 'seo/og-tags.php'; }
    ?>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root {
            /* Professional Blue Theme */
            --primary-color: #2563EB; /* Royal Blue */
            --secondary-color: #1E293B; /* Slate Dark */
            --bg-color: #F1F5F9;
            --success-color: #10B981;
        }

        body { font-family: 'Inter', sans-serif; background-color: var(--bg-color); margin: 0; padding: 0; }
        
        .calculator-container { max-width: 1000px; margin: 40px auto; padding: 20px; }
        
        .header-section { text-align: center; margin-bottom: 40px; }
        .header-section h1 { color: var(--secondary-color); margin-bottom: 10px; font-weight: 700; }
        .header-section p { color: #64748B; }

        .calc-card {
            background: white;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            display: flex;
            flex-wrap: wrap;
            gap: 40px;
        }

        .col-left, .col-right { flex: 1; min-width: 300px; }

        /* Inputs */
        .input-group { margin-bottom: 25px; }
        label { display: block; font-weight: 600; margin-bottom: 8px; color: var(--secondary-color); font-size: 0.95rem; }
        
        .input-wrapper { position: relative; }
        .input-wrapper i { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #94A3B8; }
        
        input, select {
            width: 100%; padding: 14px 14px 14px 45px; /* Space for icon */
            border: 1px solid #E2E8F0; border-radius: 8px; font-size: 16px; transition: all 0.2s; background: #F8FAFC;
        }
        input:focus { border-color: var(--primary-color); outline: none; background: white; box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1); }
        select { padding-left: 15px; } /* Select needs less padding if no icon inside text area */

        .btn-calc {
            width: 100%; padding: 16px; background: var(--primary-color); color: white; border: none; border-radius: 8px; font-size: 1.1rem; font-weight: 600; cursor: pointer; transition: 0.3s; margin-top: 10px; box-shadow: 0 4px 6px rgba(37, 99, 235, 0.2);
        }
        .btn-calc:hover { background: #1D4ED8; transform: translateY(-1px); }

        /* Results */
        .results-box {
            background: #EFF6FF; /* Light Blue Tint */
            padding: 30px;
            border-radius: 12px;
            text-align: center;
            border: 1px solid #DBEAFE;
        }
        
        .big-value { font-size: 3rem; color: var(--primary-color); font-weight: 800; margin: 10px 0; letter-spacing: -1px; }
        .small-label { color: #64748B; font-weight: 500; font-size: 0.9rem; text-transform: uppercase; letter-spacing: 0.5px; }

        /* Breakdown Bars */
        .breakdown-section { margin-top: 30px; }
        .bar-container { display: flex; height: 12px; border-radius: 6px; overflow: hidden; margin-top: 10px; }
        .bar-principal { background: #94A3B8; height: 100%; }
        .bar-interest { background: var(--success-color); height: 100%; }
        
        .legend { display: flex; justify-content: space-between; margin-top: 10px; font-size: 0.9rem; }
        .legend-item { display: flex; align-items: center; gap: 8px; }
        .dot { width: 10px; height: 10px; border-radius: 50%; }

    </style>
</head>
<body>

    <?php if(file_exists('../../header.php')) { include '../../header.php'; } ?>

    <div class="calculator-container">
        <div class="header-section">
            <h1><i class="fas fa-chart-line"></i> Compound Interest Calculator</h1>
            <p>Calculate how your investments grow over time</p>
        </div>

        <div class="calc-card">
            <div class="col-left">
                
                <div class="input-group">
                    <label>Initial Investment</label>
                    <div class="input-wrapper">
                        <i class="fas fa-wallet"></i>
                        <input type="number" id="initial" value="5000" oninput="calculateCompound()">
                    </div>
                </div>

                <div class="input-group">
                    <label>Monthly Contribution</label>
                    <div class="input-wrapper">
                        <i class="fas fa-coins"></i>
                        <input type="number" id="monthly" value="500" oninput="calculateCompound()">
                    </div>
                </div>

                <div class="input-group">
                    <label>Interest Rate (Annual %)</label>
                    <div class="input-wrapper">
                        <i class="fas fa-percentage"></i>
                        <input type="number" id="rate" value="7.5" step="0.1" oninput="calculateCompound()">
                    </div>
                </div>

                <div class="input-group">
                    <label>Investment Length (Years)</label>
                    <div class="input-wrapper">
                        <i class="fas fa-calendar-alt"></i>
                        <input type="number" id="years" value="10" oninput="calculateCompound()">
                    </div>
                </div>
                
                <div class="input-group">
                    <label>Compound Frequency</label>
                    <select id="frequency" onchange="calculateCompound()" style="padding-left:15px;">
                        <option value="1">Annually (Once a year)</option>
                        <option value="2">Semi-Annually (Twice a year)</option>
                        <option value="4">Quarterly (4 times a year)</option>
                        <option value="12" selected>Monthly (12 times a year)</option>
                        <option value="365">Daily (365 times a year)</option>
                    </select>
                </div>

                <button class="btn-calc" onclick="calculateCompound()">Calculate Growth</button>
            </div>

            <div class="col-right">
                <div class="results-box">
                    <div class="small-label">Projected Future Value</div>
                    <div class="big-value" id="futureValue">0</div>
                    <div style="font-size:0.9rem; color:#64748B;">Total profit earned: <span id="totalProfit" style="color:var(--success-color); font-weight:700;">0</span></div>
                </div>

                <div class="breakdown-section">
                    <div class="legend">
                        <div class="legend-item">
                            <div class="dot" style="background:#94A3B8;"></div>
                            <span>Total Deposited: <strong id="valDeposited">0</strong></span>
                        </div>
                        <div class="legend-item">
                            <div class="dot" style="background:var(--success-color);"></div>
                            <span>Interest Earned: <strong id="valInterest">0</strong></span>
                        </div>
                    </div>
                    
                    <div class="bar-container">
                        <div class="bar-principal" id="barPrincipal" style="width: 50%;"></div>
                        <div class="bar-interest" id="barInterest" style="width: 50%;"></div>
                    </div>
                    
                    <p style="margin-top:20px; font-size:0.9rem; color:#666; line-height:1.5;">
                        <strong>Did you know?</strong><br>
                        Compounding monthly instead of annually would earn you an extra <span id="diffFreq" style="color:var(--primary-color); font-weight:bold;">0</span> over this period.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <?php if(file_exists('seo/schema.php')) { include 'seo/schema.php'; } ?>

    <script>
        window.onload = calculateCompound;

        function calculateCompound() {
            // 1. Get Values
            let P = parseFloat(document.getElementById('initial').value) || 0;
            let PMT = parseFloat(document.getElementById('monthly').value) || 0;
            let r = parseFloat(document.getElementById('rate').value) || 0;
            let t = parseFloat(document.getElementById('years').value) || 0;
            let n = parseFloat(document.getElementById('frequency').value) || 12;

            // Convert rate to decimal
            r = r / 100;

            // 2. Calculation Logic
            // Future Value of Principal: FV = P * (1 + r/n)^(nt)
            let fv_principal = P * Math.pow(1 + (r/n), n*t);

            // Future Value of Series (Contributions): FV = PMT * [ ((1 + r/n)^(nt) - 1) / (r/n) ]
            // Note: If PMT is monthly but compounding is not monthly, logic gets complex. 
            // For standard calculators, we align PMT to compounding period or treat PMT as monthly and compound monthly.
            // Professional approach: We assume PMT is made at END of month. 
            // If n != 12, we adjust formula. For simplicity in a frontend tool, we often align PMT freq to 12.
            
            // Let's stick to standard formula assuming Contribution Freq matches Compounding Freq for simplicity, 
            // OR strictly monthly contributions.
            // Let's treat 'n' as compounding events per year. Contributions are Monthly (12/yr).
            
            // Iterative approach is most accurate for mismatched frequencies
            let totalBalance = P;
            let totalDeposited = P;
            
            // Loop through months
            let months = t * 12;
            for(let i=1; i <= months; i++) {
                // Add monthly contribution
                totalBalance += PMT;
                totalDeposited += PMT;
                
                // Apply interest (Rate / 12 months) * Balance
                // We use effective monthly rate derived from annual nominal 'r' compounded 'n' times
                // Effective Monthly Rate = (1 + r/n)^(n/12) - 1
                let effMonthlyRate = Math.pow(1 + (r/n), n/12) - 1;
                
                totalBalance += (totalBalance * effMonthlyRate);
            }

            let futureValue = totalBalance;
            let totalInterest = futureValue - totalDeposited;

            // 3. Simple Comparison (For "Did you know?")
            // Compare Monthly (12) vs Annual (1)
            let fv_annual_comp = 0; 
            // Quick est for annual
            let bal_ann = P;
            for(let j=1; j<=t; j++) {
                bal_ann += (PMT * 12); // Add year's cash
                bal_ann += bal_ann * r; // Compound once
            }
            let diff = futureValue - bal_ann;
            if (n == 1) diff = 0; // If user selected annual, no diff to show against self

            // 4. Update UI
            // Use generic locale to avoid currency symbol confusion, or default to US
            const fmt = new Intl.NumberFormat('en-US', { minimumFractionDigits: 0, maximumFractionDigits: 0 });
            
            document.getElementById('futureValue').innerText = fmt.format(futureValue);
            document.getElementById('totalProfit').innerText = fmt.format(totalInterest);
            document.getElementById('valDeposited').innerText = fmt.format(totalDeposited);
            document.getElementById('valInterest').innerText = fmt.format(totalInterest);
            
            // Update Bars
            let total = futureValue;
            let pctPrincipal = (totalDeposited / total) * 100;
            let pctInterest = (totalInterest / total) * 100;
            
            document.getElementById('barPrincipal').style.width = pctPrincipal + '%';
            document.getElementById('barInterest').style.width = pctInterest + '%';

            // Update Tip
            if(diff > 0) {
                document.getElementById('diffFreq').innerText = fmt.format(diff);
            } else {
                document.getElementById('diffFreq').innerText = "some extra money";
            }
        }
    </script>

    <?php if(file_exists('../../footer.php')) { include '../../footer.php'; } ?>
</body>
</html>