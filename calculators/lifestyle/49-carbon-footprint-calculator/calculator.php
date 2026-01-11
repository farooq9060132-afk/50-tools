<?php
// calculator.php
// Purpose: Carbon Footprint Calculator - Calculate CO2 Emissions
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php 
    if(file_exists('seo/meta.php')) { include 'seo/meta.php'; } 
    else { echo '<title>Carbon Footprint Calculator</title>'; }
    
    if(file_exists('seo/og-tags.php')) { include 'seo/og-tags.php'; }
    ?>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root {
            --primary-color: #10B981;
            --secondary-color: #059669;
            --bg-gradient: linear-gradient(135deg, #ECFDF5 0%, #D1FAE5 100%);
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
        
        .calculator-container { max-width: 1300px; margin: 40px auto; }
        
        .header-section { text-align: center; margin-bottom: 40px; }
        .header-section h1 { color: var(--text-dark); margin: 15px 0; font-weight: 800; font-size: 2.5rem; }
        .header-section p { color: var(--text-light); font-size: 1.1rem; }

        .calc-card {
            background: white;
            padding: 50px;
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(16, 185, 129, 0.15);
            display: flex;
            gap: 50px;
            flex-wrap: wrap;
        }

        .col-left, .col-right { flex: 1; min-width: 320px; }

        .input-section {
            background: linear-gradient(135deg, #F0FDF4, #DCFCE7);
            padding: 30px;
            border-radius: 20px;
            border: 2px solid #BBF7D0;
            margin-bottom: 25px;
        }

        .section-title { 
            color: var(--secondary-color); 
            font-size: 1.2rem; 
            font-weight: 700; 
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .input-group { margin-bottom: 20px; }
        .input-group label { display: block; font-weight: 600; margin-bottom: 8px; color: var(--text-dark); font-size: 0.95rem; }

        input, select {
            width: 100%; padding: 12px; border: 2px solid #BBF7D0; border-radius: 10px; font-size: 0.95rem;
            font-family: 'Poppins', sans-serif; font-weight: 500; background: white; color: var(--text-dark);
        }

        input:focus, select:focus { border-color: var(--primary-color); outline: none; }

        .results-display {
            background: linear-gradient(135deg, #10B981, #059669);
            padding: 40px;
            border-radius: 20px;
            color: white;
            margin-bottom: 30px;
            text-align: center;
        }

        .result-value { font-size: 3.5rem; font-weight: 800; margin: 15px 0; }
        .result-label { font-size: 0.9rem; text-transform: uppercase; opacity: 0.9; }

        .info-cards {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .info-card {
            background: white;
            padding: 20px;
            border-radius: 16px;
            border-left: 5px solid var(--primary-color);
        }

        .info-card-title { font-size: 0.85rem; color: var(--text-light); margin-bottom: 8px; }
        .info-card-value { font-size: 1.6rem; font-weight: 700; color: var(--text-dark); }

        .tips-section {
            background: #FEF3C7;
            border-left: 5px solid #F59E0B;
            padding: 25px;
            border-radius: 16px;
            margin-top: 30px;
        }

        .tips-section h3 { color: #D97706; margin-bottom: 15px; font-size: 1.2rem; }
        .tips-section ul { margin-left: 20px; }
        .tips-section li { color: var(--text-dark); margin-bottom: 10px; line-height: 1.6; }

        @media (max-width: 768px) {
            .calc-card { padding: 30px 20px; }
            .info-cards { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <?php if(file_exists('../../header.php')) { include '../../header.php'; } ?>

    <div class="calculator-container">
        <div class="header-section">
            <h1>🌍 Carbon Footprint Calculator</h1>
            <p>Calculate your environmental impact and CO2 emissions</p>
        </div>

        <div class="calc-card">
            <div class="col-left">
                <div class="input-section">
                    <div class="section-title">
                        <i class="fas fa-car"></i> Transportation
                    </div>

                    <div class="input-group">
                        <label>Car Miles per Year</label>
                        <input type="number" id="carMiles" value="10000" min="0" oninput="calculateCarbon()">
                    </div>

                    <div class="input-group">
                        <label>Flights per Year (Short-Haul)</label>
                        <input type="number" id="shortFlights" value="2" min="0" oninput="calculateCarbon()">
                    </div>

                    <div class="input-group">
                        <label>Flights per Year (Long-Haul)</label>
                        <input type="number" id="longFlights" value="1" min="0" oninput="calculateCarbon()">
                    </div>
                </div>

                <div class="input-section">
                    <div class="section-title">
                        <i class="fas fa-home"></i> Home Energy
                    </div>

                    <div class="input-group">
                        <label>Monthly Electricity (kWh)</label>
                        <input type="number" id="electricity" value="900" min="0" oninput="calculateCarbon()">
                    </div>

                    <div class="input-group">
                        <label>Monthly Natural Gas (therms)</label>
                        <input type="number" id="naturalGas" value="50" min="0" oninput="calculateCarbon()">
                    </div>
                </div>

                <div class="input-section">
                    <div class="section-title">
                        <i class="fas fa-utensils"></i> Diet & Lifestyle
                    </div>

                    <div class="input-group">
                        <label>Diet Type</label>
                        <select id="diet" onchange="calculateCarbon()">
                            <option value="meat">Meat-Heavy</option>
                            <option value="average" selected>Average</option>
                            <option value="low-meat">Low-Meat</option>
                            <option value="vegetarian">Vegetarian</option>
                            <option value="vegan">Vegan</option>
                        </select>
                    </div>

                    <div class="input-group">
                        <label>Recycling Habits</label>
                        <select id="recycling" onchange="calculateCarbon()">
                            <option value="none">None</option>
                            <option value="some">Sometimes</option>
                            <option value="most" selected>Most Items</option>
                            <option value="all">Everything</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="col-right">
                <div class="results-display">
                    <div class="result-label">Annual Carbon Footprint</div>
                    <div class="result-value" id="totalCarbon">0</div>
                    <div class="result-label">Tons of CO₂ per Year</div>
                </div>

                <div class="info-cards">
                    <div class="info-card">
                        <div class="info-card-title">🚗 Transportation</div>
                        <div class="info-card-value" id="transportCarbon">0</div>
                    </div>
                    <div class="info-card">
                        <div class="info-card-title">🏠 Home Energy</div>
                        <div class="info-card-value" id="homeCarbon">0</div>
                    </div>
                    <div class="info-card">
                        <div class="info-card-title">🍽️ Diet</div>
                        <div class="info-card-value" id="dietCarbon">0</div>
                    </div>
                    <div class="info-card">
                        <div class="info-card-title">🌳 Trees to Offset</div>
                        <div class="info-card-value" id="treesNeeded">0</div>
                    </div>
                </div>

                <div class="tips-section">
                    <h3>💡 Reduce Your Carbon Footprint</h3>
                    <ul>
                        <li>🚴 Use public transportation or bike for short trips</li>
                        <li>💡 Switch to LED bulbs and energy-efficient appliances</li>
                        <li>🌱 Eat more plant-based meals and reduce meat consumption</li>
                        <li>♻️ Recycle and compost to reduce waste</li>
                        <li>🌡️ Adjust thermostat settings to reduce heating/cooling</li>
                        <li>✈️ Consider virtual meetings instead of business flights</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <?php if(file_exists('seo/schema.php')) { include 'seo/schema.php'; } ?>

    <script>
        function calculateCarbon() {
            // Transportation
            const carMiles = parseFloat(document.getElementById('carMiles').value) || 0;
            const shortFlights = parseFloat(document.getElementById('shortFlights').value) || 0;
            const longFlights = parseFloat(document.getElementById('longFlights').value) || 0;

            // CO2 from car: 0.411 kg per mile
            const carCO2 = (carMiles * 0.411) / 1000; // Convert to tons

            // CO2 from flights: short = 0.2 tons, long = 1.5 tons
            const flightsCO2 = (shortFlights * 0.2) + (longFlights * 1.5);

            const transportTotal = carCO2 + flightsCO2;

            // Home Energy
            const electricity = parseFloat(document.getElementById('electricity').value) || 0;
            const naturalGas = parseFloat(document.getElementById('naturalGas').value) || 0;

            // CO2 from electricity: 0.92 lbs per kWh = 0.000417 tons per kWh
            const electricityCO2 = (electricity * 12 * 0.000417);

            // CO2 from natural gas: 11.7 lbs per therm = 0.00531 tons per therm
            const gasCO2 = (naturalGas * 12 * 0.00531);

            const homeTotal = electricityCO2 + gasCO2;

            // Diet
            const diet = document.getElementById('diet').value;
            const dietValues = {
                'meat': 3.3,
                'average': 2.5,
                'low-meat': 1.9,
                'vegetarian': 1.7,
                'vegan': 1.5
            };
            const dietCO2 = dietValues[diet] || 2.5;

            // Recycling reduction
            const recycling = document.getElementById('recycling').value;
            const recyclingReduction = {
                'none': 0,
                'some': 0.1,
                'most': 0.3,
                'all': 0.5
            };
            const reduction = recyclingReduction[recycling] || 0;

            // Total carbon footprint
            const totalCarbon = transportTotal + homeTotal + dietCO2 - reduction;

            // Trees needed to offset (one tree absorbs ~48 lbs = 0.022 tons per year)
            const treesNeeded = Math.ceil(totalCarbon / 0.022);

            // Display results
            document.getElementById('totalCarbon').textContent = totalCarbon.toFixed(2);
            document.getElementById('transportCarbon').textContent = transportTotal.toFixed(2) + ' tons';
            document.getElementById('homeCarbon').textContent = homeTotal.toFixed(2) + ' tons';
            document.getElementById('dietCarbon').textContent = dietCO2.toFixed(2) + ' tons';
            document.getElementById('treesNeeded').textContent = treesNeeded.toLocaleString();
        }

        window.onload = calculateCarbon;
    </script>

    <?php if(file_exists('../../footer.php')) { include '../../footer.php'; } ?>
</body>
</html>
