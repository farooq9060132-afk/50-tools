<div class="salary-calculator">
    <h2>Salary Calculator</h2>
    
    <div class="calculator-container">
        <!-- Inputs Column -->
        <div class="inputs-section">
            <h3>Input Details</h3>
            
            <div class="form-group">
                <label for="salaryAmount">Salary Amount:</label>
                <input type="number" id="salaryAmount" min="0" step="0.01" value="50000">
            </div>
            
            <div class="form-group">
                <label for="frequency">Frequency:</label>
                <select id="frequency" onchange="convertSalary()">
                    <option value="hourly">Hourly</option>
                    <option value="daily">Daily</option>
                    <option value="weekly">Weekly</option>
                    <option value="biweekly">Bi-weekly</option>
                    <option value="semimonthly">Semi-monthly</option>
                    <option value="monthly" selected>Monthly</option>
                    <option value="quarterly">Quarterly</option>
                    <option value="annual">Annual</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="hoursPerWeek">Hours per Week:</label>
                <input type="number" id="hoursPerWeek" min="1" max="168" value="40">
            </div>
            
            <div class="form-group">
                <label for="daysPerWeek">Days per Week:</label>
                <input type="number" id="daysPerWeek" min="1" max="7" value="5">
            </div>
            
            <div class="form-group">
                <label for="holidaysPerYear">Holidays per Year:</label>
                <input type="number" id="holidaysPerYear" min="0" max="30" value="10">
            </div>
            
            <div class="form-group">
                <label for="vacationDaysPerYear">Vacation Days per Year:</label>
                <input type="number" id="vacationDaysPerYear" min="0" max="60" value="15">
            </div>
            
            <button type="button" class="btn-calculate" onclick="convertSalary()">Convert</button>
        </div>
        
        <!-- Results Column -->
        <div class="results-section">
            <h3>Conversion Results</h3>
            
            <div class="chart-container">
                <canvas id="salaryComparisonChart"></canvas>
            </div>
            
            <div class="results-table-container">
                <table class="results-table">
                    <thead>
                        <tr>
                            <th>Frequency</th>
                            <th>Unadjusted Amount</th>
                            <th>Adjusted Amount</th>
                        </tr>
                    </thead>
                    <tbody id="resultsBody">
                        <tr>
                            <td>Hourly</td>
                            <td id="hourlyUnadj">$0.00</td>
                            <td id="hourlyAdj">$0.00</td>
                        </tr>
                        <tr>
                            <td>Daily</td>
                            <td id="dailyUnadj">$0.00</td>
                            <td id="dailyAdj">$0.00</td>
                        </tr>
                        <tr>
                            <td>Weekly</td>
                            <td id="weeklyUnadj">$0.00</td>
                            <td id="weeklyAdj">$0.00</td>
                        </tr>
                        <tr>
                            <td>Bi-weekly</td>
                            <td id="biweeklyUnadj">$0.00</td>
                            <td id="biweeklyAdj">$0.00</td>
                        </tr>
                        <tr>
                            <td>Semi-monthly</td>
                            <td id="semimonthlyUnadj">$0.00</td>
                            <td id="semimonthlyAdj">$0.00</td>
                        </tr>
                        <tr>
                            <td>Monthly</td>
                            <td id="monthlyUnadj">$0.00</td>
                            <td id="monthlyAdj">$0.00</td>
                        </tr>
                        <tr>
                            <td>Quarterly</td>
                            <td id="quarterlyUnadj">$0.00</td>
                            <td id="quarterlyAdj">$0.00</td>
                        </tr>
                        <tr>
                            <td>Annual</td>
                            <td id="annualUnadj">$0.00</td>
                            <td id="annualAdj">$0.00</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
.salary-calculator {
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
    font-family: Arial, sans-serif;
}

.calculator-container {
    display: flex;
    flex-wrap: wrap;
    gap: 30px;
    margin-top: 20px;
}

.inputs-section {
    flex: 1;
    min-width: 300px;
    padding: 20px;
    border: 1px solid #ddd;
    border-radius: 8px;
    background-color: #f9f9f9;
}

