<?php
// Include SEO elements
include_once '../../../includes/seo/global-meta.php';
include_once '../../../includes/seo/header-scripts.php';
if(file_exists('seo/meta.php')) { include 'seo/meta.php'; }
else { echo '<title>Mortgage Calculator | Calculate Your Monthly Mortgage Payment</title>'; }

if(file_exists('seo/og-tags.php')) { include 'seo/og-tags.php'; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mortgage Calculator | Calculate Your Monthly Mortgage Payment</title>
    <meta name="description" content="Free mortgage calculator to estimate monthly payments, amortization schedules, and total costs. Calculate principal, interest, taxes, insurance, and PMI.">
    <link rel="stylesheet" href="../../../assets/css/style.css">
    <link rel="stylesheet" href="../../../assets/css/responsive.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .mortgage-calculator {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
            font-family: Arial, sans-serif;
        }
        
        .calculator-container {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .input-section {
            flex: 1;
            min-width: 300px;
            background: #f9f9f9;
            padding: 20px;
            border-radius: 8px;
        }
        
        .results-section {
            flex: 1;
            min-width: 300px;
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        
        .input-with-icon {
            position: relative;
        }
        
        .input-with-icon input,
        .input-with-icon select {
            width: 100%;
            padding: 10px 10px 10px 40px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        
        .input-icon {
            position: absolute;
            left: 10px;
            top: 50%;
            transform: translateY(-50%);
            color: #777;
        }
        
        .currency-input {
            position: relative;
        }
        
        .currency-input input {
            padding-left: 25px;
        }
        
        .currency-symbol {
            position: absolute;
            left: 10px;
            top: 50%;
            transform: translateY(-50%);
            color: #777;
        }
        
        .percent-input {
            position: relative;
        }
        
        .percent-input input {
            padding-right: 25px;
        }
        
        .percent-symbol {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            color: #777;
        }
        
        .more-options {
            background: #e9ecef;
            padding: 15px;
            border-radius: 5px;
            margin-top: 15px;
        }
        
        .more-options h4 {
            margin-top: 0;
            margin-bottom: 10px;
        }
        
        .results-box {
            text-align: center;
            padding: 20px;
            background: white;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        
        .monthly-payment {
            font-size: 2.5em;
            font-weight: bold;
            color: #28a745;
            margin: 10px 0;
        }
        
        .payment-breakdown {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 20px;
        }
        
        .breakdown-item {
            flex: 1;
            min-width: 120px;
            padding: 10px;
            background: #e9ecef;
            border-radius: 5px;
        }
        
        .breakdown-value {
            font-size: 1.2em;
            font-weight: bold;
            color: #007bff;
        }
        
        .breakdown-label {
            font-size: 0.9em;
            color: #6c757d;
        }
        
        .chart-container {
            margin-top: 30px;
            height: 400px;
        }
        
        .schedule-section {
            margin-top: 30px;
        }
        
        .tabs {
            display: flex;
            margin-bottom: 15px;
        }
        
        .tab {
            padding: 10px 20px;
            background: #e9ecef;
            cursor: pointer;
            border-radius: 5px 5px 0 0;
        }
        
        .tab.active {
            background: #007bff;
            color: white;
        }
        
        .tab-content {
            display: none;
        }
        
        .tab-content.active {
            display: block;
        }
        
        .schedule-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .schedule-table th,
        .schedule-table td {
            padding: 8px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        
        .schedule-table th {
            background: #f8f9fa;
        }
        
        .summary-section {
            margin-top: 30px;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 8px;
        }
        
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }
        
        .summary-item {
            text-align: center;
        }
        
        .summary-value {
            font-size: 1.5em;
            font-weight: bold;
            color: #007bff;
        }
        
        .summary-label {
            font-size: 0.9em;
            color: #6c757d;
        }
        
        .info-section {
            margin-top: 40px;
            padding: 20px;
            background: white;
            border-radius: 8px;
        }
        
        .info-section h2 {
            color: #333;
        }
        
        .info-section h3 {
            color: #007bff;
            margin-top: 20px;
        }
        
        .rates-section {
            margin-top: 20px;
            padding: 15px;
            background: #e9f7ef;
            border-radius: 5px;
        }
        
        .rates-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 10px;
        }
        
        .rate-item {
            flex: 1;
            min-width: 150px;
            padding: 10px;
            background: white;
            border-radius: 5px;
            text-align: center;
        }
        
        .rate-value {
            font-size: 1.2em;
            font-weight: bold;
            color: #28a745;
        }
        
        .rate-label {
            font-size: 0.9em;
            color: #6c757d;
        }
        
        .chart-container {
            height: 300px;
            margin-top: 20px;
        }
        
        .amortization-chart {
            height: 300px;
        }
        
        .toggle-button {
            background: #007bff;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.9em;
        }
        
        .toggle-button:hover {
            background: #0056b3;
        }
        
        .more-options-content {
            display: none;
        }
        
        .more-options-content.show {
            display: block;
        }
    </style>
</head>
<body>
    <?php include '../../../header.php'; ?>
    
    <div class="mortgage-calculator">
        <div class="calculator-container">
            <div class="input-section">
                <h2>Mortgage Calculator</h2>
                <p>Calculate your monthly payment and see how different factors affect your mortgage.</p>
                
                <div class="form-group">
                    <label>Home Price ($)</label>
                    <div class="input-with-icon">
                        <span class="input-icon">$</span>
                        <input type="number" id="homePrice" value="400000" min="0" step="1000" oninput="calculateMortgage()">
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Down Payment (%)</label>
                    <div class="input-with-icon">
                        <input type="number" id="downPaymentPercent" value="20" min="0" max="100" step="0.1" oninput="updateDownPaymentAmount()">
                        <span class="input-icon">%</span>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Down Payment Amount ($)</label>
                    <div class="input-with-icon">
                        <span class="input-icon">$</span>
                        <input type="number" id="downPaymentAmount" value="80000" min="0" step="1000" oninput="updateDownPaymentPercent()">
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Loan Term (years)</label>
                    <div class="input-with-icon">
                        <select id="loanTerm" onchange="calculateMortgage()">
                            <option value="30">30 Years</option>
                            <option value="25">25 Years</option>
                            <option value="20">20 Years</option>
                            <option value="15">15 Years</option>
                            <option value="10">10 Years</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Interest Rate (%)</label>
                    <div class="input-with-icon">
                        <input type="number" id="interestRate" value="6.183" min="0" max="100" step="0.001" oninput="calculateMortgage()">
                        <span class="input-icon">%</span>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Start Date</label>
                    <div class="input-with-icon">
                        <select id="startMonth" onchange="calculateMortgage()">
                            <option value="1">Jan</option>
                            <option value="2">Feb</option>
                            <option value="3">Mar</option>
                            <option value="4">Apr</option>
                            <option value="5">May</option>
                            <option value="6">Jun</option>
                            <option value="7">Jul</option>
                            <option value="8">Aug</option>
                            <option value="9">Sep</option>
                            <option value="10">Oct</option>
                            <option value="11">Nov</option>
                            <option value="12">Dec</option>
                        </select>
                        <select id="startYear" onchange="calculateMortgage()">
                            <script>
                                for (let year = new Date().getFullYear(); year <= new Date().getFullYear() + 10; year++) {
                                    document.write(`<option value="${year}">${year}</option>`);
                                }
                            </script>
                        </select>
                    </div>
                </div>
                
                <h3 style="margin-top: 25px;">Annual Tax & Cost</h3>
                
                <div class="form-group">
                    <label>Property Taxes ($ / Year)</label>
                    <div class="input-with-icon">
                        <span class="input-icon">$</span>
                        <input type="number" id="propertyTax" value="4000" min="0" step="100" oninput="calculateMortgage()">
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Home Insurance ($ / Year)</label>
                    <div class="input-with-icon">
                        <span class="input-icon">$</span>
                        <input type="number" id="homeInsurance" value="1200" min="0" step="100" oninput="calculateMortgage()">
                    </div>
                </div>
                
                <div class="form-group">
                    <label>PMI Insurance ($ / Year)</label>
                    <div class="input-with-icon">
                        <span class="input-icon">$</span>
                        <input type="number" id="pmiInsurance" value="0" min="0" step="100" oninput="calculateMortgage()">
                    </div>
                </div>
                
                <div class="form-group">
                    <label>HOA Fee ($ / Month)</label>
                    <div class="input-with-icon">
                        <span class="input-icon">$</span>
                        <input type="number" id="hoaFee" value="0" min="0" step="100" oninput="calculateMortgage()">
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Other Costs ($ / Year)</label>
                    <div class="input-with-icon">
                        <span class="input-icon">$</span>
                        <input type="number" id="otherCosts" value="0" min="0" step="100" oninput="calculateMortgage()">
                    </div>
                </div>
                
                <div class="more-options">
                    <h4><button class="toggle-button" onclick="toggleMoreOptions()">More Options</button></h4>
                    <div class="more-options-content" id="moreOptionsContent">
                        <div class="form-group">
                            <label>Extra Monthly Payment ($)</label>
                            <div class="input-with-icon">
                                <span class="input-icon">$</span>
                                <input type="number" id="extraPayment" value="0" min="0" step="100" oninput="calculateMortgage()">
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label>Annual Property Tax Increase (%)</label>
                            <div class="input-with-icon">
                                <input type="number" id="taxIncrease" value="2" min="0" max="100" step="0.1" oninput="calculateMortgage()">
                                <span class="input-icon">%</span>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label>Annual Insurance Increase (%)</label>
                            <div class="input-with-icon">
                                <input type="number" id="insuranceIncrease" value="2" min="0" max="100" step="0.1" oninput="calculateMortgage()">
                                <span class="input-icon">%</span>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label>Bi-weekly Payments</label>
                            <input type="checkbox" id="biWeekly" onchange="calculateMortgage()">
                            <span style="margin-left: 10px;">Pay half the monthly payment every two weeks</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="results-section">
                <div class="results-box">
                    <h3>Monthly Payment</h3>
                    <div class="monthly-payment" id="monthlyPayment">$0.00</div>
                    <p>Monthly Total Mortgage Payment</p>
                    <div id="biWeeklyInfo" style="margin-top: 10px; font-size: 0.9em; color: #6c757d; display: none;">
                        <p>Bi-weekly Payment: <span id="biWeeklyPayment">$0.00</span> (26 payments/year)</p>
                        <p>Equivalent Monthly: <span id="equivalentMonthly">$0.00</span></p>
                    </div>
                </div>
                
                <div class="payment-breakdown">
                    <div class="breakdown-item">
                        <div class="breakdown-value" id="principalInterest">$0.00</div>
                        <div class="breakdown-label">Principal & Interest</div>
                    </div>
                    
                    <div class="breakdown-item">
                        <div class="breakdown-value" id="propertyTaxMonthly">$0.00</div>
                        <div class="breakdown-label">Property Tax</div>
                    </div>
                    
                    <div class="breakdown-item">
                        <div class="breakdown-value" id="homeInsuranceMonthly">$0.00</div>
                        <div class="breakdown-label">Home Insurance</div>
                    </div>
                    
                    <div class="breakdown-item">
                        <div class="breakdown-value" id="otherCostsMonthly">$0.00</div>
                        <div class="breakdown-label">Other Costs</div>
                    </div>
                </div>
                
                <div class="summary-section">
                    <h3>Total Out-of-Pocket</h3>
                    <div class="summary-grid">
                        <div class="summary-item">
                            <div class="summary-value" id="totalMonthly">$0.00</div>
                            <div class="summary-label">Monthly</div>
                        </div>
                        <div class="summary-item">
                            <div class="summary-value" id="totalAnnual">$0.00</div>
                            <div class="summary-label">Annual</div>
                        </div>
                    </div>
                </div>
                
                <div class="summary-section">
                    <h3>Loan Summary</h3>
                    <div class="summary-grid">
                        <div class="summary-item">
                            <div class="summary-value" id="housePrice">$0.00</div>
                            <div class="summary-label">House Price</div>
                        </div>
                        <div class="summary-item">
                            <div class="summary-value" id="loanAmount">$0.00</div>
                            <div class="summary-label">Loan Amount</div>
                        </div>
                        <div class="summary-item">
                            <div class="summary-value" id="downPayment">$0.00</div>
                            <div class="summary-label">Down Payment</div>
                        </div>
                        <div class="summary-item">
                            <div class="summary-value" id="totalPayments">$0.00</div>
                            <div class="summary-label">Total of 360 Payments</div>
                        </div>
                        <div class="summary-item">
                            <div class="summary-value" id="totalInterest">$0.00</div>
                            <div class="summary-label">Total Interest</div>
                        </div>
                        <div class="summary-item">
                            <div class="summary-value" id="payoffDate">-</div>
                            <div class="summary-label">Payoff Date</div>
                        </div>
                    </div>
                </div>
                
                <div class="chart-container">
                    <canvas id="paymentChart"></canvas>
                </div>
            </div>
        </div>
        
        <div class="schedule-section">
            <div class="tabs">
                <div class="tab active" onclick="showTab('annual')">Annual Schedule</div>
                <div class="tab" onclick="showTab('monthly')">Monthly Schedule</div>
            </div>
            
            <div id="annualTab" class="tab-content active">
                <div class="chart-container">
                    <canvas id="amortizationChart" class="amortization-chart"></canvas>
                </div>
            </div>
            
            <div id="monthlyTab" class="tab-content">
                <table class="schedule-table">
                    <thead>
                        <tr>
                            <th>Year</th>
                            <th>Date</th>
                            <th>Interest</th>
                            <th>Principal</th>
                            <th>Ending Balance</th>
                        </tr>
                    </thead>
                    <tbody id="scheduleBody">
                        <!-- Schedule will be populated by JavaScript -->
                    </tbody>
                </table>
            </div>
        </div>
        
        <div class="info-section">
            <h2>Mortgage Calculator Information</h2>
            <p>The Mortgage Calculator helps estimate the monthly payment due along with other financial costs associated with mortgages. There are options to include extra payments or annual percentage increases of common mortgage-related expenses. The calculator is mainly intended for use by U.S. residents.</p>
            
            <h3>Mortgages</h3>
            <p>A mortgage is a loan secured by property, usually real estate property. Lenders define it as the money borrowed to pay for real estate. In essence, the lender helps the buyer pay the seller of a house, and the buyer agrees to repay the money borrowed over a period of time, usually 15 or 30 years in the U.S. Each month, a payment is made from buyer to lender. A portion of the monthly payment is called the principal, which is the original amount borrowed. The other portion is the interest, which is the cost paid to the lender for using the money. There may be an escrow account involved to cover the cost of property taxes and insurance. The buyer cannot be considered the full owner of the mortgaged property until the last monthly payment is made. In the U.S., the most common mortgage loan is the conventional 30-year fixed-interest loan, which represents 70% to 90% of all mortgages. Mortgages are how most people are able to own homes in the U.S.</p>
            
            <h3>Mortgage Calculator Components</h3>
            <p>A mortgage usually includes the following key components. These are also the basic components of a mortgage calculator.</p>
            <ul>
                <li><strong>Loan amount</strong>—the amount borrowed from a lender or bank. In a mortgage, this amounts to the purchase price minus any down payment. The maximum loan amount one can borrow normally correlates with household income or affordability. To estimate an affordable amount, please use our House Affordability Calculator.</li>
                <li><strong>Down payment</strong>—the upfront payment of the purchase, usually a percentage of the total price. This is the portion of the purchase price covered by the borrower. Typically, mortgage lenders want the borrower to put 20% or more as a down payment. In some cases, borrowers may put down as low as 3%. If the borrowers make a down payment of less than 20%, they will be required to pay private mortgage insurance (PMI). Borrowers need to hold this insurance until the loan's remaining principal dropped below 80% of the home's original purchase price. A general rule-of-thumb is that the higher the down payment, the more favorable the interest rate and the more likely the loan will be approved.</li>
                <li><strong>Loan term</strong>—the amount of time over which the loan must be repaid in full. Most fixed-rate mortgages are for 15, 20, or 30-year terms. A shorter period, such as 15 or 20 years, typically includes a lower interest rate.</li>
                <li><strong>Interest rate</strong>—the percentage of the loan charged as a cost of borrowing. Mortgages can charge either fixed-rate mortgages (FRM) or adjustable-rate mortgages (ARM). As the name implies, interest rates remain the same for the term of the FRM loan. The calculator above calculates fixed rates only. For ARMs, interest rates are generally fixed for a period of time, after which they will be periodically adjusted based on market indices. ARMs transfer part of the risk to borrowers. Therefore, the initial interest rates are normally 0.5% to 2% lower than FRM with the same loan term. Mortgage interest rates are normally expressed in Annual Percentage Rate (APR), sometimes called nominal APR or effective APR. It is the interest rate expressed as a periodic rate multiplied by the number of compounding periods in a year. For example, if a mortgage rate is 6% APR, it means the borrower will have to pay 6% divided by twelve, which comes out to 0.5% in interest every month.</li>
            </ul>
            
            <div class="rates-section">
                <h3>Latest Mortgage Rates:</h3>
                <div class="rates-grid">
                    <div class="rate-item">
                        <div class="rate-value">6.183%</div>
                        <div class="rate-label">30 Years</div>
                    </div>
                    <div class="rate-item">
                        <div class="rate-value">5.344%</div>
                        <div class="rate-label">15 Years</div>
                    </div>
                    <div class="rate-item">
                        <div class="rate-value">5.21%</div>
                        <div class="rate-label">10 Years</div>
                    </div>
                </div>
                <p>See your local rates Get pre-approval</p>
            </div>
        </div>
    </div>
    
    <?php 
    if(file_exists('seo/schema.php')) { include 'seo/schema.php'; }
    include '../../../footer.php'; ?>
    
    <script>
        // Initialize charts
        let paymentChart, amortizationChart;
        
        // Initialize calculator on page load
        document.addEventListener('DOMContentLoaded', function() {
            calculateMortgage();
            initCharts();
        });
        
        // Link down payment amount and percentage
        function updateDownPaymentAmount() {
            const homePrice = parseFloat(document.getElementById('homePrice').value) || 0;
            const percent = parseFloat(document.getElementById('downPaymentPercent').value) || 0;
            const amount = homePrice * (percent / 100);
            document.getElementById('downPaymentAmount').value = Math.round(amount);
            calculateMortgage();
        }
        
        function updateDownPaymentPercent() {
            const homePrice = parseFloat(document.getElementById('homePrice').value) || 0;
            const amount = parseFloat(document.getElementById('downPaymentAmount').value) || 0;
            if (homePrice > 0) {
                const percent = (amount / homePrice) * 100;
                document.getElementById('downPaymentPercent').value = percent.toFixed(1);
            }
            calculateMortgage();
        }
        
        // Toggle more options
        function toggleMoreOptions() {
            const content = document.getElementById('moreOptionsContent');
            content.classList.toggle('show');
        }
        
        // Show tab
        function showTab(tabName) {
            // Hide all tab content
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.remove('active');
            });
            
            // Remove active class from all tabs
            document.querySelectorAll('.tab').forEach(tab => {
                tab.classList.remove('active');
            });
            
            // Show selected tab content
            document.getElementById(tabName + 'Tab').classList.add('active');
            
            // Add active class to selected tab
            event.target.classList.add('active');
            
            // Recalculate to update schedule if needed
            calculateMortgage();
        }
        
        // Initialize charts
        function initCharts() {
            // Payment breakdown chart
            const paymentCtx = document.getElementById('paymentChart').getContext('2d');
            paymentChart = new Chart(paymentCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Principal & Interest', 'Property Taxes', 'Home Insurance', 'Other Costs'],
                    datasets: [{
                        data: [0, 0, 0, 0],
                        backgroundColor: [
                            '#007bff',
                            '#28a745',
                            '#ffc107',
                            '#dc3545'
                        ]
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false
                }
            });
            
            // Amortization chart
            const amortizationCtx = document.getElementById('amortizationChart').getContext('2d');
            amortizationChart = new Chart(amortizationCtx, {
                type: 'line',
                data: {
                    labels: [],
                    datasets: [
                        {
                            label: 'Balance',
                            data: [],
                            borderColor: '#007bff',
                            backgroundColor: 'rgba(0, 123, 255, 0.1)',
                            fill: true
                        },
                        {
                            label: 'Interest',
                            data: [],
                            borderColor: '#dc3545',
                            backgroundColor: 'rgba(220, 53, 69, 0.1)',
                            fill: true
                        },
                        {
                            label: 'Payment',
                            data: [],
                            borderColor: '#28a745',
                            backgroundColor: 'rgba(40, 167, 69, 0.1)',
                            fill: false
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        }
        
        // Calculate mortgage
        function calculateMortgage() {
            // Get input values
            const homePrice = parseFloat(document.getElementById('homePrice').value) || 0;
            const downPaymentPercent = parseFloat(document.getElementById('downPaymentPercent').value) || 0;
            const downPaymentAmount = parseFloat(document.getElementById('downPaymentAmount').value) || 0;
            const loanTerm = parseInt(document.getElementById('loanTerm').value) || 30;
            const interestRate = parseFloat(document.getElementById('interestRate').value) || 0;
            const startMonth = parseInt(document.getElementById('startMonth').value) || 1;
            const startYear = parseInt(document.getElementById('startYear').value) || new Date().getFullYear();
            
            const propertyTax = parseFloat(document.getElementById('propertyTax').value) || 0;
            const homeInsurance = parseFloat(document.getElementById('homeInsurance').value) || 0;
            const pmiInsurance = parseFloat(document.getElementById('pmiInsurance').value) || 0;
            const hoaFee = parseFloat(document.getElementById('hoaFee').value) || 0;
            const otherCosts = parseFloat(document.getElementById('otherCosts').value) || 0;
            
            const extraPayment = parseFloat(document.getElementById('extraPayment').value) || 0;
            const taxIncrease = parseFloat(document.getElementById('taxIncrease').value) || 0;
            const insuranceIncrease = parseFloat(document.getElementById('insuranceIncrease').value) || 0;
            const biWeekly = document.getElementById('biWeekly').checked;
            
            // Calculate loan amount
            const loanAmount = homePrice - downPaymentAmount;
            
            // Calculate monthly interest rate
            const monthlyRate = interestRate / 100 / 12;
            const totalPayments = loanTerm * 12;
            
            // Calculate monthly principal and interest payment
            let principalInterest = 0;
            if (monthlyRate > 0) {
                principalInterest = loanAmount * (monthlyRate * Math.pow(1 + monthlyRate, totalPayments)) / (Math.pow(1 + monthlyRate, totalPayments) - 1);
            } else {
                // If interest rate is 0, just divide loan amount by total payments
                principalInterest = loanAmount / totalPayments;
            }
            
            // Calculate monthly costs
            const propertyTaxMonthly = propertyTax / 12;
            const homeInsuranceMonthly = homeInsurance / 12;
            const pmiInsuranceMonthly = pmiInsurance / 12;
            const otherCostsMonthly = otherCosts / 12;
            
            // Calculate total monthly payment
            let totalMonthlyPayment = principalInterest + propertyTaxMonthly + homeInsuranceMonthly + pmiInsuranceMonthly + hoaFee + otherCostsMonthly + extraPayment;
            
            // If bi-weekly payments are selected, adjust calculations
            let biWeeklyPayment = 0;
            let totalPaymentsAmount = 0;
            let totalInterest = 0;
            let payoffYear = 0;
            let payoffDateString = "-";
            
            if (biWeekly) {
                // Bi-weekly payments: 26 payments per year (instead of 12 monthly payments)
                const biWeeklyRate = interestRate / 100 / 26; // 26 bi-weekly periods per year
                const biWeeklyTotalPayments = loanTerm * 26;
                
                // Calculate bi-weekly payment (half of monthly payment)
                biWeeklyPayment = principalInterest / 2;
                
                // For bi-weekly calculations, we need to simulate the amortization
                let balance = loanAmount;
                let paymentsCount = 0;
                let totalInterestPaid = 0;
                
                while (balance > 0 && paymentsCount < biWeeklyTotalPayments) {
                    const interestPayment = balance * biWeeklyRate;
                    const principalPayment = biWeeklyPayment - interestPayment;
                    
                    // Adjust principal payment if it would make balance negative
                    const actualPrincipal = Math.min(balance, principalPayment);
                    
                    balance -= actualPrincipal;
                    totalInterestPaid += interestPayment;
                    
                    // If the balance is paid off early, calculate the payoff date
                    if (balance <= 0) {
                        const yearsPaid = Math.ceil(paymentsCount / 26);
                        payoffYear = startYear + yearsPaid;
                        const payoffDate = new Date(payoffYear, startMonth - 1, 1);
                        payoffDateString = payoffDate.toLocaleDateString('en-US', { month: 'short', year: 'numeric' });
                        break;
                    }
                    
                    paymentsCount++;
                }
                
                // If we reached the maximum number of payments without paying off
                if (paymentsCount >= biWeeklyTotalPayments) {
                    totalInterest = totalInterestPaid;
                    payoffYear = startYear + loanTerm;
                    const payoffDate = new Date(payoffYear, startMonth - 1, 1);
                    payoffDateString = payoffDate.toLocaleDateString('en-US', { month: 'short', year: 'numeric' });
                }
                
                // Calculate equivalent monthly payment for display
                const equivalentMonthly = (biWeeklyPayment * 26) / 12;
                totalMonthlyPayment = equivalentMonthly + propertyTaxMonthly + homeInsuranceMonthly + pmiInsuranceMonthly + hoaFee + otherCostsMonthly + extraPayment;
            } else {
                // Standard monthly calculation
                totalPaymentsAmount = principalInterest * totalPayments;
                totalInterest = totalPaymentsAmount - loanAmount;
                payoffYear = startYear + loanTerm;
                const payoffDate = new Date(payoffYear, startMonth - 1, 1);
                payoffDateString = payoffDate.toLocaleDateString('en-US', { month: 'short', year: 'numeric' });
            }
            
            // Update results
            document.getElementById('monthlyPayment').textContent = formatCurrency(totalMonthlyPayment);
            document.getElementById('principalInterest').textContent = formatCurrency(biWeekly ? biWeeklyPayment * 2 : principalInterest);
            document.getElementById('propertyTaxMonthly').textContent = formatCurrency(propertyTaxMonthly);
            document.getElementById('homeInsuranceMonthly').textContent = formatCurrency(homeInsuranceMonthly);
            document.getElementById('otherCostsMonthly').textContent = formatCurrency(otherCostsMonthly + pmiInsuranceMonthly + hoaFee);
            
            document.getElementById('totalMonthly').textContent = formatCurrency(totalMonthlyPayment);
            document.getElementById('totalAnnual').textContent = formatCurrency(totalMonthlyPayment * 12);
            
            document.getElementById('housePrice').textContent = formatCurrency(homePrice);
            document.getElementById('loanAmount').textContent = formatCurrency(loanAmount);
            document.getElementById('downPayment').textContent = formatCurrency(downPaymentAmount);
            document.getElementById('totalPayments').textContent = formatCurrency(biWeekly ? (biWeeklyPayment * 26 * (payoffYear - startYear)) : (principalInterest * totalPayments));
            document.getElementById('totalInterest').textContent = formatCurrency(biWeekly ? totalInterest : (totalPaymentsAmount - loanAmount));
            document.getElementById('payoffDate').textContent = payoffDateString;
            
            // Update bi-weekly information
            if (biWeekly) {
                document.getElementById('biWeeklyPayment').textContent = formatCurrency(biWeeklyPayment);
                document.getElementById('equivalentMonthly').textContent = formatCurrency(biWeeklyPayment * 26 / 12);
                document.getElementById('biWeeklyInfo').style.display = 'block';
            } else {
                document.getElementById('biWeeklyInfo').style.display = 'none';
            }
            
            // Update payment chart
            if (paymentChart) {
                paymentChart.data.datasets[0].data = [
                    biWeekly ? biWeeklyPayment * 2 : principalInterest,
                    propertyTaxMonthly,
                    homeInsuranceMonthly,
                    otherCostsMonthly + pmiInsuranceMonthly + hoaFee
                ];
                paymentChart.update();
            }
            
            // Generate amortization schedule
            generateAmortizationSchedule(loanAmount, monthlyRate, biWeekly ? (payoffYear - startYear) * 12 : totalPayments, biWeekly ? biWeeklyPayment * 2 : principalInterest, propertyTax, homeInsurance, startYear, startMonth, taxIncrease, insuranceIncrease);
        }
        
        // Generate amortization schedule
        function generateAmortizationSchedule(loanAmount, monthlyRate, totalPayments, monthlyPayment, propertyTax, homeInsurance, startYear, startMonth, taxIncrease, insuranceIncrease) {
            let balance = loanAmount;
            let currentYear = startYear;
            let currentMonth = startMonth;
            
            // For chart data
            let balanceData = [];
            let interestData = [];
            let paymentLabels = [];
            
            // For table data
            let tableData = [];
            let yearData = {};
            
            // Initialize first year
            yearData[currentYear] = {
                year: currentYear,
                interest: 0,
                principal: 0,
                endingBalance: balance
            };
            
            for (let i = 0; i < totalPayments; i++) {
                // Calculate interest for this month
                const interestPayment = balance * monthlyRate;
                const principalPayment = monthlyPayment - interestPayment;
                
                // Update balance
                balance -= principalPayment;
                if (balance < 0) balance = 0;
                
                // Calculate taxes and insurance for this year
                const yearIndex = Math.floor(i / 12);
                const currentTax = propertyTax * Math.pow(1 + taxIncrease/100, yearIndex/12);
                const currentInsurance = homeInsurance * Math.pow(1 + insuranceIncrease/100, yearIndex/12);
                
                // Add to year totals
                yearData[currentYear].interest += interestPayment;
                yearData[currentYear].principal += principalPayment;
                
                // Update month and year
                currentMonth++;
                if (currentMonth > 12) {
                    currentMonth = 1;
                    currentYear++;
                    
                    // Save previous year's ending balance and create new year entry
                    yearData[currentYear - 1].endingBalance = balance;
                    yearData[currentYear] = {
                        year: currentYear,
                        interest: 0,
                        principal: 0,
                        endingBalance: balance
                    };
                }
                
                // For chart - collect yearly data (at the end of each year)
                if (i % 12 === 11) { // End of year
                    balanceData.push(yearData[currentYear - 1].endingBalance);
                    interestData.push(yearData[currentYear - 1].interest);
                    paymentLabels.push(currentYear - 1);
                }
                
                // Add to table if this is the end of the year or last payment
                if (i % 12 === 11 || i === totalPayments - 1) { // End of year or last payment
                    const year = (i === totalPayments - 1) ? currentYear : currentYear - 1;
                    tableData.push({
                        year: year,
                        interest: yearData[year].interest,
                        principal: yearData[year].principal,
                        endingBalance: yearData[year].endingBalance
                    });
                }
            }
            
            // Final update to last year's ending balance
            if (totalPayments > 0) {
                const lastYear = currentYear;
                yearData[lastYear].endingBalance = balance;
            }
            
            // Update amortization chart
            if (amortizationChart) {
                amortizationChart.data.labels = paymentLabels;
                amortizationChart.data.datasets[0].data = balanceData;
                amortizationChart.data.datasets[1].data = interestData;
                amortizationChart.update();
            }
            
            // Update schedule table
            updateScheduleTable(tableData);
        }
        
        // Update schedule table
        function updateScheduleTable(data) {
            const tbody = document.getElementById('scheduleBody');
            tbody.innerHTML = '';
            
            data.forEach(row => {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td>${row.year}</td>
                    <td>1/${row.year % 1000}-${row.year}</td>
                    <td>${formatCurrency(row.interest)}</td>
                    <td>${formatCurrency(row.principal)}</td>
                    <td>${formatCurrency(row.endingBalance)}</td>
                `;
                tbody.appendChild(tr);
            });
        }
        
        // Format currency
        function formatCurrency(amount) {
            return '$' + amount.toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
        }
    </script>
</body>
</html>