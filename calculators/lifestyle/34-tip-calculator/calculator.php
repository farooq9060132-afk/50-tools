<?php
// calculator.php
// Purpose: Tip Calculator with Bill Splitting
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php 
    if(file_exists('seo/meta.php')) { include 'seo/meta.php'; } 
    else { echo '<title>Tip Calculator</title>'; }
    
    if(file_exists('seo/og-tags.php')) { include 'seo/og-tags.php'; }
    ?>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root {
            --primary-color: #10B981;
            --secondary-color: #059669;
            --bg-gradient: linear-gradient(135deg, #ECFDF5 0%, #D1FAE5 100%);
            --text-dark: #1E293B;
            --text-light: #64748B;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--bg-gradient);
            min-height: 100vh;
            padding: 20px;
        }
        
        .calculator-container { max-width: 1200px; margin: 40px auto; }
        
        .header-section { text-align: center; margin-bottom: 40px; }
        .header-section h1 { color: var(--text-dark); margin: 15px 0; font-weight: 800; font-size: 2.5rem; }
        .header-section p { color: var(--text-light); font-size: 1.1rem; }

        .calc-card {
            background: white;
            padding: 50px;
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(16, 185, 129, 0.15);
            display: flex;
            gap: 50px;
            flex-wrap: wrap;
        }

        .col-left, .col-right { flex: 1; min-width: 320px; }

        .input-section {
            background: linear-gradient(135deg, #F0FDF4, #DCFCE7);
            padding: 35px;
            border-radius: 20px;
            border: 2px solid #BBF7D0;
            margin-bottom: 25px;
        }

        .section-title { color: var(--secondary-color); font-size: 1.3rem; font-weight: 700; margin-bottom: 25px; }
        .input-group { margin-bottom: 25px; }
        .input-group label { display: block; font-weight: 600; margin-bottom: 10px; color: var(--text-dark); }

        input, select {
            width: 100%; padding: 15px; border: 2px solid #BBF7D0; border-radius: 12px; font-size: 1rem;
            font-family: 'Poppins', sans-serif; font-weight: 500; background: white; color: var(--text-dark);
        }

        input:focus, select:focus { border-color: var(--primary-color); outline: none; }

        .tip-buttons {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
            margin-bottom: 20px;
        }

        .tip-btn {
            padding: 15px;
            border: 2px solid #BBF7D0;
            background: white;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .tip-btn.active {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            border-color: var(--secondary-color);
        }

        .results-display {
            background: linear-gradient(135deg, #10B981, #059669);
            padding: 40px;
            border-radius: 20px;
            color: white;
            margin-bottom: 30px;
            text-align: center;
        }

        .result-value { font-size: 3.5rem; font-weight: 800; margin: 15px 0; }
        .result-label { font-size: 0.9rem; text-transform: uppercase; opacity: 0.9; }

        .info-cards {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .info-card {
            background: white;
            padding: 25px;
            border-radius: 16px;
            border-left: 5px solid var(--primary-color);
        }

        .info-card-title { font-size: 0.9rem; color: var(--text-light); margin-bottom: 10px; }
        .info-card-value { font-size: 1.8rem; font-weight: 700; color: var(--text-dark); }

        @media (max-width: 768px) {
            .calc-card { padding: 30px 20px; }
            .tip-buttons { grid-template-columns: repeat(2, 1fr); }
            .info-cards { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <?php if(file_exists('../../header.php')) { include '../../header.php'; } ?>

    <div class="calculator-container">
        <div class="header-section">
            <h1>💵 Tip Calculator</h1>
            <p>Calculate tips and split bills easily</p>
        </div>

        <div class="calc-card">
            <div class="col-left">
                <div class="input-section">
                    <div class="section-title">Bill Details</div>

                    <div class="input-group">
                        <label>Bill Amount ($)</label>
                        <input type="number" id="billAmount" value="100" min="0" step="0.01" oninput="calculateTip()">
                    </div>

                    <div class="input-group">
                        <label>Tip Percentage</label>
                        <div class="tip-buttons">
                            <button class="tip-btn" onclick="setTip(15)">15%</button>
                            <button class="tip-btn active" onclick="setTip(18)">18%</button>
                            <button class="tip-btn" onclick="setTip(20)">20%</button>
                            <button class="tip-btn" onclick="setTip(25)">25%</button>
                        </div>
                        <input type="number" id="tipPercent" value="18" min="0" max="100" oninput="calculateTip()">
                    </div>

                    <div class="input-group">
                        <label>Number of People</label>
                        <input type="number" id="people" value="1" min="1" oninput="calculateTip()">
                    </div>
                </div>
            </div>

            <div class="col-right">
                <div class="results-display">
                    <div class="result-label">Total Amount</div>
                    <div class="result-value" id="totalAmount">$0.00</div>
                    <div class="result-label">Per Person: <span id="perPerson">$0.00</span></div>
                </div>

                <div class="info-cards">
                    <div class="info-card">
                        <div class="info-card-title">Bill Amount</div>
                        <div class="info-card-value" id="billDisplay">$0.00</div>
                    </div>
                    <div class="info-card">
                        <div class="info-card-title">Tip Amount</div>
                        <div class="info-card-value" id="tipAmount">$0.00</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php if(file_exists('seo/schema.php')) { include 'seo/schema.php'; } ?>

    <script>
        function setTip(percent) {
            document.getElementById('tipPercent').value = percent;
            document.querySelectorAll('.tip-btn').forEach(btn => btn.classList.remove('active'));
            event.target.classList.add('active');
            calculateTip();
        }

        function calculateTip() {
            const bill = parseFloat(document.getElementById('billAmount').value) || 0;
            const tipPercent = parseFloat(document.getElementById('tipPercent').value) || 0;
            const people = parseInt(document.getElementById('people').value) || 1;

            const tipAmount = bill * (tipPercent / 100);
            const total = bill + tipAmount;
            const perPerson = total / people;

            document.getElementById('totalAmount').textContent = '$' + total.toFixed(2);
            document.getElementById('perPerson').textContent = '$' + perPerson.toFixed(2);
            document.getElementById('billDisplay').textContent = '$' + bill.toFixed(2);
            document.getElementById('tipAmount').textContent = '$' + tipAmount.toFixed(2);
        }

        window.onload = calculateTip;
    </script>

    <?php if(file_exists('../../footer.php')) { include '../../footer.php'; } ?>
</body>
</html>
