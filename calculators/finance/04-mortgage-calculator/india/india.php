<?php
// india.php
// Purpose: India Home Loan Calculator (EMI + Processing Fees + GST)
?>
<!DOCTYPE html>
<html lang="en-IN">
<head>
    <?php 
    if(file_exists('seo/meta.php')) { include 'seo/meta.php'; } 
    else { echo '<title>India Home Loan EMI Calculator (₹)</title>'; }
    
    if(file_exists('seo/og-tags.php')) { include 'seo/og-tags.php'; }
    ?>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root {
            /* India Colors (Saffron/Blue/Green) */
            --primary-color: #FF9933; /* Saffron Orange */
            --secondary-color: #138808; /* India Green */
            --accent-color: #000080; /* Chakra Blue */
            --text-color: #333;
            --bg-color: #fdfbf7;
        }

        body { font-family: 'Poppins', sans-serif; background-color: var(--bg-color); margin: 0; padding: 0; }
        
        .calculator-container { max-width: 950px; margin: 40px auto; padding: 20px; }
        
        .header-section { text-align: center; margin-bottom: 30px; }
        .header-section h1 { color: var(--text-color); margin-bottom: 5px; }
        .in-badge { background: var(--accent-color); color: white; padding: 5px 15px; border-radius: 20px; font-size: 0.8rem; font-weight: bold; }
        
        .calc-card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
            border-top: 5px solid var(--primary-color);
        }

        .col-left, .col-right { flex: 1; min-width: 300px; }

        /* Inputs */
        .input-group { margin-bottom: 20px; }
        label { display: block; font-weight: 500; margin-bottom: 8px; color: var(--text-color); font-size: 0.95rem; }
        input, select {
            width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 6px; font-size: 16px; transition: border 0.3s;
        }
        input:focus { border-color: var(--primary-color); outline: none; }

        .btn-calc {
            width: 100%; padding: 15px; background: var(--accent-color); color: white; border: none; border-radius: 6px; font-size: 1.1rem; font-weight: bold; cursor: pointer; transition: 0.3s; margin-top: 10px;
        }
        .btn-calc:hover { background: #000050; }

        /* Results */
        .results-box {
            background: #fff5e6; /* Light Orange Tint */
            padding: 25px;
            border-radius: 10px;
            text-align: center;
            border: 1px solid #ffe0b3;
        }
        .monthly-val { font-size: 2.5rem; color: var(--accent-color); font-weight: bold; margin: 10px 0; }
        
        /* Costs Table */
        .costs-table { width: 100%; border-collapse: collapse; margin-top: 25px; }
        .costs-table td { padding: 12px 5px; border-bottom: 1px solid #eee; font-size: 0.95rem; }
        .costs-table tr:last-child td { border-bottom: none; font-weight: bold; color: var(--text-color); font-size: 1.1rem; }
        .cost-label { color: #555; }
        .cost-amount { text-align: right; font-weight: 600; }
        
        /* Bank Icons Placeholder */
        .bank-icons { text-align:center; margin-top:20px; color:#aaa; font-size:0.8rem; }

    </style>
</head>
<body>

    <?php if(file_exists('../../header.php')) { include '../../header.php'; } ?>

    <div class="calculator-container">
        <div class="header-section">
            <span class="in-badge">India</span>
            <h1><i class="fas fa-rupee-sign"></i> Home Loan EMI Calculator</h1>
            <p style="color:#666;">Calculate EMI, Interest & Processing Fees</p>
        </div>

        <div class="calc-card">
            <div class="col-left">
                
                <div class="input-group">
                    <label>Loan Amount (₹)</label>
                    <input type="number" id="loanAmount" value="5000000" oninput="calculateIndia()">
                    <div style="font-size:0.8rem; color:#888; margin-top:3px;">e.g., 50 Lakhs = 50,00,000</div>
                </div>

                <div class="input-group">
                    <label>Interest Rate (% p.a.)</label>
                    <input type="number" id="interestRate" value="8.50" step="0.05" oninput="calculateIndia()">
                </div>

                <div class="input-group">
                    <label>Loan Tenure (Years)</label>
                    <select id="tenure" onchange="calculateIndia()">
                        <option value="10">10 Years</option>
                        <option value="15">15 Years</option>
                        <option value="20" selected>20 Years</option>
                        <option value="25">25 Years</option>
                        <option value="30">30 Years</option>
                    </select>
                </div>

                <div class="input-group">
                    <label>Processing Fee (%) <span style="font-size:0.8em; font-weight:normal;">(Usually 0.5% - 1%)</span></label>
                    <input type="number" id="procFeePercent" value="0.5" step="0.1" oninput="calculateIndia()">
                </div>

                <button class="btn-calc" onclick="calculateIndia()">Calculate EMI</button>
            </div>

            <div class="col-right">
                <div class="results-box">
                    <div style="color:#555; font-size:0.9rem;">Monthly EMI</div>
                    <div class="monthly-val" id="monthlyResult">₹ 0</div>
                    <div style="font-size:0.9rem; color:#666;">Total Amount Payable: <span id="totalPayable">0</span></div>
                </div>

                <h4 style="margin-top:25px; margin-bottom:10px; color:var(--text-color);">One-Time Loan Charges</h4>
                
                <table class="costs-table">
                    <tr>
                        <td class="cost-label">Processing Fee</td>
                        <td class="cost-amount" id="resProcFee">₹ 0</td>
                    </tr>
                    <tr>
                        <td class="cost-label">GST on Fee (18%)</td>
                        <td class="cost-amount" id="resGST">₹ 0</td>
                    </tr>
                    <tr>
                        <td class="cost-label">Total Interest Payable</td>
                        <td class="cost-amount" id="resInterest" style="color:#d35400;">₹ 0</td>
                    </tr>
                    <tr style="background-color:#f9f9f9;">
                        <td>TOTAL PROCESSING COST</td>
                        <td class="cost-amount" style="color:var(--accent-color);" id="resTotalCost">₹ 0</td>
                    </tr>
                </table>
                <div class="bank-icons">
                    Works for SBI, HDFC, ICICI, Axis & more
                </div>
            </div>
        </div>
    </div>

    <?php if(file_exists('seo/schema.php')) { include 'seo/schema.php'; } ?>

    <script>
        function calculateIndia() {
            // 1. Get Values
            let amount = parseFloat(document.getElementById('loanAmount').value) || 0;
            let rate = parseFloat(document.getElementById('interestRate').value) || 0;
            let years = parseFloat(document.getElementById('tenure').value) || 20;
            let procFeePct = parseFloat(document.getElementById('procFeePercent').value) || 0;

            // 2. EMI Calculation
            // R = annual rate / 12 / 100
            let monthlyRate = (rate / 100) / 12;
            let months = years * 12;
            let emi = 0;

            if (amount > 0 && monthlyRate > 0) {
                let x = Math.pow(1 + monthlyRate, months);
                emi = (amount * monthlyRate * x) / (x - 1);
            }

            let totalPayment = emi * months;
            let totalInterest = totalPayment - amount;

            // 3. Processing Fees & Taxes
            let processingFee = amount * (procFeePct / 100);
            let gst = processingFee * 0.18; // 18% GST standard in India
            let totalOneTime = processingFee + gst;

            // 4. Formatting (Indian Locale 'en-IN' puts commas correctly: 1,00,000)
            const fmt = new Intl.NumberFormat('en-IN', { style: 'currency', currency: 'INR', maximumFractionDigits: 0 });

            document.getElementById('monthlyResult').innerText = fmt.format(emi);
            document.getElementById('totalPayable').innerText = fmt.format(totalPayment);

            document.getElementById('resProcFee').innerText = fmt.format(processingFee);
            document.getElementById('resGST').innerText = fmt.format(gst);
            document.getElementById('resInterest').innerText = fmt.format(totalInterest);
            document.getElementById('resTotalCost').innerText = fmt.format(totalOneTime);
        }

        // Init
        window.onload = calculateIndia;
    </script>

    <?php if(file_exists('../../footer.php')) { include '../../footer.php'; } ?>
</body>
</html>
