<?php
// Budget Planner Calculator - Multi-step Wizard
?>

<div class="budget-planner-container">
    <h1>Budget Planner</h1>
    <p>Use our budget planner to work out what you are spending your money on and identify areas where you can save.</p>
    
    <!-- Multi-step form -->
    <div class="multi-step-wizard">
        <!-- Progress bar -->
        <div class="progress-bar">
            <div class="step active">Income</div>
            <div class="step">Expenses</div>
            <div class="step">Results</div>
        </div>
        
        <!-- Step 1: Income -->
        <div class="step-content active" id="step1">
            <h2>Your Income</h2>
            <div class="input-group">
                <label for="income_wages_self">Wages (Self)</label>
                <div class="input-with-frequency">
                    <input type="number" id="income_wages_self" class="income-input" placeholder="0.00">
                    <select class="frequency-select income-frequency">
                        <option value="weekly">Weekly</option>
                        <option value="fortnightly">Fortnightly</option>
                        <option value="monthly" selected>Monthly</option>
                        <option value="quarterly">Quarterly</option>
                        <option value="yearly">Yearly</option>
                    </select>
                </div>
            </div>
            
            <div class="input-group">
                <label for="income_wages_partner">Wages (Partner)</label>
                <div class="input-with-frequency">
                    <input type="number" id="income_wages_partner" class="income-input" placeholder="0.00">
                    <select class="frequency-select income-frequency">
                        <option value="weekly">Weekly</option>
                        <option value="fortnightly">Fortnightly</option>
                        <option value="monthly" selected>Monthly</option>
                        <option value="quarterly">Quarterly</option>
                        <option value="yearly">Yearly</option>
                    </select>
                </div>
            </div>
            
            <div class="input-group">
                <label for="income_child_benefit">Child Benefit</label>
                <div class="input-with-frequency">
                    <input type="number" id="income_child_benefit" class="income-input" placeholder="0.00">
                    <select class="frequency-select income-frequency">
                        <option value="weekly">Weekly</option>
                        <option value="fortnightly">Fortnightly</option>
                        <option value="monthly" selected>Monthly</option>
                        <option value="quarterly">Quarterly</option>
                        <option value="yearly">Yearly</option>
                    </select>
                </div>
            </div>
            
            <div class="input-group">
                <label for="income_social_welfare">Other Social Welfare</label>
                <div class="input-with-frequency">
                    <input type="number" id="income_social_welfare" class="income-input" placeholder="0.00">
                    <select class="frequency-select income-frequency">
                        <option value="weekly">Weekly</option>
                        <option value="fortnightly">Fortnightly</option>
                        <option value="monthly" selected>Monthly</option>
                        <option value="quarterly">Quarterly</option>
                        <option value="yearly">Yearly</option>
                    </select>
                </div>
            </div>
            
            <div class="input-group">
                <label for="income_non_dependent">Non-dependent Contribution</label>
                <div class="input-with-frequency">
                    <input type="number" id="income_non_dependent" class="income-input" placeholder="0.00">
                    <select class="frequency-select income-frequency">
                        <option value="weekly">Weekly</option>
                        <option value="fortnightly">Fortnightly</option>
                        <option value="monthly" selected>Monthly</option>
                        <option value="quarterly">Quarterly</option>
                        <option value="yearly">Yearly</option>
                    </select>
                </div>
            </div>
            
            <div class="input-group">
                <label for="income_maintenance">Maintenance</label>
                <div class="input-with-frequency">
                    <input type="number" id="income_maintenance" class="income-input" placeholder="0.00">
                    <select class="frequency-select income-frequency">
                        <option value="weekly">Weekly</option>
                        <option value="fortnightly">Fortnightly</option>
                        <option value="monthly" selected>Monthly</option>
                        <option value="quarterly">Quarterly</option>
                        <option value="yearly">Yearly</option>
                    </select>
                </div>
            </div>
            
            <div class="input-group">
                <label for="income_boarders">Income from Boarders/Lodgers</label>
                <div class="input-with-frequency">
                    <input type="number" id="income_boarders" class="income-input" placeholder="0.00">
                    <select class="frequency-select income-frequency">
                        <option value="weekly">Weekly</option>
                        <option value="fortnightly">Fortnightly</option>
                        <option value="monthly" selected>Monthly</option>
                        <option value="quarterly">Quarterly</option>
                        <option value="yearly">Yearly</option>
                    </select>
                </div>
            </div>
            
            <div class="input-group">
                <label for="income_other">Other</label>
                <div class="input-with-frequency">
                    <input type="number" id="income_other" class="income-input" placeholder="0.00">
                    <select class="frequency-select income-frequency">
                        <option value="weekly">Weekly</option>
                        <option value="fortnightly">Fortnightly</option>
                        <option value="monthly" selected>Monthly</option>
                        <option value="quarterly">Quarterly</option>
                        <option value="yearly">Yearly</option>
                    </select>
                </div>
            </div>
            
            <div class="total-row">
                <strong>Total Income: $<span id="total-income">0.00</span></strong>
            </div>
            
            <button type="button" class="btn-next" onclick="nextStep(2)">Next: Expenses</button>
        </div>
        
        <!-- Step 2: Expenses -->
        <div class="step-content" id="step2">
            <h2>Your Expenses</h2>
            <div class="input-group">
                <label for="expense_rent_mortgage">Mortgage/Rent</label>
                <div class="input-with-frequency">
                    <input type="number" id="expense_rent_mortgage" class="expense-input" placeholder="0.00">
                    <select class="frequency-select expense-frequency">
                        <option value="weekly">Weekly</option>
                        <option value="fortnightly">Fortnightly</option>
                        <option value="monthly" selected>Monthly</option>
                        <option value="quarterly">Quarterly</option>
                        <option value="yearly">Yearly</option>
                    </select>
                </div>
            </div>
            
            <div class="input-group">
                <label for="expense_home_insurance">Home Insurance</label>
                <div class="input-with-frequency">
                    <input type="number" id="expense_home_insurance" class="expense-input" placeholder="0.00">
                    <select class="frequency-select expense-frequency">
                        <option value="weekly">Weekly</option>
                        <option value="fortnightly">Fortnightly</option>
                        <option value="monthly" selected>Monthly</option>
                        <option value="quarterly">Quarterly</option>
                        <option value="yearly">Yearly</option>
                    </select>
                </div>
            </div>
            
            <div class="input-group">
                <label for="expense_utilities">Electricity/Gas</label>
                <div class="input-with-frequency">
                    <input type="number" id="expense_utilities" class="expense-input" placeholder="0.00">
                    <select class="frequency-select expense-frequency">
                        <option value="weekly">Weekly</option>
                        <option value="fortnightly">Fortnightly</option>
                        <option value="monthly" selected>Monthly</option>
                        <option value="quarterly">Quarterly</option>
                        <option value="yearly">Yearly</option>
                    </select>
                </div>
            </div>
            
            <div class="input-group">
                <label for="expense_phone_internet">Phone/Internet</label>
                <div class="input-with-frequency">
                    <input type="number" id="expense_phone_internet" class="expense-input" placeholder="0.00">
                    <select class="frequency-select expense-frequency">
                        <option value="weekly">Weekly</option>
                        <option value="fortnightly">Fortnightly</option>
                        <option value="monthly" selected>Monthly</option>
                        <option value="quarterly">Quarterly</option>
                        <option value="yearly">Yearly</option>
                    </select>
                </div>
            </div>
            
            <div class="input-group">
                <label for="expense_groceries">Groceries</label>
                <div class="input-with-frequency">
                    <input type="number" id="expense_groceries" class="expense-input" placeholder="0.00">
                    <select class="frequency-select expense-frequency">
                        <option value="weekly">Weekly</option>
                        <option value="fortnightly">Fortnightly</option>
                        <option value="monthly" selected>Monthly</option>
                        <option value="quarterly">Quarterly</option>
                        <option value="yearly">Yearly</option>
                    </select>
                </div>
            </div>
            
            <div class="input-group">
                <label for="expense_eating_out">Eating Out</label>
                <div class="input-with-frequency">
                    <input type="number" id="expense_eating_out" class="expense-input" placeholder="0.00">
                    <select class="frequency-select expense-frequency">
                        <option value="weekly">Weekly</option>
                        <option value="fortnightly">Fortnightly</option>
                        <option value="monthly" selected>Monthly</option>
                        <option value="quarterly">Quarterly</option>
                        <option value="yearly">Yearly</option>
                    </select>
                </div>
            </div>
            
            <div class="input-group">
                <label for="expense_car_loan">Car Loan</label>
                <div class="input-with-frequency">
                    <input type="number" id="expense_car_loan" class="expense-input" placeholder="0.00">
                    <select class="frequency-select expense-frequency">
                        <option value="weekly">Weekly</option>
                        <option value="fortnightly">Fortnightly</option>
                        <option value="monthly" selected>Monthly</option>
                        <option value="quarterly">Quarterly</option>
                        <option value="yearly">Yearly</option>
                    </select>
                </div>
            </div>
            
            <div class="input-group">
                <label for="expense_fuel_transport">Fuel/Transport</label>
                <div class="input-with-frequency">
                    <input type="number" id="expense_fuel_transport" class="expense-input" placeholder="0.00">
                    <select class="frequency-select expense-frequency">
                        <option value="weekly">Weekly</option>
                        <option value="fortnightly">Fortnightly</option>
                        <option value="monthly" selected>Monthly</option>
                        <option value="quarterly">Quarterly</option>
                        <option value="yearly">Yearly</option>
                    </select>
                </div>
            </div>
            
            <div class="input-group">
                <label for="expense_medical">Medical</label>
                <div class="input-with-frequency">
                    <input type="number" id="expense_medical" class="expense-input" placeholder="0.00">
                    <select class="frequency-select expense-frequency">
                        <option value="weekly">Weekly</option>
                        <option value="fortnightly">Fortnightly</option>
                        <option value="monthly" selected>Monthly</option>
                        <option value="quarterly">Quarterly</option>
                        <option value="yearly">Yearly</option>
                    </select>
                </div>
            </div>
            
            <div class="input-group">
                <label for="expense_loans_credit_cards">Loans/Credit Cards</label>
                <div class="input-with-frequency">
                    <input type="number" id="expense_loans_credit_cards" class="expense-input" placeholder="0.00">
                    <select class="frequency-select expense-frequency">
                        <option value="weekly">Weekly</option>
                        <option value="fortnightly">Fortnightly</option>
                        <option value="monthly" selected>Monthly</option>
                        <option value="quarterly">Quarterly</option>
                        <option value="yearly">Yearly</option>
                    </select>
                </div>
            </div>
            
            <div class="total-row">
                <strong>Total Expenses: $<span id="total-expenses">0.00</span></strong>
            </div>
            
            <button type="button" class="btn-prev" onclick="prevStep(1)">Previous</button>
            <button type="button" class="btn-next" onclick="nextStep(3)">Next: Results</button>
        </div>
        
        <!-- Step 3: Results -->
        <div class="step-content" id="step3">
            <h2>Budget Summary</h2>
            
            <div class="results-summary">
                <div class="result-item">
                    <span>Total Income:</span>
                    <span id="result-total-income">$0.00</span>
                </div>
                <div class="result-item">
                    <span>Total Expenses:</span>
                    <span id="result-total-expenses">$0.00</span>
                </div>
                <div class="result-item net-result">
                    <span>Net Disposable Income:</span>
                    <span id="net-disposable-income" class="positive">$0.00</span>
                </div>
            </div>
            
            <div class="chart-container">
                <h3>Expense Breakdown</h3>
                <canvas id="expense-chart" width="400" height="200"></canvas>
            </div>
            
            <div class="chart-container">
                <h3>Income vs Expenses</h3>
                <canvas id="income-expense-chart" width="400" height="200"></canvas>
            </div>
            
            <div class="visual-placeholder">
                <img src="" alt="Image of household budget pie chart" style="width: 100%; max-width: 500px;">
            </div>
            
            <div class="tips-section">
                <h3>Tips to Save Money</h3>
                <ul>
                    <li>Track your expenses regularly to identify unnecessary spending</li>
                    <li>Create an emergency fund equivalent to 3-6 months of expenses</li>
                    <li>Automate savings to make it easier to stick to your budget</li>
                    <li>Review subscriptions and memberships monthly</li>
                </ul>
                
                <div class="visual-placeholder">
                    <img src="" alt="Image of money saving jar concept" style="width: 100%; max-width: 300px;">
                </div>
            </div>
            
            <button type="button" class="btn-prev" onclick="prevStep(2)">Previous</button>
            <button type="button" class="btn-reset" onclick="resetForm()">Reset</button>
        </div>
    </div>
