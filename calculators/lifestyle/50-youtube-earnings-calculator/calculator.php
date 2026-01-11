<?php
// calculator.php
// Purpose: YouTube Earnings Calculator - Estimate YouTube Revenue
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php 
    if(file_exists('seo/meta.php')) { include 'seo/meta.php'; } 
    else { echo '<title>YouTube Earnings Calculator</title>'; }
    
    if(file_exists('seo/og-tags.php')) { include 'seo/og-tags.php'; }
    ?>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root {
            --primary-color: #FF0000;
            --secondary-color: #CC0000;
            --bg-gradient: linear-gradient(135deg, #FEF2F2 0%, #FEE2E2 100%);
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
        
        .calculator-container { max-width: 1200px; margin: 40px auto; }
        
        .header-section { text-align: center; margin-bottom: 40px; }
        .header-section h1 { color: var(--text-dark); margin: 15px 0; font-weight: 800; font-size: 2.5rem; }
        .header-section p { color: var(--text-light); font-size: 1.1rem; }

        .calc-card {
            background: white;
            padding: 50px;
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(255, 0, 0, 0.15);
            display: flex;
            gap: 50px;
            flex-wrap: wrap;
        }

        .col-left, .col-right { flex: 1; min-width: 320px; }

        .input-section {
            background: linear-gradient(135deg, #FEF2F2, #FEE2E2);
            padding: 35px;
            border-radius: 20px;
            border: 2px solid #FECACA;
            margin-bottom: 25px;
        }

        .section-title { color: var(--secondary-color); font-size: 1.3rem; font-weight: 700; margin-bottom: 25px; }
        .input-group { margin-bottom: 25px; }
        .input-group label { display: block; font-weight: 600; margin-bottom: 10px; color: var(--text-dark); }

        input, select {
            width: 100%; padding: 15px; border: 2px solid #FECACA; border-radius: 12px; font-size: 1rem;
            font-family: 'Poppins', sans-serif; font-weight: 500; background: white; color: var(--text-dark);
        }

        input:focus, select:focus { border-color: var(--primary-color); outline: none; }

        .cpm-selector {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
            margin-bottom: 15px;
        }

        .cpm-btn {
            padding: 12px;
            border: 2px solid #FECACA;
            background: white;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            font-size: 0.9rem;
        }

        .cpm-btn.active {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            border-color: var(--secondary-color);
        }

        .results-display {
            background: linear-gradient(135deg, #FF0000, #CC0000);
            padding: 40px;
            border-radius: 20px;
            color: white;
            margin-bottom: 30px;
            text-align: center;
        }

        .result-value { font-size: 3.5rem; font-weight: 800; margin: 15px 0; }
        .result-label { font-size: 0.9rem; text-transform: uppercase; opacity: 0.9; }

        .earnings-tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }

        .tab-btn {
            flex: 1;
            padding: 12px;
            border: 2px solid #FECACA;
            background: white;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .tab-btn.active {
            background: #FEE2E2;
            border-color: var(--primary-color);
        }

        .info-cards {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .info-card {
            background: white;
            padding: 25px;
            border-radius: 16px;
            border-left: 5px solid var(--primary-color);
        }

        .info-card-title { font-size: 0.9rem; color: var(--text-light); margin-bottom: 10px; }
        .info-card-value { font-size: 1.8rem; font-weight: 700; color: var(--text-dark); }

        .tips-section {
            background: #DBEAFE;
            border-left: 5px solid #3B82F6;
            padding: 25px;
            border-radius: 16px;
            margin-top: 30px;
        }

        .tips-section h3 { color: #1E40AF; margin-bottom: 15px; font-size: 1.2rem; }
        .tips-section ul { margin-left: 20px; }
        .tips-section li { color: var(--text-dark); margin-bottom: 10px; line-height: 1.6; }

        @media (max-width: 768px) {
            .calc-card { padding: 30px 20px; }
            .cpm-selector { grid-template-columns: repeat(2, 1fr); }
            .info-cards { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <?php if(file_exists('../../header.php')) { include '../../header.php'; } ?>

    <div class="calculator-container">
        <div class="header-section">
            <h1>📺 YouTube Earnings Calculator</h1>
            <p>Estimate your potential YouTube revenue</p>
        </div>

        <div class="calc-card">
            <div class="col-left">
                <div class="input-section">
                    <div class="section-title">Channel Metrics</div>

                    <div class="input-group">
                        <label>Daily Video Views</label>
                        <input type="number" id="dailyViews" value="10000" min="0" oninput="calculateEarnings()">
                    </div>

                    <div class="input-group">
                        <label>CPM (Cost Per 1000 Views) - $</label>
                        <div class="cpm-selector">
                            <button class="cpm-btn" onclick="setCPM(2)">Low $2</button>
                            <button class="cpm-btn active" onclick="setCPM(5)">Mid $5</button>
                            <button class="cpm-btn" onclick="setCPM(10)">High $10</button>
                        </div>
                        <input type="number" id="cpm" value="5" min="0" step="0.5" oninput="calculateEarnings()">
                    </div>

                    <div class="input-group">
                        <label>Engagement Rate (%)</label>
                        <input type="range" id="engagement" value="50" min="0" max="100" oninput="updateEngagement(); calculateEarnings()">
                        <div style="text-align: center; font-weight: 700; color: var(--primary-color); margin-top: 5px;">
                            <span id="engagementValue">50</span>%
                        </div>
                    </div>

                    <div class="input-group">
                        <label>Channel Category</label>
                        <select id="category" onchange="updateCPMByCategory(); calculateEarnings()">
                            <option value="5">General Entertainment</option>
                            <option value="8">Finance & Business</option>
                            <option value="7">Technology</option>
                            <option value="6">Education</option>
                            <option value="4">Gaming</option>
                            <option value="3">Music</option>
                            <option value="9">Health & Fitness</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="col-right">
                <div class="earnings-tabs">
                    <button class="tab-btn active" onclick="switchPeriod('daily')">Daily</button>
                    <button class="tab-btn" onclick="switchPeriod('monthly')">Monthly</button>
                    <button class="tab-btn" onclick="switchPeriod('yearly')">Yearly</button>
                </div>

                <div class="results-display">
                    <div class="result-label" id="periodLabel">Estimated Daily Earnings</div>
                    <div class="result-value" id="totalEarnings">$0.00</div>
                    <div class="result-label">Based on <span id="viewsDisplay">0</span> views</div>
                </div>

                <div class="info-cards">
                    <div class="info-card">
                        <div class="info-card-title">💰 Revenue per 1K Views</div>
                        <div class="info-card-value" id="rpmDisplay">$0.00</div>
                    </div>
                    <div class="info-card">
                        <div class="info-card-title">📊 Monetized Views</div>
                        <div class="info-card-value" id="monetizedViews">0</div>
                    </div>
                    <div class="info-card">
                        <div class="info-card-title">📈 Monthly Estimate</div>
                        <div class="info-card-value" id="monthlyEstimate">$0.00</div>
                    </div>
                    <div class="info-card">
                        <div class="info-card-title">🎯 Yearly Projection</div>
                        <div class="info-card-value" id="yearlyEstimate">$0.00</div>
                    </div>
                </div>

                <div class="tips-section">
                    <h3>💡 Maximize Your YouTube Earnings</h3>
                    <ul>
                        <li>📹 Upload consistently to keep viewers engaged</li>
                        <li>🎯 Target high-CPM niches like finance or technology</li>
                        <li>👀 Optimize thumbnails and titles for higher CTR</li>
                        <li>⏱️ Create longer videos (8+ min) for mid-roll ads</li>
                        <li>🌍 Target audiences in high-CPM countries (US, UK, Canada)</li>
                        <li>🤝 Diversify income with sponsorships and memberships</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <?php if(file_exists('seo/schema.php')) { include 'seo/schema.php'; } ?>

    <script>
        let currentPeriod = 'daily';

        function setCPM(value) {
            document.getElementById('cpm').value = value;
            document.querySelectorAll('.cpm-btn').forEach(btn => btn.classList.remove('active'));
            event.target.classList.add('active');
            calculateEarnings();
        }

        function updateEngagement() {
            const engagement = document.getElementById('engagement').value;
            document.getElementById('engagementValue').textContent = engagement;
        }

        function updateCPMByCategory() {
            const category = document.getElementById('category').value;
            document.getElementById('cpm').value = category;
            calculateEarnings();
        }

        function switchPeriod(period) {
            currentPeriod = period;
            document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
            event.target.classList.add('active');
            calculateEarnings();
        }

        function calculateEarnings() {
            const dailyViews = parseFloat(document.getElementById('dailyViews').value) || 0;
            const cpm = parseFloat(document.getElementById('cpm').value) || 0;
            const engagement = parseFloat(document.getElementById('engagement').value) || 50;

            // Calculate monetized views (typically 40-80% of total views)
            const monetizationRate = engagement / 100;
            const monetizedDaily = dailyViews * monetizationRate;

            // Calculate RPM (Revenue Per Mille)
            const rpm = cpm * monetizationRate;

            // Calculate earnings
            const dailyEarnings = (monetizedDaily / 1000) * cpm;
            const monthlyEarnings = dailyEarnings * 30;
            const yearlyEarnings = dailyEarnings * 365;

            // Determine which value to show based on current period
            let displayEarnings, displayViews, periodLabel;
            
            if (currentPeriod === 'daily') {
                displayEarnings = dailyEarnings;
                displayViews = dailyViews.toLocaleString();
                periodLabel = 'Estimated Daily Earnings';
            } else if (currentPeriod === 'monthly') {
                displayEarnings = monthlyEarnings;
                displayViews = (dailyViews * 30).toLocaleString();
                periodLabel = 'Estimated Monthly Earnings';
            } else {
                displayEarnings = yearlyEarnings;
                displayViews = (dailyViews * 365).toLocaleString();
                periodLabel = 'Estimated Yearly Earnings';
            }

            // Update display
            document.getElementById('totalEarnings').textContent = '$' + displayEarnings.toFixed(2);
            document.getElementById('viewsDisplay').textContent = displayViews;
            document.getElementById('periodLabel').textContent = periodLabel;
            
            document.getElementById('rpmDisplay').textContent = '$' + rpm.toFixed(2);
            document.getElementById('monetizedViews').textContent = Math.round(monetizedDaily).toLocaleString();
            document.getElementById('monthlyEstimate').textContent = '$' + monthlyEarnings.toFixed(2);
            document.getElementById('yearlyEstimate').textContent = '$' + yearlyEarnings.toFixed(2);
        }

        window.onload = calculateEarnings;
    </script>

    <?php if(file_exists('../../footer.php')) { include '../../footer.php'; } ?>
</body>
</html>
