<?php
// calculator.php
// Purpose: Advanced Water Intake Calculator with Hydration Tracking
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php 
    if(file_exists('seo/meta.php')) { include 'seo/meta.php'; } 
    else { echo '<title>Water Intake Calculator</title>'; }
    
    if(file_exists('seo/og-tags.php')) { include 'seo/og-tags.php'; }
    ?>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root {
            /* Water Theme - Fresh & Clean */
            --primary-color: #06B6D4;
            --secondary-color: #0891B2;
            --accent-color: #67E8F9;
            --dark-blue: #164E63;
            --bg-gradient: linear-gradient(135deg, #E0F2FE 0%, #BAE6FD 100%);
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
            max-width: 1200px; 
            margin: 40px auto; 
            padding: 20px; 
        }
        
        /* Header Section */
        .header-section { 
            text-align: center; 
            margin-bottom: 40px; 
            animation: fadeInDown 0.8s ease;
        }
        .water-badge { 
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); 
            color: white; 
            padding: 8px 25px; 
            border-radius: 25px; 
            font-size: 0.85rem; 
            font-weight: 600; 
            text-transform: uppercase; 
            letter-spacing: 1.5px;
            display: inline-block;
            box-shadow: 0 4px 15px rgba(6, 182, 212, 0.3);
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
            box-shadow: 0 20px 60px rgba(6, 182, 212, 0.15);
            display: flex;
            gap: 50px;
            flex-wrap: wrap;
            position: relative;
            overflow: hidden;
            animation: fadeInUp 0.8s ease;
        }

        .calc-card::before {
            content: '💧';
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
            background: linear-gradient(135deg, #F0FDFA, #CCFBF1);
            padding: 35px;
            border-radius: 20px;
            border: 2px solid #A5F3FC;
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
            border: 2px solid #A5F3FC;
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
            box-shadow: 0 0 0 4px rgba(6, 182, 212, 0.1);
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
            border: 2px solid #A5F3FC;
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
            background: #F0FDFA;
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
            box-shadow: 0 8px 25px rgba(6, 182, 212, 0.3);
        }

        .btn-calculate:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(6, 182, 212, 0.4);
        }

        /* Results Section */
        .results-section {
            background: linear-gradient(135deg, #06B6D4, #0891B2);
            padding: 40px;
            border-radius: 20px;
            color: white;
            text-align: center;
            box-shadow: 0 15px 40px rgba(8, 145, 178, 0.3);
            margin-bottom: 30px;
        }

        .result-label {
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            opacity: 0.9;
            font-weight: 500;
        }

        .result-value {
            font-size: 3.5rem;
            font-weight: 800;
            margin: 15px 0;
            text-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }

        .result-subtitle {
            font-size: 1.2rem;
            opacity: 0.95;
            margin-top: 10px;
        }

        /* Water Units Display */
        .water-units {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
            gap: 15px;
            margin-bottom: 30px;
        }

        .unit-card {
            background: linear-gradient(135deg, #F0FDFA, #CCFBF1);
            padding: 25px 20px;
            border-radius: 16px;
            text-align: center;
            border: 2px solid #A5F3FC;
            transition: all 0.3s ease;
        }

        .unit-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(6, 182, 212, 0.15);
        }

        .unit-card-icon {
            font-size: 2rem;
            margin-bottom: 10px;
        }

        .unit-card-value {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 5px;
        }

        .unit-card-label {
            font-size: 0.85rem;
            color: var(--text-light);
            font-weight: 500;
        }

        /* Hydration Schedule */
        .schedule-section {
            background: linear-gradient(135deg, #F0FDFA, #CCFBF1);
            padding: 30px;
            border-radius: 16px;
            border: 2px solid #A5F3FC;
            margin-bottom: 25px;
        }

        .schedule-title {
            font-weight: 700;
            color: var(--text-dark);
            font-size: 1.2rem;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .schedule-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px;
            background: white;
            border-radius: 10px;
            margin-bottom: 10px;
            border-left: 4px solid var(--primary-color);
        }

        .schedule-time {
            font-weight: 700;
            color: var(--primary-color);
            min-width: 100px;
        }

        .schedule-desc {
            color: var(--text-dark);
            font-size: 0.95rem;
        }

        /* Benefits Section */
        .benefits-section {
            background: linear-gradient(135deg, #FEF3C7, #FDE68A);
            padding: 30px;
            border-radius: 16px;
            border-left: 5px solid #F59E0B;
        }

        .benefits-section h3 {
            color: #D97706;
            margin-bottom: 15px;
            font-size: 1.2rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .benefits-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-top: 20px;
        }

        .benefit-item {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #92400E;
            font-size: 0.95rem;
        }

        .benefit-item i {
            color: #F59E0B;
            font-size: 1.2rem;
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
            .result-value { font-size: 2.5rem; }
            .input-section { padding: 25px; }
            .water-units { grid-template-columns: 1fr 1fr; }
        }

    </style>
</head>
<body>

    <?php if(file_exists('../../header.php')) { include '../../header.php'; } ?>

    <div class="calculator-container">
        <div class="header-section">
            <span class="water-badge">💧 Health & Wellness</span>
            <h1>Water Intake Calculator</h1>
            <p>Calculate Your Daily Hydration Needs & Stay Healthy</p>
        </div>

        <div class="calc-card">
            
            <div class="col-left">
                <div class="input-section">
                    <div class="section-title">
                        <i class="fas fa-tint"></i>
                        <span>Personal Information</span>
                    </div>

                    <div class="unit-toggle">
                        <button class="unit-btn active" id="btnKg" onclick="setWeightUnit('kg')">Kilograms (kg)</button>
                        <button class="unit-btn" id="btnLbs" onclick="setWeightUnit('lbs')">Pounds (lbs)</button>
                    </div>

                    <div class="input-group">
                        <label for="weight">Your Body Weight</label>
                        <div class="input-wrapper">
                            <i class="fas fa-weight"></i>
                            <input type="number" id="weight" placeholder="Enter weight" value="70" min="1" oninput="calculateWater()">
                        </div>
                    </div>

                    <div class="input-group">
                        <label for="activity">Activity Level</label>
                        <div class="input-wrapper">
                            <i class="fas fa-running"></i>
                            <select id="activity" onchange="calculateWater()">
                                <option value="1.0">Sedentary (Little or no exercise)</option>
                                <option value="1.2">Lightly Active (1-3 days/week)</option>
                                <option value="1.4" selected>Moderately Active (3-5 days/week)</option>
                                <option value="1.6">Very Active (6-7 days/week)</option>
                                <option value="1.8">Extremely Active (Physical job + training)</option>
                            </select>
                        </div>
                    </div>

                    <div class="input-group">
                        <label for="climate">Climate Conditions</label>
                        <div class="input-wrapper">
                            <i class="fas fa-sun"></i>
                            <select id="climate" onchange="calculateWater()">
                                <option value="0">Normal Climate</option>
                                <option value="0.5">Hot Climate</option>
                                <option value="1.0">Very Hot / Humid Climate</option>
                            </select>
                        </div>
                    </div>

                    <div class="input-group">
                        <label for="health">Health Factors (Optional)</label>
                        <div class="input-wrapper">
                            <i class="fas fa-heartbeat"></i>
                            <select id="health" onchange="calculateWater()">
                                <option value="0">None</option>
                                <option value="0.3">Pregnant</option>
                                <option value="0.5">Breastfeeding</option>
                                <option value="0.3">Sick / Fever</option>
                            </select>
                        </div>
                    </div>

                    <button class="btn-calculate" onclick="calculateWater()">
                        <i class="fas fa-calculator"></i> Calculate Hydration Needs
                    </button>
                </div>

                <div class="benefits-section">
                    <h3><i class="fas fa-heart"></i> Hydration Benefits</h3>
                    <div class="benefits-grid">
                        <div class="benefit-item">
                            <i class="fas fa-check-circle"></i>
                            <span>Boosts Energy</span>
                        </div>
                        <div class="benefit-item">
                            <i class="fas fa-check-circle"></i>
                            <span>Improves Skin</span>
                        </div>
                        <div class="benefit-item">
                            <i class="fas fa-check-circle"></i>
                            <span>Aids Digestion</span>
                        </div>
                        <div class="benefit-item">
                            <i class="fas fa-check-circle"></i>
                            <span>Detoxifies Body</span>
                        </div>
                        <div class="benefit-item">
                            <i class="fas fa-check-circle"></i>
                            <span>Regulates Temperature</span>
                        </div>
                        <div class="benefit-item">
                            <i class="fas fa-check-circle"></i>
                            <span>Supports Weight Loss</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-right">
                <div id="resultsContainer" style="display:none;">
                    
                    <div class="results-section">
                        <div class="result-label">Your Daily Water Intake</div>
                        <div class="result-value" id="mainResult">—</div>
                        <div class="result-subtitle" id="subtitle">—</div>
                    </div>

                    <div class="water-units">
                        <div class="unit-card">
                            <div class="unit-card-icon">🥤</div>
                            <div class="unit-card-value" id="glasses">0</div>
                            <div class="unit-card-label">Glasses (250ml)</div>
                        </div>
                        <div class="unit-card">
                            <div class="unit-card-icon">🍶</div>
                            <div class="unit-card-value" id="bottles">0</div>
                            <div class="unit-card-label">Bottles (500ml)</div>
                        </div>
                        <div class="unit-card">
                            <div class="unit-card-icon">☕</div>
                            <div class="unit-card-value" id="cups">0</div>
                            <div class="unit-card-label">Cups (240ml)</div>
                        </div>
                    </div>

                    <div class="schedule-section">
                        <div class="schedule-title">
                            <i class="fas fa-clock"></i>
                            <span>Suggested Hydration Schedule</span>
                        </div>
                        <div class="schedule-item">
                            <div class="schedule-time">🌅 Morning</div>
                            <div class="schedule-desc">Start with 1-2 glasses after waking up</div>
                        </div>
                        <div class="schedule-item">
                            <div class="schedule-time">🌞 Before Lunch</div>
                            <div class="schedule-desc">Drink 1-2 glasses before meals</div>
                        </div>
                        <div class="schedule-item">
                            <div class="schedule-time">🏃 During Exercise</div>
                            <div class="schedule-desc">Sip water regularly during workouts</div>
                        </div>
                        <div class="schedule-item">
                            <div class="schedule-time">🌆 Evening</div>
                            <div class="schedule-desc">Drink remaining glasses throughout evening</div>
                        </div>
                        <div class="schedule-item">
                            <div class="schedule-time">🌙 Before Bed</div>
                            <div class="schedule-desc">1 glass before sleep (not too late)</div>
                        </div>
                    </div>

                </div>

                <div id="placeholderMessage" style="text-align: center; padding: 80px 20px; color: var(--text-light);">
                    <i class="fas fa-tint" style="font-size: 4rem; color: #A5F3FC; margin-bottom: 20px;"></i>
                    <h3 style="color: var(--text-dark); margin-bottom: 10px;">Ready to Calculate?</h3>
                    <p>Enter your details to discover your personalized hydration needs!</p>
                </div>
            </div>
        </div>
    </div>

    <?php if(file_exists('seo/schema.php')) { include 'seo/schema.php'; } ?>

    <script>
        let currentUnit = 'kg';

        function setWeightUnit(unit) {
            const weight = parseFloat(document.getElementById('weight').value) || 70;
            
            if (unit === 'lbs' && currentUnit === 'kg') {
                document.getElementById('weight').value = Math.round(weight * 2.20462);
                document.getElementById('btnLbs').classList.add('active');
                document.getElementById('btnKg').classList.remove('active');
            } else if (unit === 'kg' && currentUnit === 'lbs') {
                document.getElementById('weight').value = Math.round(weight / 2.20462);
                document.getElementById('btnKg').classList.add('active');
                document.getElementById('btnLbs').classList.remove('active');
            }
            
            currentUnit = unit;
            calculateWater();
        }

        function calculateWater() {
            let weight = parseFloat(document.getElementById('weight').value);
            const activity = parseFloat(document.getElementById('activity').value);
            const climate = parseFloat(document.getElementById('climate').value);
            const health = parseFloat(document.getElementById('health').value);
            
            if (!weight || weight <= 0) return;
            
            // Convert lbs to kg if needed
            if (currentUnit === 'lbs') {
                weight = weight / 2.20462;
            }
            
            // Base calculation: 35ml per kg of body weight
            let baseWater = weight * 35;
            
            // Activity multiplier
            let activityWater = baseWater * activity;
            
            // Climate addition (500ml per level)
            let climateWater = climate * 500;
            
            // Health factor addition (500ml per level)
            let healthWater = health * 500;
            
            // Total water in ml
            let totalWaterMl = activityWater + climateWater + healthWater;
            
            // Convert to different units
            let liters = (totalWaterMl / 1000).toFixed(1);
            let flOz = (totalWaterMl / 29.5735).toFixed(0);
            let glasses = Math.ceil(totalWaterMl / 250);
            let bottles = Math.ceil(totalWaterMl / 500);
            let cups = Math.ceil(totalWaterMl / 240);
            
            // Update UI
            document.getElementById('resultsContainer').style.display = 'block';
            document.getElementById('placeholderMessage').style.display = 'none';
            
            document.getElementById('mainResult').innerText = liters + ' L';
            document.getElementById('subtitle').innerText = `${flOz} fl oz per day`;
            
            document.getElementById('glasses').innerText = glasses;
            document.getElementById('bottles').innerText = bottles;
            document.getElementById('cups').innerText = cups;
        }

        // Calculate on page load
        window.onload = function() {
            calculateWater();
        };
    </script>

    <?php if(file_exists('../../footer.php')) { include '../../footer.php'; } ?>
</body>
</html>