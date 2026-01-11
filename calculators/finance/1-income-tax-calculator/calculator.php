<div class="income-tax-calculator">
    <h2>Income Tax Calculator USA</h2>
    
    <!-- Multi-step form container -->
    <div class="multi-step-form">
        <!-- Step 1: Basic Info -->
        <div class="step active" id="step1">
            <h3>Basic Information</h3>
            <div class="form-group">
                <label for="taxYear">Tax Year:</label>
                <select id="taxYear">
                    <option value="2025">2025</option>
                    <option value="2026">2026</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="filingStatus">Filing Status:</label>
                <select id="filingStatus">
                    <option value="single">Single</option>
                    <option value="joint">Married Filing Jointly</option>
                    <option value="separate">Married Filing Separately</option>
                    <option value="head">Head of Household</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="numDependents">Number of Dependents:</label>
                <input type="number" id="numDependents" min="0" value="0">
            </div>
            
            <button type="button" class="btn-next" onclick="nextStep(2)">Next</button>
        </div>
        
        <!-- Step 2: Income -->
        <div class="step" id="step2">
            <h3>Income Information</h3>
            <div class="form-group">
                <label for="wages">Wages, Salaries, Tips:</label>
                <input type="number" id="wages" placeholder="Enter amount" min="0">
            </div>
            
            <div class="form-group">
                <label for="interest">Interest Income:</label>
                <input type="number" id="interest" placeholder="Enter amount" min="0">
            </div>
            
            <div class="form-group">
                <label for="dividends">Dividend Income:</label>
                <input type="number" id="dividends" placeholder="Enter amount" min="0">
            </div>
            
            <div class="form-group">
                <label for="businessIncome">Business Income/Loss:</label>
                <input type="number" id="businessIncome" placeholder="Enter amount" min="-999999">
            </div>
            
            <div class="form-group">
                <label for="otherIncome">Other Income:</label>
                <input type="number" id="otherIncome" placeholder="Enter amount" min="0">
            </div>
            
            <button type="button" class="btn-prev" onclick="prevStep(1)">Previous</button>
            <button type="button" class="btn-next" onclick="nextStep(3)">Next</button>
        </div>
        
        <!-- Step 3: Deductions -->
        <div class="step" id="step3">
            <h3>Deductions</h3>
            <div class="form-group">
                <label for="standardDeduction">Standard Deduction:</label>
                <input type="number" id="standardDeduction" readonly>
            </div>
            
            <div class="form-group">
                <label for="mortgageInterest">Mortgage Interest:</label>
                <input type="number" id="mortgageInterest" placeholder="Enter amount" min="0">
            </div>
            
            <div class="form-group">
                <label for="charitable">Charitable Contributions:</label>
                <input type="number" id="charitable" placeholder="Enter amount" min="0">
            </div>
            
            <div class="form-group">
                <label for="medicalExpenses">Medical Expenses (over 7.5% of income):</label>
                <input type="number" id="medicalExpenses" placeholder="Enter amount" min="0">
            </div>
            
            <div class="form-group">
                <label for="stateTaxes">State and Local Taxes:</label>
                <input type="number" id="stateTaxes" placeholder="Enter amount" min="0">
            </div>
            
            <div class="form-group">
                <label for="otherDeductions">Other Itemized Deductions:</label>
                <input type="number" id="otherDeductions" placeholder="Enter amount" min="0">
            </div>
            
            <button type="button" class="btn-prev" onclick="prevStep(2)">Previous</button>
            <button type="button" class="btn-next" onclick="nextStep(4)">Next</button>
        </div>
        
        <!-- Step 4: Results -->
        <div class="step" id="step4">
            <h3>Results</h3>
            <div class="results-container">
                <div class="summary-card">
                    <h4>Tax Summary</h4>
                    <div class="result-item">
                        <span>Gross Income:</span>
                        <span id="grossIncome">$0.00</span>
                    </div>
                    <div class="result-item">
                        <span>Adjusted Gross Income:</span>
                        <span id="adjustedGrossIncome">$0.00</span>
                    </div>
                    <div class="result-item">
                        <span>Taxable Income:</span>
                        <span id="taxableIncome">$0.00</span>
                    </div>
                    <div class="result-item">
                        <span>Federal Tax:</span>
                        <span id="federalTax">$0.00</span>
                    </div>
                    <div class="result-item">
                        <span>FICA Tax (Social Security + Medicare):</span>
                        <span id="ficaTax">$0.00</span>
                    </div>
                    <div class="result-item">
                        <span>Total Tax Liability:</span>
                        <span id="totalTax">$0.00</span>
                    </div>
                    <div class="result-item">
                        <span>Estimated Refund / (Owed):</span>
                        <span id="refundOwed">$0.00</span>
                    </div>
                </div>
                
                <div class="detailed-breakdown">
                    <h4>Detailed Breakdown</h4>
                    <div id="breakdownDetails"></div>
                </div>
            </div>
            
            <button type="button" class="btn-prev" onclick="prevStep(3)">Previous</button>
            <button type="button" class="btn-calculate" onclick="calculateTax()">Calculate</button>
        </div>
    </div>
    
    <!-- Summary Card (sticky sidebar on desktop) -->
    <div class="summary-sidebar">
        <div class="summary-box">
            <h4>Estimated Refund / (Owed)</h4>
            <div class="amount" id="summaryAmount">$0.00</div>
            <p>Based on your inputs</p>
        </div>
    </div>
