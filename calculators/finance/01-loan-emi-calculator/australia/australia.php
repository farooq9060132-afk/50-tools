<?php
include '../../header.php';

$country = 'australia';
$country_name = 'Australia';
$currency = 'A$';

// Loan calculation function
function calculateEMI($principal, $interest_rate, $tenure_months) {
    $monthly_rate = ($interest_rate / 12) / 100;
    $emi = $principal * $monthly_rate * pow(1 + $monthly_rate, $tenure_months) / 
           (pow(1 + $monthly_rate, $tenure_months) - 1);
    return round($emi, 2);
}

// Australia specific loan data
$loan_types = [
    'Home Loan' => ['min_amount' => 10000, 'max_amount' => 2000000, 'min_tenure' => 1, 'max_tenure' => 30],
    'Car Loan' => ['min_amount' => 5000, 'max_amount' => 100000, 'min_tenure' => 1, 'max_tenure' => 7],
    'Personal Loan' => ['min_amount' => 1000, 'max_amount' => 50000, 'min_tenure' => 1, 'max_tenure' => 5]
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Loan Calculator - Australia</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root {
            --primary-color: #FF0000;
            --secondary-color: #00008B;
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
            <h1>🇦🇺 Australia Loan Calculator</h1>
            <p>Calculate your monthly loan payments with Australia-specific rates</p>
        </div>
        
        <div class="input-section">
            <div class="section-title">Loan Details</div>

        <div class="calculator-card">
            <div class="loan-type-selector">
                <label for="loanType">Loan Type</label>
                <select id="loanType" onchange="updateLoanLimits()">
                    <?php foreach($loan_types as $type => $limits): ?>
                        <option value="<?php echo $type; ?>"><?php echo $type; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="input-group">
                <label for="loanAmount">Loan Amount (<?php echo $currency; ?>)</label>
                <input type="number" id="loanAmount" placeholder="Enter loan amount" min="1000" step="1000">
                <div class="limit-info" id="amountLimit"></div>
            </div>

            <div class="input-group">
                <label for="interestRate">Interest Rate (% per year)</label>
                <input type="number" id="interestRate" placeholder="Enter interest rate" min="1" max="25" step="0.1" value="6.5">
            </div>

            <div class="input-group">
                <label for="loanTenure">Loan Tenure (Years)</label>
                <input type="number" id="loanTenure" placeholder="Enter tenure in years" min="1" max="30" step="1">
                <div class="limit-info" id="tenureLimit"></div>
            </div>

            <button class="btn-calculate" onclick="calculateLoan()">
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

        <div class="info-section">
            <h3>Australia Loan Information</h3>
            <div class="info-grid">
                <div class="info-card">
                    <h4>🏠 Home Loans</h4>
                    <p>Typical rates: 5.5% - 7.5%</p>
                    <p>Max tenure: 30 years</p>
                </div>
                <div class="info-card">
                    <h4>🚗 Car Loans</h4>
                    <p>Typical rates: 6% - 12%</p>
                    <p>Max tenure: 7 years</p>
                </div>
                <div class="info-card">
                    <h4>💳 Personal Loans</h4>
                    <p>Typical rates: 8% - 15%</p>
                    <p>Max tenure: 5 years</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        const loanLimits = <?php echo json_encode($loan_types); ?>;

        function updateLoanLimits() {
            const loanType = document.getElementById('loanType').value;
            const limits = loanLimits[loanType];
            
            document.getElementById('loanAmount').min = limits.min_amount;
            document.getElementById('loanAmount').max = limits.max_amount;
            document.getElementById('loanTenure').min = limits.min_tenure;
            document.getElementById('loanTenure').max = limits.max_tenure;
            
            document.getElementById('amountLimit').textContent = 
                `Range: ${limits.min_amount.toLocaleString()} - ${limits.max_amount.toLocaleString()} ${'<?php echo $currency; ?>'}`;
            document.getElementById('tenureLimit').textContent = 
                `Range: ${limits.min_tenure} - ${limits.max_tenure} years`;
        }

        // Initialize limits on page load
        document.addEventListener('DOMContentLoaded', function() {
            updateLoanLimits();
        });

        function calculateLoan() {
            const amount = parseFloat(document.getElementById('loanAmount').value);
            const rate = parseFloat(document.getElementById('interestRate').value);
            const tenure = parseFloat(document.getElementById('loanTenure').value);
            
            if (!amount || !rate || !tenure) {
                alert('Please fill all fields');
                return;
            }

            const monthlyRate = rate / 12 / 100;
            const months = tenure * 12;
            const emi = amount * monthlyRate * Math.pow(1 + monthlyRate, months) / 
                        (Math.pow(1 + monthlyRate, months) - 1);
            const totalPayment = emi * months;
            const totalInterest = totalPayment - amount;

            document.getElementById('monthlyPayment').textContent = 
                'A$' + emi.toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
            document.getElementById('principalInterest').textContent = 
                'A$' + emi.toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
            document.getElementById('totalInterest').textContent = 
                'A$' + totalInterest.toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
            document.getElementById('totalPayment').textContent = 
                'A$' + totalPayment.toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');

            document.getElementById('results').style.display = 'block';
        }
        
        // Calculate on page load
        window.onload = calculateLoan;
    </script>
    
    <?php include '../../footer.php'; ?>
</body>
</html>