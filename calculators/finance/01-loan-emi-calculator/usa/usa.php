<?php
// calculator.php
// Purpose: USA Loan EMI Calculator with Country-Specific Features
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php 
    if(file_exists('seo/meta.php')) { include 'seo/meta.php'; } 
    else { echo '<title>USA Loan EMI Calculator</title>'; }
    
    if(file_exists('seo/og-tags.php')) { include 'seo/og-tags.php'; }
    ?>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root {
            --primary-color: #0052B4;
            --secondary-color: #003D8A;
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
            background: linear-gradient(135deg, #0052B4, #003D8A);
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

    <?php if(file_exists('../../header.php')) { include '../../header.php'; } ?>

    <div class="calculator-container">
        <div class="header-section">
            <h1>🇺🇸 USA Loan EMI Calculator</h1>
            <p>Calculate your monthly loan payments with USA-specific rates</p>
        </div>

        <div class="calc-card">
            <div class="input-section">
                <div class="section-title">Loan Details</div>
                
                <div class="input-group">
                    <label>Loan Amount ($)</label>
                    <input type="number" id="loanAmount" value="200000" min="1000" step="1000" oninput="calculateEMI()">
                </div>
                
                <div class="input-group">
                    <label>Annual Interest Rate (%)</label>
                    <input type="number" id="interestRate" value="6.5" min="0.1" max="50" step="0.01" oninput="calculateEMI()">
                </div>
                
                <div class="input-group">
                    <label>Loan Term (Years)</label>
                    <input type="number" id="loanTerm" value="30" min="1" max="40" oninput="calculateEMI()">
                </div>
                
                <div class="input-group">
                    <label>Property Tax ($/year)</label>
                    <input type="number" id="propertyTax" value="3000" min="0" step="100" oninput="calculateEMI()">
                </div>
                
                <div class="input-group">
                    <label>Home Insurance ($/year)</label>
                    <input type="number" id="homeInsurance" value="1200" min="0" step="100" oninput="calculateEMI()">
                </div>
                
                <button class="btn-calculate" onclick="calculateEMI()">
                    <i class="fas fa-calculator"></i> Calculate EMI
                </button>
            </div>

            <div class="results-section">
                <div class="emi-display">
                    <div class="emi-label">Monthly Payment</div>
                    <div class="emi-value" id="monthlyPayment">$0.00</div>
                    <div class="emi-label">Includes Principal, Interest, Taxes & Insurance</div>
                </div>

                <div class="breakdown-grid">
                    <div class="breakdown-card">
                        <div class="breakdown-value" id="principalInterest">$0.00</div>
                        <div class="breakdown-label">Principal & Interest</div>
                    </div>
                    <div class="breakdown-card">
                        <div class="breakdown-value" id="propertyTaxMonthly">$0.00</div>
                        <div class="breakdown-label">Property Tax</div>
                    </div>
                    <div class="breakdown-card">
                        <div class="breakdown-value" id="homeInsuranceMonthly">$0.00</div>
                        <div class="breakdown-label">Home Insurance</div>
                    </div>
                    <div class="breakdown-card">
                        <div class="breakdown-value" id="totalInterest">$0.00</div>
                        <div class="breakdown-label">Total Interest</div>
                    </div>
                </div>
            </div>

            <div class="info-section">
                <h3>💡 USA Mortgage Information</h3>
                <ul>
                    <li><strong>Conventional Loans:</strong> Typically require 20% down payment</li>
                    <li><strong>FHA Loans:</strong> Allow 3.5% down payment with PMI</li>
                    <li><strong>VA Loans:</strong> For veterans, no down payment required</li>
                    <li><strong>USDA Loans:</strong> For rural areas, no down payment</li>
                    <li><strong>Credit Score:</strong> Minimum 620 for conventional loans</li>
                    <li><strong>PMI:</strong> Required if down payment is less than 20%</li>
                </ul>
            </div>
        </div>
    </div>

    <?php if(file_exists('seo/schema.php')) { include 'seo/schema.php'; } ?>

    <script>
        function calculateEMI() {
            const loanAmount = parseFloat(document.getElementById('loanAmount').value) || 0;
            const interestRate = parseFloat(document.getElementById('interestRate').value) || 0;
            const loanTerm = parseFloat(document.getElementById('loanTerm').value) || 0;
            const propertyTax = parseFloat(document.getElementById('propertyTax').value) || 0;
            const homeInsurance = parseFloat(document.getElementById('homeInsurance').value) || 0;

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

            // Calculate monthly taxes and insurance
            const monthlyTax = propertyTax / 12;
            const monthlyInsurance = homeInsurance / 12;

            // Calculate total monthly payment
            const totalMonthly = emi + monthlyTax + monthlyInsurance;

            // Calculate total interest
            const totalPayment = emi * totalMonths;
            const totalInterest = totalPayment - loanAmount;

            // Update display
            document.getElementById('monthlyPayment').textContent = '$' + totalMonthly.toFixed(2);
            document.getElementById('principalInterest').textContent = '$' + emi.toFixed(2);
            document.getElementById('propertyTaxMonthly').textContent = '$' + monthlyTax.toFixed(2);
            document.getElementById('homeInsuranceMonthly').textContent = '$' + monthlyInsurance.toFixed(2);
            document.getElementById('totalInterest').textContent = '$' + totalInterest.toFixed(2);
        }

        // Calculate on page load
        window.onload = calculateEMI;
    </script>

    <?php if(file_exists('../../footer.php')) { include '../../footer.php'; } ?>
</body>
</html>
