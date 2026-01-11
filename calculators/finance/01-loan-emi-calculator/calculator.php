<?php
$pageTitle = "Loan Calculator - Calculate Your Loan Payments & Amortization | 90storezon";
$pageDescription = "Free online loan calculator to calculate monthly payments, total interest, and amortization schedules for amortized, deferred, and bond loans. Compare different loan scenarios.";
$pageKeywords = "loan calculator, loan payment calculator, amortization calculator, mortgage calculator, auto loan calculator, loan comparison, interest calculation";
$canonicalUrl = "https://90storezon.com/loan-calculator/";
include '../../../includes/seo/global-meta.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    <meta name="description" content="<?php echo $pageDescription; ?>">
    <meta name="keywords" content="<?php echo $pageKeywords; ?>">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="<?php echo $canonicalUrl; ?>">
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" sizes="512x512" href="/assets/icons/favicon.png">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Main Styles -->
    <link rel="stylesheet" href="/assets/css/style.css">
    
    <!-- Chart.js for visualization -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <!-- Open Graph and Twitter Cards -->
    <meta property="og:title" content="<?php echo $pageTitle; ?>">
    <meta property="og:description" content="<?php echo $pageDescription; ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo $canonicalUrl; ?>">
    <meta property="og:site_name" content="90storezon">
    <meta property="og:image" content="https://90storezon.com/assets/icons/loan-calculator-og.png">
    <meta property="og:locale" content="en_US">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo $pageTitle; ?>">
    <meta name="twitter:description" content="<?php echo $pageDescription; ?>">
    <meta name="twitter:image" content="https://90storezon.com/assets/icons/loan-calculator-og.png">
</head>
<body>
<?php include '../../../header.php'; ?>

