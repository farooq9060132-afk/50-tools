<?php
// calculator.php
// Purpose: Date Calculator - Add/Subtract Days & Calculate Date Differences
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php 
    if(file_exists('seo/meta.php')) { include 'seo/meta.php'; } 
    else { echo '<title>Date Calculator</title>'; }
    
    if(file_exists('seo/og-tags.php')) { include 'seo/og-tags.php'; }
    ?>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root {
            --primary-color: #3B82F6;
            --secondary-color: #2563EB;
            --bg-gradient: linear-gradient(135deg, #EFF6FF 0%, #DBEAFE 100%);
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

        .calc-card {
            background: white;
            padding: 50px;
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(59, 130, 246, 0.15);
        }

        .tab-buttons {
            display: flex;
            gap: 15px;
            margin-bottom: 30px;
        }

        .tab-btn {
            flex: 1;
            padding: 15px;
            border: 2px solid #BFDBFE;
            background: white;
            border-radius: 12px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .tab-btn.active {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            border-color: var(--secondary-color);
        }

        .input-section {
            background: linear-gradient(135deg, #EFF6FF, #DBEAFE);
            padding: 35px;
            border-radius: 20px;
            border: 2px solid #BFDBFE;
            margin-bottom: 30px;
        }

        .section-title { color: var(--secondary-color); font-size: 1.3rem; font-weight: 700; margin-bottom: 20px; }
        
        .date-inputs {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 25px;
        }

        .date-group {
            margin-bottom: 20px;
        }

        .date-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 10px;
            color: var(--text-dark);
        }

        input[type="date"] {
            width: 100%;
            padding: 15px;
            border: 2px solid #BFDBFE;
            border-radius: 12px;
            font-size: 1.1rem;
            font-family: 'Poppins', sans-serif;
        }

        input:focus { border-color: var(--primary-color); outline: none; }

        .number-input {
            width: 100%;
            padding: 15px;
            border: 2px solid #BFDBFE;
            border-radius: 12px;
            font-size: 1.1rem;
            font-family: 'Poppins', sans-serif;
        }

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

        .btn-calculate:hover { transform: translateY(-2px); box-shadow: 0 10px 25px rgba(59, 130, 246, 0.3); }

        .results-section {
            background: #F8FAFC;
            padding: 30px;
            border-radius: 16px;
            margin-bottom: 25px;
        }

        .date-display {
            text-align: center;
            padding: 30px;
            background: linear-gradient(135deg, #3B82F6, #2563EB);
            color: white;
            border-radius: 16px;
            margin-bottom: 25px;
        }

        .date-value {
            font-size: 2.5rem;
            font-weight: 800;
            margin: 15px 0;
        }

        .date-label {
            font-size: 1.1rem;
            text-transform: uppercase;
            opacity: 0.9;
        }

        .time-breakdown {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
        }

        .time-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            border-left: 5px solid var(--primary-color);
        }

        .time-value {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 5px;
        }

        .time-label {
            font-size: 0.9rem;
            color: var(--text-light);
        }

        .examples-section {
            background: #DBEAFE;
            border-left: 5px solid #3B82F6;
            padding: 25px;
            border-radius: 16px;
            margin-top: 20px;
        }

        .examples-section h3 { color: #1E40AF; margin-bottom: 15px; }
        .examples-section ul { margin-left: 20px; }
        .examples-section li { color: var(--text-dark); margin-bottom: 10px; line-height: 1.6; }

        @media (max-width: 768px) {
            .calc-card { padding: 30px 20px; }
            .date-inputs { grid-template-columns: 1fr; }
            .tab-buttons { flex-direction: column; }
        }
    </style>
</head>
<body>

    <?php if(file_exists('../../header.php')) { include '../../header.php'; } ?>

    <div class="calculator-container">
        <div class="header-section">
            <h1>📅 Date Calculator</h1>
            <p>Add/subtract days and calculate date differences</p>
        </div>

        <div class="calc-card">
            <div class="tab-buttons">
                <button class="tab-btn active" onclick="switchMode('difference')">
                    <i class="fas fa-exchange-alt"></i> Date Difference
                </button>
                <button class="tab-btn" onclick="switchMode('add')">
                    <i class="fas fa-plus"></i> Add Days
                </button>
                <button class="tab-btn" onclick="switchMode('subtract')">
                    <i class="fas fa-minus"></i> Subtract Days
                </button>
            </div>

            <div class="input-section" id="differenceSection">
                <div class="section-title">Calculate Date Difference</div>
                
                <div class="date-inputs">
                    <div class="date-group">
                        <label>Start Date</label>
                        <input type="date" id="startDate" onchange="calculateDifference()">
                    </div>
                    <div class="date-group">
                        <label>End Date</label>
                        <input type="date" id="endDate" onchange="calculateDifference()">
                    </div>
                </div>
                
                <button class="btn-calculate" onclick="calculateDifference()">
                    <i class="fas fa-calculator"></i> Calculate Difference
                </button>
            </div>

            <div class="input-section" id="addSection" style="display: none;">
                <div class="section-title">Add Days to Date</div>
                
                <div class="date-group">
                    <label>Start Date</label>
                    <input type="date" id="addDate" onchange="calculateAdd()">
                </div>
                
                <div class="date-group">
                    <label>Days to Add</label>
                    <input type="number" id="addDays" class="number-input" value="30" min="1" onchange="calculateAdd()">
                </div>
                
                <button class="btn-calculate" onclick="calculateAdd()">
                    <i class="fas fa-plus"></i> Add Days
                </button>
            </div>

            <div class="input-section" id="subtractSection" style="display: none;">
                <div class="section-title">Subtract Days from Date</div>
                
                <div class="date-group">
                    <label>Start Date</label>
                    <input type="date" id="subtractDate" onchange="calculateSubtract()">
                </div>
                
                <div class="date-group">
                    <label>Days to Subtract</label>
                    <input type="number" id="subtractDays" class="number-input" value="30" min="1" onchange="calculateSubtract()">
                </div>
                
                <button class="btn-calculate" onclick="calculateSubtract()">
                    <i class="fas fa-minus"></i> Subtract Days
                </button>
            </div>

            <div class="results-section">
                <div class="date-display">
                    <div class="date-label" id="resultLabel">Enter dates to calculate</div>
                    <div class="date-value" id="resultDate">--</div>
                    <div class="date-label" id="resultText">--</div>
                </div>

                <div class="time-breakdown">
                    <div class="time-card">
                        <div class="time-value" id="totalDays">0</div>
                        <div class="time-label">Days</div>
                    </div>
                    <div class="time-card">
                        <div class="time-value" id="totalWeeks">0</div>
                        <div class="time-label">Weeks</div>
                    </div>
                    <div class="time-card">
                        <div class="time-value" id="totalMonths">0</div>
                        <div class="time-label">Months</div>
                    </div>
                    <div class="time-card">
                        <div class="time-value" id="totalYears">0</div>
                        <div class="time-label">Years</div>
                    </div>
                </div>
            </div>

            <div class="examples-section">
                <h3>💡 Common Date Calculations</h3>
                <ul>
                    <li><strong>Due Date:</strong> Pregnancy = LMP + 280 days</li>
                    <li><strong>Deadline:</strong> Project start + 30 days</li>
                    <li><strong>Anniversary:</strong> Wedding date + 1 year</li>
                    <li><strong>Bill Due:</strong> Invoice date + 30 days</li>
                    <li><strong>Expiration:</strong> Start date + 365 days</li>
                </ul>
            </div>
        </div>
    </div>

    <?php if(file_exists('seo/schema.php')) { include 'seo/schema.php'; } ?>

    <script>
        let currentMode = 'difference';

        function switchMode(mode) {
            currentMode = mode;
            
            // Update tab buttons
            document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
            event.target.classList.add('active');
            
            // Show/hide sections
            document.getElementById('differenceSection').style.display = 'none';
            document.getElementById('addSection').style.display = 'none';
            document.getElementById('subtractSection').style.display = 'none';
            
            if (mode === 'difference') {
                document.getElementById('differenceSection').style.display = 'block';
            } else if (mode === 'add') {
                document.getElementById('addSection').style.display = 'block';
            } else {
                document.getElementById('subtractSection').style.display = 'block';
            }
        }

        function calculateDifference() {
            const startDate = new Date(document.getElementById('startDate').value);
            const endDate = new Date(document.getElementById('endDate').value);
            
            if (!startDate || !endDate) {
                alert('Please enter both dates');
                return;
            }
            
            const diffTime = Math.abs(endDate - startDate);
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
            
            // Calculate weeks, months, years
            const diffWeeks = Math.floor(diffDays / 7);
            const diffMonths = Math.floor(diffDays / 30.44); // Average days in a month
            const diffYears = Math.floor(diffDays / 365.25); // Average days in a year
            
            // Format dates
            const formattedStart = startDate.toLocaleDateString();
            const formattedEnd = endDate.toLocaleDateString();
            
            // Update display
            document.getElementById('resultLabel').textContent = 'Date Difference';
            document.getElementById('resultDate').textContent = diffDays.toLocaleString();
            document.getElementById('resultText').textContent = `from ${formattedStart} to ${formattedEnd}`;
            
            document.getElementById('totalDays').textContent = diffDays.toLocaleString();
            document.getElementById('totalWeeks').textContent = diffWeeks.toLocaleString();
            document.getElementById('totalMonths').textContent = diffMonths.toLocaleString();
            document.getElementById('totalYears').textContent = diffYears.toLocaleString();
        }

        function calculateAdd() {
            const date = new Date(document.getElementById('addDate').value);
            const days = parseInt(document.getElementById('addDays').value) || 0;
            
            if (!date || isNaN(days)) {
                alert('Please enter a valid date and number of days');
                return;
            }
            
            const resultDate = new Date(date);
            resultDate.setDate(resultDate.getDate() + days);
            
            // Calculate differences
            const diffDays = days;
            const diffWeeks = Math.floor(diffDays / 7);
            const diffMonths = Math.floor(diffDays / 30.44);
            const diffYears = Math.floor(diffDays / 365.25);
            
            // Format dates
            const formattedOriginal = date.toLocaleDateString();
            const formattedResult = resultDate.toLocaleDateString();
            
            // Update display
            document.getElementById('resultLabel').textContent = 'Result Date';
            document.getElementById('resultDate').textContent = formattedResult;
            document.getElementById('resultText').textContent = `after adding ${days} day${days !== 1 ? 's' : ''} to ${formattedOriginal}`;
            
            document.getElementById('totalDays').textContent = diffDays.toLocaleString();
            document.getElementById('totalWeeks').textContent = diffWeeks.toLocaleString();
            document.getElementById('totalMonths').textContent = diffMonths.toLocaleString();
            document.getElementById('totalYears').textContent = diffYears.toLocaleString();
        }

        function calculateSubtract() {
            const date = new Date(document.getElementById('subtractDate').value);
            const days = parseInt(document.getElementById('subtractDays').value) || 0;
            
            if (!date || isNaN(days)) {
                alert('Please enter a valid date and number of days');
                return;
            }
            
            const resultDate = new Date(date);
            resultDate.setDate(resultDate.getDate() - days);
            
            // Calculate differences
            const diffDays = days;
            const diffWeeks = Math.floor(diffDays / 7);
            const diffMonths = Math.floor(diffDays / 30.44);
            const diffYears = Math.floor(diffDays / 365.25);
            
            // Format dates
            const formattedOriginal = date.toLocaleDateString();
            const formattedResult = resultDate.toLocaleDateString();
            
            // Update display
            document.getElementById('resultLabel').textContent = 'Result Date';
            document.getElementById('resultDate').textContent = formattedResult;
            document.getElementById('resultText').textContent = `after subtracting ${days} day${days !== 1 ? 's' : ''} from ${formattedOriginal}`;
            
            document.getElementById('totalDays').textContent = diffDays.toLocaleString();
            document.getElementById('totalWeeks').textContent = diffWeeks.toLocaleString();
            document.getElementById('totalMonths').textContent = diffMonths.toLocaleString();
            document.getElementById('totalYears').textContent = diffYears.toLocaleString();
        }

        // Set default dates
        window.onload = function() {
            const today = new Date();
            const futureDate = new Date();
            futureDate.setDate(today.getDate() + 30);
            
            document.getElementById('startDate').value = today.toISOString().split('T')[0];
            document.getElementById('endDate').value = futureDate.toISOString().split('T')[0];
            document.getElementById('addDate').value = today.toISOString().split('T')[0];
            document.getElementById('subtractDate').value = today.toISOString().split('T')[0];
            
            calculateDifference();
        };
    </script>

    <?php if(file_exists('../../footer.php')) { include '../../footer.php'; } ?>
</body>
</html>
