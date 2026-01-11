<?php
// uk.php
// Purpose: UK Mortgage Calculator (Merged with User Logic + SEO)

$country = 'uk';
$country_name = 'United Kingdom';
$currency = '£';

// UK Mortgage data arrays
$mortgage_types = [
    'Fixed Rate (2 years)' => ['rate' => '4.5% - 5.5%', 'term' => 2],
    'Fixed Rate (5 years)' => ['rate' => '4.8% - 5.8%', 'term' => 5],
    'Tracker Mortgage' => ['rate' => '5.2% - 6.2%', 'term' => 2],
    'Help to Buy' => ['rate' => '3.5% - 4.5%', 'term' => 5],
    'Buy to Let' => ['rate' => '5.5% - 6.5%', 'term' => 5]
];

$regions = [
    'England' => 'Help to Buy scheme available',
    'Scotland' => 'First Home Fund',
    'Wales' => 'Help to Buy Wales', 
    'Northern Ireland' => 'Co-ownership scheme',
    'London' => 'London Help to Buy'
];

$banks = [
    'Barclays' => '4.5% - 5.5%',
    'HSBC' => '4.4% - 5.4%',
    'Lloyds' => '4.6% - 5.6%',
    'NatWest' => '4.5% - 5.5%',
    'Santander' => '4.4% - 5.4%'
];

$credit_score_tiers = [
    'Excellent' => ['min' => 900, 'max' => 999, 'rate_adjustment' => -1.0],
    'Very Good' => ['min' => 800, 'max' => 899, 'rate_adjustment' => -0.5],
    'Good' => ['min' => 700, 'max' => 799, 'rate_adjustment' => 0],
    'Fair' => ['min' => 600, 'max' => 699, 'rate_adjustment' => 1.5],
    'Poor' => ['min' => 0, 'max' => 599, 'rate_adjustment' => 3.0]
];