<main class="main-content">
    <div class="container">
        <div class="calculator-container">
            <div class="calculator-header">
                <h1>Loan Calculator</h1>
                <p>Calculate your loan payments, total interest, and amortization schedule</p>
            </div>
            
            <style>
                .loan-calculator {
                    background: #ffffff;
                    border-radius: 16px;
                    padding: 30px;
                    box-shadow: 0 8px 32px rgba(0,0,0,0.1);
                    border: 1px solid #e0e0e0;
                    max-width: 1000px;
                    margin: 20px auto;
                }
                
                .calculator-tabs {
                    display: flex;
                    gap: 10px;
                    margin-bottom: 20px;
                    flex-wrap: wrap;
                }
                
                .tab-button {
                    padding: 12px 20px;
                    background: #f8f9fa;
                    border: 1px solid #e0e0e0;
                    border-radius: 8px;
                    cursor: pointer;
                    font-weight: 600;
                    transition: all 0.3s ease;
                    flex: 1;
                    text-align: center;
                }
                
                .tab-button.active {
                    background: #0052FF;
                    color: white;
                    border-color: #0052FF;
                }
                
                .tab-button:hover:not(.active) {
                    background: #e8eaed;
                }
                
                .tab-content {
                    display: none;
                }
                
                .tab-content.active {
                    display: block;
                }
                
                .input-grid {
                    display: grid;
                    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
                    gap: 20px;
                    margin-bottom: 20px;
                }
                
                .input-group {
                    display: flex;
                    flex-direction: column;
                    gap: 8px;
                }
                
                .input-group label {
                    font-weight: 600;
                    color: #333;
                    font-size: 14px;
                }
                
                .input-group input, .input-group select {
                    padding: 12px;
                    border: 1px solid #e0e0e0;
                    border-radius: 8px;
                    font-size: 16px;
                    background: white;
                    color: #333;
                }
                
                .input-group input:focus, .input-group select:focus {
                    outline: none;
                    border-color: #0052FF;
                    box-shadow: 0 0 0 3px rgba(0,82,255,0.1);
                }
                
                .calculate-button {
                    background: #333333;
                    color: white;
                    border: none;
                    padding: 14px 24px;
                    border-radius: 8px;
                    font-size: 16px;
                    font-weight: 600;
                    cursor: pointer;
                    transition: all 0.3s ease;
                    margin: 20px 0;
                    width: 100%;
                }
                
                .calculate-button:hover {
                    background: #0041cc;
                    transform: translateY(-2px);
                    box-shadow: 0 4px 12px rgba(0,82,255,0.3);
                }
                
                .results-section {
                    margin-top: 30px;
                    padding-top: 20px;
                    border-top: 1px solid #e0e0e0;
                }
                
                .results-grid {
                    display: grid;
                    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
                    gap: 15px;
                    margin-bottom: 20px;
                }
                
                .result-card {
                    background: #f8f9fa;
                    border: 1px solid #e0e0e0;
                    border-radius: 12px;
                    padding: 15px;
                    text-align: center;
                }
                
                .result-value {
                    font-size: 24px;
                    font-weight: 700;
                    color: #0052FF;
                    margin: 5px 0;
                }
                
                .result-label {
                    font-size: 14px;
                    color: #666;
                    font-weight: 500;
                }
                
                .chart-container {
                    margin: 30px 0;
                    height: 300px;
                }
                
                .amortization-section {
                    margin-top: 30px;
                }
                
                .amortization-toggle {
                    background: #f8f9fa;
                    border: 1px solid #e0e0e0;
                    border-radius: 8px;
                    padding: 12px 15px;
                    font-weight: 600;
                    cursor: pointer;
                    width: 100%;
                    text-align: left;
                    margin-bottom: 15px;
                }
                
                .amortization-table {
                    width: 100%;
                    border-collapse: collapse;
                    margin-top: 10px;
                }
                
                .amortization-table th,
                .amortization-table td {
                    padding: 10px;
                    text-align: center;
                    border: 1px solid #e0e0e0;
                }
                
                .amortization-table th {
                    background: #f8f9fa;
                    font-weight: 600;
                }
                
                .amortization-table tr:nth-child(even) {
                    background: #f8f9fa;
                }
                
                .info-section {
                    margin-top: 40px;
                    padding: 25px;
                    background: #f8f9fa;
                    border-radius: 12px;
                    border-left: 4px solid #0052FF;
                }
                
                .info-section h3 {
                    color: #333;
                    margin-top: 0;
                }
                
                .info-section ul {
                    padding-left: 20px;
                }
                
                .info-section li {
                    margin-bottom: 10px;
                    line-height: 1.6;
                }
                
                @media (max-width: 768px) {
                    .loan-calculator {
                        padding: 20px;
                        margin: 10px;
                    }
                    
                    .input-grid {
                        grid-template-columns: 1fr;
                    }
                    
                    .calculator-tabs {
                        flex-direction: column;
                    }
                    
                    .chart-container {
                        height: 250px;
                    }
                }
            </style>
            
            <div class="loan-calculator">
                <div class="calculator-tabs">
                    <button class="tab-button active" data-tab="amortized">Amortized Loan</button>
                    <button class="tab-button" data-tab="deferred">Deferred Payment</button>
                    <button class="tab-button" data-tab="bond">Bond</button>
                </div>
                
                <!-- Amortized Loan Tab -->
                <div id="amortized" class="tab-content active">
                    <div class="input-grid">
                        <div class="input-group">
                            <label for="loanAmount">Loan Amount ($)</label>
                            <input type="number" id="loanAmount" value="250000" min="1" step="1000">
                        </div>
                        <div class="input-group">
                            <label for="loanTerm">Loan Term (Years)</label>
                            <input type="number" id="loanTerm" value="30" min="1" step="1">
                        </div>
                        <div class="input-group">
                            <label for="interestRate">Interest Rate (%)</label>
                            <input type="number" id="interestRate" value="4.5" min="0" step="0.1" max="100">
                        </div>
                        <div class="input-group">
                            <label for="compoundFreq">Compound Frequency</label>
                            <select id="compoundFreq">
                                <option value="12">Monthly</option>
                                <option value="1">Annually</option>
                                <option value="2">Semi-Annually</option>
                                <option value="4">Quarterly</option>
                                <option value="365">Daily</option>
                            </select>
                        </div>
                        <div class="input-group">
                            <label for="paybackFreq">Payback Frequency</label>
                            <select id="paybackFreq">
                                <option value="12">Monthly</option>
                                <option value="1">Annually</option>
                                <option value="2">Semi-Annually</option>
                                <option value="4">Quarterly</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <!-- Deferred Payment Loan Tab -->
                <div id="deferred" class="tab-content">
                    <div class="input-grid">
                        <div class="input-group">
                            <label for="deferredAmount">Loan Amount ($)</label>
                            <input type="number" id="deferredAmount" value="250000" min="1" step="1000">
                        </div>
                        <div class="input-group">
                            <label for="deferredTerm">Loan Term (Years)</label>
                            <input type="number" id="deferredTerm" value="30" min="1" step="1">
                        </div>
                        <div class="input-group">
                            <label for="deferredRate">Interest Rate (%)</label>
                            <input type="number" id="deferredRate" value="4.5" min="0" step="0.1" max="100">
                        </div>
                        <div class="input-group">
                            <label for="deferredCompound">Compound Frequency</label>
                            <select id="deferredCompound">
                                <option value="12">Monthly</option>
                                <option value="1">Annually</option>
                                <option value="2">Semi-Annually</option>
                                <option value="4">Quarterly</option>
                                <option value="365">Daily</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <!-- Bond Tab -->
                <div id="bond" class="tab-content">
                    <div class="input-grid">
                        <div class="input-group">
                            <label for="bondDueAmount">Amount Due at Maturity ($)</label>
                            <input type="number" id="bondDueAmount" value="1000" min="1" step="100">
                        </div>
                        <div class="input-group">
                            <label for="bondTerm">Term (Years)</label>
                            <input type="number" id="bondTerm" value="10" min="1" step="1">
                        </div>
                        <div class="input-group">
                            <label for="bondRate">Interest Rate (%)</label>
                            <input type="number" id="bondRate" value="5" min="0" step="0.1" max="100">
                        </div>
                        <div class="input-group">
                            <label for="bondCompound">Compound Frequency</label>
                            <select id="bondCompound">
                                <option value="12">Monthly</option>
                                <option value="1">Annually</option>
                                <option value="2">Semi-Annually</option>
                                <option value="4">Quarterly</option>
                                <option value="365">Daily</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <button id="calculateBtn" class="calculate-button">Calculate Loan</button>
                
                <div class="results-section">
                    <div class="results-grid">
                        <div class="result-card">
                            <div class="result-label">Payment Amount</div>
                            <div class="result-value" id="paymentAmount">$0.00</div>
                        </div>
                        <div class="result-card">
                            <div class="result-label">Total Payments</div>
                            <div class="result-value" id="totalPayments">$0.00</div>
                        </div>
                        <div class="result-card">
                            <div class="result-label">Total Interest</div>
                            <div class="result-value" id="totalInterest">$0.00</div>
                        </div>
                        <div class="result-card">
                            <div class="result-label">Interest %</div>
                            <div class="result-value" id="interestPercent">0%</div>
                        </div>
                    </div>
                    
                    <div class="chart-container">
                        <canvas id="loanChart"></canvas>
                    </div>
                    
                    <div class="amortization-section">
                        <button class="amortization-toggle" id="toggleAmortization">
                            Show Amortization Schedule
                        </button>
                        <div id="amortizationTableContainer" style="display: none;">
                            <table class="amortization-table">
                                <thead>
                                    <tr>
                                        <th>Period</th>
                                        <th>Payment</th>
                                        <th>Principal</th>
                                        <th>Interest</th>
                                        <th>Total Interest</th>
                                        <th>Balance</th>
                                    </tr>
                                </thead>
                                <tbody id="amortizationTableBody">
                                    <!-- Amortization table rows will be populated here -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                
                <div class="info-section">
                    <h3>About Loans and Financial Planning</h3>
                    <p>Understanding your loan options is crucial for effective financial planning. Here's what you should know:</p>
                    <ul>
                        <li><strong>Amortized Loans:</strong> These are the most common type of loans where you make regular payments that cover both principal and interest over time. Examples include mortgages and auto loans.</li>
                        <li><strong>Deferred Payment Loans:</strong> With these loans, you postpone payments until the end of the term when you pay back the full amount plus accumulated interest.</li>
                        <li><strong>Bonds:</strong> These are debt securities where you receive money upfront and repay a predetermined amount at maturity, often with periodic interest payments.</li>
                        <li><strong>Interest Rates:</strong> The cost of borrowing money, expressed as a percentage of the loan amount. Even small differences in rates can significantly impact your total cost.</li>
                        <li><strong>Compounding:</strong> How often interest is calculated and added to the principal. More frequent compounding results in higher total interest.</li>
                        <li><strong>Loan Term:</strong> The length of time you have to repay the loan. Longer terms mean lower monthly payments but higher total interest.</li>
                    </ul>
                    <p>Consider making extra payments toward the principal to reduce the total interest paid over the life of your loan. Also, improving your credit score before applying for a loan can help you qualify for better interest rates.</p>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include '../../../footer.php'; ?>
