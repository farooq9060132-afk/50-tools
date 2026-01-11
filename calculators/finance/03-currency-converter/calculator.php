<?php
// index.php
// Purpose: Main Entry point for the Currency Converter Page

// 1. Include SEO Meta Tags (from the files we created earlier)
// Ensure the 'seo' folder exists in the same directory
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php 
    if(file_exists('seo/meta.php')) { include 'seo/meta.php'; } 
    else { echo '<title>Currency Converter</title>'; }
    
    if(file_exists('seo/og-tags.php')) { include 'seo/og-tags.php'; }
    ?>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        :root {
            --primary-color: #0056b3;
            --secondary-color: #f4f7f6;
            --text-color: #333;
            --border-radius: 8px;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f0f2f5;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* --- HEADER & FOOTER SIMULATION (For Transparency) --- */
        header, footer {
            background-color: #333;
            color: white;
            padding: 20px;
            text-align: center;
        }
        
        header { border-bottom: 5px solid var(--primary-color); }
        footer { margin-top: auto; border-top: 5px solid var(--primary-color); }

        /* --- CALCULATOR STYLES --- */
        .main-content {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px 20px;
        }

        .currency-converter-plugin {
            background: white;
            padding: 30px;
            border-radius: var(--border-radius);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 500px;
        }

        h2 { text-align: center; color: var(--primary-color); margin-bottom: 25px; }

        .input-group { margin-bottom: 20px; text-align: left; }
        
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--text-color);
        }

        input, select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: var(--border-radius);
            font-size: 16px;
            box-sizing: border-box;
        }

        .currency-row {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .currency-row .input-group { flex: 1; }

        .swap-button {
            display: flex;
            align-items: flex-end;
            padding-bottom: 25px;
        }

        .swap-button button {
            background: var(--secondary-color);
            border: 1px solid #ddd;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            cursor: pointer;
            color: var(--primary-color);
            transition: all 0.3s;
        }

        .swap-button button:hover { background: #e2e6ea; transform: rotate(180deg); }

        .calculate-btn {
            width: 100%;
            padding: 15px;
            background-color: var(--primary-color);
            color: white;
            border: none;
            border-radius: var(--border-radius);
            font-size: 18px;
            cursor: pointer;
            font-weight: bold;
            transition: background 0.3s;
        }

        .calculate-btn:hover { background-color: #004494; }

        .result-container {
            margin-top: 30px;
            background-color: #e8f4fd;
            padding: 20px;
            border-radius: var(--border-radius);
            text-align: center;
            display: none; /* Hidden by default */
            border-left: 5px solid var(--primary-color);
        }

        .conversion-result {
            font-size: 24px;
            font-weight: bold;
            color: var(--text-color);
            margin-bottom: 10px;
        }

        .exchange-rate { color: #666; font-size: 14px; }
    </style>
</head>
<body>

    <header>
        <h1>My Website Header</h1>
        <p>Menu | Home | About | Contact</p>
    </header>

    <div class="main-content">
        
        <div class="currency-converter-plugin">
            <h2><i class="fas fa-coins"></i> Currency Converter</h2>
            
            <div class="input-group">
                <label for="amount"><i class="fas fa-money-bill-wave"></i> Amount</label>
                <input type="number" id="amount" placeholder="Enter amount" min="0" step="0.01" value="1">
            </div>

            <div class="currency-row">
                <div class="input-group">
                    <label for="fromCurrency">From</label>
                    <select id="fromCurrency">
                        <option value="USD" selected>USD - US Dollar</option>
                        <option value="EUR">EUR - Euro</option>
                        <option value="GBP">GBP - British Pound</option>
                        <option value="JPY">JPY - Japanese Yen</option>
                        <option value="CAD">CAD - Canadian Dollar</option>
                        <option value="AUD">AUD - Australian Dollar</option>
                        <option value="CNY">CNY - Chinese Yuan</option>
                        <option value="INR">INR - Indian Rupee</option>
                        <option value="PKR">PKR - Pakistani Rupee</option>
                    </select>
                </div>

                <div class="swap-button">
                    <button onclick="swapCurrencies()" title="Swap Currencies"><i class="fas fa-exchange-alt"></i></button>
                </div>

                <div class="input-group">
                    <label for="toCurrency">To</label>
                    <select id="toCurrency">
                        <option value="EUR" selected>EUR - Euro</option>
                        <option value="USD">USD - US Dollar</option>
                        <option value="GBP">GBP - British Pound</option>
                        <option value="JPY">JPY - Japanese Yen</option>
                        <option value="CAD">CAD - Canadian Dollar</option>
                        <option value="AUD">AUD - Australian Dollar</option>
                        <option value="CNY">CNY - Chinese Yuan</option>
                        <option value="INR">INR - Indian Rupee</option>
                        <option value="PKR">PKR - Pakistani Rupee</option>
                    </select>
                </div>
            </div>

            <button class="calculate-btn" onclick="convertCurrency()">
                <i class="fas fa-sync-alt"></i> Convert Now
            </button>

            <div class="result-container" id="resultContainer">
                <h3><i class="fas fa-chart-line"></i> Result</h3>
                <div class="conversion-result">
                    <span id="displayAmount">0.00</span> 
                    <span id="displayCurrency">USD</span>
                    = 
                    <span id="finalResult" style="color:#0056b3;">0.00</span> 
                    <span id="finalCurrency">EUR</span>
                </div>
                <div class="exchange-rate" id="exchangeRate">
                    Fetching rate...
                </div>
            </div>
        </div>

    </div>

    <footer>
        <p>&copy; 2024 Your Business Name. All rights reserved.</p>
        <p>Disclaimer: Exchange rates are for informational purposes only.</p>
    </footer>

    <?php if(file_exists('seo/schema.php')) { include 'seo/schema.php'; } ?>

    <script>
        // Use a free API for demo purposes (ExchangeRate-API)
        // In a real business production, you might buy a premium key.
        const apiBase = "https://api.exchangerate-api.com/v4/latest/";

        async function convertCurrency() {
            const amount = document.getElementById('amount').value;
            const from = document.getElementById('fromCurrency').value;
            const to = document.getElementById('toCurrency').value;
            const resultBox = document.getElementById('resultContainer');
            const rateText = document.getElementById('exchangeRate');

            // Validation
            if (amount === '' || amount <= 0) {
                alert("Please enter a valid amount");
                return;
            }

            // Show loading state
            resultBox.style.display = 'block';
            rateText.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Getting live rates...';

            try {
                // Fetch Data from API
                const response = await fetch(`${apiBase}${from}`);
                const data = await response.json();
                
                // Calculate
                const rate = data.rates[to];
                const total = (amount * rate).toFixed(2);

                // Update UI
                document.getElementById('displayAmount').innerText = amount;
                document.getElementById('displayCurrency').innerText = from;
                document.getElementById('finalResult').innerText = total;
                document.getElementById('finalCurrency').innerText = to;
                
                document.getElementById('exchangeRate').innerText = `Exchange Rate: 1 ${from} = ${rate} ${to}`;

            } catch (error) {
                console.error(error);
                rateText.innerText = "Error fetching rates. Please try again.";
            }
        }

        function swapCurrencies() {
            const from = document.getElementById('fromCurrency');
            const to = document.getElementById('toCurrency');
            
            const temp = from.value;
            from.value = to.value;
            to.value = temp;
            
            // If result is already showing, update it immediately
            const resultBox = document.getElementById('resultContainer');
            if (resultBox.style.display === 'block') {
                convertCurrency();
            }
        }
    </script>
</body>
</html>