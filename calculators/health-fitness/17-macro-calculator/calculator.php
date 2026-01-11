<?php
// calculator.php
// Purpose: Advanced Macro Calculator for Fitness Goals
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php 
    if(file_exists('seo/meta.php')) { include 'seo/meta.php'; } 
    else { echo '<title>Macro Calculator</title>'; }
    
    if(file_exists('seo/og-tags.php')) { include 'seo/og-tags.php'; }
    ?>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root {
            /* Nutrition Theme - Fresh & Vibrant */
            --primary-color: #10B981;
            --secondary-color: #059669;
            --protein-color: #EF4444;
            --carbs-color: #F59E0B;
            --fat-color: #3B82F6;
            --bg-gradient: linear-gradient(135deg, #ECFDF5 0%, #D1FAE5 100%);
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
            max-width: 1300px; 
            margin: 40px auto; 
            padding: 20px; 
        }
        
        /* Header Section */
        .header-section { 
            text-align: center; 
            margin-bottom: 40px; 
            animation: fadeInDown 0.8s ease;
        }
        .macro-badge { 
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
            gap: 50px;
            flex-wrap: wrap;
            position: relative;
            overflow: hidden;
            animation: fadeInUp 0.8s ease;
        }

        .calc-card::before {
            content: '🥗';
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

        .input-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 25px;
        }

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

        /* Gender Toggle */
        .gender-toggle {
            display: flex;
            gap: 10px;
            margin-bottom: 25px;
        }

        .gender-btn {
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

        .gender-btn.active {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            border-color: var(--secondary-color);
        }

        .gender-btn:hover:not(.active) {
            background: #F0FDF4;
        }

        /* Calculate Button */
        .btn-calculate {
            width: 100%;
            padding: 18px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1.15rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
            box-shadow: 0 8px 25px rgba(16, 185, 129, 0.3);
        }

        .btn-calculate:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(16, 185, 129, 0.4);
        }

        /* Results Section */
        .results-section {
            background: linear-gradient(135deg, #10B981, #059669);
            padding: 40px;
            border-radius: 20px;
            color: white;
            text-align: center;
            box-shadow: 0 15px 40px rgba(5, 150, 105, 0.3);
            margin-bottom: 30px;
        }

        .calories-display {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-top: 20px;
        }

        .calorie-box {
            background: rgba(255, 255, 255, 0.15);
            padding: 20px;
            border-radius: 12px;
            backdrop-filter: blur(10px);
        }

        .calorie-label {
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            opacity: 0.9;
        }

        .calorie-value {
            font-size: 2rem;
            font-weight: 800;
            margin-top: 10px;
        }

        /* Macro Cards */
        .macro-cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .macro-card {
            background: white;
            padding: 30px;
            border-radius: 16px;
            text-align: center;
            border: 3px solid;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .macro-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
        }

        .macro-card.protein {
            border-color: #FEE2E2;
        }
        .macro-card.protein::before {
            background: var(--protein-color);
        }

        .macro-card.carbs {
            border-color: #FEF3C7;
        }
        .macro-card.carbs::before {
            background: var(--carbs-color);
        }

        .macro-card.fat {
            border-color: #DBEAFE;
        }
        .macro-card.fat::before {
            background: var(--fat-color);
        }

        .macro-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .macro-icon {
            font-size: 3rem;
            margin-bottom: 15px;
        }

        .macro-name {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 15px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .macro-grams {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .macro-card.protein .macro-grams { color: var(--protein-color); }
        .macro-card.carbs .macro-grams { color: var(--carbs-color); }
        .macro-card.fat .macro-grams { color: var(--fat-color); }

        .macro-details {
            display: flex;
            justify-content: space-around;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 2px solid #F1F5F9;
        }

        .macro-detail {
            text-align: center;
        }

        .macro-detail-label {
            font-size: 0.75rem;
            color: var(--text-light);
            margin-bottom: 5px;
        }

        .macro-detail-value {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--text-dark);
        }

        /* Macro Pie Chart */
        .macro-chart {
            background: linear-gradient(135deg, #F0FDF4, #DCFCE7);
            padding: 30px;
            border-radius: 16px;
            border: 2px solid #BBF7D0;
            margin-bottom: 25px;
        }

        .chart-title {
            font-weight: 700;
            color: var(--text-dark);
            font-size: 1.2rem;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .pie-chart {
            width: 200px;
            height: 200px;
            border-radius: 50%;
            margin: 0 auto 20px;
            position: relative;
        }

        .chart-legend {
            display: flex;
            justify-content: center;
            gap: 30px;
            flex-wrap: wrap;
        }

        .legend-item {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .legend-color {
            width: 20px;
            height: 20px;
            border-radius: 4px;
        }

        .legend-label {
            font-size: 0.9rem;
            color: var(--text-dark);
            font-weight: 600;
        }

        /* Food Examples */
        .food-examples {
            background: linear-gradient(135deg, #FEF3C7, #FDE68A);
            padding: 30px;
            border-radius: 16px;
            border-left: 5px solid #F59E0B;
        }

        .food-examples h3 {
            color: #D97706;
            margin-bottom: 20px;
            font-size: 1.2rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .food-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .food-category {
            background: white;
            padding: 20px;
            border-radius: 12px;
        }

        .food-category h4 {
            font-size: 1rem;
            margin-bottom: 10px;
            font-weight: 700;
        }

        .food-category.protein h4 { color: var(--protein-color); }
        .food-category.carbs h4 { color: var(--carbs-color); }
        .food-category.fat h4 { color: var(--fat-color); }

        .food-list {
            list-style: none;
            font-size: 0.9rem;
            color: var(--text-dark);
        }

        .food-list li {
            padding: 5px 0;
            padding-left: 20px;
            position: relative;
        }

        .food-list li:before {
            content: '•';
            position: absolute;
            left: 0;
            font-weight: 700;
        }

        /* Animations */
        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .calc-card { padding: 30px 20px; gap: 30px; }
            .header-section h1 { font-size: 2rem; }
            .input-section { padding: 25px; }
            .input-row { grid-template-columns: 1fr; }
            .macro-cards { grid-template-columns: 1fr; }
            .calories-display { grid-template-columns: 1fr; }
            .food-grid { grid-template-columns: 1fr; }
        }

    </style>
</head>
<body>

    <?php if(file_exists('../../header.php')) { include '../../header.php'; } ?>

    <div class="calculator-container">
        <div class="header-section">
            <span class="macro-badge">🥗 Nutrition & Fitness</span>
            <h1>Macro Calculator</h1>
            <p>Calculate Your Perfect Protein, Carbs & Fats for Your Goals</p>
        </div>

        <div class="calc-card">
            
            <div class="col-left">
                <div class="input-section">
                    <div class="section-title">
                        <i class="fas fa-user"></i>
                        <span>Personal Information</span>
                    </div>

                    <div class="gender-toggle">
                        <button class="gender-btn active" id="btnMale" onclick="setGender('male')">👨 Male</button>
                        <button class="gender-btn" id="btnFemale" onclick="setGender('female')">👩 Female</button>
                    </div>

                    <div class="input-row">
                        <div class="input-group">
                            <label for="age">Age (years)</label>
                            <div class="input-wrapper">
                                <i class="fas fa-birthday-cake"></i>
                                <input type="number" id="age" value="30" min="15" max="100" oninput="calculateMacros()">
                            </div>
                        </div>
                        <div class="input-group">
                            <label for="weight">Weight (kg)</label>
                            <div class="input-wrapper">
                                <i class="fas fa-weight"></i>
                                <input type="number" id="weight" value="70" min="30" max="300" oninput="calculateMacros()">
                            </div>
                        </div>
                    </div>

                    <div class="input-group">
                        <label for="height">Height (cm)</label>
                        <div class="input-wrapper">
                            <i class="fas fa-ruler-vertical"></i>
                            <input type="number" id="height" value="170" min="100" max="250" oninput="calculateMacros()">
                        </div>
                    </div>

                    <div class="input-group">
                        <label for="activity">Activity Level</label>
                        <div class="input-wrapper">
                            <i class="fas fa-running"></i>
                            <select id="activity" onchange="calculateMacros()">
                                <option value="1.2">Sedentary (Little/no exercise)</option>
                                <option value="1.375">Lightly Active (1-3 days/week)</option>
                                <option value="1.55" selected>Moderately Active (3-5 days/week)</option>
                                <option value="1.725">Very Active (6-7 days/week)</option>
                                <option value="1.9">Extremely Active (Athlete)</option>
                            </select>
                        </div>
                    </div>

                    <div class="input-group">
                        <label for="goal">Your Goal</label>
                        <div class="input-wrapper">
                            <i class="fas fa-bullseye"></i>
                            <select id="goal" onchange="calculateMacros()">
                                <option value="loss">Weight Loss (Fat Loss)</option>
                                <option value="maintain" selected>Maintain Weight</option>
                                <option value="gain">Muscle Gain (Bulking)</option>
                            </select>
                        </div>
                    </div>

                    <div class="input-group">
                        <label for="diet">Diet Style</label>
                        <div class="input-wrapper">
                            <i class="fas fa-utensils"></i>
                            <select id="diet" onchange="calculateMacros()">
                                <option value="balanced" selected>Balanced</option>
                                <option value="low-carb">Low Carb</option>
                                <option value="high-protein">High Protein</option>
                                <option value="keto">Keto</option>
                            </select>
                        </div>
                    </div>

                    <button class="btn-calculate" onclick="calculateMacros()">
                        <i class="fas fa-calculator"></i> Calculate My Macros
                    </button>
                </div>
            </div>

            <div class="col-right">
                <div id="resultsContainer" style="display:none;">
                    
                    <div class="results-section">
                        <h3 style="margin-bottom: 10px; font-size: 1.1rem; opacity: 0.9;">Daily Calorie Target</h3>
                        <div class="calories-display">
                            <div class="calorie-box">
                                <div class="calorie-label">BMR</div>
                                <div class="calorie-value" id="bmr">—</div>
                            </div>
                            <div class="calorie-box">
                                <div class="calorie-label">TDEE</div>
                                <div class="calorie-value" id="tdee">—</div>
                            </div>
                            <div class="calorie-box">
                                <div class="calorie-label">Target</div>
                                <div class="calorie-value" id="target">—</div>
                            </div>
                        </div>
                    </div>

                    <div class="macro-cards">
                        <div class="macro-card protein">
                            <div class="macro-icon">🍗</div>
                            <div class="macro-name">Protein</div>
                            <div class="macro-grams" id="proteinGrams">0g</div>
                            <div class="macro-details">
                                <div class="macro-detail">
                                    <div class="macro-detail-label">Calories</div>
                                    <div class="macro-detail-value" id="proteinCals">0</div>
                                </div>
                                <div class="macro-detail">
                                    <div class="macro-detail-label">Percent</div>
                                    <div class="macro-detail-value" id="proteinPercent">0%</div>
                                </div>
                            </div>
                        </div>

                        <div class="macro-card carbs">
                            <div class="macro-icon">🍞</div>
                            <div class="macro-name">Carbs</div>
                            <div class="macro-grams" id="carbsGrams">0g</div>
                            <div class="macro-details">
                                <div class="macro-detail">
                                    <div class="macro-detail-label">Calories</div>
                                    <div class="macro-detail-value" id="carbsCals">0</div>
                                </div>
                                <div class="macro-detail">
                                    <div class="macro-detail-label">Percent</div>
                                    <div class="macro-detail-value" id="carbsPercent">0%</div>
                                </div>
                            </div>
                        </div>

                        <div class="macro-card fat">
                            <div class="macro-icon">🥑</div>
                            <div class="macro-name">Fats</div>
                            <div class="macro-grams" id="fatGrams">0g</div>
                            <div class="macro-details">
                                <div class="macro-detail">
                                    <div class="macro-detail-label">Calories</div>
                                    <div class="macro-detail-value" id="fatCals">0</div>
                                </div>
                                <div class="macro-detail">
                                    <div class="macro-detail-label">Percent</div>
                                    <div class="macro-detail-value" id="fatPercent">0%</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="macro-chart">
                        <div class="chart-title">
                            <i class="fas fa-chart-pie"></i>
                            <span>Macro Distribution</span>
                        </div>
                        <div class="chart-legend">
                            <div class="legend-item">
                                <div class="legend-color" style="background: var(--protein-color);"></div>
                                <span class="legend-label" id="legendProtein">Protein: 0%</span>
                            </div>
                            <div class="legend-item">
                                <div class="legend-color" style="background: var(--carbs-color);"></div>
                                <span class="legend-label" id="legendCarbs">Carbs: 0%</span>
                            </div>
                            <div class="legend-item">
                                <div class="legend-color" style="background: var(--fat-color);"></div>
                                <span class="legend-label" id="legendFat">Fats: 0%</span>
                            </div>
                        </div>
                    </div>

                </div>

                <div id="placeholderMessage" style="text-align: center; padding: 80px 20px; color: var(--text-light);">
                    <i class="fas fa-utensils" style="font-size: 4rem; color: #BBF7D0; margin-bottom: 20px;"></i>
                    <h3 style="color: var(--text-dark); margin-bottom: 10px;">Ready to Calculate?</h3>
                    <p>Enter your details to get personalized macronutrient targets!</p>
                </div>

                <div class="food-examples">
                    <h3><i class="fas fa-apple-alt"></i> Food Examples by Macro</h3>
                    <div class="food-grid">
                        <div class="food-category protein">
                            <h4>🍗 Protein Sources</h4>
                            <ul class="food-list">
                                <li>Chicken Breast</li>
                                <li>Eggs</li>
                                <li>Greek Yogurt</li>
                                <li>Fish (Salmon, Tuna)</li>
                                <li>Lean Beef</li>
                                <li>Protein Powder</li>
                            </ul>
                        </div>
                        <div class="food-category carbs">
                            <h4>🍞 Carb Sources</h4>
                            <ul class="food-list">
                                <li>Brown Rice</li>
                                <li>Oats</li>
                                <li>Sweet Potato</li>
                                <li>Whole Wheat Bread</li>
                                <li>Fruits</li>
                                <li>Quinoa</li>
                            </ul>
                        </div>
                        <div class="food-category fat">
                            <h4>🥑 Healthy Fats</h4>
                            <ul class="food-list">
                                <li>Avocado</li>
                                <li>Nuts & Seeds</li>
                                <li>Olive Oil</li>
                                <li>Fatty Fish</li>
                                <li>Nut Butters</li>
                                <li>Dark Chocolate</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php if(file_exists('seo/schema.php')) { include 'seo/schema.php'; } ?>

    <script>
        let currentGender = 'male';

        function setGender(gender) {
            currentGender = gender;
            if (gender === 'male') {
                document.getElementById('btnMale').classList.add('active');
                document.getElementById('btnFemale').classList.remove('active');
            } else {
                document.getElementById('btnFemale').classList.add('active');
                document.getElementById('btnMale').classList.remove('active');
            }
            calculateMacros();
        }

        function calculateMacros() {
            const age = parseInt(document.getElementById('age').value);
            const weight = parseFloat(document.getElementById('weight').value);
            const height = parseFloat(document.getElementById('height').value);
            const activity = parseFloat(document.getElementById('activity').value);
            const goal = document.getElementById('goal').value;
            const diet = document.getElementById('diet').value;

            if (!age || !weight || !height) return;

            // Calculate BMR (Mifflin-St Jeor Equation)
            let bmr;
            if (currentGender === 'male') {
                bmr = (10 * weight) + (6.25 * height) - (5 * age) + 5;
            } else {
                bmr = (10 * weight) + (6.25 * height) - (5 * age) - 161;
            }

            // Calculate TDEE
            const tdee = bmr * activity;

            // Adjust for goal
            let target;
            if (goal === 'loss') {
                target = tdee * 0.85; // 15% deficit
            } else if (goal === 'gain') {
                target = tdee * 1.10; // 10% surplus
            } else {
                target = tdee;
            }

            // Calculate macros based on diet style
            let proteinRatio, carbsRatio, fatRatio;
            
            switch(diet) {
                case 'balanced':
                    proteinRatio = 0.30;
                    carbsRatio = 0.40;
                    fatRatio = 0.30;
                    break;
                case 'low-carb':
                    proteinRatio = 0.35;
                    carbsRatio = 0.25;
                    fatRatio = 0.40;
                    break;
                case 'high-protein':
                    proteinRatio = 0.40;
                    carbsRatio = 0.35;
                    fatRatio = 0.25;
                    break;
                case 'keto':
                    proteinRatio = 0.25;
                    carbsRatio = 0.05;
                    fatRatio = 0.70;
                    break;
                default:
                    proteinRatio = 0.30;
                    carbsRatio = 0.40;
                    fatRatio = 0.30;
            }

            const proteinCals = target * proteinRatio;
            const carbsCals = target * carbsRatio;
            const fatCals = target * fatRatio;

            const proteinGrams = Math.round(proteinCals / 4);
            const carbsGrams = Math.round(carbsCals / 4);
            const fatGrams = Math.round(fatCals / 9);

            const proteinPercent = Math.round(proteinRatio * 100);
            const carbsPercent = Math.round(carbsRatio * 100);
            const fatPercent = Math.round(fatRatio * 100);

            // Update UI
            document.getElementById('resultsContainer').style.display = 'block';
            document.getElementById('placeholderMessage').style.display = 'none';

            document.getElementById('bmr').textContent = Math.round(bmr);
            document.getElementById('tdee').textContent = Math.round(tdee);
            document.getElementById('target').textContent = Math.round(target);

            document.getElementById('proteinGrams').textContent = proteinGrams + 'g';
            document.getElementById('proteinCals').textContent = Math.round(proteinCals);
            document.getElementById('proteinPercent').textContent = proteinPercent + '%';

            document.getElementById('carbsGrams').textContent = carbsGrams + 'g';
            document.getElementById('carbsCals').textContent = Math.round(carbsCals);
            document.getElementById('carbsPercent').textContent = carbsPercent + '%';

            document.getElementById('fatGrams').textContent = fatGrams + 'g';
            document.getElementById('fatCals').textContent = Math.round(fatCals);
            document.getElementById('fatPercent').textContent = fatPercent + '%';

            document.getElementById('legendProtein').textContent = `Protein: ${proteinPercent}%`;
            document.getElementById('legendCarbs').textContent = `Carbs: ${carbsPercent}%`;
            document.getElementById('legendFat').textContent = `Fats: ${fatPercent}%`;
        }

        // Calculate on page load
        window.onload = function() {
            calculateMacros();
        };
    </script>

    <?php if(file_exists('../../footer.php')) { include '../../footer.php'; } ?>
</body>
</html>