</body>

<script>
// Tab switching functionality
document.querySelectorAll('.tab-button').forEach(button => {
    button.addEventListener('click', () => {
        // Remove active class from all buttons and content
        document.querySelectorAll('.tab-button').forEach(btn => btn.classList.remove('active'));
        document.querySelectorAll('.tab-content').forEach(content => content.classList.remove('active'));
        
        // Add active class to clicked button
        button.classList.add('active');
        
        // Show corresponding content
        const tabId = button.getAttribute('data-tab');
        document.getElementById(tabId).classList.add('active');
    });
});

// Amortization table toggle
document.getElementById('toggleAmortization').addEventListener('click', function() {
    const container = document.getElementById('amortizationTableContainer');
    if (container.style.display === 'none') {
        container.style.display = 'block';
        this.textContent = 'Hide Amortization Schedule';
    } else {
        container.style.display = 'none';
        this.textContent = 'Show Amortization Schedule';
    }
});

// Initialize chart
let loanChart;
function initChart() {
    const ctx = document.getElementById('loanChart').getContext('2d');
    loanChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Principal', 'Interest'],
            datasets: [{
                data: [0, 0],
                backgroundColor: ['#0052FF', '#FF6384'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const label = context.label || '';
                            const value = context.parsed || 0;
                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                            const percentage = total ? ((value / total) * 100).toFixed(1) : 0;
                            return `${label}: $${value.toLocaleString()} (${percentage}%)`;
                        }
                    }
                }
            }
        }
    });
}

