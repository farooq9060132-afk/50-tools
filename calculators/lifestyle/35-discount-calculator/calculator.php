<?php
// calculator.php
// Purpose: Discount Calculator - Calculate Sale Price & Savings
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php 
    if(file_exists('seo/meta.php')) { include 'seo/meta.php'; } 
    else { echo '<title>Discount Calculator</title>'; }
    
    if(file_exists('seo/og-tags.php')) { include 'seo/og-tags.php'; }
    ?>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root {
            --primary-color: #F59E0B;
            --secondary-color: #D97706;
            --bg-gradient: linear-gradient(135deg, #FFFBEB 0%, #FEF3C7 100%);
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
            box-shadow: 0 20px 60px rgba(245, 158, 11, 0.15);
            display: flex;
            gap: 50px;
            flex-wrap: wrap;
        }

        .col-left, .col-right { flex: 1; min-width: 320px; }

        .input-section {
            background: linear-gradient(135deg, #FFFBEB, #FEF3C7);
            padding: 35px;
            border-radius: 20px;
            border: 2px solid #FDE68A;
            margin-bottom: 25px;
        }

        .section-title { color: var(--secondary-color); font-size: 1.3rem; font-weight: 700; margin-bottom: 25px; }
        .input-group { margin-bottom: 25px; }
        .input-group label { display: block; font-weight: 600; margin-bottom: 10px; color: var(--text-dark); }

        input, select {
            width: 100%; padding: 15px; border: 2px solid #FDE68A; border-radius: 12px; font-size: 1rem;
            font-family: 'Poppins', sans-serif; font-weight: 500; background: white; color: var(--text-dark);
        }

        input:focus, select:focus { border-color: var(--primary-color); outline: none; }

        .discount-buttons {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
            margin-bottom: 20px;
        }

        .discount-btn {
            padding: 15px;
            border: 2px solid #FDE68A;
            background: white;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .discount-btn.active {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            border-color: var(--secondary-color);
        }

        .results-display {
            background: linear-gradient(135deg, #F59E0B, #D97706);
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

        .savings-badge {
            background: #10B981;
            color: white;
            padding: 10px 20px;
            border-radius: 25px;
            font-weight: 700;
            display: inline-block;
            margin-top: 10px;
        }

        @media (max-width: 768px) {
            .calc-card { padding: 30px 20px; }
            .discount-buttons { grid-template-columns: repeat(2, 1fr); }
            .info-cards { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <?php if(file_exists('../../header.php')) { include '../../header.php'; } ?>

    <div class="calculator-container">
        <div class="header-section">
            <h1>🏷️ Discount Calculator</h1>
            <p>Calculate discounts and save money on your purchases</p>
        </div>

        <div class="calc-card">
            <div class="col-left">
                <div class="input-section">
                    <div class="section-title">Price Details</div>

                    <div class="input-group">
                        <label>Original Price ($)</label>
                        <input type="number" id="originalPrice" value="100" min="0" step="0.01" oninput="calculateDiscount()">
                    </div>

                    <div class="input-group">
                        <label>Discount Percentage</label>
                        <div class="discount-buttons">
                            <button class="discount-btn" onclick="setDiscount(10)">10%</button>
                            <button class="discount-btn active" onclick="setDiscount(25)">25%</button>
                            <button class="discount-btn" onclick="setDiscount(50)">50%</button>
                            <button class="discount-btn" onclick="setDiscount(75)">75%</button>
                        </div>
                        <input type="number" id="discountPercent" value="25" min="0" max="100" oninput="calculateDiscount()">
                    </div>

                    <div class="input-group">
                        <label>Quantity (Optional)</label>
                        <input type="number" id="quantity" value="1" min="1" oninput="calculateDiscount()">
                    </div>
                </div>
            </div>

            <div class="col-right">
                <div class="results-display">
                    <div class="result-label">Final Price</div>
                    <div class="result-value" id="finalPrice">$0.00</div>
                    <div class="savings-badge">You Save: <span id="savingsDisplay">$0.00</span></div>
                </div>

                <div class="info-cards">
                    <div class="info-card">
                        <div class="info-card-title">Original Price</div>
                        <div class="info-card-value" id="originalDisplay">$0.00</div>
                    </div>
                    <div class="info-card">
                        <div class="info-card-title">Discount Amount</div>
                        <div class="info-card-value" id="discountAmount">$0.00</div>
                    </div>
                    <div class="info-card">
                        <div class="info-card-title">Total Quantity</div>
                        <div class="info-card-value" id="qtyDisplay">1</div>
                    </div>
                    <div class="info-card">
                        <div class="info-card-title">Total Final Price</div>
                        <div class="info-card-value" id="totalFinal">$0.00</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php if(file_exists('seo/schema.php')) { include 'seo/schema.php'; } ?>

    <script>
        function setDiscount(percent) {
            document.getElementById('discountPercent').value = percent;
            document.querySelectorAll('.discount-btn').forEach(btn => btn.classList.remove('active'));
            event.target.classList.add('active');
            calculateDiscount();
        }

        function calculateDiscount() {
            const original = parseFloat(document.getElementById('originalPrice').value) || 0;
            const discountPercent = parseFloat(document.getElementById('discountPercent').value) || 0;
            const quantity = parseInt(document.getElementById('quantity').value) || 1;

            const discountAmount = original * (discountPercent / 100);
            const finalPrice = original - discountAmount;
            const totalFinal = finalPrice * quantity;
            const totalSavings = discountAmount * quantity;

            document.getElementById('finalPrice').textContent = '$' + finalPrice.toFixed(2);
            document.getElementById('savingsDisplay').textContent = '$' + totalSavings.toFixed(2);
            document.getElementById('originalDisplay').textContent = '$' + original.toFixed(2);
            document.getElementById('discountAmount').textContent = '$' + discountAmount.toFixed(2);
            document.getElementById('qtyDisplay').textContent = quantity;
            document.getElementById('totalFinal').textContent = '$' + totalFinal.toFixed(2);
        }

        window.onload = calculateDiscount;
    </script>

    <?php if(file_exists('../../footer.php')) { include '../../footer.php'; } ?>
</body>
</html>
