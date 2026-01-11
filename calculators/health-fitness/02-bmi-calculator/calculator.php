<?php
// calculator.php
// Purpose: BMI Calculator (Body Mass Index Calculator)
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php 
    if(file_exists('seo/meta.php')) { include 'seo/meta.php'; } 
    else { echo '<title>BMI Calculator</title>'; }
    
    if(file_exists('seo/og-tags.php')) { include 'seo/og-tags.php'; }
    ?>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root {
            /* Health Theme - Clean & Professional */
            --primary-color: #10B981;
            --secondary-color: #059669;
            --bg-gradient: linear-gradient(135deg, #ECFDF5 0%, #D1FAE5 100%);
            --text-dark: #1E293B;
            --text-light: #64748B;
            --underweight: #0EA5E9;
            --normal: #10B981;
            --overweight: #F59E0B;
            --obese: #EF4444;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--bg-gradient);
            min-height: 100vh;
            padding: 0;
        }
        
        .calculator-container { 
            max-width: 1000px; 
            margin: 40px auto; 
            padding: 20px; 
        }
        
        /* Header Section */
        .header-section { 
            text-align: center; 
            margin-bottom: 40px; 
        }
        .health-badge { 
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); 
            color: white; 
            padding: 8px 25px; 
            border-radius: 25px; 
            font-size: 0.85rem; 
            font-weight: 600; 
            text-transform: uppercase; 
            letter-spacing: 1.5px;
            display: inline-block;
            box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
        }
        .header-section h1 { 
            color: var(--text-dark); 
            margin: 15px 0 10px; 
            font-weight: 800; 
            font-size: 2.5rem;
        }
        .header-section p { 
            color: var(--text-light); 
            font-size: 1.1rem; 
            font-weight: 300;
        }

        /* Main Calculator Card */
        .calc-card {
            background: white;
            padding: 50px;
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(16, 185, 129, 0.15);
            display: flex;
            flex-wrap: wrap;
            gap: 50px;
            position: relative;
            overflow: hidden;
        }

        .calc-card::before {
            content: '⚖️';
            position: absolute;
            font-size: 300px;
            opacity: 0.03;
            right: -50px;
            bottom: -50px;
            transform: rotate(-15deg);
        }

        .col-left, .col-right { flex: 1; min-width: 300px; position: relative; z-index: 1; }

        /* Input Section */
        .input-section {
            background: linear-gradient(135deg, #F0FDF4, #DCFCE7);
            padding: 35px;
            border-radius: 20px;
            border: 2px solid #BBF7D0;
            margin-bottom: 25px;
        }

        .section-title {
            color: var(--secondary-color);
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .section-title i { font-size: 1.5rem; }

        .input-group { margin-bottom: 25px; }
        .input-group label { 
            display: block; 
            font-weight: 600; 
            margin-bottom: 10px; 
            color: var(--text-dark);
            font-size: 0.95rem;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }
        
        .input-wrapper i {
            position: absolute;
            left: 18px;
            color: var(--primary-color);
            font-size: 1.2rem;
        }

        input[type="number"],
        select {
            width: 100%;
            padding: 15px 15px 15px 50px;
            border: 2px solid #BBF7D0;
            border-radius: 12px;
            font-size: 1rem;
            font-family: 'Poppins', sans-serif;
            font-weight: 500;
            transition: all 0.3s ease;
            background: white;
            color: var(--text-dark);
        }

        input:focus, select:focus {
            border-color: var(--primary-color);
            outline: none;
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1);
            transform: translateY(-2px);
        }

        /* Unit Toggle */
        .unit-toggle {
            display: flex;
            gap: 10px;
            margin-bottom: 25px;
        }

        .unit-btn {
            flex: 1;
            padding: 12px;
            border: 2px solid #BBF7D0;
            background: white;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            color: var(--text-dark);
        }

        .unit-btn.active {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            border-color: var(--secondary-color);
        }

        .unit-btn:hover:not(.active) {
            background: #F0FDF4;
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
            box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
        }

        .btn-calculate:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(16, 185, 129, 0.4);
        }

        /* Results Section */
        .results-section {
            background: #F8FAFC;
            padding: 30px;
            border-radius: 16px;
            margin-bottom: 25px;
        }

        .bmi-display {
            text-align: center;
            padding: 30px;
            border-radius: 16px;
            margin-bottom: 25px;
        }

        .bmi-value {
            font-size: 4rem;
            font-weight: 800;
            margin: 15px 0;
        }

        .bmi-label {
            font-size: 1.1rem;
            text-transform: uppercase;
            opacity: 0.9;
        }

        .bmi-category {
            font-size: 1.5rem;
            font-weight: 700;
            padding: 10px 20px;
            border-radius: 50px;
            display: inline-block;
            margin-top: 10px;
        }

        .category-underweight { background: #BAE6FD; color: var(--underweight); }
        .category-normal { background: #A7F3D0; color: var(--normal); }
        .category-overweight { background: #FDE68A; color: var(--overweight); }
        .category-obese { background: #FECACA; color: var(--obese); }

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

        /* Health Info Section */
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

        /* Responsive Design */
        @media (max-width: 768px) {
            .calc-card { padding: 30px 20px; }
            .col-left, .col-right { flex: 100%; }
            .header-section h1 { font-size: 2rem; }
        }
    </style>
</head>
<body>

    <?php if(file_exists('../../header.php')) { include '../../header.php'; } ?>

    <div class="calculator-container">
        <div class="header-section">
            <span class="health-badge">Health & Fitness</span>
            <h1>BMI Calculator</h1>
            <p>Calculate your Body Mass Index and assess your weight category</p>
        </div>

        <div class="calc-card">
            <div class="col-left">
                <div class="input-section">
                    <div class="section-title">
                        <i class="fas fa-weight"></i>
                        Enter Your Information
                    </div>
                    
                    <div class="unit-toggle">
                        <button class="unit-btn active" onclick="setUnit('metric')">Metric (kg, cm)</button>
                        <button class="unit-btn" onclick="setUnit('imperial')">Imperial (lb, ft)</button>
                    </div>
                    
                    <div class="input-group">
                        <label for="height">Height</label>
                        <div class="input-wrapper">
                            <i class="fas fa-ruler-vertical"></i>
                            <input type="number" id="height" value="170" min="1" step="0.1" oninput="calculateBMI()">
                        </div>
                    </div>
                    
                    <div class="input-group">
                        <label for="weight">Weight</label>
                        <div class="input-wrapper">
                            <i class="fas fa-weight-hanging"></i>
                            <input type="number" id="weight" value="70" min="1" step="0.1" oninput="calculateBMI()">
                        </div>
                    </div>
                    
                    <button class="btn-calculate" onclick="calculateBMI()">
                        <i class="fas fa-calculator"></i> Calculate BMI
                    </button>
                </div>

                <div class="info-section">
                    <h3>💡 BMI Information</h3>
                    <ul>
                        <li><strong>Underweight:</strong> BMI less than 18.5</li>
                        <li><strong>Normal weight:</strong> BMI 18.5-24.9</li>
                        <li><strong>Overweight:</strong> BMI 25-29.9</li>
                        <li><strong>Obesity:</strong> BMI 30 or greater</li>
                        <li>BMI is a screening tool, not a diagnostic of body fatness</li>
                        <li>Consult with a healthcare provider for complete health assessment</li>
                    </ul>
                </div>
            </div>

            <div class="col-right">
                <div class="results-section">
                    <div class="bmi-display">
                        <div class="bmi-label">Your BMI</div>
                        <div class="bmi-value" id="bmiValue">0.00</div>
                        <div class="bmi-category" id="bmiCategory">Enter your details</div>
                    </div>

                    <div class="breakdown-grid">
                        <div class="breakdown-card">
                            <div class="breakdown-value" id="categoryText">-</div>
                            <div class="breakdown-label">Category</div>
                        </div>
                        <div class="breakdown-card">
                            <div class="breakdown-value" id="healthRisk">-</div>
                            <div class="breakdown-label">Health Risk</div>
                        </div>
                    </div>
                </div>

                <div class="info-section">
                    <h3>📊 BMI Categories</h3>
                    <ul>
                        <li><strong>Underweight:</strong> Less than 18.5</li>
                        <li><strong>Normal:</strong> 18.5 - 24.9</li>
                        <li><strong>Overweight:</strong> 25.0 - 29.9</li>
                        <li><strong>Obese:</strong> 30.0+</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <?php if(file_exists('seo/schema.php')) { include 'seo/schema.php'; } ?>

    <script>
        let currentUnit = 'metric';

        function setUnit(unit) {
            currentUnit = unit;
            
            // Update button states
            document.querySelectorAll('.unit-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            event.target.classList.add('active');
            
            // Update labels and placeholders
            if (unit === 'metric') {
                document.querySelector('#height').placeholder = 'Height in cm';
                document.querySelector('#weight').placeholder = 'Weight in kg';
                document.querySelector('#height').value = '170';
                document.querySelector('#weight').value = '70';
            } else {
                document.querySelector('#height').placeholder = 'Height in inches';
                document.querySelector('#weight').placeholder = 'Weight in lbs';
                document.querySelector('#height').value = '67'; // ~5'7"
                document.querySelector('#weight').value = '154'; // ~70kg
            }
            
            calculateBMI();
        }

        function calculateBMI() {
            const height = parseFloat(document.getElementById('height').value) || 0;
            const weight = parseFloat(document.getElementById('weight').value) || 0;

            if (height <= 0 || weight <= 0) {
                document.getElementById('bmiValue').textContent = '0.00';
                document.getElementById('bmiCategory').textContent = 'Enter your details';
                document.getElementById('bmiCategory').className = 'bmi-category';
                document.getElementById('categoryText').textContent = '-';
                document.getElementById('healthRisk').textContent = '-';
                return;
            }

            let bmi;
            if (currentUnit === 'metric') {
                // Convert height from cm to meters
                const heightInMeters = height / 100;
                bmi = weight / (heightInMeters * heightInMeters);
            } else {
                // Imperial formula: BMI = (weight in lbs * 703) / (height in inches)^2
                bmi = (weight * 703) / (height * height);
            }

            // Round to 2 decimal places
            bmi = Math.round(bmi * 100) / 100;

            // Determine category and color
            let category, healthRisk, categoryClass;
            if (bmi < 18.5) {
                category = 'Underweight';
                healthRisk = 'Minimal';
                categoryClass = 'category-underweight';
            } else if (bmi >= 18.5 && bmi <= 24.9) {
                category = 'Normal';
                healthRisk = 'Minimal';
                categoryClass = 'category-normal';
            } else if (bmi >= 25 && bmi <= 29.9) {
                category = 'Overweight';
                healthRisk = 'Increased';
                categoryClass = 'category-overweight';
            } else {
                category = 'Obese';
                healthRisk = 'High';
                categoryClass = 'category-obese';
            }

            // Update display
            document.getElementById('bmiValue').textContent = bmi.toFixed(2);
            document.getElementById('bmiCategory').textContent = category;
            document.getElementById('bmiCategory').className = 'bmi-category ' + categoryClass;
            document.getElementById('categoryText').textContent = category;
            document.getElementById('healthRisk').textContent = healthRisk;
        }

        // Calculate on page load
        window.onload = calculateBMI;
    </script>

    <?php if(file_exists('../../footer.php')) { include '../../footer.php'; } ?>
</body>
</html>