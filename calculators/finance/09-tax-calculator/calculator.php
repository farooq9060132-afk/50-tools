<?php
// calculator.php
// Purpose: Universal Sales Tax / VAT Calculator (Forward & Reverse)
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php 
    if(file_exists('seo/meta.php')) { include 'seo/meta.php'; } 
    else { echo '<title>Tax Calculator</title>'; }
    
    if(file_exists('seo/og-tags.php')) { include 'seo/og-tags.php'; }
    ?>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        :root {
            /* Professional Teal/Green Theme for Tax/Money */
            --primary-color: #0F766E; /* Teal 700 */
            --secondary-color: #134E4A; /* Teal 900 */
            --bg-gradient: linear-gradient(135deg, #F0FDFA 0%, #E6FBF7 100%);
            --text-dark: #1E293B;
            --text-light: #64748B;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--bg-gradient);
            min-height: 100vh;
            padding: 20px;
        }
        
        .calculator-container { 
            max-width: 1000px; 
            margin: 40px auto; 
            padding: 20px; 
        }
        
        /* Header Section */
        .header-section { 
            text-align: center; 
            margin-bottom: 40px; 
        }
        .tax-badge { 
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); 
            color: white; 
            padding: 8px 25px; 
            border-radius: 25px; 
            font-size: 0.85rem; 
            font-weight: 600; 
            text-transform: uppercase; 
            letter-spacing: 1.5px;
            display: inline-block;
            box-shadow: 0 4px 15px rgba(15, 118, 110, 0.3);
        }
        .header-section h1 { 
            color: var(--text-dark); 
            margin: 15px 0 10px; 
            font-weight: 800; 
            font-size: 2.5rem;
        }
        .header-section p { 
            color: var(--text-light); 
            font-size: 1.1rem; 
            font-weight: 300;
        }

        .calc-card {
            background: white;
            padding: 50px;
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(15, 118, 110, 0.15);
            position: relative;
            overflow: hidden;
        }
        
        .calc-card::before {
            content: '💰';
            position: absolute;
            font-size: 300px;
            opacity: 0.03;
            right: -50px;
            bottom: -50px;
            transform: rotate(-15deg);
        }

        /* Mode Switcher */
        .mode-switch {
            display: flex;
            background: #F0FDF4;
            border-radius: 12px;
            padding: 8px;
            margin-bottom: 30px;
            border: 2px solid #CCFBF1;
        }
        .mode-btn {
            flex: 1;
            padding: 16px;
            border: none;
            background: transparent;
            cursor: pointer;
            border-radius: 10px;
            font-weight: 600;
            color: var(--text-light);
            transition: all 0.3s ease;
        }
        .mode-btn.active {
            background: white;
            color: var(--primary-color);
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }

        .input-group { margin-bottom: 25px; }
        label { 
            display: block; 
            font-weight: 600; 
            margin-bottom: 10px; 
            color: var(--text-dark); 
            font-size: 0.95rem; 
        }
        
        input {
            width: 100%; 
            padding: 16px; 
            border: 2px solid #CCFBF1; 
            border-radius: 12px; 
            font-size: 1.1rem; 
            font-family: 'Poppins', sans-serif;
            transition: all 0.2s; 
            background: #fff; 
            box-sizing: border-box;
        }
        input:focus { 
            border-color: var(--primary-color); 
            outline: none; 
            box-shadow: 0 0 0 4px rgba(15, 118, 110, 0.2); 
        }

        .btn-calc {
            width: 100%; 
            padding: 18px; 
            background: var(--secondary-color); 
            color: white; 
            border: none; 
            border-radius: 12px; 
            font-size: 1.1rem; 
            font-weight: 800; 
            cursor: pointer; 
            transition: 0.3s;
            margin-top: 10px;
        }
        .btn-calc:hover { 
            background: var(--primary-color); 
            transform: translateY(-2px); 
            box-shadow: 0 10px 20px rgba(15, 118, 110, 0.2); 
        }

        /* Results */
        .results-box {
            margin-top: 30px;
            background: linear-gradient(135deg, #F0FDFA, #E6FBF7);
            padding: 35px;
            border-radius: 20px;
            border: 2px solid #CCFBF1;
            display: grid;
            grid-template-columns: 1fr 1fr; /* 2 Columns */
            gap: 25px;
        }
        
        .result-item { 
            text-align: center; 
            padding: 20px;
            background: rgba(255, 255, 255, 0.7);
            border-radius: 15px;
        }
        .result-item.full-width { 
            grid-column: span 2; 
            padding-top: 25px; 
            border-top: 2px solid #CCFBF1; 
            margin-top: 10px; 
        }
        
        .res-label { 
            font-size: 0.9rem; 
            color: var(--text-light); 
            text-transform: uppercase; 
            letter-spacing: 0.5px; 
            margin-bottom: 8px; 
            font-weight: 600;
        }
        .res-value { 
            font-size: 1.8rem; 
            font-weight: 700; 
            color: var(--text-dark); 
        }
        .res-big { 
            font-size: 2.8rem; 
            color: var(--primary-color); 
            font-weight: 800;
        }

    </style>
</head>
<body>

    <?php if(file_exists('../../header.php')) { include '../../header.php'; } ?>

    <div class="calculator-container">
        <div class="header-section">
            <span class="tax-badge">Tax Calculator</span>
            <h1>Sales Tax & VAT Calculator</h1>
            <p>Add Tax to price OR Remove Tax (Reverse)</p>
        </div>

        <div class="calc-card">
            <div class="input-section">
                <div class="section-title">
                    <i class="fas fa-calculator"></i>
                    <span>Calculation Mode</span>
                </div>
                <div class="mode-switch">
                    <button class="mode-btn active" onclick="setMode('add')" id="btnAdd">Add Tax (Forward)</button>
                    <button class="mode-btn" onclick="setMode('remove')" id="btnRemove">Remove Tax (Reverse)</button>
                </div>
            </div>

            <div class="input-group">
                <label id="amountLabel">Net Price (Excl. Tax)</label>
                <input type="number" id="amount" placeholder="Enter amount" value="100" oninput="calculateTax()">
            </div>

            <div class="input-group">
                <label>Tax Rate (%)</label>
                <input type="number" id="rate" placeholder="e.g. 20 for VAT, 10 for GST" value="20" oninput="calculateTax()">
            </div>

            <button class="btn-calc" onclick="calculateTax()">Calculate Tax</button>

            <div class="results-box">
                <div class="result-item">
                    <div class="res-label">Net Amount</div>
                    <div class="res-value" id="resNet">0</div>
                </div>
                <div class="result-item">
                    <div class="res-label">Tax Amount</div>
                    <div class="res-value" id="resTax" style="color:var(--primary-color);">0</div>
                </div>
                <div class="result-item full-width">
                    <div class="res-label">Gross Total (Inc. Tax)</div>
                    <div class="res-value res-big" id="resTotal">0</div>
                </div>
            </div>
            
            <p style="text-align:center; color:#888; font-size:0.9rem; margin-top:20px;">
                Works for VAT, GST, Sales Tax, and HST.
            </p>
        </div>
    </div>

    <?php if(file_exists('seo/schema.php')) { include 'seo/schema.php'; } ?>

    <script>
        let mode = 'add'; // 'add' or 'remove'

        function setMode(newMode) {
            mode = newMode;
            
            // Update UI
            document.getElementById('btnAdd').className = (mode === 'add') ? 'mode-btn active' : 'mode-btn';
            document.getElementById('btnRemove').className = (mode === 'remove') ? 'mode-btn active' : 'mode-btn';
            
            // Update Label
            const label = document.getElementById('amountLabel');
            if (mode === 'add') {
                label.innerText = "Net Price (Excl. Tax)";
            } else {
                label.innerText = "Gross Price (Incl. Tax)";
            }
            
            calculateTax();
        }

        function calculateTax() {
            let amount = parseFloat(document.getElementById('amount').value) || 0;
            let rate = parseFloat(document.getElementById('rate').value) || 0;
            
            let net = 0;
            let tax = 0;
            let total = 0;

            if (mode === 'add') {
                // Forward: Net + (Net * Rate) = Total
                net = amount;
                tax = net * (rate / 100);
                total = net + tax;
            } else {
                // Reverse: Total / (1 + Rate) = Net
                total = amount;
                net = total / (1 + (rate / 100));
                tax = total - net;
            }

            // Formatting (Standard 2 decimals)
            const fmt = new Intl.NumberFormat('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

            document.getElementById('resNet').innerText = fmt.format(net);
            document.getElementById('resTax').innerText = fmt.format(tax);
            document.getElementById('resTotal').innerText = fmt.format(total);
        }

        // Init
        window.onload = calculateTax;
    </script>

    <?php if(file_exists('../../footer.php')) { include '../../footer.php'; } ?>
</body>
</html>