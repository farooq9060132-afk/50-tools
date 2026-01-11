<div class="retirement-calculator">
    <h2>Retirement Calculator</h2>
    
    <!-- Tab Navigation -->
    <div class="tab-nav">
        <button class="tab-btn active" onclick="switchTab('planner')">Retirement Planner</button>
        <button class="tab-btn" onclick="switchTab('savings')">Savings Goal</button>
        <button class="tab-btn" onclick="switchTab('withdrawal')">Withdrawal Limit</button>
        <button class="tab-btn" onclick="switchTab('longevity')">Longevity</button>
    </div>
    
    <!-- Tab Content -->
    <div class="tab-content">
        <!-- Retirement Planner Tab -->
        <div id="planner" class="tab-pane active">
            <h3>Retirement Planner</h3>
            <div class="form-row">
                <div class="form-group">
                    <label for="currentAge">Current Age:</label>
                    <input type="number" id="currentAge" min="18" max="70" value="35">
                </div>
                <div class="form-group">
                    <label for="retirementAge">Retirement Age:</label>
                    <input type="number" id="retirementAge" min="30" max="80" value="65">
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="lifeExpectancy">Life Expectancy:</label>
                    <input type="number" id="lifeExpectancy" min="65" max="100" value="85">
                </div>
                <div class="form-group">
                    <label for="currentIncome">Current Annual Income:</label>
                    <input type="number" id="currentIncome" min="0" value="75000">
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="incomeIncrease">Income Increase %:</label>
                    <input type="number" id="incomeIncrease" min="0" max="100" step="0.1" value="3">
                </div>
                <div class="form-group">
                    <label for="incomeInRetirement">Income Needed in Retirement %:</label>
                    <input type="number" id="incomeInRetirement" min="0" max="100" step="0.1" value="80">
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="currentSavings">Current Savings:</label>
                    <input type="number" id="currentSavings" min="0" value="50000">
                </div>
                <div class="form-group">
                    <label for="annualContribution">Annual Contribution %:</label>
                    <input type="number" id="annualContribution" min="0" max="100" step="0.1" value="10">
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="investmentReturn">Investment Return %:</label>
                    <input type="number" id="investmentReturn" min="0" max="100" step="0.1" value="7">
                </div>
                <div class="form-group">
                    <label for="inflationRate">Inflation Rate %:</label>
                    <input type="number" id="inflationRate" min="0" max="100" step="0.1" value="2.5">
                </div>
            </div>
            
            <button type="button" class="btn-calculate" onclick="calculatePlanner()">Calculate</button>
            
            <div class="results-container">
                <div class="results-grid">
                    <div class="result-card">
                        <h4>Nest Egg Needed at Retirement</h4>
                        <div class="result-value" id="nestEggNeeded">$0.00</div>
                    </div>
                    <div class="result-card">
                        <h4>Projected Savings at Retirement</h4>
                        <div class="result-value" id="projectedSavings">$0.00</div>
                    </div>
                    <div class="result-card">
                        <h4>Gap/Surplus</h4>
                        <div class="result-value" id="gapSurplus">$0.00</div>
                    </div>
                </div>
                
                <div class="chart-container">
                    <canvas id="projectionChart"></canvas>
                </div>
            </div>
        </div>
        
        <!-- Savings Goal Tab -->
        <div id="savings" class="tab-pane">
            <h3>Savings Goal Calculator</h3>
            <div class="form-row">
                <div class="form-group">
                    <label for="savingsTarget">Retirement Savings Target:</label>
                    <input type="number" id="savingsTarget" min="0" value="1000000">
                </div>
                <div class="form-group">
                    <label for="savingsYears">Years Until Retirement:</label>
                    <input type="number" id="savingsYears" min="1" value="30">
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="savingsCurrent">Current Savings:</label>
                    <input type="number" id="savingsCurrent" min="0" value="0">
                </div>
                <div class="form-group">
                    <label for="savingsRate">Expected Annual Return %:</label>
                    <input type="number" id="savingsRate" min="0" max="100" step="0.1" value="7">
                </div>
            </div>
            
            <button type="button" class="btn-calculate" onclick="calculateSavings()">Calculate</button>
            
            <div class="results-container">
                <div class="result-card-large">
                    <h4>Monthly Savings Required</h4>
                    <div class="result-value-large" id="monthlySavings">$0.00</div>
                </div>
            </div>
        </div>
        
        <!-- Withdrawal Limit Tab -->
        <div id="withdrawal" class="tab-pane">
            <h3>Withdrawal Limit Calculator</h3>
            <div class="form-row">
                <div class="form-group">
                    <label for="withdrawalSavings">Total Retirement Savings:</label>
                    <input type="number" id="withdrawalSavings" min="0" value="1000000">
                </div>
                <div class="form-group">
                    <label for="withdrawalYears">Years in Retirement:</label>
                    <input type="number" id="withdrawalYears" min="1" value="25">
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="withdrawalRate">Expected Annual Return %:</label>
                    <input type="number" id="withdrawalRate" min="0" max="100" step="0.1" value="4">
                </div>
                <div class="form-group">
                    <label for="withdrawalInflation">Inflation Rate %:</label>
                    <input type="number" id="withdrawalInflation" min="0" max="100" step="0.1" value="2.5">
                </div>
            </div>
            
            <button type="button" class="btn-calculate" onclick="calculateWithdrawal()">Calculate</button>
            
            <div class="results-container">
                <div class="result-card-large">
                    <h4>Safe Monthly Withdrawal Amount</h4>
                    <div class="result-value-large" id="safeWithdrawal">$0.00</div>
                </div>
            </div>
        </div>
        
        <!-- Longevity Tab -->
        <div id="longevity" class="tab-pane">
            <h3>Longevity Calculator</h3>
            <div class="form-row">
                <div class="form-group">
                    <label for="longevitySavings">Total Retirement Savings:</label>
                    <input type="number" id="longevitySavings" min="0" value="1000000">
                </div>
                <div class="form-group">
                    <label for="longevityWithdrawal">Monthly Withdrawal Amount:</label>
                    <input type="number" id="longevityWithdrawal" min="0" value="4000">
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="longevityRate">Expected Annual Return %:</label>
                    <input type="number" id="longevityRate" min="0" max="100" step="0.1" value="4">
                </div>
                <div class="form-group">
                    <label for="longevityInflation">Inflation Rate %:</label>
                    <input type="number" id="longevityInflation" min="0" max="100" step="0.1" value="2.5">
                </div>
            </div>
            
            <button type="button" class="btn-calculate" onclick="calculateLongevity()">Calculate</button>
            
            <div class="results-container">
                <div class="result-card-large">
                    <h4>Years Savings Will Last</h4>
                    <div class="result-value-large" id="yearsLast">0 years</div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.retirement-calculator {
    max-width: 1000px;
    margin: 0 auto;
    padding: 20px;
    font-family: Arial, sans-serif;
}

