<?php
// calculator.php
// Purpose: Calorie Calculator (Basal Metabolic Rate & Daily Calorie Needs)
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php 
    if(file_exists('seo/meta.php')) { include 'seo/meta.php'; } 
    else { echo '<title>Calorie Calculator</title>'; }
    
    if(file_exists('seo/og-tags.php')) { include 'seo/og-tags.php'; }
    ?>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root {
            /* Nutrition Theme - Energy & Vitality */
            --primary-color: #F59E0B;
            --secondary-color: #D97706;
            --bg-gradient: linear-gradient(135deg, #FFFBEB 0%, #FEF3C7 100%);
            --text-dark: #1E293B;
            --text-light: #64748B;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--bg-gradient);
            min-height: 100vh;
            padding: 0;
        }
        
        .calculator-container { 
            max-width: 1100px; 
            margin: 40px auto; 
            padding: 20px; 
        }
        
        /* Header Section */
        .header-section { 
            text-align: center; 
            margin-bottom: 40px; 
        }
        .nutrition-badge { 
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); 
            color: white; 
            padding: 8px 25px; 
            border-radius: 25px; 
            font-size: 0.85rem; 
            font-weight: 600; 
            text-transform: uppercase; 
            letter-spacing: 1.5px;
            display: inline-block;
            box-shadow: 0 4px 15px rgba(245, 158, 11, 0.3);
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
            box-shadow: 0 20px 60px rgba(245, 158, 11, 0.15);
            display: flex;
            flex-wrap: wrap;
            gap: 50px;
            position: relative;
            overflow: hidden;
        }

        .calc-card::before {
            content: '🍎';
            position: absolute;
            font-size: 300px;
            opacity: 0.03;
            right: -50px;
            bottom: -50px;
            transform: rotate(-15deg);
        }

        .col-left, .col-right { flex: 1; min-width: 320px; position: relative; z-index: 1; }

        /* Input Section */
        .input-section {
            background: linear-gradient(135deg, #FEFCE8, #FEF7C3);
            padding: 35px;
            border-radius: 20px;
            border: 2px solid #FDE68A;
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
            border: 2px solid #FDE68A;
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
            box-shadow: 0 0 0 4px rgba(245, 158, 11, 0.1);
            transform: translateY(-2px);
        }

        /* Gender Toggle */
        .gender-toggle {
            display: flex;
            gap: 10px;
            margin-bottom: 25px;
        }

        .gender-btn {
            flex: 1;
            padding: 12px;
            border: 2px solid #FDE68A;
            background: white;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            color: var(--text-dark);
        }

        .gender-btn.active {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            border-color: var(--secondary-color);
        }

        .gender-btn:hover:not(.active) {
            background: #FEFCE8;
        }

        .activity-levels {
            margin-top: 20px;
        }

        .activity-option {
            display: flex;
            align-items: center;
            padding: 12px 15px;
            margin-bottom: 10px;
            border: 2px solid #FDE68A;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .activity-option:hover {
            background: #FEFCE8;
        }

        .activity-option.active {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            border-color: var(--secondary-color);
        }

        .activity-option input[type="radio"] {
            margin-right: 12px;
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
            box-shadow: 0 4px 15px rgba(245, 158, 11, 0.3);
        }

        .btn-calculate:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(245, 158, 11, 0.4);
        }

        /* Results Section */
        .results-section {
            background: #F8FAFC;
            padding: 30px;
            border-radius: 16px;
            margin-bottom: 25px;
        }

        .calorie-display {
            text-align: center;
            padding: 30px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            border-radius: 16px;
            margin-bottom: 25px;
        }

        .calorie-value {
            font-size: 4rem;
            font-weight: 800;
            margin: 15px 0;
        }

        .calorie-label {
            font-size: 1.1rem;
            text-transform: uppercase;
            opacity: 0.9;
        }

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
            background: #FFEDD5;
            border-left: 5px solid #F59E0B;
            padding: 25px;
            border-radius: 16px;
            margin-top: 20px;
        }

        .info-section h3 { color: #B45309; margin-bottom: 15px; }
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
            <span class="nutrition-badge">Nutrition</span>
            <h1>Calorie Calculator</h1>
            <p>Calculate your daily calorie needs for weight management</p>
        </div>

        <div class="calc-card">
            <div class="col-left">
                <div class="input-section">
                    <div class="section-title">
                        <i class="fas fa-user"></i>
                        Personal Information
                    </div>
                    
                    <div class="gender-toggle">
                        <button class="gender-btn active" onclick="setGender('male')">Male</button>
                        <button class="gender-btn" onclick="setGender('female')">Female</button>
                    </div>
                    
                    <div class="input-group">
                        <label for="age">Age</label>
                        <div class="input-wrapper">
                            <i class="fas fa-birthday-cake"></i>
                            <input type="number" id="age" value="30" min="1" max="120" oninput="calculateCalories()">
                        </div>
                    </div>
                    
                    <div class="input-group">
                        <label for="height">Height (cm)</label>
                        <div class="input-wrapper">
                            <i class="fas fa-ruler-vertical"></i>
                            <input type="number" id="height" value="170" min="1" step="0.1" oninput="calculateCalories()">
                        </div>
                    </div>
                    
                    <div class="input-group">
                        <label for="weight">Weight (kg)</label>
                        <div class="input-wrapper">
                            <i class="fas fa-weight"></i>
                            <input type="number" id="weight" value="70" min="1" step="0.1" oninput="calculateCalories()">
                        </div>
                    </div>
                    
                    <div class="section-title">
                        <i class="fas fa-running"></i>
                        Activity Level
                    </div>
                    
                    <div class="activity-levels">
                        <div class="activity-option active" onclick="setActivity('sedentary')">
                            <input type="radio" name="activity" id="sedentary" checked>
                            <label for="sedentary">Sedentary (little or no exercise)</label>
                        </div>
                        <div class="activity-option" onclick="setActivity('light')">
                            <input type="radio" name="activity" id="light">
                            <label for="light">Lightly active (light exercise 1-3 days/week)</label>
                        </div>
                        <div class="activity-option" onclick="setActivity('moderate')">
                            <input type="radio" name="activity" id="moderate">
                            <label for="moderate">Moderately active (moderate exercise 3-5 days/week)</label>
                        </div>
                        <div class="activity-option" onclick="setActivity('very')">
                            <input type="radio" name="activity" id="very">
                            <label for="very">Very active (hard exercise 6-7 days/week)</label>
                        </div>
                        <div class="activity-option" onclick="setActivity('extra')">
                            <input type="radio" name="activity" id="extra">
                            <label for="extra">Extra active (very hard exercise & physical job)</label>
                        </div>
                    </div>
                    
                    <button class="btn-calculate" onclick="calculateCalories()">
                        <i class="fas fa-calculator"></i> Calculate Calories
                    </button>
                </div>

                <div class="info-section">
                    <h3>💡 Calorie Information</h3>
                    <ul>
                        <li><strong>BMR (Basal Metabolic Rate)</strong> is the number of calories your body needs at rest</li>
                        <li><strong>TDEE (Total Daily Energy Expenditure)</strong> includes activity level</li>
                        <li>To lose weight: consume 500-1000 calories less than TDEE</li>
                        <li>To gain weight: consume 300-500 calories more than TDEE</li>
                        <li>To maintain weight: consume calories equal to TDEE</li>
                        <li>Consult a nutritionist for personalized advice</li>
                    </ul>
                </div>
            </div>

            <div class="col-right">
                <div class="results-section">
                    <div class="calorie-display">
                        <div class="calorie-label">Daily Calorie Needs</div>
                        <div class="calorie-value" id="calorieValue">0</div>
                        <div class="calorie-label">calories per day</div>
                    </div>

                    <div class="breakdown-grid">
                        <div class="breakdown-card">
                            <div class="breakdown-value" id="bmrValue">0</div>
                            <div class="breakdown-label">BMR (Basal)</div>
                        </div>
                        <div class="breakdown-card">
                            <div class="breakdown-value" id="tdeeValue">0</div>
                            <div class="breakdown-label">TDEE (Total)</div>
                        </div>
                        <div class="breakdown-card">
                            <div class="breakdown-value" id="weightLoss">0</div>
                            <div class="breakdown-label">Weight Loss</div>
                        </div>
                        <div class="breakdown-card">
                            <div class="breakdown-value" id="weightGain">0</div>
                            <div class="breakdown-label">Weight Gain</div>
                        </div>
                    </div>
                </div>

                <div class="info-section">
                    <h3>📊 Weight Management</h3>
                    <ul>
                        <li><strong>Mild Weight Loss:</strong> 500 cal/day deficit (0.5kg/week)</li>
                        <li><strong>Moderate Loss:</strong> 750 cal/day deficit (0.75kg/week)</li>
                        <li><strong>Healthy Gain:</strong> 300-500 cal/day surplus</li>
                        <li>Combine with exercise for best results</li>
                        <li>Track consistently for accurate results</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <?php if(file_exists('seo/schema.php')) { include 'seo/schema.php'; } ?>

    <script>
        let currentGender = 'male';
        let currentActivity = 'sedentary';

        function setGender(gender) {
            currentGender = gender;
            
            // Update button states
            document.querySelectorAll('.gender-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            event.target.classList.add('active');
            
            calculateCalories();
        }

        function setActivity(activity) {
            currentActivity = activity;
            
            // Update option states
            document.querySelectorAll('.activity-option').forEach(option => {
                option.classList.remove('active');
            });
            event.target.classList.add('active');
            
            // Update radio selection
            document.getElementById(activity).checked = true;
            
            calculateCalories();
        }

        function calculateCalories() {
            const age = parseFloat(document.getElementById('age').value) || 0;
            const height = parseFloat(document.getElementById('height').value) || 0;
            const weight = parseFloat(document.getElementById('weight').value) || 0;

            if (age <= 0 || height <= 0 || weight <= 0) {
                document.getElementById('calorieValue').textContent = '0';
                document.getElementById('bmrValue').textContent = '0';
                document.getElementById('tdeeValue').textContent = '0';
                document.getElementById('weightLoss').textContent = '0';
                document.getElementById('weightGain').textContent = '0';
                return;
            }

            // Calculate BMR using Mifflin-St Jeor Equation
            let bmr;
            if (currentGender === 'male') {
                bmr = 10 * weight + 6.25 * height - 5 * age + 5;
            } else {
                bmr = 10 * weight + 6.25 * height - 5 * age - 161;
            }

            // Activity multipliers
            let activityMultiplier;
            switch(currentActivity) {
                case 'sedentary': activityMultiplier = 1.2; break;
                case 'light': activityMultiplier = 1.375; break;
                case 'moderate': activityMultiplier = 1.55; break;
                case 'very': activityMultiplier = 1.725; break;
                case 'extra': activityMultiplier = 1.9; break;
                default: activityMultiplier = 1.2;
            }

            // Calculate TDEE (Total Daily Energy Expenditure)
            const tdee = bmr * activityMultiplier;

            // Calculate weight management values
            const weightLoss = tdee - 500; // 500 cal deficit for 0.5kg/week loss
            const weightGain = tdee + 500; // 500 cal surplus for gain

            // Update display
            document.getElementById('bmrValue').textContent = Math.round(bmr);
            document.getElementById('tdeeValue').textContent = Math.round(tdee);
            document.getElementById('calorieValue').textContent = Math.round(tdee);
            document.getElementById('weightLoss').textContent = Math.round(weightLoss);
            document.getElementById('weightGain').textContent = Math.round(weightGain);
        }

        // Calculate on page load
        window.onload = calculateCalories;
    </script>

    <?php if(file_exists('../../footer.php')) { include '../../footer.php'; } ?>
</body>
</html>