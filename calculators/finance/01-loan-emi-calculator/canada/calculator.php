<?php
include '../../header.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Canada Loan EMI Calculator</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root {
            --primary-color: #FF0000;
            --secondary-color: #000000;
            --bg-gradient: linear-gradient(135deg, #F0F7FF 0%, #E6F0FF 100%);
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
        
        .calculator-container { max-width: 1000px; margin: 40px auto; }
        
        .header-section { text-align: center; margin-bottom: 40px; }
        .header-section h1 { color: var(--text-dark); margin: 15px 0; font-weight: 800; font-size: 2.5rem; }
        .header-section p { color: var(--text-light); font-size: 1.1rem; }

        .calc-card {
            background: white;
            padding: 50px;
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(0, 82, 180, 0.15);
        }

        .input-section {
            background: linear-gradient(135deg, #F0F7FF, #E6F0FF);
            padding: 35px;
            border-radius: 20px;
            border: 2px solid #B0D4FF;
            margin-bottom: 30px;
        }

        .section-title { color: var(--secondary-color); font-size: 1.3rem; font-weight: 700; margin-bottom: 25px; }
        
        .input-group {
            margin-bottom: 25px;
        }

        .input-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 10px;
            color: var(--text-dark);
        }

        input, select {
            width: 100%;
            padding: 15px;
            border: 2px solid #B0D4FF;
            border-radius: 12px;
            font-size: 1.1rem;
            font-family: 'Poppins', sans-serif;
        }

        input:focus, select:focus { border-color: var(--primary-color); outline: none; }

        .btn-calculate {
            width: 100%;
            padding: 18px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1.1rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-calculate:hover { transform: translateY(-2px); box-shadow: 0 10px 25px rgba(0, 82, 180, 0.3); }

        .results-section {
            background: #F8FAFC;
            padding: 30px;
            border-radius: 16px;
            margin-bottom: 25px;
        }

        .emi-display {
            text-align: center;
            padding: 30px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            border-radius: 16px;
            margin-bottom: 25px;
        }

        .emi-value {
            font-size: 3.5rem;
            font-weight: 800;
            margin: 15px 0;
        }

        .emi-label {
            font-size: 1.1rem;
            text-transform: uppercase;
            opacity: 0.9;
        }

        .breakdown-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }

        .breakdown-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            border-left: 5px solid var(--primary-color);
        }

        .breakdown-value {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 5px;
        }

        .breakdown-label {
            font-size: 0.9rem;
            color: var(--text-light);
        }

        .amortization-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .amortization-table th,
        .amortization-table td {
            padding: 12px;
            text-align: center;
            border: 1px solid #E2E8F0;
        }

        .amortization-table th {
            background: #F1F5F9;
            font-weight: 600;
        }

        .amortization-table tr:nth-child(even) {
            background: #F8FAFC;
        }

        .info-section {
            background: #DBEAFE;
            border-left: 5px solid #3B82F6;
            padding: 25px;
            border-radius: 16px;
            margin-top: 20px;
        }

        .info-section h3 { color: #1E40AF; margin-bottom: 15px; }
        .info-section ul { margin-left: 20px; }
        .info-section li { color: var(--text-dark); margin-bottom: 10px; line-height: 1.6; }

        @media (max-width: 768px) {
            .calc-card { padding: 30px 20px; }
        }
    </style>
</head>
<body>
    <div class="calculator-container">
        <div class="header-section">
            <h1>🇨🇦 Canada Loan Calculator</h1>
            <p>Calculate your monthly loan payments with Canada-specific rates</p>
        </div>
        
        <div class="input-section">
            <div class="section-title">Loan Details</div>

        <div class="input-group">
                <label for="loanAmount">Loan Amount (CAD $)</label>
                <input type="number" id="loanAmount" value="500000" min="1000" step="1000" oninput="calculateEMI()">
            </div>

            <div class="input-group">
                <label for="interestRate">Interest Rate (% per year)</label>
                <input type="number" id="interestRate" value="5.5" min="1" max="50" step="0.01" oninput="calculateEMI()">
            </div>

            <div class="input-group">
                <label for="loanTenure">Loan Tenure (Years)</label>
                <input type="number" id="loanTenure" value="25" min="1" max="30" step="1" oninput="calculateEMI()">
            </div>

            <button class="btn-calculate" onclick="calculateEMI()">
                <i class="fas fa-calculator"></i> Calculate EMI
            </button>

            <div id="results" class="results-container" style="display: none;">
                <div class="emi-display">
                    <div class="emi-label">Monthly Payment</div>
                    <div class="emi-value" id="monthlyPayment">$0.00</div>
                    <div class="emi-label">Includes Principal and Interest</div>
                </div>

                <div class="breakdown-grid">
                    <div class="breakdown-card">
                        <div class="breakdown-value" id="principalInterest">$0.00</div>
                        <div class="breakdown-label">Principal & Interest</div>
                    </div>
                    <div class="breakdown-card">
                        <div class="breakdown-value" id="totalInterest">$0.00</div>
                        <div class="breakdown-label">Total Interest</div>
                    </div>
                    <div class="breakdown-card">
                        <div class="breakdown-value" id="totalPayment">$0.00</div>
                        <div class="breakdown-label">Total Payment</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="info-section">
        <h3>💡 Canada Loan Information</h3>
        <ul>
            <li><strong>Mortgage Stress Test:</strong> Required for insured mortgages</li>
            <li><strong>Down Payment:</strong> Minimum 5% for homes under $500,000</li>
            <li><strong>CMHC Insurance:</strong> Required if down payment is less than 20%</li>
            <li><strong>Fixed vs Variable:</strong> Choose based on rate outlook</li>
            <li><strong>Prepayment:</strong> Penalties may apply for early repayment</li>
            <li><strong>Amortization:</strong> Up to 25 years for insured mortgages</li>
        </ul>
    </div>
    
    <script>
        function calculateEMI() {
            const loanAmount = parseFloat(document.getElementById('loanAmount').value) || 0;
            const interestRate = parseFloat(document.getElementById('interestRate').value) || 0;
            const loanTerm = parseFloat(document.getElementById('loanTenure').value) || 0;

            // Calculate monthly interest rate
            const monthlyRate = (interestRate / 100) / 12;
            const totalMonths = loanTerm * 12;

            // Calculate EMI using the formula
            let emi = 0;
            if (monthlyRate > 0) {
                emi = loanAmount * monthlyRate * Math.pow(1 + monthlyRate, totalMonths) / (Math.pow(1 + monthlyRate, totalMonths) - 1);
            } else {
                emi = loanAmount / totalMonths;
            }

            // Calculate total payment and interest
            const totalPayment = emi * totalMonths;
            const totalInterest = totalPayment - loanAmount;

            // Update display
            document.getElementById('monthlyPayment').textContent = '$' + emi.toFixed(2);
            document.getElementById('principalInterest').textContent = '$' + emi.toFixed(2);
            document.getElementById('totalInterest').textContent = '$' + totalInterest.toFixed(2);
            document.getElementById('totalPayment').textContent = '$' + totalPayment.toFixed(2);
            
            // Show results
            document.getElementById('results').style.display = 'block';
        }

        // Calculate on page load
        window.onload = calculateEMI;
    </script>
    
    <?php include '../../footer.php'; ?>
</body>
</html>