.tab-nav {
    display: flex;
    flex-wrap: wrap;
    gap: 5px;
    margin-bottom: 20px;
    border-bottom: 1px solid #ddd;
}

.tab-btn {
    padding: 12px 20px;
    background-color: #f8f9fa;
    border: 1px solid #ddd;
    border-bottom: none;
    border-radius: 5px 5px 0 0;
    cursor: pointer;
    font-size: 16px;
}

.tab-btn:hover {
    background-color: #e9ecef;
}

.tab-btn.active {
    background-color: #007bff;
    color: white;
    border-color: #007bff;
}

.tab-pane {
    display: none;
    padding: 20px;
    border: 1px solid #ddd;
    border-top: none;
    border-radius: 0 0 5px 5px;
    background-color: #fff;
}

.tab-pane.active {
    display: block;
}

.form-row {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    margin-bottom: 20px;
}

.form-group {
    flex: 1;
    min-width: 250px;
}

.form-group label {
    display: block;
    margin-bottom: 5px;
    font-weight: bold;
}

.form-group input {
    width: 100%;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 4px;
    box-sizing: border-box;
}

.btn-calculate {
    padding: 12px 30px;
    background-color: #007bff;
    color: white;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 16px;
    margin-bottom: 20px;
}

.btn-calculate:hover {
    background-color: #0056b3;
}

.results-container {
    margin-top: 20px;
}

.results-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.result-card {
    padding: 20px;
    background-color: #f8f9fa;
    border-radius: 8px;
    text-align: center;
}

.result-card-large {
    padding: 30px;
    background-color: #e9ecef;
    border-radius: 8px;
    text-align: center;
}

.result-card h4,
.result-card-large h4 {
    margin-top: 0;
    margin-bottom: 10px;
    color: #495057;
}

.result-value {
    font-size: 1.8em;
    font-weight: bold;
    color: #007bff;
}

.result-value-large {
    font-size: 2.5em;
    font-weight: bold;
    color: #28a745;
}

.chart-container {
    height: 400px;
    margin-top: 30px;
}

@media (max-width: 768px) {
    .form-row {
        flex-direction: column;
        gap: 15px;
    }
    
    .form-group {
        min-width: auto;
    }
    
    .tab-nav {
        flex-direction: column;
    }
    
    .tab-btn {
        border-radius: 0;
        border-bottom: 1px solid #ddd;
    }
    
    .tab-btn.active {
        border-radius: 0;
    }
}
</style>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Chart.js chart instance
let projectionChart = null;