// Calculate loan functions
function calculateAmortizedLoan() {
    const amount = parseFloat(document.getElementById('loanAmount').value) || 0;
    const years = parseFloat(document.getElementById('loanTerm').value) || 0;
    const annualRate = parseFloat(document.getElementById('interestRate').value) || 0;
    const compoundFreq = parseInt(document.getElementById('compoundFreq').value) || 12;
    const paybackFreq = parseInt(document.getElementById('paybackFreq').value) || 12;
    
    if (amount <= 0 || years <= 0 || annualRate <= 0) {
        return { payment: 0, totalPayments: 0, totalInterest: 0, schedule: [] };
    }
    
    // Calculate effective interest rate per payment period
    const r = (annualRate / 100) / compoundFreq;
    const n = years * compoundFreq;
    
    // Future value of principal
    const fv = amount * Math.pow(1 + r, n);
    
    // Calculate payment amount
    const pmt = fv / ((Math.pow(1 + r, n) - 1) / r);
    
    // For simplicity in this example, we'll use a standard formula
    const monthlyRate = (annualRate / 100) / paybackFreq;
    const totalPayments = years * paybackFreq;
    
    // Standard loan payment formula
    const payment = amount * monthlyRate * Math.pow(1 + monthlyRate, totalPayments) / 
                   (Math.pow(1 + monthlyRate, totalPayments) - 1);
    
    const totalPaid = payment * totalPayments;
    const totalInterest = totalPaid - amount;
    
    // Generate amortization schedule
    let balance = amount;
    const schedule = [];
    let totalInterestPaid = 0;
    
    for (let i = 1; i <= Math.min(totalPayments, 120); i++) { // Limit to first 120 payments
        const interestPayment = balance * monthlyRate;
        const principalPayment = payment - interestPayment;
        totalInterestPaid += interestPayment;
        balance -= principalPayment;
        
        schedule.push({
            period: i,
            payment: payment,
            principal: principalPayment,
            interest: interestPayment,
            totalInterest: totalInterestPaid,
            balance: Math.max(0, balance)
        });
        
        if (balance <= 0) break;
    }
    
    return {
        payment: payment,
        totalPayments: totalPaid,
        totalInterest: totalInterest,
        schedule: schedule
    };
}

