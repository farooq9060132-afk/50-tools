<?php
// calculator.php
// Purpose: Pakistan Loan EMI Calculator with Country-Specific Features
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php 
    if(file_exists('seo/meta.php')) { include 'seo/meta.php'; } 
    else { echo '<title>Pakistan Loan EMI Calculator</title>'; }
    
    if(file_exists('seo/og-tags.php')) { include 'seo/og-tags.php'; }
    ?>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root {
            --primary-color: #006A4E;
            --secondary-color: #004F3D;
            --bg-gradient: linear-gradient(135deg, #F0FFF4 0%, #E6FFE6 100%);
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
            box-shadow: 0 20px 60px rgba(0, 106, 78, 0.15);
        }

        .input-section {
            background: linear-gradient(135deg, #F0FFF4, #E6FFE6);
            padding: 35px;
            border-radius: 20px;
            border: 2px solid #B0FFB0;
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
            border: 2px solid #B0FFB0;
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

        .btn-calculate:hover { transform: translateY(-2px); box-shadow: 0 10px 25px rgba(0, 106, 78, 0.3); }

        .results-section {
            background: #F8FAFC;
            padding: 30px;
            border-radius: 16px;
            margin-bottom: 25px;
        }

        .emi-display {
            text-align: center;
            padding: 30px;
            background: linear-gradient(135deg, #006A4E, #004F3D);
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
            <h1>🇵🇰 Pakistan Loan EMI Calculator</h1>
            <p>Calculate your monthly loan payments with Pakistan-specific rates</p>
        </div>

        <div class="calc-card">
            <div class="input-section">
                <div class="section-title">Loan Details</div>
                
                <div class="input-group">
                    <label>Loan Amount (PKR)</label>
                    <input type="number" id="loanAmount" value="5000000" min="100000" step="100000" oninput="calculateEMI()">
                </div>
                
                <div class="input-group">
                    <label>Annual Interest Rate (%)</label>
                    <input type="number" id="interestRate" value="12.5" min="0.1" max="50" step="0.01" oninput="calculateEMI()">
                </div>
                
                <div class="input-group">
                    <label>Loan Term (Years)</label>
                    <input type="number" id="loanTerm" value="10" min="1" max="25" oninput="calculateEMI()">
                </div>
                
                <div class="input-group">
                    <label>Processing Fee (%)</label>
                    <input type="number" id="processingFee" value="1.5" min="0" max="5" step="0.01" oninput="calculateEMI()">
                </div>
                
                <div class="input-group">
                    <label>Monthly Maintenance Fee (PKR)</label>
                    <input type="number" id="maintenanceFee" value="1500" min="0" step="100" oninput="calculateEMI()">
                </div>
                
                <button class="btn-calculate" onclick="calculateEMI()">
                    <i class="fas fa-calculator"></i> Calculate EMI
                </button>
            </div>

            <div class="results-section">
                <div class="emi-display">
                    <div class="emi-label">Monthly Payment</div>
                    <div class="emi-value" id="monthlyPayment">0.00</div>
                    <div class="emi-label">Includes Principal, Interest, Processing Fee & Maintenance</div>
                </div>

                <div class="breakdown-grid">
                    <div class="breakdown-card">
                        <div class="breakdown-value" id="principalInterest">0.00</div>
                        <div class="breakdown-label">Principal & Interest</div>
                    </div>
                    <div class="breakdown-card">
                        <div class="breakdown-value" id="processingFeeAmount">0.00</div>
                        <div class="breakdown-label">Processing Fee</div>
                    </div>
                    <div class="breakdown-card">
                        <div class="breakdown-value" id="maintenanceFeeAmount">0.00</div>
                        <div class="breakdown-label">Maintenance Fee</div>
                    </div>
                    <div class="breakdown-card">
                        <div class="breakdown-value" id="totalInterest">0.00</div>
                        <div class="breakdown-label">Total Interest</div>
                    </div>
                </div>
            </div>

            <div class="info-section">
                <h3>💡 Pakistan Banking Information</h3>
                <ul>
                    <li><strong>Murabaha:</strong> Islamic banking alternative to interest-based loans</li>
                    <li><strong>Standard Rate:</strong> Currently around 12-15% for personal loans</li>
                    <li><strong>State Bank:</strong> Regulates interest rates and banking practices</li>
                    <li><strong>Processing Fee:</strong> Usually 1-2% of loan amount</li>
                    <li><strong>Documentation:</strong> CNIC, income proof, and property documents required</li>
                    <li><strong>Loan Types:</strong> Personal, auto, home, and business loans available</li>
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
            const processingFeePercent = parseFloat(document.getElementById('processingFee').value) || 0;
            const maintenanceFee = parseFloat(document.getElementById('maintenanceFee').value) || 0;

            // Calculate processing fee amount
            const processingFeeAmount = loanAmount * (processingFeePercent / 100);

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

            // Calculate monthly processing fee
            const monthlyProcessingFee = processingFeeAmount / totalMonths;

            // Calculate total monthly payment
            const totalMonthly = emi + monthlyProcessingFee + maintenanceFee;

            // Calculate total interest
            const totalPayment = emi * totalMonths;
            const totalInterest = totalPayment - loanAmount;

            // Update display
            document.getElementById('monthlyPayment').textContent = totalMonthly.toFixed(2) + ' PKR';
            document.getElementById('principalInterest').textContent = emi.toFixed(2) + ' PKR';
            document.getElementById('processingFeeAmount').textContent = monthlyProcessingFee.toFixed(2) + ' PKR';
            document.getElementById('maintenanceFeeAmount').textContent = maintenanceFee.toFixed(2) + ' PKR';
            document.getElementById('totalInterest').textContent = totalInterest.toFixed(2) + ' PKR';
        }

        // Calculate on page load
        window.onload = calculateEMI;
    </script>

    <?php if(file_exists('../../footer.php')) { include '../../footer.php'; } ?>
</body>
</html>