.results-section {
    flex: 2;
    min-width: 400px;
    padding: 20px;
    border: 1px solid #ddd;
    border-radius: 8px;
    background-color: #fff;
}

.form-group {
    margin-bottom: 15px;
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
    width: 100%;
}

.btn-calculate:hover {
    background-color: #0056b3;
}

.chart-container {
    height: 300px;
    margin-bottom: 30px;
}

.results-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

.results-table th,
.results-table td {
    padding: 12px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

.results-table th {
    background-color: #f8f9fa;
    font-weight: bold;
}

.results-table tr:nth-child(even) {
    background-color: #f9f9f9;
}

@media (max-width: 768px) {
    .calculator-container {
        flex-direction: column;
    }
    
    .inputs-section,
    .results-section {
        min-width: auto;
    }
}
</style>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Constants for standard work year
const STANDARD_HOURS_PER_YEAR = 2080; // 40 hours/week * 52 weeks
const STANDARD_DAYS_PER_YEAR = 260;   // 5 days/week * 52 weeks
const STANDARD_WEEKS_PER_YEAR = 52;

// Chart instance
let salaryComparisonChart = null;

// Frequency multipliers relative to annual
const frequencyMultipliers = {
    hourly: STANDARD_HOURS_PER_YEAR,      // 2080 hours/year
    daily: STANDARD_DAYS_PER_YEAR,        // 260 days/year
    weekly: STANDARD_WEEKS_PER_YEAR,      // 52 weeks/year
    biweekly: STANDARD_WEEKS_PER_YEAR / 2, // 26 bi-weekly periods/year
    semimonthly: 24,                      // 24 semi-monthly periods/year
    monthly: 12,                          // 12 months/year
    quarterly: 4,                         // 4 quarters/year
    annual: 1                             // 1 annual period/year
};

// Initialize the calculator
document.addEventListener('DOMContentLoaded', function() {
    // Add event listeners for real-time conversion
    const inputs = document.querySelectorAll('#salaryAmount, #frequency, #hoursPerWeek, #daysPerWeek, #holidaysPerYear, #vacationDaysPerYear');
    inputs.forEach(input => {
        input.addEventListener('input', convertSalary);
    });
    
    // Calculate initial values
    convertSalary();
});

function convertSalary() {
    // Get input values
    const salaryAmount = parseFloat(document.getElementById('salaryAmount').value) || 0;
    const frequency = document.getElementById('frequency').value;
    const hoursPerWeek = parseFloat(document.getElementById('hoursPerWeek').value) || 40;
    const daysPerWeek = parseFloat(document.getElementById('daysPerWeek').value) || 5;
    const holidaysPerYear = parseFloat(document.getElementById('holidaysPerYear').value) || 10;
    const vacationDaysPerYear = parseFloat(document.getElementById('vacationDaysPerYear').value) || 15;
    
    // Calculate annual salary based on selected frequency
    let annualSalary = 0;
    if (frequency === 'hourly') {
        annualSalary = salaryAmount * hoursPerWeek * 52;
    } else if (frequency === 'daily') {
        annualSalary = salaryAmount * daysPerWeek * 52;
    } else {
        annualSalary = salaryAmount * frequencyMultipliers[frequency];
    }
    
    // Calculate unadjusted conversions
    const unadjusted = {};
    for (const freq in frequencyMultipliers) {
        unadjusted[freq] = annualSalary / frequencyMultipliers[freq];
    }
    
    // Calculate adjusted salary accounting for time off
    const totalOffDays = holidaysPerYear + vacationDaysPerYear;
    const workingDaysPerYear = STANDARD_DAYS_PER_YEAR - totalOffDays;
    
    // Calculate adjusted annual salary based on actual working days
    const dailyRate = annualSalary / STANDARD_DAYS_PER_YEAR;
    const adjustedAnnualSalary = dailyRate * workingDaysPerYear;
    
    // Calculate adjusted conversions
    const adjusted = {};
    for (const freq in frequencyMultipliers) {
        adjusted[freq] = adjustedAnnualSalary / frequencyMultipliers[freq];
    }
    
    // Update the table with new values
    updateResultsTable(unadjusted, adjusted);
    
    // Update the chart
    updateChart(unadjusted, adjusted);
}

function updateResultsTable(unadjusted, adjusted) {
    // Update all the cells in the table
    document.getElementById('hourlyUnadj').textContent = '$' + unadjusted.hourly.toLocaleString(undefined, {maximumFractionDigits: 2});
    document.getElementById('hourlyAdj').textContent = '$' + adjusted.hourly.toLocaleString(undefined, {maximumFractionDigits: 2});
    
    document.getElementById('dailyUnadj').textContent = '$' + unadjusted.daily.toLocaleString(undefined, {maximumFractionDigits: 2});
    document.getElementById('dailyAdj').textContent = '$' + adjusted.daily.toLocaleString(undefined, {maximumFractionDigits: 2});
    
    document.getElementById('weeklyUnadj').textContent = '$' + unadjusted.weekly.toLocaleString(undefined, {maximumFractionDigits: 2});
    document.getElementById('weeklyAdj').textContent = '$' + adjusted.weekly.toLocaleString(undefined, {maximumFractionDigits: 2});
    
    document.getElementById('biweeklyUnadj').textContent = '$' + unadjusted.biweekly.toLocaleString(undefined, {maximumFractionDigits: 2});
    document.getElementById('biweeklyAdj').textContent = '$' + adjusted.biweekly.toLocaleString(undefined, {maximumFractionDigits: 2});
    
    document.getElementById('semimonthlyUnadj').textContent = '$' + unadjusted.semimonthly.toLocaleString(undefined, {maximumFractionDigits: 2});
    document.getElementById('semimonthlyAdj').textContent = '$' + adjusted.semimonthly.toLocaleString(undefined, {maximumFractionDigits: 2});
    
    document.getElementById('monthlyUnadj').textContent = '$' + unadjusted.monthly.toLocaleString(undefined, {maximumFractionDigits: 2});
    document.getElementById('monthlyAdj').textContent = '$' + adjusted.monthly.toLocaleString(undefined, {maximumFractionDigits: 2});
    
    document.getElementById('quarterlyUnadj').textContent = '$' + unadjusted.quarterly.toLocaleString(undefined, {maximumFractionDigits: 2});
    document.getElementById('quarterlyAdj').textContent = '$' + adjusted.quarterly.toLocaleString(undefined, {maximumFractionDigits: 2});
    
    document.getElementById('annualUnadj').textContent = '$' + unadjusted.annual.toLocaleString(undefined, {maximumFractionDigits: 2});
    document.getElementById('annualAdj').textContent = '$' + adjusted.annual.toLocaleString(undefined, {maximumFractionDigits: 2});
}

function updateChart(unadjusted, adjusted) {
    const ctx = document.getElementById('salaryComparisonChart').getContext('2d');
    
    // Clear existing chart if exists
    if (salaryComparisonChart) {
        salaryComparisonChart.destroy();
    }
    
    // Prepare data for chart - focusing on some key frequencies
    const frequencies = ['Hourly', 'Daily', 'Weekly', 'Monthly', 'Annual'];
    const unadjValues = [
        unadjusted.hourly,
        unadjusted.daily,
        unadjusted.weekly,
        unadjusted.monthly,
        unadjusted.annual
    ];
    const adjValues = [
        adjusted.hourly,
        adjusted.daily,
        adjusted.weekly,
        adjusted.monthly,
        adjusted.annual
    ];
    
    salaryComparisonChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: frequencies,
            datasets: [
                {
                    label: 'Unadjusted Salary',
                    data: unadjValues,
                    backgroundColor: 'rgba(54, 162, 235, 0.5)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                },
                {
                    label: 'Adjusted Salary',
                    data: adjValues,
                    backgroundColor: 'rgba(255, 99, 132, 0.5)',
                    borderColor: 'rgba(255, 99, 132, 1)',
                    borderWidth: 1
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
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
                    text: 'Salary Comparison: Unadjusted vs Adjusted'
                }
            }
        }
    });
}
</script>