function switchTab(tabName) {
    // Hide all tabs
    const tabPanes = document.querySelectorAll('.tab-pane');
    tabPanes.forEach(pane => pane.classList.remove('active'));
    
    // Remove active class from all buttons
    const tabButtons = document.querySelectorAll('.tab-btn');
    tabButtons.forEach(btn => btn.classList.remove('active'));
    
    // Show selected tab
    document.getElementById(tabName).classList.add('active');
    
    // Activate selected button
    event.target.classList.add('active');
}

function calculatePlanner() {
    // Get values from planner tab
    const currentAge = parseInt(document.getElementById('currentAge').value) || 35;
    const retirementAge = parseInt(document.getElementById('retirementAge').value) || 65;
    const lifeExpectancy = parseInt(document.getElementById('lifeExpectancy').value) || 85;
    const currentIncome = parseFloat(document.getElementById('currentIncome').value) || 75000;
    const incomeIncrease = parseFloat(document.getElementById('incomeIncrease').value) || 3;
    const incomeInRetirement = parseFloat(document.getElementById('incomeInRetirement').value) || 80;
    const currentSavings = parseFloat(document.getElementById('currentSavings').value) || 50000;
    const annualContribution = parseFloat(document.getElementById('annualContribution').value) || 10;
    const investmentReturn = parseFloat(document.getElementById('investmentReturn').value) || 7;
    const inflationRate = parseFloat(document.getElementById('inflationRate').value) || 2.5;
    
    const workingYears = retirementAge - currentAge;
    const retirementYears = lifeExpectancy - retirementAge;
    
    // Calculate nest egg needed at retirement
    // Adjust for inflation: future value of income needed in retirement
    const futureIncomeNeeded = currentIncome * Math.pow(1 + inflationRate/100, workingYears) * (incomeInRetirement/100);
    const retirementIncomeNeed = futureIncomeNeeded * retirementYears; // Simplified: assuming constant spending
    
    // More accurate calculation using present value of annuity
    const realReturn = (investmentReturn - inflationRate) / 100;
    const nestEggNeeded = futureIncomeNeeded * ((1 - Math.pow(1 + realReturn, -retirementYears)) / realReturn);
    
    // Calculate projected savings at retirement
    // Future value of current savings
    const futureSavings = currentSavings * Math.pow(1 + investmentReturn/100, workingYears);
    
    // Future value of annual contributions
    const annualContributions = currentIncome * (annualContribution/100);
    let futureContributions = 0;
    
    // Calculate future value considering increasing income
    for (let i = 0; i < workingYears; i++) {
        const yearlyIncome = currentIncome * Math.pow(1 + incomeIncrease/100, i);
        const yearlyContribution = yearlyIncome * (annualContribution/100);
        futureContributions += yearlyContribution * Math.pow(1 + investmentReturn/100, workingYears - 1 - i);
    }
    
    const projectedSavings = futureSavings + futureContributions;
    
    // Calculate gap/surplus
    const gapSurplus = projectedSavings - nestEggNeeded;
    
    // Update results
    document.getElementById('nestEggNeeded').textContent = '$' + nestEggNeeded.toLocaleString(undefined, {maximumFractionDigits: 2});
    document.getElementById('projectedSavings').textContent = '$' + projectedSavings.toLocaleString(undefined, {maximumFractionDigits: 2});
    document.getElementById('gapSurplus').textContent = '$' + gapSurplus.toLocaleString(undefined, {maximumFractionDigits: 2});
    
    // Create/update chart
    createProjectionChart(currentAge, retirementAge, lifeExpectancy, currentSavings, projectedSavings, investmentReturn);
}

function createProjectionChart(currentAge, retirementAge, lifeExpectancy, currentSavings, projectedSavings, investmentReturn) {
    const ctx = document.getElementById('projectionChart').getContext('2d');
    
    // Clear existing chart if exists
    if (projectionChart) {
        projectionChart.destroy();
    }
    
    // Prepare data for chart
    const workingYears = retirementAge - currentAge;
    const retirementYears = lifeExpectancy - retirementAge;
    const totalYears = workingYears + retirementYears;
    
    const labels = [];
    const data = [];
    
    // Starting point
    labels.push(currentAge);
    data.push(currentSavings);
    
    // Working years - accumulate savings
    let currentBalance = currentSavings;
    for (let i = 1; i <= workingYears; i++) {
        const age = currentAge + i;
        // Assuming 10% of salary saved annually (simplified)
        const annualContribution = currentBalance * 0.1; // Simplified assumption
        currentBalance = currentBalance * (1 + investmentReturn/100) + annualContribution;
        labels.push(age);
        data.push(currentBalance);
    }
    
    // Retirement years - deplete savings
    const annualSpending = projectedSavings / (retirementYears * 0.8); // Assuming 80% of retirement lasts retirement period
    for (let i = 1; i <= retirementYears; i++) {
        const age = retirementAge + i;
        currentBalance = currentBalance * (1 + investmentReturn/100) - annualSpending;
        // Don't go below 0
        if (currentBalance < 0) currentBalance = 0;
        labels.push(age);
        data.push(currentBalance);
    }
    
    // Create chart
    projectionChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Projected Savings Balance',
                data: data,
                borderColor: '#007bff',
                backgroundColor: 'rgba(0, 123, 255, 0.1)',
                borderWidth: 2,
                fill: true,
                tension: 0.1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: false,
                    ticks: {
                        callback: function(value) {
                            return '$' + value.toLocaleString();
                        }
                    }
                }
            },
            plugins: {
                title: {
                    display: true,
                    text: 'Retirement Savings Projection'
                }
            }
        }
    });
}