</div>

<style>
.budget-planner-container {
    max-width: 800px;
    margin: 0 auto;
    padding: 20px;
    font-family: Arial, sans-serif;
}

.budget-planner-container h1 {
    color: #333;
    text-align: center;
    margin-bottom: 10px;
}

.progress-bar {
    display: flex;
    justify-content: space-between;
    margin-bottom: 30px;
    position: relative;
}

.progress-bar::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 0;
    right: 0;
    height: 2px;
    background: #ddd;
    z-index: 1;
}

.progress-bar .step {
    width: 30px;
    height: 30px;
    border-radius: 50%;
    background: #ddd;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: bold;
    position: relative;
    z-index: 2;
    margin: 0 10px;
}

.progress-bar .step.active {
    background: #007bff;
}

.progress-bar .step:nth-child(1):before {
    content: '1';
}

.progress-bar .step:nth-child(2):before {
    content: '2';
}

.progress-bar .step:nth-child(3):before {
    content: '3';
}

.step-content {
    display: none;
}

.step-content.active {
    display: block;
}

.input-group {
    margin-bottom: 15px;
}

.input-group label {
    display: block;
    margin-bottom: 5px;
    font-weight: bold;
}

.input-with-frequency {
    display: flex;
    gap: 10px;
}

.input-with-frequency input,
.input-with-frequency select {
    padding: 8px;
    border: 1px solid #ccc;
    border-radius: 4px;
    font-size: 14px;
}

