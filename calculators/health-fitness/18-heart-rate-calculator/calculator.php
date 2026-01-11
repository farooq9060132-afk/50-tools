<?php
// calculator.php
// Purpose: Advanced Heart Rate Calculator with Training Zones
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php 
    if(file_exists('seo/meta.php')) { include 'seo/meta.php'; } 
    else { echo '<title>Heart Rate Calculator</title>'; }
    
    if(file_exists('seo/og-tags.php')) { include 'seo/og-tags.php'; }
    ?>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root {
            /* Heart Rate Theme - Vibrant & Energetic */
            --primary-color: #EF4444;
            --secondary-color: #DC2626;
            --zone1-color: #10B981;
            --zone2-color: #3B82F6;
            --zone3-color: #F59E0B;
            --zone4-color: #F97316;
            --zone5-color: #EF4444;
            --bg-gradient: linear-gradient(135deg, #FEF2F2 0%, #FEE2E2 100%);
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
        .heart-badge { 
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); 
            color: white; 
            padding: 8px 25px; 
            border-radius: 25px; 
            font-size: 0.85rem; 
            font-weight: 600; 
            text-transform: uppercase; 
            letter-spacing: 1.5px;
            display: inline-block;
            box-shadow: 0 4px 15px rgba(239, 68, 68, 0.3);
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
            box-shadow: 0 20px 60px rgba(239, 68, 68, 0.15);
            display: flex;
            gap: 50px;
            flex-wrap: wrap;
            position: relative;
            overflow: hidden;
            animation: fadeInUp 0.8s ease;
        }

        .calc-card::before {
            content: '❤️';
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
            background: linear-gradient(135deg, #FEF2F2, #FEE2E2);
            padding: 35px;
            border-radius: 20px;
            border: 2px solid #FECACA;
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
            border: 2px solid #FECACA;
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
            box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.1);
            transform: translateY(-2px);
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
            box-shadow: 0 8px 25px rgba(239, 68, 68, 0.3);
        }

        .btn-calculate:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(239, 68, 68, 0.4);
        }

        /* Heart Rate Display */
        .hr-display {
            background: linear-gradient(135deg, #EF4444, #DC2626);
            padding: 40px;
            border-radius: 20px;
            color: white;
            text-align: center;
            box-shadow: 0 15px 40px rgba(220, 38, 38, 0.3);
            margin-bottom: 30px;
        }

        .hr-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-top: 20px;
        }

        .hr-box {
            background: rgba(255, 255, 255, 0.15);
            padding: 20px;
            border-radius: 12px;
            backdrop-filter: blur(10px);
        }

        .hr-label {
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            opacity: 0.9;
        }

        .hr-value {
            font-size: 2.5rem;
            font-weight: 800;
            margin-top: 10px;
        }

        /* Training Zones */
        .zones-section {
            margin-bottom: 30px;
        }

        .zones-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .zone-card {
            background: white;
            padding: 25px;
            border-radius: 16px;
            margin-bottom: 15px;
            border-left: 6px solid;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }

        .zone-card:hover {
            transform: translateX(5px);
            box-shadow: 0 6px 25px rgba(0, 0, 0, 0.1);
        }

        .zone-card.zone1 { border-color: var(--zone1-color); }
        .zone-card.zone2 { border-color: var(--zone2-color); }
        .zone-card.zone3 { border-color: var(--zone3-color); }
        .zone-card.zone4 { border-color: var(--zone4-color); }
        .zone-card.zone5 { border-color: var(--zone5-color); }

        .zone-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }

        .zone-name {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--text-dark);
        }

        .zone-range {
            font-size: 1.3rem;
            font-weight: 800;
        }

        .zone-card.zone1 .zone-range { color: var(--zone1-color); }
        .zone-card.zone2 .zone-range { color: var(--zone2-color); }
        .zone-card.zone3 .zone-range { color: var(--zone3-color); }
        .zone-card.zone4 .zone-range { color: var(--zone4-color); }
        .zone-card.zone5 .zone-range { color: var(--zone5-color); }

        .zone-description {
            color: var(--text-light);
            font-size: 0.9rem;
            line-height: 1.6;
        }

        .zone-bar {
            width: 100%;
            height: 8px;
            background: #F1F5F9;
            border-radius: 4px;
            overflow: hidden;
            margin-top: 10px;
        }

        .zone-bar-fill {
            height: 100%;
            width: 0%;
            border-radius: 4px;
            transition: width 1s ease;
        }

        .zone-card.zone1 .zone-bar-fill { background: var(--zone1-color); }
        .zone-card.zone2 .zone-bar-fill { background: var(--zone2-color); }
        .zone-card.zone3 .zone-bar-fill { background: var(--zone3-color); }
        .zone-card.zone4 .zone-bar-fill { background: var(--zone4-color); }
        .zone-card.zone5 .zone-bar-fill { background: var(--zone5-color); }

        /* Benefits Section */
        .benefits-section {
            background: linear-gradient(135deg, #DBEAFE, #BFDBFE);
            padding: 30px;
            border-radius: 16px;
            border-left: 5px solid #3B82F6;
        }

        .benefits-section h3 {
            color: #1E40AF;
            margin-bottom: 20px;
            font-size: 1.2rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .benefits-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }

        .benefit-item {
            background: white;
            padding: 15px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .benefit-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #3B82F6, #2563EB);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.2rem;
        }

        .benefit-text {
            flex: 1;
            font-size: 0.95rem;
            color: var(--text-dark);
            font-weight: 600;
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

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .calc-card { padding: 30px 20px; gap: 30px; }
            .header-section h1 { font-size: 2rem; }
            .input-section { padding: 25px; }
            .input-row { grid-template-columns: 1fr; }
            .hr-grid { grid-template-columns: 1fr; }
            .benefits-grid { grid-template-columns: 1fr; }
        }

    </style>
</head>
<body>

    <?php if(file_exists('../../header.php')) { include '../../header.php'; } ?>

    <div class="calculator-container">
        <div class="header-section">
            <span class="heart-badge">❤️ Health & Fitness</span>
            <h1>Heart Rate Calculator</h1>
            <p>Calculate Your Maximum HR & Optimal Training Zones</p>
        </div>

        <div class="calc-card">
            
            <div class="col-left">
                <div class="input-section">
                    <div class="section-title">
                        <i class="fas fa-heartbeat"></i>
                        <span>Your Information</span>
                    </div>

                    <div class="input-row">
                        <div class="input-group">
                            <label for="age">Age (years)</label>
                            <div class="input-wrapper">
                                <i class="fas fa-birthday-cake"></i>
                                <input type="number" id="age" value="30" min="15" max="100" oninput="calculateHR()">
                            </div>
                        </div>
                        <div class="input-group">
                            <label for="restingHR">Resting Heart Rate (BPM)</label>
                            <div class="input-wrapper">
                                <i class="fas fa-bed"></i>
                                <input type="number" id="restingHR" value="70" min="40" max="120" oninput="calculateHR()">
                            </div>
                        </div>
                    </div>

                    <div class="input-group">
                        <label for="fitnessLevel">Fitness Level</label>
                        <div class="input-wrapper">
                            <i class="fas fa-dumbbell"></i>
                            <select id="fitnessLevel" onchange="calculateHR()">
                                <option value="beginner">Beginner (Just Starting)</option>
                                <option value="intermediate" selected>Intermediate (Regular Exercise)</option>
                                <option value="advanced">Advanced (Very Active)</option>
                                <option value="athlete">Athlete (Competitive)</option>
                            </select>
                        </div>
                    </div>

                    <div class="input-group">
                        <label for="trainingGoal">Training Goal</label>
                        <div class="input-wrapper">
                            <i class="fas fa-bullseye"></i>
                            <select id="trainingGoal" onchange="calculateHR()">
                                <option value="recovery">Recovery & Warm-up</option>
                                <option value="fat-burn">Fat Burning</option>
                                <option value="cardio" selected>Cardiovascular Fitness</option>
                                <option value="performance">Performance & Endurance</option>
                                <option value="peak">Peak Performance</option>
                            </select>
                        </div>
                    </div>

                    <button class="btn-calculate" onclick="calculateHR()">
                        <i class="fas fa-heartbeat"></i> Calculate Heart Rate Zones
                    </button>
                </div>

                <div class="benefits-section">
                    <h3><i class="fas fa-star"></i> Training Benefits</h3>
                    <div class="benefits-grid">
                        <div class="benefit-item">
                            <div class="benefit-icon"><i class="fas fa-fire"></i></div>
                            <div class="benefit-text">Burn Fat Effectively</div>
                        </div>
                        <div class="benefit-item">
                            <div class="benefit-icon"><i class="fas fa-heart"></i></div>
                            <div class="benefit-text">Improve Heart Health</div>
                        </div>
                        <div class="benefit-item">
                            <div class="benefit-icon"><i class="fas fa-running"></i></div>
                            <div class="benefit-text">Boost Endurance</div>
                        </div>
                        <div class="benefit-item">
                            <div class="benefit-icon"><i class="fas fa-chart-line"></i></div>
                            <div class="benefit-text">Track Progress</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-right">
                <div id="resultsContainer" style="display:none;">
                    
                    <div class="hr-display">
                        <h3 style="margin-bottom: 10px; font-size: 1.1rem; opacity: 0.9;">Your Heart Rate Metrics</h3>
                        <div class="hr-grid">
                            <div class="hr-box">
                                <div class="hr-label">Max HR</div>
                                <div class="hr-value" id="maxHR">—</div>
                            </div>
                            <div class="hr-box">
                                <div class="hr-label">Resting HR</div>
                                <div class="hr-value" id="restingDisplay">—</div>
                            </div>
                            <div class="hr-box">
                                <div class="hr-label">HR Reserve</div>
                                <div class="hr-value" id="hrReserve">—</div>
                            </div>
                        </div>
                    </div>

                    <div class="zones-section">
                        <div class="zones-title">
                            <i class="fas fa-chart-bar"></i>
                            <span>Your Training Zones</span>
                        </div>

                        <div class="zone-card zone1">
                            <div class="zone-header">
                                <div class="zone-name">🟢 Zone 1 - Recovery</div>
                                <div class="zone-range" id="zone1Range">—</div>
                            </div>
                            <div class="zone-description">Very light activity. Perfect for warm-up, cool-down, and recovery. Builds aerobic base.</div>
                            <div class="zone-bar"><div class="zone-bar-fill" id="zone1Bar"></div></div>
                        </div>

                        <div class="zone-card zone2">
                            <div class="zone-header">
                                <div class="zone-name">🔵 Zone 2 - Fat Burn</div>
                                <div class="zone-range" id="zone2Range">—</div>
                            </div>
                            <div class="zone-description">Light to moderate intensity. Optimal for fat burning and building aerobic endurance.</div>
                            <div class="zone-bar"><div class="zone-bar-fill" id="zone2Bar"></div></div>
                        </div>

                        <div class="zone-card zone3">
                            <div class="zone-header">
                                <div class="zone-name">🟡 Zone 3 - Aerobic</div>
                                <div class="zone-range" id="zone3Range">—</div>
                            </div>
                            <div class="zone-description">Moderate to hard intensity. Improves cardiovascular efficiency and stamina.</div>
                            <div class="zone-bar"><div class="zone-bar-fill" id="zone3Bar"></div></div>
                        </div>

                        <div class="zone-card zone4">
                            <div class="zone-header">
                                <div class="zone-name">🟠 Zone 4 - Threshold</div>
                                <div class="zone-range" id="zone4Range">—</div>
                            </div>
                            <div class="zone-description">Hard intensity. Increases maximum performance capacity and anaerobic threshold.</div>
                            <div class="zone-bar"><div class="zone-bar-fill" id="zone4Bar"></div></div>
                        </div>

                        <div class="zone-card zone5">
                            <div class="zone-header">
                                <div class="zone-name">🔴 Zone 5 - Maximum</div>
                                <div class="zone-range" id="zone5Range">—</div>
                            </div>
                            <div class="zone-description">Maximum effort. Short bursts only. Develops speed and maximum power.</div>
                            <div class="zone-bar"><div class="zone-bar-fill" id="zone5Bar"></div></div>
                        </div>
                    </div>

                </div>

                <div id="placeholderMessage" style="text-align: center; padding: 80px 20px; color: var(--text-light);">
                    <i class="fas fa-heartbeat" style="font-size: 4rem; color: #FECACA; margin-bottom: 20px; animation: pulse 2s infinite;"></i>
                    <h3 style="color: var(--text-dark); margin-bottom: 10px;">Ready to Calculate?</h3>
                    <p>Enter your details to discover your personalized heart rate zones!</p>
                </div>
            </div>
        </div>
    </div>

    <?php if(file_exists('seo/schema.php')) { include 'seo/schema.php'; } ?>

    <script>
        function calculateHR() {
            const age = parseInt(document.getElementById('age').value);
            const restingHR = parseInt(document.getElementById('restingHR').value);
            const fitnessLevel = document.getElementById('fitnessLevel').value;
            const trainingGoal = document.getElementById('trainingGoal').value;

            if (!age || !restingHR) return;

            // Calculate Maximum Heart Rate (220 - age)
            const maxHR = 220 - age;
            
            // Calculate Heart Rate Reserve (Karvonen Method)
            const hrReserve = maxHR - restingHR;

            // Define zone percentages based on training goal
            let zones = getZonePercentages(trainingGoal, fitnessLevel);

            // Update UI
            document.getElementById('resultsContainer').style.display = 'block';
            document.getElementById('placeholderMessage').style.display = 'none';

            document.getElementById('maxHR').textContent = maxHR;
            document.getElementById('restingDisplay').textContent = restingHR;
            document.getElementById('hrReserve').textContent = hrReserve;

            // Calculate and display each zone
            zones.forEach((zone, index) => {
                const zoneNum = index + 1;
                const minHR = Math.round(restingHR + (hrReserve * zone.min / 100));
                const maxHRZone = Math.round(restingHR + (hrReserve * zone.max / 100));
                
                document.getElementById(`zone${zoneNum}Range`).textContent = `${minHR}-${maxHRZone} BPM`;
                
                // Animate bars
                setTimeout(() => {
                    const barWidth = ((zone.max - zone.min) / 50) * 100; // Scale to 100%
                    document.getElementById(`zone${zoneNum}Bar`).style.width = Math.min(barWidth, 100) + '%';
                }, 100 * index);
            });
        }

        function getZonePercentages(goal, fitness) {
            // Base zones (% of HR Reserve)
            const baseZones = [
                { min: 50, max: 60 },   // Zone 1
                { min: 60, max: 70 },   // Zone 2
                { min: 70, max: 80 },   // Zone 3
                { min: 80, max: 90 },   // Zone 4
                { min: 90, max: 100 }   // Zone 5
            ];

            // Adjust zones based on fitness level
            if (fitness === 'beginner') {
                baseZones[0].max = 65;
                baseZones[1].min = 65;
                baseZones[1].max = 75;
                baseZones[2].min = 75;
            } else if (fitness === 'athlete') {
                baseZones[3].max = 95;
                baseZones[4].min = 95;
            }

            return baseZones;
        }

        // Calculate on page load
        window.onload = function() {
            calculateHR();
        };
    </script>

    <?php if(file_exists('../../footer.php')) { include '../../footer.php'; } ?>
</body>
</html>