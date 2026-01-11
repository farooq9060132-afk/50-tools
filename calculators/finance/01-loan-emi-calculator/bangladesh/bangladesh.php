<?php
include '../../header.php';

$country = 'bangladesh';
$country_name = 'Bangladesh';
$currency = '৳';

// Loan calculation function
function calculateEMI($principal, $interest_rate, $tenure_months) {
    $monthly_rate = ($interest_rate / 12) / 100;
    $emi = $principal * $monthly_rate * pow(1 + $monthly_rate, $tenure_months) / 
           (pow(1 + $monthly_rate, $tenure_months) - 1);
    return round($emi, 2);
}

// Bangladesh specific loan data
$loan_types = [
    'Home Loan' => [
        'min_amount' => 100000, 
        'max_amount' => 50000000, 
        'min_tenure' => 5, 
        'max_tenure' => 25,
        'interest_range' => '10% - 15%'
    ],
    'Car Loan' => [
        'min_amount' => 200000, 
        'max_amount' => 10000000, 
        'min_tenure' => 1, 
        'max_tenure' => 7,
        'interest_range' => '12% - 18%'
    ],
    'Personal Loan' => [
        'min_amount' => 50000, 
        'max_amount' => 3000000, 
        'min_tenure' => 1, 
        'max_tenure' => 5,
        'interest_range' => '14% - 20%'
    ],
    'Business Loan' => [
        'min_amount' => 200000, 
        'max_amount' => 30000000, 
        'min_tenure' => 1, 
        'max_tenure' => 10,
        'interest_range' => '13% - 19%'
    ],
    'Agricultural Loan' => [
        'min_amount' => 50000, 
        'max_amount' => 2000000, 
        'min_tenure' => 1, 
        'max_tenure' => 5,
        'interest_range' => '7% - 12%'
    ]
];

// Bangladeshi banks reference rates
$banks = [
    'Sonali Bank' => '10% - 13%',
    'Agrani Bank' => '10.5% - 13.5%',
    'Rupali Bank' => '10.25% - 13.25%',
    'Janata Bank' => '10.75% - 13.75%',
    'Dutch-Bangla Bank' => '11% - 14%'
];

// Regional schemes
$regional_schemes = [
    'Dhaka' => 'Urban Housing Finance Scheme',
    'Chittagong' => 'Chittagong Development Project',
    'Khulna' => 'Khulna Industrial Development',
    'Rajshahi' => 'Rajshahi Agricultural Support',
    'Barisal' => 'Barisal Rural Development',
    'Sylhet' => 'Sylhet Infrastructure Development',
    'Rangpur' => 'Rangpur Agricultural Loan Program',
    'Mymensingh' => 'Mymensingh Small Business Support'
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Loan Calculator - Bangladesh</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root {
            --primary-color: #006a4e;
            --secondary-color: #f42a41;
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
        
        .bank-rates {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 15px;
            margin: 20px 0;
            border-right: 5px solid #006a4e;
        }
        
        .bank-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-top: 15px;
        }
        
        .bank-card {
            background: white;
            padding: 15px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            border-bottom: 3px solid #006a4e;
        }
        
        .scheme-badge {
            background: #006a4e;
            color: white;
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 0.8rem;
            margin-left: 10px;
        }
        
        .bengali-text {
            font-family: 'Kalpurush', 'SolaimanLipi', 'Nikosh', sans-serif;
            font-size: 1.1rem;
        }
        
        .region-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 15px;
            margin-top: 15px;
        }
        
        .region-card {
            background: white;
            padding: 15px;
            border-radius: 10px;
            border-left: 4px solid #006a4e;
        }
    </style>