.input-with-frequency input {
    flex: 1;
}

.total-row {
    background: #f8f9fa;
    padding: 10px;
    border-radius: 4px;
    margin: 15px 0;
    text-align: right;
    font-weight: bold;
    border-left: 4px solid #007bff;
}

.results-summary {
    background: #f8f9fa;
    padding: 15px;
    border-radius: 4px;
    margin-bottom: 20px;
}

.result-item {
    display: flex;
    justify-content: space-between;
    margin-bottom: 10px;
    padding-bottom: 10px;
    border-bottom: 1px solid #eee;
}

.result-item:last-child {
    margin-bottom: 0;
    border-bottom: none;
}

.net-result {
    font-size: 18px;
    font-weight: bold;
}

.positive {
    color: green;
}

.negative {
    color: red;
}

.chart-container {
    margin: 20px 0;
}

.visual-placeholder {
    margin: 20px 0;
    text-align: center;
}

.tips-section {
    margin-top: 30px;
    padding-top: 20px;
    border-top: 1px solid #eee;
}

.tips-section ul {
    padding-left: 20px;
}

.btn-next, .btn-prev, .btn-reset {
    padding: 10px 20px;
    margin: 10px 5px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 14px;
}

.btn-next {
    background: #007bff;
    color: white;
}

.btn-prev {
    background: #6c757d;
    color: white;
}