</div>

<style>
.income-tax-calculator {
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
    font-family: Arial, sans-serif;
}

.multi-step-form {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.step {
    display: none;
    padding: 20px;
    border: 1px solid #ddd;
    border-radius: 8px;
    background-color: #fff;
}

.step.active {
    display: block;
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

.btn-next,
.btn-prev,
.btn-calculate {
    padding: 10px 20px;
    margin: 5px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 16px;
}

.btn-next,
.btn-calculate {
    background-color: #007bff;
    color: white;
}

.btn-prev {
    background-color: #6c757d;
    color: white;
}

.results-container {
    display: flex;
    gap: 20px;
}

.summary-card {
    flex: 1;
    padding: 15px;
    border: 1px solid #ddd;
    border-radius: 8px;
    background-color: #f9f9f9;
}

.result-item {
    display: flex;
    justify-content: space-between;
    margin-bottom: 10px;
    padding-bottom: 5px;
    border-bottom: 1px solid #eee;
}

.summary-sidebar {
    position: sticky;
    top: 20px;
    align-self: flex-start;
    width: 300px;
    padding: 20px;
    background-color: #e9ecef;
    border-radius: 8px;
}

.summary-box h4 {
    margin-top: 0;
    margin-bottom: 10px;
}

.amount {
    font-size: 2em;
    font-weight: bold;
    color: #007bff;
    text-align: center;
}

.detailed-breakdown {
    flex: 2;
}

@media (max-width: 768px) {
    .results-container {
        flex-direction: column;
    }
    
    .summary-sidebar {
        width: 100%;
        margin-top: 20px;
    }
}
</style>

<script>
// Standard deduction amounts for 2025
const standardDeductions = {
    single: 15000,
    joint: 30000,
    separate: 15000,
    head: 22500
};

// Tax brackets for 2025 (approximate)
const taxBrackets = {
    single: [
        { rate: 0.10, min: 0, max: 11925 },
        { rate: 0.12, min: 11925, max: 48475 },
        { rate: 0.22, min: 48475, max: 103350 },
        { rate: 0.24, min: 103350, max: 186600 },
        { rate: 0.32, min: 186600, max: 257700 },
        { rate: 0.35, min: 257700, max: 530000 },
        { rate: 0.37, min: 530000, max: Infinity }
    ],
    joint: [
        { rate: 0.10, min: 0, max: 23850 },
        { rate: 0.12, min: 23850, max: 96950 },
        { rate: 0.22, min: 96950, max: 206700 },
        { rate: 0.24, min: 206700, max: 373200 },
        { rate: 0.32, min: 373200, max: 515400 },
        { rate: 0.35, min: 515400, max: 647850 },
        { rate: 0.37, min: 647850, max: Infinity }
    ],
    separate: [
        { rate: 0.10, min: 0, max: 11925 },
        { rate: 0.12, min: 11925, max: 48475 },
        { rate: 0.22, min: 48475, max: 103350 },
        { rate: 0.24, min: 103350, max: 186600 },
        { rate: 0.32, min: 186600, max: 257700 },
        { rate: 0.35, min: 257700, max: 323925 },
        { rate: 0.37, min: 323925, max: Infinity }
    ],
    head: [
        { rate: 0.10, min: 0, max: 16850 },
        { rate: 0.12, min: 16850, max: 60250 },
        { rate: 0.22, min: 60250, max: 103350 },
        { rate: 0.24, min: 103350, max: 186600 },
        { rate: 0.32, min: 186600, max: 257700 },
        { rate: 0.35, min: 257700, max: 530000 },
        { rate: 0.37, min: 530000, max: Infinity }
    ]
};

let currentStep = 1;

function nextStep(step) {
    document.getElementById('step' + currentStep).classList.remove('active');
    currentStep = step;
    document.getElementById('step' + currentStep).classList.add('active');
    
    // Update standard deduction if on step 3
    if (currentStep === 3) {
        updateStandardDeduction();
    }
}

function prevStep(step) {
    document.getElementById('step' + currentStep).classList.remove('active');
    currentStep = step;
    document.getElementById('step' + currentStep).classList.add('active');
}

function updateStandardDeduction() {
    const filingStatus = document.getElementById('filingStatus').value;
    const standardDeduction = standardDeductions[filingStatus];
    document.getElementById('standardDeduction').value = standardDeduction;
}

function calculateTax() {
    // Get values from form
    const filingStatus = document.getElementById('filingStatus').value;
    const numDependents = parseInt(document.getElementById('numDependents').value) || 0;
    const wages = parseFloat(document.getElementById('wages').value) || 0;
    const interest = parseFloat(document.getElementById('interest').value) || 0;
    const dividends = parseFloat(document.getElementById('dividends').value) || 0;
    const businessIncome = parseFloat(document.getElementById('businessIncome').value) || 0;
    const otherIncome = parseFloat(document.getElementById('otherIncome').value) || 0;
    const mortgageInterest = parseFloat(document.getElementById('mortgageInterest').value) || 0;
    const charitable = parseFloat(document.getElementById('charitable').value) || 0;
    const medicalExpenses = parseFloat(document.getElementById('medicalExpenses').value) || 0;
    const stateTaxes = parseFloat(document.getElementById('stateTaxes').value) || 0;
    const otherDeductions = parseFloat(document.getElementById('otherDeductions').value) || 0;
    
    // Calculate gross income
    const grossIncome = wages + interest + dividends + businessIncome + otherIncome;
    
    // Calculate adjusted gross income (AGI)
    const adjustments = 0; // Simplified - in reality would include items like IRA contributions, student loan interest, etc.
    const adjustedGrossIncome = grossIncome - adjustments;
    
    // Calculate itemized deductions
    const itemizedDeductions = mortgageInterest + charitable + medicalExpenses + stateTaxes + otherDeductions;
    
    // Use standard or itemized deduction, whichever is higher
    const standardDeduction = standardDeductions[filingStatus];
    const deduction = Math.max(standardDeduction, itemizedDeductions);
    
    // Calculate taxable income
    const personalExemption = 0; // Personal exemptions suspended until 2025
    const dependentExemption = numDependents * 0; // Dependent exemptions suspended until 2025
    const taxableIncome = Math.max(0, adjustedGrossIncome - deduction - personalExemption - dependentExemption);
    
    // Calculate federal tax using tax brackets
    let federalTax = 0;
    const brackets = taxBrackets[filingStatus];
    
    let remainingIncome = taxableIncome;
    for (const bracket of brackets) {
        if (remainingIncome <= 0) break;
        
        const bracketIncome = Math.min(remainingIncome, bracket.max - bracket.min);
        federalTax += bracketIncome * bracket.rate;
        remainingIncome -= bracketIncome;
    }
    
    // Apply Child Tax Credit (simplified)
    const childTaxCredit = Math.min(numDependents * 2000, federalTax); // Max $2000 per child, refundable portion not calculated
    const federalTaxAfterCredits = federalTax - childTaxCredit;
    
    // Calculate FICA tax (Social Security + Medicare)
    const socialSecurityCap = 168600; // 2024 cap, approximate for 2025
    const socialSecurityRate = 0.062;
    const medicareRate = 0.0145;
    const additionalMedicareRate = wages > 200000 ? 0.009 : 0; // Additional Medicare tax for high earners
    
    const socialSecurityTax = Math.min(wages, socialSecurityCap) * socialSecurityRate;
    const medicareTax = wages * (medicareRate + additionalMedicareRate);
    const ficaTax = socialSecurityTax + medicareTax;
    
    // Calculate total tax
    const totalTax = federalTaxAfterCredits + ficaTax;
    
    // Display results
    document.getElementById('grossIncome').textContent = '$' + grossIncome.toFixed(2);
    document.getElementById('adjustedGrossIncome').textContent = '$' + adjustedGrossIncome.toFixed(2);
    document.getElementById('taxableIncome').textContent = '$' + taxableIncome.toFixed(2);
    document.getElementById('federalTax').textContent = '$' + federalTaxAfterCredits.toFixed(2);
    document.getElementById('ficaTax').textContent = '$' + ficaTax.toFixed(2);
    document.getElementById('totalTax').textContent = '$' + totalTax.toFixed(2);
    
    // Calculate estimated refund or amount owed (assuming no withholdings for simplicity)
    // In a real scenario, this would factor in withholding, estimated payments, etc.
    const estimatedWithholding = grossIncome * 0.2; // Simplified estimate
    const refundOwed = estimatedWithholding - totalTax;
    document.getElementById('refundOwed').textContent = '$' + refundOwed.toFixed(2);
    
    // Update summary card
    document.getElementById('summaryAmount').textContent = '$' + refundOwed.toFixed(2);
    
    // Generate breakdown details
    const breakdownHTML = `
        <h5>Tax Brackets Applied:</h5>
        <ul>
            ${generateBracketBreakdown(taxableIncome, filingStatus)}
        </ul>
        <h5>Deductions:</h5>
        <ul>
            <li>Standard Deduction: $${standardDeduction.toFixed(2)}</li>
            <li>Itemized Deductions: $${itemizedDeductions.toFixed(2)}</li>
            <li>Used: $${deduction.toFixed(2)} (${standardDeduction >= itemizedDeductions ? 'Standard' : 'Itemized'})</li>
        </ul>
        <h5>Credits:</h5>
        <ul>
            <li>Child Tax Credit: $${childTaxCredit.toFixed(2)}</li>
        </ul>
    `;
    document.getElementById('breakdownDetails').innerHTML = breakdownHTML;
}

function generateBracketBreakdown(income, status) {
    const brackets = taxBrackets[status];
    let remainingIncome = income;
    let breakdown = '';
    
    for (const bracket of brackets) {
        if (remainingIncome <= 0) break;
        
        const bracketIncome = Math.min(remainingIncome, bracket.max - bracket.min);
        if (bracketIncome > 0) {
            const taxInBracket = bracketIncome * bracket.rate;
            breakdown += `<li>${(bracket.rate * 100).toFixed(1)}% on $${bracketIncome.toFixed(2)} = $${taxInBracket.toFixed(2)}</li>`;
        }
        remainingIncome -= bracketIncome;
    }
    
    return breakdown;
}

// Initialize the calculator
document.addEventListener('DOMContentLoaded', function() {
    // Set initial standard deduction
    updateStandardDeduction();
    
    // Add event listeners to recalculate when certain fields change
    const inputs = document.querySelectorAll('input, select');
    inputs.forEach(input => {
        input.addEventListener('change', function() {
            if (this.id !== 'standardDeduction') {
                updateStandardDeduction(); // Update if filing status changes
                if (currentStep === 4) {
                    calculateTax(); // Recalculate if on results page
                }
            }
        });
    });
});
</script>