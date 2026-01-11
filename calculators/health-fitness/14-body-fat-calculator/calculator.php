<?php
// calculator.php
// Purpose: Body Fat Calculator (using Navy Method & BMI-based formulas)
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php 
    if(file_exists('seo/meta.php')) { include 'seo/meta.php'; } 
    else { echo '<title>Body Fat Calculator</title>'; }
    
    if(file_exists('seo/og-tags.php')) { include 'seo/og-tags.php'; }
    ?>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root {
            /* Health Theme - Fitness & Wellness */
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
            content: '🏋️';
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
        
        select {
            padding: 15px 15px 15px 15px;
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

        .bodyfat-display {
            text-align: center;
            padding: 30px;
            border-radius: 16px;
            margin-bottom: 25px;
        }

        .bodyfat-value {
            font-size: 4rem;
            font-weight: 800;
            margin: 15px 0;
        }

        .bodyfat-label {
            font-size: 1.1rem;
            text-transform: uppercase;
            opacity: 0.9;
        }

        .bodyfat-category {
            font-size: 1.5rem;
            font-weight: 700;
            padding: 10px 20px;
            border-radius: 50px;
            display: inline-block;
            margin-top: 10px;
        }

        .category-essential { background: #BAE6FD; color: var(--underweight); }
        .category-athletic { background: #A7F3D0; color: var(--normal); }
        .category-fitness { background: #FDE68A; color: var(--overweight); }
        .category-average { background: #FECACA; color: var(--obese); }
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
            <h1>Body Fat Calculator</h1>
            <p>Calculate your body fat percentage using scientifically accurate methods</p>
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
                            <input type="number" id="age" value="30" min="15" max="100" oninput="calculateBodyFat()">
                        </div>
                    </div>
                    
                    <div class="input-group">
                        <label for="weight">Weight (kg)</label>
                        <div class="input-wrapper">
                            <i class="fas fa-weight"></i>
                            <input type="number" id="weight" value="70" min="1" step="0.1" oninput="calculateBodyFat()">
                        </div>
                    </div>
                    
                    <div class="input-group">
                        <label for="height">Height (cm)</label>
                        <div class="input-wrapper">
                            <i class="fas fa-ruler-vertical"></i>
                            <input type="number" id="height" value="170" min="1" step="0.1" oninput="calculateBodyFat()">
                        </div>
                    </div>
                    
                    <div class="input-group">
                        <label for="neck">Neck (cm)</label>
                        <div class="input-wrapper">
                            <i class="fas fa-ruler-horizontal"></i>
                            <input type="number" id="neck" value="38" min="1" step="0.1" oninput="calculateBodyFat()">
                        </div>
                    </div>
                    
                    <div class="input-group">
                        <label for="waist">Waist (cm)</label>
                        <div class="input-wrapper">
                            <i class="fas fa-ruler-horizontal"></i>
                            <input type="number" id="waist" value="85" min="1" step="0.1" oninput="calculateBodyFat()">
                        </div>
                    </div>
                    
                    <div id="hipInput" class="input-group" style="display: none;">
                        <label for="hip">Hip (cm)</label>
                        <div class="input-wrapper">
                            <i class="fas fa-ruler-horizontal"></i>
                            <input type="number" id="hip" value="95" min="1" step="0.1" oninput="calculateBodyFat()">
                        </div>
                    </div>
                    
                    <button class="btn-calculate" onclick="calculateBodyFat()">
                        <i class="fas fa-calculator"></i> Calculate Body Fat
                    </button>
                </div>

                <div class="info-section">
                    <h3>💡 Body Fat Information</h3>
                    <ul>
                        <li><strong>Essential Fat:</strong> 2-5% for men, 10-13% for women</li>
                        <li><strong>Athletic:</strong> 6-13% for men, 14-20% for women</li>
                        <li><strong>Fitness:</strong> 14-17% for men, 21-24% for women</li>
                        <li><strong>Average:</strong> 18-24% for men, 25-31% for women</li>
                        <li><strong>Obese:</strong> 25%+ for men, 32%+ for women</li>
                        <li>Body fat percentage varies with age and fitness level</li>
                    </ul>
                </div>
            </div>

            <div class="col-right">
                <div class="results-section">
                    <div class="bodyfat-display">
                        <div class="bodyfat-label">Your Body Fat Percentage</div>
                        <div class="bodyfat-value" id="bodyfatValue">0.0%</div>
                        <div class="bodyfat-category" id="bodyfatCategory">Enter your details</div>
                    </div>

                    <div class="breakdown-grid">
                        <div class="breakdown-card">
                            <div class="breakdown-value" id="fatMass">0 kg</div>
                            <div class="breakdown-label">Fat Mass</div>
                        </div>
                        <div class="breakdown-card">
                            <div class="breakdown-value" id="leanMass">0 kg</div>
                            <div class="breakdown-label">Lean Mass</div>
                        </div>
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
                    <h3>📊 Body Fat Categories</h3>
                    <ul>
                        <li><strong>Essential Fat:</strong> 2-5% (men) | 10-13% (women)</li>
                        <li><strong>Athletic:</strong> 6-13% (men) | 14-20% (women)</li>
                        <li><strong>Fitness:</strong> 14-17% (men) | 21-24% (women)</li>
                        <li><strong>Average:</strong> 18-24% (men) | 25-31% (women)</li>
                        <li><strong>Obese:</strong> 25%+ (men) | 32%+ (women)</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <?php if(file_exists('seo/schema.php')) { include 'seo/schema.php'; } ?>

    <script>
        let currentGender = 'male';

        function setGender(gender) {
            currentGender = gender;
            
            // Update button states
            document.querySelectorAll('.gender-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            event.target.classList.add('active');
            
            // Show/hide hip input based on gender
            const hipInput = document.getElementById('hipInput');
            if (gender === 'female') {
                hipInput.style.display = 'block';
            } else {
                hipInput.style.display = 'none';
            }
            
            calculateBodyFat();
        }

        function calculateBodyFat() {
            const age = parseFloat(document.getElementById('age').value) || 0;
            const weight = parseFloat(document.getElementById('weight').value) || 0;
            const height = parseFloat(document.getElementById('height').value) || 0;
            const neck = parseFloat(document.getElementById('neck').value) || 0;
            const waist = parseFloat(document.getElementById('waist').value) || 0;
            const hip = currentGender === 'female' ? (parseFloat(document.getElementById('hip').value) || 0) : 0;

            if (age <= 0 || weight <= 0 || height <= 0 || neck <= 0 || waist <= 0) {
                document.getElementById('bodyfatValue').textContent = '0.0%';
                document.getElementById('bodyfatCategory').textContent = 'Enter your details';
                document.getElementById('bodyfatCategory').className = 'bodyfat-category';
                document.getElementById('fatMass').textContent = '0 kg';
                document.getElementById('leanMass').textContent = '0 kg';
                document.getElementById('categoryText').textContent = '-';
                document.getElementById('healthRisk').textContent = '-';
                return;
            }

            let bodyfat;
            
            if (currentGender === 'male') {
                // US Navy formula for men: %BF = 86.0109 × log10(abdomen - neck) - 70.041 × log10(height) + 36.76
                bodyfat = 86.0109 * Math.log10(waist - neck) - 70.041 * Math.log10(height) + 36.76;
            } else {
                // US Navy formula for women: %BF = 163.205 × log10(waist + hip - neck) - 97.684 × log10(height) - 78.387
                bodyfat = 163.205 * Math.log10(waist + hip - neck) - 97.684 * Math.log10(height) - 78.387;
            }

            // Ensure body fat percentage is within reasonable bounds
            bodyfat = Math.max(2, Math.min(60, bodyfat));

            // Calculate fat mass and lean mass
            const fatMass = (weight * bodyfat) / 100;
            const leanMass = weight - fatMass;

            // Determine category and health risk
            let category, healthRisk, categoryClass;
            if (currentGender === 'male') {
                if (bodyfat < 6) {
                    category = 'Essential Fat';
                    healthRisk = 'Too Low';
                    categoryClass = 'category-essential';
                } else if (bodyfat < 14) {
                    category = 'Athletic';
                    healthRisk = 'Low';
                    categoryClass = 'category-athletic';
                } else if (bodyfat < 18) {
                    category = 'Fitness';
                    healthRisk = 'Low';
                    categoryClass = 'category-fitness';
                } else if (bodyfat < 25) {
                    category = 'Average';
                    healthRisk = 'Average';
                    categoryClass = 'category-average';
                } else {
                    category = 'Obese';
                    healthRisk = 'High';
                    categoryClass = 'category-obese';
                }
            } else { // Female
                if (bodyfat < 10) {
                    category = 'Essential Fat';
                    healthRisk = 'Too Low';
                    categoryClass = 'category-essential';
                } else if (bodyfat < 14) {
                    category = 'Athletic';
                    healthRisk = 'Low';
                    categoryClass = 'category-athletic';
                } else if (bodyfat < 21) {
                    category = 'Fitness';
                    healthRisk = 'Low';
                    categoryClass = 'category-fitness';
                } else if (bodyfat < 32) {
                    category = 'Average';
                    healthRisk = 'Average';
                    categoryClass = 'category-average';
                } else {
                    category = 'Obese';
                    healthRisk = 'High';
                    categoryClass = 'category-obese';
                }
            }

            // Update display
            document.getElementById('bodyfatValue').textContent = bodyfat.toFixed(1) + '%';
            document.getElementById('bodyfatCategory').textContent = category;
            document.getElementById('bodyfatCategory').className = 'bodyfat-category ' + categoryClass;
            document.getElementById('fatMass').textContent = fatMass.toFixed(1) + ' kg';
            document.getElementById('leanMass').textContent = leanMass.toFixed(1) + ' kg';
            document.getElementById('categoryText').textContent = category;
            document.getElementById('healthRisk').textContent = healthRisk;
        }

        // Calculate on page load
        window.onload = function() {
            calculateBodyFat();
            // Show hip input if female is selected by default
            const hipInput = document.getElementById('hipInput');
            hipInput.style.display = 'none'; // Start with male view
        };
    </script>

    <?php if(file_exists('../../footer.php')) { include '../../footer.php'; } ?>
</body>
</html>