.btn-reset {
    background: #28a745;
    color: white;
}

.btn-next:hover, .btn-prev:hover, .btn-reset:hover {
    opacity: 0.9;
}

@media (max-width: 600px) {
    .input-with-frequency {
        flex-direction: column;
    }
    
    .progress-bar {
        font-size: 12px;
    }
}
</style>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Frequency conversion factors to monthly
const frequencyFactors = {
    weekly: 52 / 12,
    fortnightly: 26 / 12,
    monthly: 1,
    quarterly: 1/3,
    yearly: 1/12
};

// DOM Elements
const incomeInputs = document.querySelectorAll('.income-input');
const expenseInputs = document.querySelectorAll('.expense-input');
const incomeFrequencies = document.querySelectorAll('.income-frequency');
const expenseFrequencies = document.querySelectorAll('.expense-frequency');

// Initialize Chart.js instances
let expenseChart, incomeExpenseChart;

// Initialize event listeners
document.addEventListener('DOMContentLoaded', function() {
    // Add event listeners to income inputs and frequencies
    incomeInputs.forEach(input => {
        input.addEventListener('input', calculateTotals);
    });
    
    incomeFrequencies.forEach(select => {
        select.addEventListener('change', calculateTotals);
    });
    
    // Add event listeners to expense inputs and frequencies
    expenseInputs.forEach(input => {
        input.addEventListener('input', calculateTotals);
    });
    
    expenseFrequencies.forEach(select => {
        select.addEventListener('change', calculateTotals);
    });
    
    // Initial calculation
    calculateTotals();
});