</head>
<body class="bangladesh-theme">
    <div class="calculator-container">
        <div class="header-section">
            <h1>🇧🇩 Bangladesh Loan Calculator</h1>
            <p>Calculate your monthly loan payments with Bangladesh-specific rates</p>
        </div>
        
        <div class="input-section">
            <div class="section-title">Loan Details</div>

        <!-- Bank Rates Section -->
        <div class="bank-rates">
            <h3 style="margin: 0 0 15px 0; color: #333; text-align: center;">🏦 বর্তমান ব্যাংক হোম লোন হার / Current Bank Home Loan Rates</h3>
            <div class="bank-grid">
                <?php foreach($banks as $bank => $rate): ?>
                    <div class="bank-card">
                        <div style="font-weight: 600; color: #006a4e;"><?php echo $bank; ?></div>
                        <div style="color: #006a4e; font-weight: 500;"><?php echo $rate; ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

            <div class="input-group">
                <label for="loanType">Loan Type</label>
                <select id="loanType" onchange="updateLoanLimits()">
                    <?php foreach($loan_types as $type => $limits): ?>
                        <option value="<?php echo $type; ?>"><?php echo $type; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="input-group">
                <label for="loanAmount">Loan Amount (<?php echo $currency; ?>)</label>
                <input type="number" id="loanAmount" placeholder="Enter loan amount" min="50000" step="1000">
                <div class="limit-info" id="amountLimit"></div>
            </div>

            <div class="input-group">
                <label for="interestRate">Interest Rate (% per year)</label>
                <input type="number" id="interestRate" placeholder="Enter interest rate" min="1" max="30" step="0.1" value="12.5">
                <div class="rate-info" id="interestRange">Typical Rate: <span id="typicalRate">-</span></div>
            </div>

            <div class="input-group">
                <label for="loanTenure">Loan Tenure (Years)</label>
                <input type="number" id="loanTenure" placeholder="Enter tenure in years" min="1" max="25" step="1">
                <div class="limit-info" id="tenureLimit"></div>
            </div>

            <div class="input-group">
                <label>
                    <input type="checkbox" id="youthScheme" onchange="toggleYouthScheme()">
                    Youth Entrepreneur Scheme (2% less)
                </label>
            </div>
            
            <div class="input-group">
                <label>
                    <input type="checkbox" id="womenScheme" onchange="toggleWomenScheme()">
                    Women Business Loan (1.5% less)
                </label>
            </div>

            <div class="input-group">
                <label>
                    <input type="checkbox" id="agriculturalScheme" onchange="toggleAgriculturalScheme()">
                    Agricultural Loan Scheme
                </label>
            </div>

            <button class="btn-calculate" onclick="calculateLoan()">
                <i class="fas fa-calculator"></i> Calculate EMI
            </button>
        </div>
        
        <div id="results" class="results-section" style="display: none;">
            <div class="emi-display">
                <div class="emi-label">Monthly EMI</div>
                <div class="emi-value" id="monthlyEMI">-</div>
                <div class="emi-breakdown">
                    <span>Total Payment: <span id="totalPayment">-</span></span>
                    <span>Total Interest: <span id="totalInterest">-</span></span>
                </div>
            </div>
            
            <div class="breakdown-grid">
                <div class="breakdown-card">
                    <div class="breakdown-value" id="principalAmount">-</div>
                    <div class="breakdown-label">Principal Amount</div>
                </div>
                <div class="breakdown-card">
                    <div class="breakdown-value" id="interestAmount">-</div>
                    <div class="breakdown-label">Total Interest</div>
                </div>
                <div class="breakdown-card">
                    <div class="breakdown-value" id="effectiveRate">-</div>
                    <div class="breakdown-label">Effective Rate</div>
                </div>
                <div class="breakdown-card">
                    <div class="breakdown-value" id="totalYears">-</div>
                    <div class="breakdown-label">Loan Tenure (Years)</div>
                </div>
            </div>
        </div>
        
        <!-- Amortization Schedule Preview -->
        <div id="amortizationSection" class="results-section" style="display: none;">
            <h3>Amortization Schedule Preview</h3>
            <div class="schedule-preview">
                <table class="amortization-table">
                    <thead>
                        <tr>
                            <th>Month</th>
                            <th>Principal</th>
                            <th>Interest</th>
                            <th>Balance</th>
                        </tr>
                    </thead>
                    <tbody id="amortizationPreview">
                    </tbody>
                </table>
            </div>
        </div>
        
        </div>

        <!-- Regional Schemes Info -->
        <div class="info-section">
            <h3>আঞ্চলিক স্কিম / Regional Schemes</h3>
            <div class="region-grid">
                <?php foreach($regional_schemes as $region => $schemes): ?>
                    <div class="region-card">
                        <h4 style="color: #006a4e; margin: 0 0 10px 0;">🏛️ <?php echo $region; ?></h4>
                        <p style="margin: 0; color: #555;"><?php echo $schemes; ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Additional Bangladesh Specific Info -->
        <div class="info-section">
            <h3>বাংলাদেশে ঋণ তথ্য / Loan Information in Bangladesh</h3>
            <div class="info-grid">
                <div class="info-card">
                    <h4>🏠 হাউজিং ফাইন্যান্স</h4>
                    <p>স্টেট ব্যাংক অব বাংলাদেশ</p>
                    <p>মার্কআপ: 10% - 15%</p>
                    <p>সর্বোচ্চ মেয়াদ: 25 বছর</p>
                </div>
                <div class="info-card">
                    <h4>🚗 গাড়ি ঋণ</h4>
                    <p>নতুন ও পুরানো গাড়ি</p>
                    <p>মার্কআপ: 12% - 18%</p>
                    <p>সর্বোচ্চ মেয়াদ: 7 বছর</p>
                </div>
                <div class="info-card">
                    <h4>🌾 কৃষি স্কিম</h4>
                    <p>কৃষি ঋণ</p>
                    <p>সাবসিডিযুক্ত হার</p>
                    <p>কৃষি ঋণ প্রকল্প</p>
                </div>
                <div class="info-card">
                    <h4>💼 যুবকদের জন্য</h4>
                    <p>যুব ঋণ স্কিম</p>
                    <p>উদ্যোক্তা প্রকল্প</p>
                    <p>বিশেষ ছাড়</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        const loanLimits = <?php echo json_encode($loan_types); ?>;
        let youthScheme = false;
        let womenScheme = false;
        let agriculturalScheme = false;

        function updateLoanLimits() {
            const loanType = document.getElementById('loanType').value;
            const limits = loanLimits[loanType];
            
            document.getElementById('loanAmount').min = limits.min_amount;
            document.getElementById('loanAmount').max = limits.max_amount;
            document.getElementById('loanTenure').min = limits.min_tenure;
            document.getElementById('loanTenure').max = limits.max_tenure;
            
            document.getElementById('amountLimit').textContent = 
                `Range: ৳${limits.min_amount.toLocaleString('en-BD')} - ৳${limits.max_amount.toLocaleString('en-BD')}`;
            document.getElementById('tenureLimit').textContent = 
                `Range: ${limits.min_tenure} - ${limits.max_tenure} years`;
            document.getElementById('typicalRate').textContent = limits.interest_range;
        }

        function toggleYouthScheme() {
            youthScheme = document.getElementById('youthScheme').checked;
        }

        function toggleWomenScheme() {
            womenScheme = document.getElementById('womenScheme').checked;
        }

        function toggleAgriculturalScheme() {
            agriculturalScheme = document.getElementById('agriculturalScheme').checked;
        }

        function calculateLoan() {
            const amount = parseFloat(document.getElementById('loanAmount').value);
            let rate = parseFloat(document.getElementById('interestRate').value);
            const tenure = parseFloat(document.getElementById('loanTenure').value);
            
            if (!amount || !rate || !tenure) {
                alert('অনুগ্রহ করে সমস্ত ক্ষেত্র পূরণ করুন / Please fill all fields');
                return;
            }

            // Apply schemes discounts
            if (youthScheme) {
                rate -= 2;
            }
            if (womenScheme) {
                rate -= 1.5;
            }
            if (agriculturalScheme) {
                rate -= 3; // Additional discount for agricultural loans
            }

            const monthlyRate = rate / 12 / 100;
            const months = tenure * 12;
            const emi = amount * monthlyRate * Math.pow(1 + monthlyRate, months) / 
                        (Math.pow(1 + monthlyRate, months) - 1);
            const totalPayment = emi * months;
            const totalInterest = totalPayment - amount;

            // Update results
            document.getElementById('monthlyEMI').textContent = 
                '৳' + emi.toLocaleString('en-BD', {maximumFractionDigits: 2});
            document.getElementById('totalPayment').textContent = 
                '৳' + totalPayment.toLocaleString('en-BD', {maximumFractionDigits: 2});
            document.getElementById('totalInterest').textContent = 
                '৳' + totalInterest.toLocaleString('en-BD', {maximumFractionDigits: 2});
            
            let rateInfo = rate.toFixed(2) + '%';
            if (youthScheme) rateInfo += ' (Youth Scheme)';
            if (womenScheme) rateInfo += ' (Women Scheme)';
            if (agriculturalScheme) rateInfo += ' (Agricultural Scheme)';
            
            document.getElementById('effectiveRate').textContent = rateInfo;
            document.getElementById('principalAmount').textContent = 
                '৳' + amount.toLocaleString('en-BD', {maximumFractionDigits: 2});
            document.getElementById('interestAmount').textContent = 
                '৳' + totalInterest.toLocaleString('en-BD', {maximumFractionDigits: 2});
            document.getElementById('totalYears').textContent = tenure + ' years';



            // Show amortization preview
            showAmortizationPreview(amount, monthlyRate, months, emi);

            document.getElementById('results').style.display = 'block';
            document.getElementById('amortizationSection').style.display = 'block';
        }

        function showAmortizationPreview(principal, monthlyRate, months, emi) {
            let balance = principal;
            let previewHTML = '';
            
            for (let month = 1; month <= Math.min(12, months); month++) {
                const interest = balance * monthlyRate;
                const principalPaid = emi - interest;
                balance -= principalPaid;
                
                previewHTML += `
                    <tr>
                        <td>${month}</td>
                        <td>৳${principalPaid.toLocaleString('en-BD', {maximumFractionDigits: 2})}</td>
                        <td>৳${interest.toLocaleString('en-BD', {maximumFractionDigits: 2})}</td>
                        <td>৳${balance.toLocaleString('en-BD', {maximumFractionDigits: 2})}</td>
                    </tr>
                `;
            }
            
            document.getElementById('amortizationPreview').innerHTML = previewHTML;
        }

        // Initialize limits on page load
        document.addEventListener('DOMContentLoaded', function() {
            updateLoanLimits();
        });
    </script>
    
    <?php include '../../footer.php'; ?>
</body>
</html>