function calculateSavings() {
    const target = parseFloat(document.getElementById('savingsTarget').value) || 1000000;
    const years = parseInt(document.getElementById('savingsYears').value) || 30;
    const current = parseFloat(document.getElementById('savingsCurrent').value) || 0;
    const rate = parseFloat(document.getElementById('savingsRate').value) || 7;
    
    // Calculate future value factor
    const r = rate / 100 / 12; // monthly rate
    const n = years * 12; // months
    
    // Future value of current savings
    const fvCurrent = current * Math.pow(1 + r, n);
    
    // Remaining amount needed
    const remaining = target - fvCurrent;
    
    // Calculate monthly payment needed
    let monthlyPayment = 0;
    if (r > 0) {
        monthlyPayment = remaining * r / (Math.pow(1 + r, n) - 1);
    } else {
        monthlyPayment = remaining / n;
    }
    
    document.getElementById('monthlySavings').textContent = '$' + monthlyPayment.toLocaleString(undefined, {maximumFractionDigits: 2});
}

function calculateWithdrawal() {
    const savings = parseFloat(document.getElementById('withdrawalSavings').value) || 1000000;
    const years = parseInt(document.getElementById('withdrawalYears').value) || 25;
    const rate = parseFloat(document.getElementById('withdrawalRate').value) || 4;
    const inflation = parseFloat(document.getElementById('withdrawalInflation').value) || 2.5;
    
    // Calculate safe withdrawal using real return
    const realRate = (rate - inflation) / 100;
    const n = years * 12; // months
    
    let monthlyWithdrawal = 0;
    if (realRate !== 0) {
        monthlyWithdrawal = savings * realRate / 12 / (1 - Math.pow(1 + realRate / 12, -n));
    } else {
        monthlyWithdrawal = savings / n; // Simple division if no growth
    }
    
    document.getElementById('safeWithdrawal').textContent = '$' + monthlyWithdrawal.toLocaleString(undefined, {maximumFractionDigits: 2});
}

function calculateLongevity() {
    const savings = parseFloat(document.getElementById('longevitySavings').value) || 1000000;
    const monthlyWithdrawal = parseFloat(document.getElementById('longevityWithdrawal').value) || 4000;
    const rate = parseFloat(document.getElementById('longevityRate').value) || 4;
    const inflation = parseFloat(document.getElementById('longevityInflation').value) || 2.5;
    
    // Calculate real monthly rate
    const realRate = (rate - inflation) / 100 / 12;
    
    let years = 0;
    if (realRate !== 0 && monthlyWithdrawal > 0) {
        // Calculate number of periods using logarithmic formula
        const numerator = Math.log(monthlyWithdrawal / (monthlyWithdrawal - savings * realRate));
        const denominator = Math.log(1 + realRate);
        const months = numerator / denominator;
        years = months / 12;
    } else if (monthlyWithdrawal > 0) {
        // Simple calculation if no growth
        const monthlyRate = monthlyWithdrawal;
        const totalMonths = savings / monthlyRate;
        years = totalMonths / 12;
    }
    
    document.getElementById('yearsLast').textContent = years.toFixed(1) + ' years';
}

// Initialize the calculator
document.addEventListener('DOMContentLoaded', function() {
    // Set up tab switching
    const tabButtons = document.querySelectorAll('.tab-btn');
    tabButtons.forEach(button => {
        button.addEventListener('click', function() {
            switchTab(this.textContent.replace(/\s+/g, '').toLowerCase());
        });
    });
    
    // Add event listeners to recalculate when inputs change
    const inputs = document.querySelectorAll('input');
    inputs.forEach(input => {
        input.addEventListener('change', function() {
            const activeTab = document.querySelector('.tab-pane.active').id;
            if (activeTab === 'planner') {
                calculatePlanner();
            } else if (activeTab === 'savings') {
                calculateSavings();
            } else if (activeTab === 'withdrawal') {
                calculateWithdrawal();
            } else if (activeTab === 'longevity') {
                calculateLongevity();
            }
        });
    });
    
    // Calculate planner by default
    calculatePlanner();
});
</script>