function calculateDeferredLoan() {
    const amount = parseFloat(document.getElementById('deferredAmount').value) || 0;
    const years = parseFloat(document.getElementById('deferredTerm').value) || 0;
    const annualRate = parseFloat(document.getElementById('deferredRate').value) || 0;
    const compoundFreq = parseInt(document.getElementById('deferredCompound').value) || 12;
    
    if (amount <= 0 || years <= 0 || annualRate <= 0) {
        return { dueAmount: 0, totalInterest: 0 };
    }
    
    const ratePerPeriod = (annualRate / 100) / compoundFreq;
    const periods = years * compoundFreq;
    
    // Future value formula
    const dueAmount = amount * Math.pow(1 + ratePerPeriod, periods);
    const totalInterest = dueAmount - amount;
    
    return {
        dueAmount: dueAmount,
        totalInterest: totalInterest
    };
}

function calculateBondLoan() {
    const dueAmount = parseFloat(document.getElementById('bondDueAmount').value) || 0;
    const years = parseFloat(document.getElementById('bondTerm').value) || 0;
    const annualRate = parseFloat(document.getElementById('bondRate').value) || 0;
    const compoundFreq = parseInt(document.getElementById('bondCompound').value) || 12;
    
    if (dueAmount <= 0 || years <= 0 || annualRate <= 0) {
        return { receivedAmount: 0, totalInterest: 0 };
    }
    
    const ratePerPeriod = (annualRate / 100) / compoundFreq;
    const periods = years * compoundFreq;
    
    // Present value formula
    const receivedAmount = dueAmount / Math.pow(1 + ratePerPeriod, periods);
    const totalInterest = dueAmount - receivedAmount;
    
    return {
        receivedAmount: receivedAmount,
        totalInterest: totalInterest
    };
}