// Calculate normalized totals
function calculateTotals() {
    // Calculate total income
    let totalIncome = 0;
    incomeInputs.forEach((input, index) => {
        const value = parseFloat(input.value) || 0;
        const frequencySelect = incomeFrequencies[index];
        const frequency = frequencySelect ? frequencySelect.value : 'monthly';
        const factor = frequencyFactors[frequency] || 1;
        totalIncome += value * factor;
    });
    
    // Calculate total expenses
    let totalExpenses = 0;
    expenseInputs.forEach((input, index) => {
        const value = parseFloat(input.value) || 0;
        const frequencySelect = expenseFrequencies[index];
        const frequency = frequencySelect ? frequencySelect.value : 'monthly';
        const factor = frequencyFactors[frequency] || 1;
        totalExpenses += value * factor;
    });
    
    // Update displays
    document.getElementById('total-income').textContent = totalIncome.toFixed(2);
    document.getElementById('total-expenses').textContent = totalExpenses.toFixed(2);
    
    // Update results section
    document.getElementById('result-total-income').textContent = '$' + totalIncome.toFixed(2);
    document.getElementById('result-total-expenses').textContent = '$' + totalExpenses.toFixed(2);
    
    // Calculate net disposable income
    const netDisposable = totalIncome - totalExpenses;
    const netElement = document.getElementById('net-disposable-income');
    netElement.textContent = '$' + netDisposable.toFixed(2);
    netElement.className = netDisposable >= 0 ? 'positive' : 'negative';
    
    // Update charts
    updateCharts(totalIncome, totalExpenses);
}

// Update charts with current data
function updateCharts(totalIncome, totalExpenses) {
    // Prepare expense chart data
    const expenseCategories = ['Mortgage/Rent', 'Home Insurance', 'Utilities', 'Phone/Internet', 'Groceries', 'Eating Out', 'Car Loan', 'Transport', 'Medical', 'Loans/Credit Cards'];
    const expenseValues = [];
    
    expenseInputs.forEach((input, index) => {
        const value = parseFloat(input.value) || 0;
        const frequencySelect = expenseFrequencies[index];
        const frequency = frequencySelect ? frequencySelect.value : 'monthly';
        const factor = frequencyFactors[frequency] || 1;
        expenseValues.push(value * factor);
    });
    
    // Destroy existing charts if they exist
    if (expenseChart) {
        expenseChart.destroy();
    }
    if (incomeExpenseChart) {
        incomeExpenseChart.destroy();
    }
    
    // Create expense breakdown pie chart
    const expenseCtx = document.getElementById('expense-chart').getContext('2d');
    expenseChart = new Chart(expenseCtx, {
        type: 'pie',
        data: {
            labels: expenseCategories.filter((_, i) => expenseValues[i] > 0),
            datasets: [{
                data: expenseValues.filter(val => val > 0),
                backgroundColor: [
                    '#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF',
                    '#FF9F40', '#FF6384', '#C9CBCF', '#4BC0C0', '#FF6384'
                ]
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
    
    // Create income vs expenses bar chart
    const incomeExpenseCtx = document.getElementById('income-expense-chart').getContext('2d');
    incomeExpenseChart = new Chart(incomeExpenseCtx, {
        type: 'bar',
        data: {
            labels: ['Income', 'Expenses'],
            datasets: [{
                label: 'Amount ($)',
                data: [totalIncome, totalExpenses],
                backgroundColor: ['#36A2EB', '#FF6384']
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
}

// Multi-step navigation functions
function nextStep(step) {
    // Hide current step
    document.querySelector(`#step${getCurrentStep()}`).classList.remove('active');
    document.querySelector('.step:nth-child(' + getCurrentStep() + ')').classList.remove('active');
    
    // Show next step
    document.querySelector(`#step${step}`).classList.add('active');
    document.querySelector('.step:nth-child(' + step + ')').classList.add('active');
}

function prevStep(step) {
    // Hide current step
    document.querySelector(`#step${getCurrentStep()}`).classList.remove('active');
    document.querySelector('.step:nth-child(' + getCurrentStep() + ')').classList.remove('active');
    
    // Show previous step
    document.querySelector(`#step${step}`).classList.add('active');
    document.querySelector('.step:nth-child(' + step + ')').classList.add('active');
}

function getCurrentStep() {
    const activeStep = document.querySelector('.step-content.active');
    if (activeStep.id === 'step1') return 1;
    if (activeStep.id === 'step2') return 2;
    if (activeStep.id === 'step3') return 3;
    return 1;
}

// Reset form function
function resetForm() {
    // Reset all inputs
    document.querySelectorAll('input[type="number"]').forEach(input => {
        input.value = '';
    });
    
    // Reset all selects to default
    document.querySelectorAll('select').forEach(select => {
        select.selectedIndex = 2; // Monthly option
    });
    
    // Recalculate totals
    calculateTotals();
    
    // Go back to first step
    document.querySelectorAll('.step-content').forEach(content => {
        content.classList.remove('active');
    });
    document.querySelectorAll('.progress-bar .step').forEach(step => {
        step.classList.remove('active');
    });
    
    document.getElementById('step1').classList.add('active');
    document.querySelector('.progress-bar .step:nth-child(1)').classList.add('active');
}
</script>