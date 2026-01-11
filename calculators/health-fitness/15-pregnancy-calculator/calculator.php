<?php
// calculator.php
// Purpose: Advanced Pregnancy Calculator with Week-by-Week Tracking
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php 
    if(file_exists('seo/meta.php')) { include 'seo/meta.php'; } 
    else { echo '<title>Pregnancy Calculator</title>'; }
    
    if(file_exists('seo/og-tags.php')) { include 'seo/og-tags.php'; }
    ?>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root {
            /* Pregnancy Theme - Soft & Warm */
            --primary-color: #FF6B9D;
            --secondary-color: #C44569;
            --accent-color: #FFA07A;
            --baby-blue: #89CFF0;
            --bg-gradient: linear-gradient(135deg, #FFF5F7 0%, #FFE8ED 100%);
            --text-dark: #2C3E50;
            --text-light: #7F8C8D;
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
        .pregnancy-badge { 
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); 
            color: white; 
            padding: 8px 25px; 
            border-radius: 25px; 
            font-size: 0.85rem; 
            font-weight: 600; 
            text-transform: uppercase; 
            letter-spacing: 1.5px;
            display: inline-block;
            box-shadow: 0 4px 15px rgba(255, 107, 157, 0.3);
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
            box-shadow: 0 20px 60px rgba(255, 107, 157, 0.15);
            display: flex;
            gap: 50px;
            flex-wrap: wrap;
            position: relative;
            overflow: hidden;
            animation: fadeInUp 0.8s ease;
        }

        .calc-card::before {
            content: '👶';
            position: absolute;
            font-size: 200px;
            opacity: 0.03;
            right: -30px;
            top: -30px;
            transform: rotate(15deg);
        }

        .col-left, .col-right { flex: 1; min-width: 320px; position: relative; z-index: 1; }

        /* Input Section */
        .input-section {
            background: linear-gradient(135deg, #FFF9FB, #FFEFF3);
            padding: 35px;
            border-radius: 20px;
            border: 2px solid #FFE0E9;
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

        input[type="date"], 
        input[type="number"],
        select {
            width: 100%;
            padding: 15px 15px 15px 50px;
            border: 2px solid #FFE0E9;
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
            box-shadow: 0 0 0 4px rgba(255, 107, 157, 0.1);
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
            box-shadow: 0 8px 25px rgba(255, 107, 157, 0.3);
            position: relative;
            overflow: hidden;
        }

        .btn-calculate:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(255, 107, 157, 0.4);
        }

        .btn-calculate:active {
            transform: translateY(-1px);
        }

        /* Results Section */
        .results-section {
            background: linear-gradient(135deg, #FF6B9D, #C44569);
            padding: 40px;
            border-radius: 20px;
            color: white;
            text-align: center;
            box-shadow: 0 15px 40px rgba(196, 69, 105, 0.3);
            margin-bottom: 30px;
        }

        .due-date-label {
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            opacity: 0.9;
            font-weight: 500;
        }

        .due-date-value {
            font-size: 2.8rem;
            font-weight: 800;
            margin: 15px 0;
            text-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }

        .countdown-text {
            font-size: 1.1rem;
            opacity: 0.95;
            margin-top: 10px;
        }

        /* Progress Info Cards */
        .info-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin-bottom: 30px;
        }

        .info-card {
            background: linear-gradient(135deg, #FFF9FB, #FFEFF3);
            padding: 25px 20px;
            border-radius: 16px;
            text-align: center;
            border: 2px solid #FFE0E9;
            transition: all 0.3s ease;
        }

        .info-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(255, 107, 157, 0.15);
        }

        .info-card-icon {
            font-size: 2rem;
            margin-bottom: 10px;
        }

        .info-card-value {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 5px;
        }

        .info-card-label {
            font-size: 0.85rem;
            color: var(--text-light);
            font-weight: 500;
        }

        /* Trimester Progress Bar */
        .trimester-progress {
            background: linear-gradient(135deg, #FFF9FB, #FFEFF3);
            padding: 30px;
            border-radius: 16px;
            border: 2px solid #FFE0E9;
            margin-bottom: 25px;
        }

        .progress-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .progress-title {
            font-weight: 700;
            color: var(--text-dark);
            font-size: 1.1rem;
        }

        .progress-percentage {
            font-weight: 700;
            color: var(--primary-color);
            font-size: 1.2rem;
        }

        .progress-bar-container {
            width: 100%;
            height: 20px;
            background: #FFE0E9;
            border-radius: 10px;
            overflow: hidden;
            position: relative;
        }

        .progress-bar-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--primary-color), var(--accent-color));
            border-radius: 10px;
            transition: width 1s ease;
            box-shadow: 0 2px 10px rgba(255, 107, 157, 0.4);
        }

        /* Baby Development Box */
        .baby-development {
            background: linear-gradient(135deg, #E8F8F5, #D5F4E6);
            padding: 30px;
            border-radius: 16px;
            border-left: 5px solid #10B981;
        }

        .baby-development h3 {
            color: #059669;
            margin-bottom: 15px;
            font-size: 1.2rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .baby-development p {
            color: #065F46;
            line-height: 1.8;
            font-size: 0.95rem;
        }

        /* Tips Section */
        .tips-section {
            background: linear-gradient(135deg, #FEF3C7, #FDE68A);
            padding: 30px;
            border-radius: 16px;
            border-left: 5px solid #F59E0B;
            margin-top: 25px;
        }

        .tips-section h3 {
            color: #D97706;
            margin-bottom: 15px;
            font-size: 1.2rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .tips-list {
            list-style: none;
        }

        .tips-list li {
            color: #92400E;
            padding: 10px 0;
            padding-left: 30px;
            position: relative;
            line-height: 1.6;
        }

        .tips-list li:before {
            content: '✓';
            position: absolute;
            left: 0;
            color: #F59E0B;
            font-weight: 700;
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
            .due-date-value { font-size: 2rem; }
            .input-section { padding: 25px; }
            .info-cards { grid-template-columns: 1fr 1fr; }
        }

    </style>
</head>
<body>

    <?php if(file_exists('../../header.php')) { include '../../header.php'; } ?>

    <div class="calculator-container">
        <div class="header-section">
            <span class="pregnancy-badge">👶 Health & Wellness</span>
            <h1>Pregnancy Due Date Calculator</h1>
            <p>Track Your Beautiful Journey Week-by-Week</p>
        </div>

        <div class="calc-card">
            
            <div class="col-left">
                <div class="input-section">
                    <div class="section-title">
                        <i class="fas fa-calendar-heart"></i>
                        <span>Enter Your Details</span>
                    </div>

                    <form id="pregnancyForm" onsubmit="return false;">
                        <div class="input-group">
                            <label for="lmpDate">First Day of Last Period (LMP)</label>
                            <div class="input-wrapper">
                                <i class="fas fa-calendar-alt"></i>
                                <input type="date" id="lmpDate" required onchange="calculatePregnancy()">
                            </div>
                        </div>

                        <div class="input-group">
                            <label for="cycleLength">Average Cycle Length (Days)</label>
                            <div class="input-wrapper">
                                <i class="fas fa-sync-alt"></i>
                                <select id="cycleLength" onchange="calculatePregnancy()">
                                    <option value="21">21 Days</option>
                                    <option value="22">22 Days</option>
                                    <option value="23">23 Days</option>
                                    <option value="24">24 Days</option>
                                    <option value="25">25 Days</option>
                                    <option value="26">26 Days</option>
                                    <option value="27">27 Days</option>
                                    <option value="28" selected>28 Days (Standard)</option>
                                    <option value="29">29 Days</option>
                                    <option value="30">30 Days</option>
                                    <option value="31">31 Days</option>
                                    <option value="32">32 Days</option>
                                    <option value="33">33 Days</option>
                                    <option value="34">34 Days</option>
                                    <option value="35">35 Days</option>
                                </select>
                            </div>
                        </div>

                        <button type="button" class="btn-calculate" onclick="calculatePregnancy()">
                            <i class="fas fa-heart"></i> Calculate My Journey
                        </button>
                    </form>
                </div>

                <div class="tips-section">
                    <h3><i class="fas fa-lightbulb"></i> Pregnancy Tips</h3>
                    <ul class="tips-list">
                        <li>Take prenatal vitamins with folic acid daily</li>
                        <li>Stay hydrated - drink 8-10 glasses of water</li>
                        <li>Eat nutritious meals with plenty of fruits & vegetables</li>
                        <li>Get 7-9 hours of quality sleep each night</li>
                        <li>Attend all prenatal checkups regularly</li>
                        <li>Avoid alcohol, smoking, and harmful substances</li>
                    </ul>
                </div>
            </div>

            <div class="col-right">
                <div id="resultsContainer" style="display:none;">
                    
                    <div class="results-section">
                        <div class="due-date-label">Your Estimated Due Date</div>
                        <div class="due-date-value" id="dueDate">—</div>
                        <div class="countdown-text" id="countdown">—</div>
                    </div>

                    <div class="info-cards">
                        <div class="info-card">
                            <div class="info-card-icon">📅</div>
                            <div class="info-card-value" id="weeksPregnant">0</div>
                            <div class="info-card-label">Weeks</div>
                        </div>
                        <div class="info-card">
                            <div class="info-card-icon">⏰</div>
                            <div class="info-card-value" id="daysPregnant">0</div>
                            <div class="info-card-label">Days</div>
                        </div>
                        <div class="info-card">
                            <div class="info-card-icon">🎯</div>
                            <div class="info-card-value" id="trimesterNum">—</div>
                            <div class="info-card-label">Trimester</div>
                        </div>
                    </div>

                    <div class="trimester-progress">
                        <div class="progress-header">
                            <span class="progress-title" id="trimesterName">First Trimester</span>
                            <span class="progress-percentage" id="progressPercent">0%</span>
                        </div>
                        <div class="progress-bar-container">
                            <div class="progress-bar-fill" id="progressBar" style="width: 0%;"></div>
                        </div>
                        <p style="margin-top: 15px; color: var(--text-light); font-size: 0.9rem;" id="progressText">—</p>
                    </div>

                    <div class="baby-development">
                        <h3><i class="fas fa-baby"></i> Baby Development</h3>
                        <p id="babyDevelopment">—</p>
                    </div>

                </div>

                <div id="placeholderMessage" style="text-align: center; padding: 80px 20px; color: var(--text-light);">
                    <i class="fas fa-heart" style="font-size: 4rem; color: #FFE0E9; margin-bottom: 20px;"></i>
                    <h3 style="color: var(--text-dark); margin-bottom: 10px;">Ready to Calculate?</h3>
                    <p>Enter your last period date to discover your baby's journey!</p>
                </div>
            </div>
        </div>
    </div>

    <?php if(file_exists('seo/schema.php')) { include 'seo/schema.php'; } ?>

    <script>
        // Baby Development by Week
        const babyDevelopmentData = {
            4: "Your baby is the size of a poppy seed. The neural tube is forming.",
            5: "Your baby is the size of a sesame seed. The heart begins to beat.",
            6: "Your baby is the size of a lentil. Facial features are starting to form.",
            7: "Your baby is the size of a blueberry. Arms and legs are developing.",
            8: "Your baby is the size of a raspberry. All essential organs have begun to form.",
            9: "Your baby is the size of a grape. Tiny muscles are starting to develop.",
            10: "Your baby is the size of a kumquat. Vital organs are functioning.",
            11: "Your baby is the size of a fig. Baby can now open and close fists.",
            12: "Your baby is the size of a lime. Reflexes are developing rapidly.",
            13: "Your baby is the size of a peapod. Vocal cords are forming.",
            14: "Your baby is the size of a lemon. Baby can make facial expressions.",
            15: "Your baby is the size of an apple. Baby's skeleton is developing.",
            16: "Your baby is the size of an avocado. Baby can hear your voice!",
            17: "Your baby is the size of a pear. Baby's fingerprints are forming.",
            18: "Your baby is the size of a sweet potato. Baby can yawn and hiccup.",
            19: "Your baby is the size of a mango. Sensory development is underway.",
            20: "Your baby is the size of a banana. Halfway there! Baby is very active.",
            21: "Your baby is the size of a carrot. Baby can hear sounds clearly now.",
            22: "Your baby is the size of a papaya. Baby's lips and eyelids are formed.",
            23: "Your baby is the size of a grapefruit. Baby can feel movements.",
            24: "Your baby is the size of a cantaloupe. Baby's lungs are developing.",
            25: "Your baby is the size of a rutabaga. Baby responds to your voice.",
            26: "Your baby is the size of a lettuce head. Baby's eyes can open.",
            27: "Your baby is the size of a cauliflower. Baby can recognize your voice.",
            28: "Your baby is the size of an eggplant. Baby is blinking and dreaming.",
            29: "Your baby is the size of a butternut squash. Baby's brain is growing rapidly.",
            30: "Your baby is the size of a cabbage. Baby's bone marrow is producing red blood cells.",
            31: "Your baby is the size of a coconut. Baby is moving to head-down position.",
            32: "Your baby is the size of a jicama. Baby's skin is becoming smooth.",
            33: "Your baby is the size of a pineapple. Baby's bones are hardening.",
            34: "Your baby is the size of a cantaloupe. Baby's central nervous system is maturing.",
            35: "Your baby is the size of a honeydew melon. Baby's kidneys are fully developed.",
            36: "Your baby is the size of a romaine lettuce. Baby is gaining about an ounce per day.",
            37: "Your baby is the size of a Swiss chard. Baby is practicing breathing movements.",
            38: "Your baby is the size of a leek. Baby is ready for birth anytime now!",
            39: "Your baby is the size of a mini watermelon. Baby's brain is still developing.",
            40: "Your baby is the size of a small pumpkin. Baby is full term and ready to meet you!"
        };

        function calculatePregnancy() {
            const lmpInput = document.getElementById('lmpDate').value;
            const cycleLength = parseInt(document.getElementById('cycleLength').value);
            
            if (!lmpInput) {
                alert('Please enter your last period date');
                return;
            }

            const lmpDate = new Date(lmpInput);
            const today = new Date();
            
            // Calculate days since LMP
            const timeDiff = today - lmpDate;
            const daysSinceLMP = Math.floor(timeDiff / (1000 * 60 * 60 * 24));
            
            // Validation
            if (daysSinceLMP < 0) {
                alert('Last period date cannot be in the future');
                return;
            }
            
            if (daysSinceLMP > 300) {
                alert('Please enter a more recent date');
                return;
            }

            // Calculate due date (LMP + 280 days, adjusted for cycle length)
            const cycleDiff = cycleLength - 28;
            const dueDateCalc = new Date(lmpDate);
            dueDateCalc.setDate(dueDateCalc.getDate() + 280 + cycleDiff);
            
            // Calculate conception date (LMP + cycle length)
            const conceptionDate = new Date(lmpDate);
            conceptionDate.setDate(conceptionDate.getDate() + cycleLength);
            
            // Calculate weeks and days pregnant
            const weeks = Math.floor(daysSinceLMP / 7);
            const days = daysSinceLMP % 7;
            
            // Calculate days until due date
            const daysUntilDue = Math.ceil((dueDateCalc - today) / (1000 * 60 * 60 * 24));
            
            // Determine trimester
            let trimester, trimesterNum, progressPercent, progressText;
            if (weeks <= 13) {
                trimester = 'First Trimester';
                trimesterNum = '1st';
                progressPercent = Math.round((weeks / 13) * 100);
                progressText = `You are in your first trimester. ${13 - weeks} weeks until second trimester.`;
            } else if (weeks <= 27) {
                trimester = 'Second Trimester';
                trimesterNum = '2nd';
                progressPercent = Math.round(((weeks - 13) / 14) * 100);
                progressText = `You are in your second trimester. ${27 - weeks} weeks until third trimester.`;
            } else {
                trimester = 'Third Trimester';
                trimesterNum = '3rd';
                progressPercent = Math.round(((weeks - 27) / 13) * 100);
                progressText = `You are in your final trimester. Almost there!`;
            }
            
            // Get baby development info
            let developmentText = babyDevelopmentData[weeks] || "Your baby is growing beautifully! Continue regular checkups with your healthcare provider.";
            
            // Format dates
            const options = { year: 'numeric', month: 'long', day: 'numeric' };
            const dueDateFormatted = dueDateCalc.toLocaleDateString('en-US', options);
            
            // Update UI
            document.getElementById('resultsContainer').style.display = 'block';
            document.getElementById('placeholderMessage').style.display = 'none';
            
            document.getElementById('dueDate').innerText = dueDateFormatted;
            document.getElementById('countdown').innerText = daysUntilDue > 0 
                ? `${daysUntilDue} days to go!` 
                : 'Your baby may arrive any day now!';
            
            document.getElementById('weeksPregnant').innerText = weeks;
            document.getElementById('daysPregnant').innerText = days;
            document.getElementById('trimesterNum').innerText = trimesterNum;
            
            document.getElementById('trimesterName').innerText = trimester;
            document.getElementById('progressPercent').innerText = progressPercent + '%';
            document.getElementById('progressBar').style.width = progressPercent + '%';
            document.getElementById('progressText').innerText = progressText;
            
            document.getElementById('babyDevelopment').innerText = developmentText;
            
            // Smooth scroll to results
            document.getElementById('resultsContainer').scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }

        // Set max date to today
        window.onload = function() {
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('lmpDate').setAttribute('max', today);
        };
    </script>

    <?php if(file_exists('../../footer.php')) { include '../../footer.php'; } ?>
</body>
</html>