// Update results display
function updateResults(results) {
    if (document.querySelector('.tab-button.active').getAttribute('data-tab') === 'amortized') {
        document.getElementById('paymentAmount').textContent = '$' + results.payment.toFixed(2);
        document.getElementById('totalPayments').textContent = '$' + results.totalPayments.toFixed(2);
        document.getElementById('totalInterest').textContent = '$' + results.totalInterest.toFixed(2);
        
        const interestPercent = results.totalInterest / results.totalPayments * 100;
        document.getElementById('interestPercent').textContent = interestPercent.toFixed(1) + '%';
        
        // Update chart
        if (loanChart) {
            loanChart.data.datasets[0].data = [results.totalPayments - results.totalInterest, results.totalInterest];
            loanChart.update();
        }
        
        // Update amortization table
        const tbody = document.getElementById('amortizationTableBody');
        tbody.innerHTML = '';
        
        results.schedule.forEach(row => {
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td>${row.period}</td>
                <td>$${row.payment.toFixed(2)}</td>
                <td>$${row.principal.toFixed(2)}</td>
                <td>$${row.interest.toFixed(2)}</td>
                <td>$${row.totalInterest.toFixed(2)}</td>
                <td>$${row.balance.toFixed(2)}</td>
            `;
            tbody.appendChild(tr);
        });
    } else if (document.querySelector('.tab-button.active').getAttribute('data-tab') === 'deferred') {
        const deferredResults = calculateDeferredLoan();
        document.getElementById('paymentAmount').textContent = '$' + deferredResults.dueAmount.toFixed(2);
        document.getElementById('totalPayments').textContent = '$' + deferredResults.dueAmount.toFixed(2);
        document.getElementById('totalInterest').textContent = '$' + deferredResults.totalInterest.toFixed(2);
        
        const interestPercent = deferredResults.totalInterest / deferredResults.dueAmount * 100;
        document.getElementById('interestPercent').textContent = interestPercent.toFixed(1) + '%';
        
        // Update chart
        if (loanChart) {
            loanChart.data.datasets[0].data = [deferredResults.dueAmount - deferredResults.totalInterest, deferredResults.totalInterest];
            loanChart.update();
        }
    } else if (document.querySelector('.tab-button.active').getAttribute('data-tab') === 'bond') {
        const bondResults = calculateBondLoan();
        document.getElementById('paymentAmount').textContent = '$' + bondResults.receivedAmount.toFixed(2);
        document.getElementById('totalPayments').textContent = '$' + bondResults.dueAmount.toFixed(2);
        document.getElementById('totalInterest').textContent = '$' + bondResults.totalInterest.toFixed(2);
        
        const interestPercent = bondResults.totalInterest / bondResults.dueAmount * 100;
        document.getElementById('interestPercent').textContent = interestPercent.toFixed(1) + '%';
        
        // Update chart
        if (loanChart) {
            loanChart.data.datasets[0].data = [bondResults.receivedAmount, bondResults.totalInterest];
            loanChart.update();
        }
    }
}

// Calculate button event
document.getElementById('calculateBtn').addEventListener('click', function() {
    const activeTab = document.querySelector('.tab-button.active').getAttribute('data-tab');
    
    if (activeTab === 'amortized') {
        const results = calculateAmortizedLoan();
        updateResults(results);
    } else if (activeTab === 'deferred') {
        const results = calculateDeferredLoan();
        document.getElementById('paymentAmount').textContent = '$' + results.dueAmount.toFixed(2);
        document.getElementById('totalPayments').textContent = '$' + results.dueAmount.toFixed(2);
        document.getElementById('totalInterest').textContent = '$' + results.totalInterest.toFixed(2);
        
        const interestPercent = results.totalInterest / results.dueAmount * 100;
        document.getElementById('interestPercent').textContent = interestPercent.toFixed(1) + '%';
        
        // Update chart
        if (loanChart) {
            loanChart.data.datasets[0].data = [results.dueAmount - results.totalInterest, results.totalInterest];
            loanChart.update();
        }
    } else if (activeTab === 'bond') {
        const results = calculateBondLoan();
        document.getElementById('paymentAmount').textContent = '$' + results.receivedAmount.toFixed(2);
        document.getElementById('totalPayments').textContent = '$' + results.dueAmount.toFixed(2);
        document.getElementById('totalInterest').textContent = '$' + results.totalInterest.toFixed(2);
        
        const interestPercent = results.totalInterest / results.dueAmount * 100;
        document.getElementById('interestPercent').textContent = interestPercent.toFixed(1) + '%';
        
        // Update chart
        if (loanChart) {
            loanChart.data.datasets[0].data = [results.receivedAmount, results.totalInterest];
            loanChart.update();
        }
    }
});

// Initialize the chart when the page loads
document.addEventListener('DOMContentLoaded', function() {
    initChart();
    
    // Trigger initial calculation
    document.getElementById('calculateBtn').click();
});
</script>

<!-- JSON-LD Schema Markup -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebApplication",
  "name": "Loan Calculator - Calculate Your Loan Payments & Amortization | 90storezon",
  "description": "Free online loan calculator to calculate monthly payments, total interest, and amortization schedules for amortized, deferred, and bond loans. Compare different loan scenarios.",
  "url": "https://90storezon.com/loan-calculator/",
  "applicationCategory": "FinanceApplication",
  "operatingSystem": "Any",
  "offers": {
    "@type": "Offer",
    "price": "0",
    "priceCurrency": "USD"
  },
  "creator": {
    "@type": "Organization",
    "name": "90storezon",
    "url": "https://90storezon.com/"
  },
  "featureList": [
    "Amortized Loan Calculation",
    "Deferred Payment Loan Calculation",
    "Bond Calculation",
    "Amortization Schedule",
    "Interactive Charts",
    "Multiple Compound Frequencies"
  ]
}
</script>

</html>