$government_programs = [
    'Help to Buy' => 'Equity loan up to 40% in London, 20% elsewhere',
    'Shared Ownership' => 'Buy 25-75% of property, pay rent on remainder',
    'Right to Buy' => 'Council tenants can buy their home at discount',
    'Lifetime ISA' => 'Save for deposit with 25% government bonus',
    'First Homes' => 'New scheme for first-time buyers with discount'
];
?>
<!DOCTYPE html>
<html lang="en-GB">
<head>
    <?php 
    // Assumes the 'seo' folder is in the same directory as uk.php
    if(file_exists('seo/meta.php')) { include 'seo/meta.php'; } 
    else { echo '<title>Mortgage Calculator - United Kingdom</title>'; }
    
    if(file_exists('seo/og-tags.php')) { include 'seo/og-tags.php'; }
    ?>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        /* Merged Styles */
        body { font-family: 'Poppins', sans-serif; background-color: #f4f7f6; margin: 0; padding: 0; }
        
        .uk-theme {
            --primary-color: #012169;
            --secondary-color: #C8102E;
            --accent-color: #FFFFFF;
        }
        
        .calculator-container { max-width: 1000px; margin: 20px auto; padding: 20px; }
        
        .header { text-align: center; margin-bottom: 30px; }
        .title { color: var(--primary-color); }
        
        .uk-badge {
            background: linear-gradient(90deg, #012169 50%, #C8102E 50%);
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 600;
            border: 2px solid #012169;
            display: inline-flex; align-items: center; gap: 10px;
        }
        
        .flag { height: 20px; border-radius: 4px; }

        .calculator-card { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); }

        .bank-rates {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 15px;
            margin: 20px 0;
            border-right: 5px solid #012169;
        }
        
        .bank-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin-top: 15px;
        }
        
        .bank-card {
            background: white;
            padding: 15px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            border-bottom: 3px solid #012169;
        }
        
        .input-group { margin-bottom: 20px; }
        label { display: block; font-weight: 600; margin-bottom: 8px; color: #333; }
        input, select { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; font-size: 16px; box-sizing: border-box; }
        
        .calculate-btn {
            width: 100%; padding: 15px; background: #012169; color: white; border: none; border-radius: 8px; font-size: 18px; font-weight: bold; cursor: pointer; transition: 0.3s;
        }
        .calculate-btn:hover { background: #00154a; }

        .limit-info { font-size: 0.85rem; color: #666; margin-top: 5px; }

        /* Stamp Duty & Credit Styles */
        .tax-calculator {
            background: #fff3cd;
            padding: 15px;
            border-radius: 10px;
            margin: 15px 0;
            border-left: 4px solid #ffc107;
        }
        .credit-score-section {
            background: #e8f4fd;
            padding: 15px;
            border-radius: 10px;
            margin: 15px 0;
            border-left: 4px solid #012169;
        }
        .credit-meter { width: 100%; height: 10px; background: #ddd; border-radius: 5px; margin-top: 10px; overflow: hidden; }
        .credit-fill { height: 100%; width: 0%; background: #28a745; transition: 0.3s; }

        /* Results */
        .results-container { margin-top: 30px; display: none; }
        .result-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; }
        .result-card { background: #f8f9fa; padding: 20px; border-radius: 10px; text-align: center; }
        .result-amount { font-size: 1.5rem; font-weight: bold; color: #012169; }

        .checkbox-container { display: flex; align-items: center; cursor: pointer; margin-bottom: 10px; }
        .checkbox-container input { width: auto; margin-right: 10px; }
        
        /* Footer Links Grid */
        .calculator-links { font-size: 0.9em; line-height: 1.6; background: white; padding: 20px; border-radius: 10px; margin-top: 30px; }
        .calculator-links a { color: #012169; text-decoration: none; }
        .calculator-links a:hover { text-decoration: underline; }
        .program-grid, .region-grid, .info-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 15px; margin-top: 20px; }
        .program-card, .region-card, .info-card { background: white; padding: 15px; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
    </style>
</head>
<body class="uk-theme">
    
    <?php if(file_exists('../../header.php')) { include '../../header.php'; } ?>
    
    <div class="calculator-container">
        <div class="header">
            <h1 class="title">UK Mortgage Calculator</h1>
            <div class="country-badge">
                <img src="https://flagcdn.com/w80/gb.png" alt="UK Flag" class="flag">
                <span class="uk-badge">United Kingdom</span>
            </div>
        </div>

        <div class="bank-rates">
            <h3 style="margin: 0 0 15px 0; color: #333; text-align: center;">🏦 Current Mortgage Rates (UK)</h3>
            <div class="bank-grid">
                <?php foreach($banks as $bank => $rate): ?>
                    <div class="bank-card">
                        <div style="font-weight: 600; color: #012169;"><?php echo $bank; ?></div>
                        <div style="color: #C8102E; font-weight: 500;"><?php echo $rate; ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="calculator-card">
            <div class="input-group">
                <label for="loanType">Mortgage Type</label>
                <select id="loanType" onchange="updateLoanLimits()">
                    <?php foreach($mortgage_types as $type => $limits): ?>
                        <option value="<?php echo $type; ?>"><?php echo $type; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="input-group">
                <label for="region">UK Region</label>
                <select id="region" onchange="updateRegionInfo()">
                    <?php foreach($regions as $region => $info): ?>
                        <option value="<?php echo $region; ?>"><?php echo $region; ?></option>
                    <?php endforeach; ?>
                </select>
                <div class="limit-info" id="regionInfo"></div>
            </div>

            <div class="credit-score-section">
                <h4 style="margin: 0 0 10px 0; color: #012169;">📊 Credit Score Impact</h4>
                <div class="input-group">
                    <label>Credit Score (0-999)</label>
                    <input type="range" id="creditScore" min="0" max="999" value="800" oninput="updateCreditScore()">
                    <div id="creditScoreInfo" style="margin-top:5px; font-weight:bold;">Score: 800</div>
                </div>
                <div class="credit-meter">
                    <div class="credit-fill" id="creditFill" style="width: 80%;"></div>
                </div>
                <div id="creditTierInfo" style="font-weight: 600; color: #012169; margin-top:5px;"></div>
            </div>

            <div class="input-group">
                <label for="propertyValue">Property Value (<?php echo $currency; ?>)</label>
                <input type="number" id="propertyValue" min="50000" step="1000" value="300000">
            </div>

            <div class="input-group">
                <label for="depositAmount">Deposit Amount (<?php echo $currency; ?>)</label>
                <input type="number" id="depositAmount" min="0" step="1000" value="45000">
                <div class="limit-info" id="depositPercent">15% deposit</div>
            </div>

            <div class="input-group">
                <label for="interestRate">Interest Rate (% APR)</label>
                <input type="number" id="interestRate" step="0.1" value="4.8">
            </div>

            <div class="input-group">
                <label for="loanTerm">Loan Term (Years)</label>
                <input type="number" id="loanTerm" min="5" max="35" value="25">
            </div>

            <div class="tax-calculator">
                <h4 style="margin: 0 0 10px 0; color: #856404;">🏠 Stamp Duty Calculator</h4>
                <div class="checkbox-container">
                    <input type="checkbox" id="firstTimeBuyer" onchange="calculateStampDuty()">
                    <label for="firstTimeBuyer" style="margin:0;">First-time Buyer</label>
                </div>
                <div class="checkbox-container">
                    <input type="checkbox" id="buyToLet" onchange="calculateStampDuty()">
                    <label for="buyToLet" style="margin:0;">Buy to Let Property</label>
                </div>
                <div id="stampDutyResult" style="font-size: 1.2rem; font-weight:bold; margin-top:10px;">
                    Stamp Duty: £0
                </div>
            </div>

            <button class="calculate-btn" onclick="calculateUKMortgage()">Calculate Mortgage Payment</button>

            <div id="results" class="results-container">
                <div class="result-grid">
                    <div class="result-card">
                        <h4>Monthly Payment</h4>
                        <p id="monthlyPayment" class="result-amount">-</p>
                    </div>
                    <div class="result-card">
                        <h4>Total Interest</h4>
                        <p id="totalInterest" class="result-amount">-</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="info-section">
            <h3>UK Government Mortgage Programs</h3>
            <div class="program-grid">
                <?php foreach($government_programs as $program => $details): ?>
                    <div class="program-card">
                        <h4 style="margin: 0 0 10px 0;">🏛️ <?php echo $program; ?></h4>
                        <p style="margin: 0; opacity: 0.9;"><?php echo $details; ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="info-section">
            <h3>Explore Our Other Calculators</h3>
            <div class="calculator-links">
                <a href="/loan-calculator">Loan EMI Calculator</a> |
                <a href="/bmi-calculator">BMI Calculator</a> |
                <a href="/calculators/03-currency-converter/">Currency Converter</a>
                </div>
        </div>
    </div>

    <?php if(file_exists('seo/schema.php')) { include 'seo/schema.php'; } ?>

    <script>
        const mortgageTypes = <?php echo json_encode($mortgage_types); ?>;
        const regions = <?php echo json_encode($regions); ?>;
        const creditTiers = <?php echo json_encode($credit_score_tiers); ?>;
        let creditAdjustment = 0;

        function updateLoanLimits() {
            const loanType = document.getElementById('loanType').value;
            const limits = mortgageTypes[loanType];
            // Logic to auto-fill can be added here
        }

        function updateRegionInfo() {
            const region = document.getElementById('region').value;
            document.getElementById('regionInfo').textContent = regions[region];
        }

        function updateCreditScore() {
            const creditScore = parseInt(document.getElementById('creditScore').value);
            document.getElementById('creditScoreInfo').textContent = `Score: ${creditScore}`;
            
            const creditFill = document.getElementById('creditFill');
            const percentage = (creditScore / 999) * 100;
            creditFill.style.width = percentage + '%';

            // Simple tier logic
            let tier = 'Poor';
            if(creditScore > 600) tier = 'Fair';
            if(creditScore > 700) tier = 'Good';
            if(creditScore > 800) tier = 'Very Good';
            if(creditScore > 900) tier = 'Excellent';
            
            // Adjust rates based on tier logic
            for (const [key, data] of Object.entries(creditTiers)) {
                if (creditScore >= data.min && creditScore <= data.max) {
                    creditAdjustment = data.rate_adjustment;
                    document.getElementById('creditTierInfo').textContent = `${key} (Rate Impact: ${creditAdjustment}%)`;
                }
            }
        }

        function calculateStampDuty() {
            const propertyValue = parseFloat(document.getElementById('propertyValue').value) || 0;
            const isFirstTimeBuyer = document.getElementById('firstTimeBuyer').checked;
            const isBuyToLet = document.getElementById('buyToLet').checked;

            let stampDuty = 0;
            // UK Stamp Duty Logic 2024/25
            if (isFirstTimeBuyer) {
                if (propertyValue <= 425000) stampDuty = 0;
                else if (propertyValue <= 625000) stampDuty = (propertyValue - 425000) * 0.05;
                else stampDuty = calculateStandardStampDuty(propertyValue); // Relief lost above 625k
            } else {
                stampDuty = calculateStandardStampDuty(propertyValue);
            }

            if (isBuyToLet) {
                // 3% surcharge on entire value
                stampDuty += (propertyValue * 0.03); 
            }

            document.getElementById('stampDutyResult').textContent = 
                'Stamp Duty: £' + stampDuty.toLocaleString('en-GB', {maximumFractionDigits: 0});
        }

        function calculateStandardStampDuty(val) {
            let tax = 0;
            if (val > 250000) tax += (Math.min(val, 925000) - 250000) * 0.05;
            if (val > 925000) tax += (Math.min(val, 1500000) - 925000) * 0.10;
            if (val > 1500000) tax += (val - 1500000) * 0.12;
            return tax;
        }

        function calculateUKMortgage() {
            const propertyValue = parseFloat(document.getElementById('propertyValue').value);
            const depositAmount = parseFloat(document.getElementById('depositAmount').value);
            let rate = parseFloat(document.getElementById('interestRate').value);
            const tenure = parseFloat(document.getElementById('loanTerm').value);
            
            if (!propertyValue || !depositAmount || !rate) return;

            // Apply Credit Score Adjustment
            rate = rate + creditAdjustment;
            if(rate < 0.1) rate = 0.1; // Safety check

            const loanAmount = propertyValue - depositAmount;
            const monthlyRate = rate / 12 / 100;
            const months = tenure * 12;
            
            const monthlyPI = loanAmount * monthlyRate * Math.pow(1 + monthlyRate, months) / (Math.pow(1 + monthlyRate, months) - 1);
            
            const totalPayment = monthlyPI * months;
            const totalInterest = totalPayment - loanAmount;

            document.getElementById('monthlyPayment').textContent = '£' + monthlyPI.toLocaleString('en-GB', {maximumFractionDigits: 2});
            document.getElementById('totalInterest').textContent = '£' + totalInterest.toLocaleString('en-GB', {maximumFractionDigits: 2});
            
            document.getElementById('results').style.display = 'block';
        }

        // Init
        document.addEventListener('DOMContentLoaded', function() {
            updateLoanLimits();
            updateRegionInfo();
            updateCreditScore();
            calculateStampDuty();
        });
    </script>
    
    <?php if(file_exists('../../footer.php')) { include '../../footer.php'; } ?>
</body>
</html>