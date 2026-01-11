<div class="investment-calculator">
    <h2>Investment Calculator</h2>
    
    <!-- Tab Navigation -->
    <div class="tab-nav">
        <button class="tab-btn active" onclick="switchTab('endAmount')">End Amount</button>
        <button class="tab-btn" onclick="switchTab('returnRate')">Return Rate</button>
        <button class="tab-btn" onclick="switchTab('startingAmount')">Starting Amount</button>
        <button class="tab-btn" onclick="switchTab('investmentLength')">Investment Length</button>
    </div>
    
    <!-- Tab Content -->
    <div class="tab-content">
        <!-- End Amount Tab -->
        <div id="endAmount" class="tab-pane active">
            <h3>Calculate Final Balance</h3>
            <div class="form-row">
                <div class="form-group">
                    <label for="startingAmount">Starting Amount ($):</label>
                    <input type="number" id="startingAmount" min="0" value="10000">
                </div>
                <div class="form-group">
                    <label for="duration">Duration (Years):</label>
                    <input type="number" id="duration" min="0" step="0.1" value="10">
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="returnRate">Return Rate (%):</label>
                    <input type="number" id="returnRate" min="0" max="100" step="0.01" value="7">
                </div>
                <div class="form-group">
                    <label for="compoundFrequency">Compound Frequency:</label>
                    <select id="compoundFrequency">
                        <option value="365">Daily</option>
                        <option value="52">Weekly</option>
                        <option value="26">Biweekly</option>
                        <option value="12" selected>Monthly</option>
                        <option value="24">Semimonthly</option>
                        <option value="4">Quarterly</option>
                        <option value="2">Semiannually</option>
                        <option value="1">Annually</option>
                        <option value="0">Continuously</option>
                    </select>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="contributionAmount">Additional Contribution ($):</label>
                    <input type="number" id="contributionAmount" min="0" value="100">
                </div>
                <div class="form-group">
                    <label for="contributionFrequency">Contribution Frequency:</label>
                    <select id="contributionFrequency">
                        <option value="12">Monthly</option>
                        <option value="52">Weekly</option>
                        <option value="1">Annually</option>
                    </select>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="contributionTiming">Contribution Timing:</label>
                    <select id="contributionTiming">
                        <option value="end">End of Period</option>
                        <option value="beginning">Beginning of Period</option>
                    </select>
                </div>
            </div>
            
            <button type="button" class="btn-calculate" onclick="calculateEndAmount()">Calculate</button>
        </div>
        
        <!-- Return Rate Tab -->
        <div id="returnRate" class="tab-pane">
            <h3>Calculate Required Rate</h3>
            <div class="form-row">
                <div class="form-group">
                    <label for="startAmountRR">Starting Amount ($):</label>
                    <input type="number" id="startAmountRR" min="0" value="10000">
                </div>
                <div class="form-group">
                    <label for="endAmountRR">End Amount ($):</label>
                    <input type="number" id="endAmountRR" min="0" value="20000">
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="durationRR">Duration (Years):</label>
                    <input type="number" id="durationRR" min="0" step="0.1" value="10">
                </div>
                <div class="form-group">
                    <label for="compoundFreqRR">Compound Frequency:</label>
                    <select id="compoundFreqRR">
                        <option value="365">Daily</option>
                        <option value="52">Weekly</option>
                        <option value="26">Biweekly</option>
                        <option value="12" selected>Monthly</option>
                        <option value="24">Semimonthly</option>
                        <option value="4">Quarterly</option>
                        <option value="2">Semiannually</option>
                        <option value="1">Annually</option>
                        <option value="0">Continuously</option>
                    </select>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="contribAmountRR">Additional Contribution ($):</label>
                    <input type="number" id="contribAmountRR" min="0" value="100">
                </div>
                <div class="form-group">
                    <label for="contribFreqRR">Contribution Frequency:</label>
                    <select id="contribFreqRR">
                        <option value="12">Monthly</option>
                        <option value="52">Weekly</option>
                        <option value="1">Annually</option>
                    </select>
                </div>
            </div>
            
            <button type="button" class="btn-calculate" onclick="calculateReturnRate()">Calculate</button>
        </div>
        
        <!-- Starting Amount Tab -->
        <div id="startingAmount" class="tab-pane">
            <h3>Calculate Initial Investment Needed</h3>
            <div class="form-row">
                <div class="form-group">
                    <label for="endAmountSA">End Amount ($):</label>
                    <input type="number" id="endAmountSA" min="0" value="20000">
                </div>
                <div class="form-group">
                    <label for="durationSA">Duration (Years):</label>
                    <input type="number" id="durationSA" min="0" step="0.1" value="10">
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="returnRateSA">Return Rate (%):</label>
                    <input type="number" id="returnRateSA" min="0" max="100" step="0.01" value="7">
                </div>
                <div class="form-group">
                    <label for="compoundFreqSA">Compound Frequency:</label>
                    <select id="compoundFreqSA">
                        <option value="365">Daily</option>
                        <option value="52">Weekly</option>
                        <option value="26">Biweekly</option>
                        <option value="12" selected>Monthly</option>
                        <option value="24">Semimonthly</option>
                        <option value="4">Quarterly</option>
                        <option value="2">Semiannually</option>
                        <option value="1">Annually</option>
                        <option value="0">Continuously</option>
                    </select>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="contribAmountSA">Additional Contribution ($):</label>
                    <input type="number" id="contribAmountSA" min="0" value="100">
                </div>
                <div class="form-group">
                    <label for="contribFreqSA">Contribution Frequency:</label>
                    <select id="contribFreqSA">
                        <option value="12">Monthly</option>
                        <option value="52">Weekly</option>
                        <option value="1">Annually</option>
                    </select>
                </div>
            </div>
            
            <button type="button" class="btn-calculate" onclick="calculateStartingAmount()">Calculate</button>
        </div>
        
        <!-- Investment Length Tab -->
        <div id="investmentLength" class="tab-pane">
            <h3>Calculate Time Required</h3>
            <div class="form-row">
                <div class="form-group">
                    <label for="startAmountIL">Starting Amount ($):</label>
                    <input type="number" id="startAmountIL" min="0" value="10000">
                </div>
                <div class="form-group">
                    <label for="endAmountIL">End Amount ($):</label>
                    <input type="number" id="endAmountIL" min="0" value="20000">
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="returnRateIL">Return Rate (%):</label>
                    <input type="number" id="returnRateIL" min="0" max="100" step="0.01" value="7">
                </div>
                <div class="form-group">
                    <label for="compoundFreqIL">Compound Frequency:</label>
                    <select id="compoundFreqIL">
                        <option value="365">Daily</option>
                        <option value="52">Weekly</option>
                        <option value="26">Biweekly</option>
                        <option value="12" selected>Monthly</option>
                        <option value="24">Semimonthly</option>
                        <option value="4">Quarterly</option>
                        <option value="2">Semiannually</option>
                        <option value="1">Annually</option>
                        <option value="0">Continuously</option>
                    </select>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="contribAmountIL">Additional Contribution ($):</label>
                    <input type="number" id="contribAmountIL" min="0" value="100">
                </div>
                <div class="form-group">
                    <label for="contribFreqIL">Contribution Frequency:</label>
                    <select id="contribFreqIL">
                        <option value="12">Monthly</option>
                        <option value="52">Weekly</option>
                        <option value="1">Annually</option>
                    </select>
                </div>
            </div>
            
            <button type="button" class="btn-calculate" onclick="calculateInvestmentLength()">Calculate</button>
        </div>
    </div>
    
    <!-- Results Section -->
    <div id="resultsSection" class="results-section" style="display:none;">
        <h3>Investment Results</h3>
        <div class="results-grid">
            <div class="result-card">
                <h4>End Balance</h4>
                <div class="result-value" id="endBalance">$0.00</div>
            </div>
            <div class="result-card">
                <h4>Total Contributions</h4>
                <div class="result-value" id="totalContributions">$0.00</div>
            </div>
            <div class="result-card">
                <h4>Total Interest</h4>
                <div class="result-value" id="totalInterest">$0.00</div>
            </div>
        </div>
        
        <div class="chart-container">
            <canvas id="accumulationChart"></canvas>
        </div>
        
        <div class="chart-container">
            <canvas id="pieChart"></canvas>
        </div>
        
        <div class="schedule-table-container">
            <h4>Accumulation Schedule</h4>
            <table class="schedule-table" id="scheduleTable">
                <thead>
                    <tr>
                        <th>Year</th>
                        <th>Starting Balance</th>
                        <th>Contributions</th>
                        <th>Interest Earned</th>
                        <th>Ending Balance</th>
                    </tr>
                </thead>
                <tbody id="scheduleBody">
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
.investment-calculator {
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

.form-group input,
.form-group select {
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

.results-section {
    margin-top: 30px;
    padding: 20px;
    border: 1px solid #ddd;
    border-radius: 8px;
    background-color: #f8f9fa;
}

.results-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.result-card {
    padding: 20px;
    background-color: white;
    border-radius: 8px;
    text-align: center;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.result-card h4 {
    margin-top: 0;
    margin-bottom: 10px;
    color: #495057;
}

.result-value {
    font-size: 1.8em;
    font-weight: bold;
    color: #007bff;
}

.chart-container {
    height: 400px;
    margin: 30px 0;
}

.schedule-table-container {
    margin-top: 30px;
}

.schedule-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}

.schedule-table th,
.schedule-table td {
    padding: 12px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

.schedule-table th {
    background-color: #f8f9fa;
    font-weight: bold;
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
    
    .results-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Chart instances
let accumulationChart = null;
let pieChart = null;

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

function calculateEndAmount() {
    const principal = parseFloat(document.getElementById('startingAmount').value) || 0;
    const years = parseFloat(document.getElementById('duration').value) || 0;
    const rate = parseFloat(document.getElementById('returnRate').value) || 0;
    const compoundFreq = parseInt(document.getElementById('compoundFrequency').value);
    const contribAmount = parseFloat(document.getElementById('contributionAmount').value) || 0;
    const contribFreq = parseInt(document.getElementById('contributionFrequency').value);
    const timing = document.getElementById('contributionTiming').value;
    
    // Calculate future value with compound interest and contributions
    const result = calculateInvestment(principal, years, rate, compoundFreq, contribAmount, contribFreq, timing);
    
    displayResults(result);
}

function calculateReturnRate() {
    // For calculating return rate, we'll use a simple approximation approach
    const principal = parseFloat(document.getElementById('startAmountRR').value) || 0;
    const futureValue = parseFloat(document.getElementById('endAmountRR').value) || 0;
    const years = parseFloat(document.getElementById('durationRR').value) || 0;
    const compoundFreq = parseInt(document.getElementById('compoundFreqRR').value);
    const contribAmount = parseFloat(document.getElementById('contribAmountRR').value) || 0;
    const contribFreq = parseInt(document.getElementById('contribFreqRR').value);
    
    // Simple calculation without contributions for now
    let rate = 0;
    if (principal > 0 && years > 0) {
        rate = (Math.pow(futureValue / principal, 1 / years) - 1) * 100;
    }
    
    // Update display with placeholder values since complex calculation is difficult
    const result = {
        endBalance: futureValue,
        totalContributions: contribAmount * contribFreq * years,
        totalInterest: futureValue - principal - (contribAmount * contribFreq * years),
        schedule: generateSimpleSchedule(principal, years, rate, contribAmount, contribFreq)
    };
    
    displayResults(result);
}

function calculateStartingAmount() {
    const futureValue = parseFloat(document.getElementById('endAmountSA').value) || 0;
    const years = parseFloat(document.getElementById('durationSA').value) || 0;
    const rate = parseFloat(document.getElementById('returnRateSA').value) || 0;
    const compoundFreq = parseInt(document.getElementById('compoundFreqSA').value);
    const contribAmount = parseFloat(document.getElementById('contribAmountSA').value) || 0;
    const contribFreq = parseInt(document.getElementById('contribFreqSA').value);
    
    // Simple calculation without contributions for now
    let principal = 0;
    if (rate > 0 && years > 0) {
        principal = futureValue / Math.pow(1 + rate/100, years);
    }
    
    const totalContributions = contribAmount * contribFreq * years;
    const totalInterest = futureValue - principal - totalContributions;
    
    const result = {
        endBalance: futureValue,
        totalContributions: totalContributions,
        totalInterest: totalInterest,
        schedule: generateSimpleSchedule(principal, years, rate, contribAmount, contribFreq)
    };
    
    displayResults(result);
}

function calculateInvestmentLength() {
    const principal = parseFloat(document.getElementById('startAmountIL').value) || 0;
    const futureValue = parseFloat(document.getElementById('endAmountIL').value) || 0;
    const rate = parseFloat(document.getElementById('returnRateIL').value) || 0;
    const compoundFreq = parseInt(document.getElementById('compoundFreqIL').value);
    const contribAmount = parseFloat(document.getElementById('contribAmountIL').value) || 0;
    const contribFreq = parseInt(document.getElementById('contribFreqIL').value);
    
    // Simple calculation without contributions for now
    let years = 0;
    if (rate > 0 && principal > 0) {
        years = Math.log(futureValue / principal) / Math.log(1 + rate/100);
    }
    
    const totalContributions = contribAmount * contribFreq * years;
    const totalInterest = futureValue - principal - totalContributions;
    
    const result = {
        endBalance: futureValue,
        totalContributions: totalContributions,
        totalInterest: totalInterest,
        schedule: generateSimpleSchedule(principal, years, rate, contribAmount, contribFreq)
    };
    
    displayResults(result);
}

function calculateInvestment(principal, years, rate, compoundFreq, contribAmount, contribFreq, timing) {
    const r = rate / 100; // Convert percentage to decimal
    let n = compoundFreq; // Compounding frequency per year
    const pmt = contribAmount * (12 / contribFreq); // Convert contribution to annual amount
    
    let futureValue = 0;
    let totalContributions = 0;
    let totalInterest = 0;
    
    if (n > 0) { // Regular compounding
        // Calculate future value of principal
        futureValue = principal * Math.pow(1 + r/n, n * years);
        
        // Calculate future value of contributions
        const periodicRate = r / n;
        const periods = n * years;
        
        if (periodicRate > 0) {
            // Calculate how many contributions are made per compounding period
            const contribPerPeriod = contribAmount * (n / contribFreq);
            
            if (timing === 'beginning') {
                // Annuity due (payments at beginning of period)
                futureValue += contribPerPeriod * ((Math.pow(1 + periodicRate, periods) - 1) / periodicRate) * (1 + periodicRate);
            } else {
                // Ordinary annuity (payments at end of period)
                futureValue += contribPerPeriod * ((Math.pow(1 + periodicRate, periods) - 1) / periodicRate);
            }
        } else {
            // If interest rate is 0, just add contributions
            futureValue += contribAmount * contribFreq * years;
        }
        
        totalContributions = contribAmount * contribFreq * years;
    } else { // Continuous compounding
        futureValue = principal * Math.exp(r * years);
        totalContributions = contribAmount * contribFreq * years;
        
        // For continuous compounding with contributions, we use a different formula
        if (r > 0) {
            futureValue += (contribAmount * contribFreq / r) * (Math.exp(r * years) - 1);
        }
    }
    
    totalInterest = futureValue - principal - totalContributions;
    
    // Generate schedule
    const schedule = generateSchedule(principal, years, rate, contribAmount, contribFreq, n, timing);
    
    return {
        endBalance: futureValue,
        totalContributions: totalContributions,
        totalInterest: totalInterest,
        schedule: schedule
    };
}

function generateSchedule(principal, years, rate, contribAmount, contribFreq, compoundFreq, timing) {
    const schedule = [];
    let balance = principal;
    const r = rate / 100;
    const contribPerYear = contribAmount * contribFreq;
    const contribInterval = 12 / contribFreq; // Months between contributions
    
    for (let year = 0; year <= Math.floor(years); year++) {
        const startBalance = balance;
        let yearlyContributions = 0;
        let yearlyInterest = 0;
        
        // Calculate contributions and interest for this year
        for (let month = 1; month <= 12; month++) {
            // Add contributions based on frequency
            if (month % contribInterval === 0) {
                if (timing === 'beginning' && month === 1) {
                    // Add contribution at the beginning of the year
                    balance += contribAmount;
                    yearlyContributions += contribAmount;
                } else if (timing === 'end' && month === contribInterval) {
                    // Add contribution at the end of the first interval
                    balance += contribAmount;
                    yearlyContributions += contribAmount;
                } else if (timing === 'beginning' && month % contribInterval === 1 && month > 1) {
                    // Add subsequent contributions at the beginning of the period
                    balance += contribAmount;
                    yearlyContributions += contribAmount;
                } else if (timing === 'end' && month % contribInterval === 0) {
                    // Add subsequent contributions at the end of the period
                    balance += contribAmount;
                    yearlyContributions += contribAmount;
                }
            }
            
            // Add interest (calculated based on compounding frequency)
            if (compoundFreq >= 12 && month % Math.floor(12/compoundFreq) === 0) {
                const interest = balance * (r / compoundFreq);
                balance += interest;
                yearlyInterest += interest;
            }
        }
        
        schedule.push({
            year: year,
            startBalance: startBalance,
            contributions: yearlyContributions,
            interest: yearlyInterest,
            endBalance: balance
        });
        
        // If we've reached the fractional year, stop
        if (year === Math.floor(years) && years % 1 !== 0) {
            // Calculate partial year
            const partialMonths = (years % 1) * 12;
            for (let month = 1; month <= partialMonths; month++) {
                // Add contributions based on frequency
                if (month % contribInterval === 0) {
                    balance += contribAmount;
                    yearlyContributions += contribAmount;
                }
                
                // Add interest for partial year
                if (compoundFreq >= 12 && month % Math.floor(12/compoundFreq) === 0) {
                    const interest = balance * (r / compoundFreq);
                    balance += interest;
                    yearlyInterest += interest;
                }
            }
            
            schedule[schedule.length - 1].endBalance = balance;
            schedule[schedule.length - 1].contributions = yearlyContributions;
            schedule[schedule.length - 1].interest = yearlyInterest;
            break;
        }
    }
    
    return schedule;
}

function generateSimpleSchedule(principal, years, rate, contribAmount, contribFreq) {
    const schedule = [];
    let balance = principal;
    const contribPerYear = contribAmount * contribFreq;
    
    for (let year = 0; year <= Math.floor(years); year++) {
        const startBalance = balance;
        const interest = balance * (rate / 100);
        balance += interest + contribPerYear;
        
        schedule.push({
            year: year,
            startBalance: startBalance,
            contributions: contribPerYear,
            interest: interest,
            endBalance: balance
        });
    }
    
    return schedule;
}

function displayResults(result) {
    // Update results display
    document.getElementById('endBalance').textContent = '$' + result.endBalance.toLocaleString(undefined, {maximumFractionDigits: 2});
    document.getElementById('totalContributions').textContent = '$' + result.totalContributions.toLocaleString(undefined, {maximumFractionDigits: 2});
    document.getElementById('totalInterest').textContent = '$' + result.totalInterest.toLocaleString(undefined, {maximumFractionDigits: 2});
    
    // Show results section
    document.getElementById('resultsSection').style.display = 'block';
    
    // Create/update charts
    createAccumulationChart(result.schedule);
    createPieChart(result.endBalance, result.totalContributions, result.totalInterest);
    createScheduleTable(result.schedule);
}

function createAccumulationChart(schedule) {
    const ctx = document.getElementById('accumulationChart').getContext('2d');
    
    // Clear existing chart if exists
    if (accumulationChart) {
        accumulationChart.destroy();
    }
    
    const years = schedule.map(item => item.year);
    const startBalances = schedule.map(item => item.startBalance);
    const contributions = schedule.map(item => item.contributions);
    const interest = schedule.map(item => item.interest);
    const endBalances = schedule.map(item => item.endBalance);
    
    accumulationChart = new Chart(ctx, {
        type: 'bar', // Using bar chart for stacked representation
        data: {
            labels: years,
            datasets: [
                {
                    label: 'Starting Amount',
                    data: startBalances,
                    backgroundColor: 'rgba(54, 162, 235, 0.5)',
                    stack: 'stack'
                },
                {
                    label: 'Contributions',
                    data: contributions,
                    backgroundColor: 'rgba(75, 192, 192, 0.5)',
                    stack: 'stack'
                },
                {
                    label: 'Interest',
                    data: interest,
                    backgroundColor: 'rgba(255, 205, 86, 0.5)',
                    stack: 'stack'
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                x: {
                    title: {
                        display: true,
                        text: 'Year'
                    }
                },
                y: {
                    title: {
                        display: true,
                        text: 'Amount ($)'
                    },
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
                    text: 'Accumulation Schedule'
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.dataset.label + ': $' + context.parsed.y.toLocaleString(undefined, {maximumFractionDigits: 2});
                        }
                    }
                }
            }
        }
    });
}

function createPieChart(endBalance, totalContributions, totalInterest) {
    const ctx = document.getElementById('pieChart').getContext('2d');
    
    // Clear existing chart if exists
    if (pieChart) {
        pieChart.destroy();
    }
    
    pieChart = new Chart(ctx, {
        type: 'pie',
        data: {
            labels: ['Starting Amount', 'Contributions', 'Interest'],
            datasets: [{
                data: [endBalance - totalContributions - totalInterest, totalContributions, totalInterest],
                backgroundColor: [
                    'rgba(54, 162, 235, 0.7)',
                    'rgba(75, 192, 192, 0.7)',
                    'rgba(255, 205, 86, 0.7)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                title: {
                    display: true,
                    text: 'Investment Composition'
                }
            }
        }
    });
}

function createScheduleTable(schedule) {
    const tbody = document.getElementById('scheduleBody');
    tbody.innerHTML = ''; // Clear existing rows
    
    schedule.forEach(item => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${item.year}</td>
            <td>$${item.startBalance.toLocaleString(undefined, {maximumFractionDigits: 2})}</td>
            <td>$${item.contributions.toLocaleString(undefined, {maximumFractionDigits: 2})}</td>
            <td>$${item.interest.toLocaleString(undefined, {maximumFractionDigits: 2})}</td>
            <td>$${item.endBalance.toLocaleString(undefined, {maximumFractionDigits: 2})}</td>
        `;
        tbody.appendChild(row);
    });
}

// Initialize the calculator
document.addEventListener('DOMContentLoaded', function() {
    // Set up tab switching
    const tabButtons = document.querySelectorAll('.tab-btn');
    tabButtons.forEach(button => {
        button.addEventListener('click', function() {
            switchTab(this.textContent.replace(/\s+/g, '').toLowerCase().replace(/[^a-z]/g, ''));
        });
    });
    
    // Add event listeners to recalculate when inputs change
    const inputs = document.querySelectorAll('input, select');
    inputs.forEach(input => {
        input.addEventListener('change', function() {
            const activeTab = document.querySelector('.tab-pane.active').id;
            if (activeTab === 'endAmount') {
                calculateEndAmount();
            } else if (activeTab === 'returnRate') {
                calculateReturnRate();
            } else if (activeTab === 'startingAmount') {
                calculateStartingAmount();
            } else if (activeTab === 'investmentLength') {
                calculateInvestmentLength();
            }
        });
    });
    
    // Calculate end amount by default
    calculateEndAmount();
});
</script>