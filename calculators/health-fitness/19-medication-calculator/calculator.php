<?php
// calculator.php
// Purpose: Professional Medication Dosage Calculator
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php 
    if(file_exists('seo/meta.php')) { include 'seo/meta.php'; } 
    else { echo '<title>Medication Calculator</title>'; }
    
    if(file_exists('seo/og-tags.php')) { include 'seo/og-tags.php'; }
    ?>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root {
            /* Medical Theme - Professional & Clean */
            --primary-color: #6366F1;
            --secondary-color: #4F46E5;
            --success-color: #10B981;
            --warning-color: #F59E0B;
            --danger-color: #EF4444;
            --bg-gradient: linear-gradient(135deg, #EEF2FF 0%, #E0E7FF 100%);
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
        .med-badge { 
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); 
            color: white; 
            padding: 8px 25px; 
            border-radius: 25px; 
            font-size: 0.85rem; 
            font-weight: 600; 
            text-transform: uppercase; 
            letter-spacing: 1.5px;
            display: inline-block;
            box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3);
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

        /* Warning Banner */
        .warning-banner {
            background: linear-gradient(135deg, #FEF3C7, #FDE68A);
            border-left: 5px solid var(--warning-color);
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .warning-icon {
            font-size: 2rem;
            color: var(--warning-color);
        }

        .warning-text {
            flex: 1;
            color: #92400E;
            font-size: 0.95rem;
            line-height: 1.6;
        }

        /* Main Calculator Card */
        .calc-card {
            background: white;
            padding: 50px;
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(99, 102, 241, 0.15);
            display: flex;
            gap: 50px;
            flex-wrap: wrap;
            position: relative;
            overflow: hidden;
            animation: fadeInUp 0.8s ease;
        }

        .calc-card::before {
            content: '💊';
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
            background: linear-gradient(135deg, #F5F3FF, #EDE9FE);
            padding: 35px;
            border-radius: 20px;
            border: 2px solid #DDD6FE;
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
            border: 2px solid #DDD6FE;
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
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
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
            box-shadow: 0 8px 25px rgba(99, 102, 241, 0.3);
        }

        .btn-calculate:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(99, 102, 241, 0.4);
        }

        /* Results Display */
        .results-display {
            background: linear-gradient(135deg, #6366F1, #4F46E5);
            padding: 40px;
            border-radius: 20px;
            color: white;
            margin-bottom: 30px;
            box-shadow: 0 15px 40px rgba(79, 70, 229, 0.3);
        }

        .result-title {
            font-size: 1.1rem;
            opacity: 0.9;
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .dosage-main {
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 10px;
            text-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }

        .frequency-text {
            font-size: 1.3rem;
            opacity: 0.95;
        }

        /* Info Cards */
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
            border-left: 5px solid;
            transition: all 0.3s ease;
        }

        .info-card:hover {
            transform: translateX(5px);
            box-shadow: 0 6px 25px rgba(0, 0, 0, 0.1);
        }

        .info-card.bsa { border-color: var(--success-color); }
        .info-card.weight { border-color: var(--primary-color); }
        .info-card.max { border-color: var(--danger-color); }
        .info-card.duration { border-color: var(--warning-color); }

        .info-card-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
        }

        .info-card-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            color: white;
        }

        .info-card.bsa .info-card-icon { background: var(--success-color); }
        .info-card.weight .info-card-icon { background: var(--primary-color); }
        .info-card.max .info-card-icon { background: var(--danger-color); }
        .info-card.duration .info-card-icon { background: var(--warning-color); }

        .info-card-title {
            font-size: 0.9rem;
            color: var(--text-light);
            font-weight: 600;
        }

        .info-card-value {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--text-dark);
        }

        /* Safety Guidelines */
        .safety-section {
            background: linear-gradient(135deg, #FEE2E2, #FECACA);
            padding: 30px;
            border-radius: 16px;
            border-left: 5px solid var(--danger-color);
            margin-bottom: 25px;
        }

        .safety-section h3 {
            color: #991B1B;
            margin-bottom: 20px;
            font-size: 1.2rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .safety-list {
            list-style: none;
        }

        .safety-list li {
            color: #7F1D1D;
            padding: 12px 0;
            padding-left: 35px;
            position: relative;
            line-height: 1.6;
            font-size: 0.95rem;
        }

        .safety-list li:before {
            content: '⚠️';
            position: absolute;
            left: 0;
            font-size: 1.2rem;
        }

        /* Instructions Section */
        .instructions-section {
            background: linear-gradient(135deg, #DBEAFE, #BFDBFE);
            padding: 30px;
            border-radius: 16px;
            border-left: 5px solid #3B82F6;
        }

        .instructions-section h3 {
            color: #1E40AF;
            margin-bottom: 20px;
            font-size: 1.2rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .instruction-item {
            background: white;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 15px;
        }

        .instruction-item h4 {
            color: var(--text-dark);
            margin-bottom: 10px;
            font-size: 1.1rem;
        }

        .instruction-item p {
            color: var(--text-light);
            line-height: 1.6;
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
            .info-cards { grid-template-columns: 1fr; }
            .dosage-main { font-size: 2rem; }
        }

    </style>
</head>
<body>

    <?php if(file_exists('../../header.php')) { include '../../header.php'; } ?>

    <div class="calculator-container">
        <div class="header-section">
            <span class="med-badge">💊 Medical Tools</span>
            <h1>Medication Dosage Calculator</h1>
            <p>Professional Drug Dose Calculator for Healthcare Providers</p>
        </div>

        <div class="warning-banner">
            <div class="warning-icon"><i class="fas fa-exclamation-triangle"></i></div>
            <div class="warning-text">
                <strong>Important:</strong> This calculator is for educational purposes only. Always consult with a licensed healthcare professional before administering any medication. Dosages should be verified against current prescribing information.
            </div>
        </div>

        <div class="calc-card">
            
            <div class="col-left">
                <div class="input-section">
                    <div class="section-title">
                        <i class="fas fa-user-md"></i>
                        <span>Patient Information</span>
                    </div>

                    <div class="input-row">
                        <div class="input-group">
                            <label for="weight">Weight (kg)</label>
                            <div class="input-wrapper">
                                <i class="fas fa-weight"></i>
                                <input type="number" id="weight" value="70" min="1" max="300" step="0.1" oninput="calculateDosage()">
                            </div>
                        </div>
                        <div class="input-group">
                            <label for="age">Age (years)</label>
                            <div class="input-wrapper">
                                <i class="fas fa-birthday-cake"></i>
                                <input type="number" id="age" value="30" min="0" max="120" oninput="calculateDosage()">
                            </div>
                        </div>
                    </div>

                    <div class="input-group">
                        <label for="height">Height (cm)</label>
                        <div class="input-wrapper">
                            <i class="fas fa-ruler-vertical"></i>
                            <input type="number" id="height" value="170" min="50" max="250" oninput="calculateDosage()">
                        </div>
                    </div>

                    <div class="input-group">
                        <label for="doseType">Calculation Method</label>
                        <div class="input-wrapper">
                            <i class="fas fa-calculator"></i>
                            <select id="doseType" onchange="calculateDosage()">
                                <option value="weight">Weight-Based Dosing</option>
                                <option value="bsa">Body Surface Area (BSA)</option>
                                <option value="fixed">Fixed Dose</option>
                                <option value="pediatric">Pediatric Dosing</option>
                            </select>
                        </div>
                    </div>

                    <div class="input-row">
                        <div class="input-group">
                            <label for="dosePerKg">Dose per kg (mg/kg)</label>
                            <div class="input-wrapper">
                                <i class="fas fa-pills"></i>
                                <input type="number" id="dosePerKg" value="10" min="0" step="0.1" oninput="calculateDosage()">
                            </div>
                        </div>
                        <div class="input-group">
                            <label for="frequency">Frequency (per day)</label>
                            <div class="input-wrapper">
                                <i class="fas fa-clock"></i>
                                <select id="frequency" onchange="calculateDosage()">
                                    <option value="1">Once daily</option>
                                    <option value="2">Twice daily</option>
                                    <option value="3" selected>Three times daily</option>
                                    <option value="4">Four times daily</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <button class="btn-calculate" onclick="calculateDosage()">
                        <i class="fas fa-calculator"></i> Calculate Dosage
                    </button>
                </div>
            </div>

            <div class="col-right">
                <div id="resultsContainer" style="display:none;">
                    
                    <div class="results-display">
                        <div class="result-title">Calculated Dosage</div>
                        <div class="dosage-main" id="totalDose">—</div>
                        <div class="frequency-text" id="frequencyText">—</div>
                    </div>

                    <div class="info-cards">
                        <div class="info-card bsa">
                            <div class="info-card-header">
                                <div class="info-card-icon"><i class="fas fa-square-root-alt"></i></div>
                                <div class="info-card-title">Body Surface Area</div>
                            </div>
                            <div class="info-card-value" id="bsaValue">—</div>
                        </div>

                        <div class="info-card weight">
                            <div class="info-card-header">
                                <div class="info-card-icon"><i class="fas fa-prescription-bottle"></i></div>
                                <div class="info-card-title">Single Dose</div>
                            </div>
                            <div class="info-card-value" id="singleDose">—</div>
                        </div>

                        <div class="info-card max">
                            <div class="info-card-header">
                                <div class="info-card-icon"><i class="fas fa-exclamation-circle"></i></div>
                                <div class="info-card-title">Daily Total</div>
                            </div>
                            <div class="info-card-value" id="dailyTotal">—</div>
                        </div>

                        <div class="info-card duration">
                            <div class="info-card-header">
                                <div class="info-card-icon"><i class="fas fa-hourglass-half"></i></div>
                                <div class="info-card-title">Interval</div>
                            </div>
                            <div class="info-card-value" id="interval">—</div>
                        </div>
                    </div>

                    <div class="instructions-section">
                        <h3><i class="fas fa-clipboard-list"></i> Administration Instructions</h3>
                        <div class="instruction-item">
                            <h4>Dosing Schedule</h4>
                            <p id="scheduleText">Administer medication at regular intervals throughout the day.</p>
                        </div>
                        <div class="instruction-item">
                            <h4>Administration Route</h4>
                            <p>Follow the prescribing physician's instructions for route of administration (oral, IV, IM, etc.).</p>
                        </div>
                    </div>

                </div>

                <div id="placeholderMessage" style="text-align: center; padding: 80px 20px; color: var(--text-light);">
                    <i class="fas fa-pills" style="font-size: 4rem; color: #DDD6FE; margin-bottom: 20px;"></i>
                    <h3 style="color: var(--text-dark); margin-bottom: 10px;">Ready to Calculate</h3>
                    <p>Enter patient details to calculate accurate medication dosage</p>
                </div>

                <div class="safety-section">
                    <h3><i class="fas fa-shield-alt"></i> Safety Guidelines</h3>
                    <ul class="safety-list">
                        <li>Always verify calculations with a second healthcare professional</li>
                        <li>Check patient allergies and contraindications before administration</li>
                        <li>Monitor patient for adverse reactions after medication administration</li>
                        <li>Adjust doses for renal or hepatic impairment as needed</li>
                        <li>Never exceed maximum recommended daily doses</li>
                        <li>Document all medication administrations accurately</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <?php if(file_exists('seo/schema.php')) { include 'seo/schema.php'; } ?>

    <script>
        function calculateDosage() {
            const weight = parseFloat(document.getElementById('weight').value);
            const age = parseInt(document.getElementById('age').value);
            const height = parseFloat(document.getElementById('height').value);
            const doseType = document.getElementById('doseType').value;
            const dosePerKg = parseFloat(document.getElementById('dosePerKg').value);
            const frequency = parseInt(document.getElementById('frequency').value);

            if (!weight || !age || !height || !dosePerKg) return;

            // Calculate BSA using Mosteller formula
            const bsa = Math.sqrt((height * weight) / 3600);

            let singleDoseMg;
            
            // Calculate based on selected method
            switch(doseType) {
                case 'weight':
                    singleDoseMg = weight * dosePerKg;
                    break;
                case 'bsa':
                    singleDoseMg = bsa * dosePerKg * 10; // Assuming dose is per m²
                    break;
                case 'pediatric':
                    // Pediatric adjustment (simplified)
                    if (age < 12) {
                        singleDoseMg = (weight * dosePerKg) * 0.8;
                    } else {
                        singleDoseMg = weight * dosePerKg;
                    }
                    break;
                case 'fixed':
                default:
                    singleDoseMg = dosePerKg * 10; // Treat as fixed dose
            }

            const dailyTotalMg = singleDoseMg * frequency;
            const intervalHours = 24 / frequency;

            // Update UI
            document.getElementById('resultsContainer').style.display = 'block';
            document.getElementById('placeholderMessage').style.display = 'none';

            document.getElementById('totalDose').textContent = Math.round(singleDoseMg) + ' mg';
            document.getElementById('frequencyText').textContent = getFrequencyText(frequency);
            
            document.getElementById('bsaValue').textContent = bsa.toFixed(2) + ' m²';
            document.getElementById('singleDose').textContent = Math.round(singleDoseMg) + ' mg';
            document.getElementById('dailyTotal').textContent = Math.round(dailyTotalMg) + ' mg';
            document.getElementById('interval').textContent = intervalHours + ' hours';

            // Update schedule
            const scheduleText = generateSchedule(frequency);
            document.getElementById('scheduleText').textContent = scheduleText;
        }

        function getFrequencyText(freq) {
            const texts = {
                1: 'Once daily',
                2: 'Twice daily (every 12 hours)',
                3: 'Three times daily (every 8 hours)',
                4: 'Four times daily (every 6 hours)'
            };
            return texts[freq] || 'As prescribed';
        }

        function generateSchedule(freq) {
            const schedules = {
                1: 'Administer at the same time each day, preferably in the morning.',
                2: 'Administer at 8:00 AM and 8:00 PM, or 12 hours apart.',
                3: 'Administer at 8:00 AM, 4:00 PM, and 12:00 AM (midnight), or every 8 hours.',
                4: 'Administer at 6:00 AM, 12:00 PM, 6:00 PM, and 12:00 AM (midnight), or every 6 hours.'
            };
            return schedules[freq] || 'Follow prescriber instructions for timing.';
        }

        // Calculate on page load
        window.onload = function() {
            calculateDosage();
        };
    </script>

    <?php if(file_exists('../../footer.php')) { include '../../footer.php'; } ?>
</body>
</html>

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = file_get_contents('php://input');
    $data = json_decode($input, true);
    
    if ($data) {
        $response = calculateMedication($data);
        echo json_encode($response);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Invalid data received'
        ]);
    }
} else {
    echo json_encode([
        'success' => false, 
        'message' => 'Only POST method allowed'
    ]);
}

function calculateMedication($data) {
    $method = $data['method'] ?? 'dosage';
    $result = [];
    
    switch ($method) {
        case 'dosage':
            $result = calculateDosage($data);
            break;
        case 'interaction':
            $result = checkInteractions($data);
            break;
        case 'schedule':
            $result = generateSchedule($data);
            break;
        default:
            $result = ['success' => false, 'message' => 'Invalid method'];
    }
    
    if ($result['success']) {
        $result['safety_alerts'] = generateSafetyAlerts($data, $result);
        $result['educational_info'] = getEducationalInfo($data);
    }
    
    return $result;
}

function calculateDosage($data) {
    $weight = floatval($data['weight']);
    $weightUnit = $data['weight_unit'] ?? 'kg';
    $age = intval($data['age'] ?? 30);
    $condition = $data['condition'] ?? 'general';
    $medication = $data['medication_name'] ?? '';
    $dosageForm = $data['dosage_form'] ?? 'tablet';
    $calcType = $data['calculation_type'] ?? 'single';
    
    if (!$weight) {
        return ['success' => false, 'message' => 'Weight is required for dosage calculation'];
    }
    
    // Convert weight to kg if in lbs
    if ($weightUnit === 'lbs') {
        $weight = $weight * 0.453592;
    }
    
    // Calculate dosage based on medication type and condition
    $dosageInfo = calculateMedicationDosage($medication, $weight, $age, $condition, $calcType);
    
    // Generate administration instructions
    $administration = generateAdministrationInstructions($dosageForm, $condition, $age);
    
    return [
        'success' => true,
        'calculated_dosage' => $dosageInfo['dosage'],
        'frequency' => $dosageInfo['frequency'],
        'duration' => $dosageInfo['duration'],
        'max_daily_dose' => $dosageInfo['max_daily'],
        'administration' => $administration,
        'special_instructions' => $dosageInfo['instructions'],
        'weight_used' => round($weight, 1) . ' kg'
    ];
}

function calculateMedicationDosage($medication, $weight, $age, $condition, $calcType) {
    // Common medication dosage guidelines (for educational purposes)
    $medicationGuidelines = [
        'amoxicillin' => [
            'adult_dose' => '250-500 mg',
            'pediatric_dose' => '20-40 mg/kg/day',
            'frequency' => 'every 8 hours',
            'max_daily' => '1500 mg',
            'duration' => '7-10 days'
        ],
        'ibuprofen' => [
            'adult_dose' => '200-400 mg',
            'pediatric_dose' => '5-10 mg/kg',
            'frequency' => 'every 6-8 hours',
            'max_daily' => '1200 mg',
            'duration' => 'As needed'
        ],
        'paracetamol' => [
            'adult_dose' => '500-1000 mg',
            'pediatric_dose' => '10-15 mg/kg',
            'frequency' => 'every 4-6 hours',
            'max_daily' => '4000 mg',
            'duration' => 'As needed'
        ]
    ];
    
    $medKey = strtolower($medication);
    $guideline = $medicationGuidelines[$medKey] ?? $medicationGuidelines['ibuprofen'];
    
    // Determine if pediatric dosage
    $isPediatric = $age < 18;
    
    if ($isPediatric && isset($guideline['pediatric_dose'])) {
        // Calculate pediatric dosage based on weight
        if (strpos($guideline['pediatric_dose'], 'mg/kg') !== false) {
            $dosePerKg = floatval($guideline['pediatric_dose']);
            $calculatedDose = $weight * $dosePerKg;
            $dosage = round($calculatedDose) . ' mg';
        } else {
            $dosage = $guideline['pediatric_dose'];
        }
    } else {
        $dosage = $guideline['adult_dose'];
    }
    
    // Adjust for calculation type
    if ($calcType === 'daily') {
        $dosage = "Total daily: " . $guideline['max_daily'];
    } elseif ($calcType === 'weight') {
        $dosage = "Based on weight: " . $dosage;
    }
    
    return [
        'dosage' => $dosage,
        'frequency' => $guideline['frequency'],
        'duration' => $guideline['duration'],
        'max_daily' => $guideline['max_daily'],
        'instructions' => getDosageInstructions($medKey, $condition)
    ];
}

function getDosageInstructions($medication, $condition) {
    $instructions = [
        'amoxicillin' => 'Take with plenty of water. Complete the full course even if you feel better.',
        'ibuprofen' => 'Take with food or milk to avoid stomach upset. Do not exceed recommended dosage.',
        'paracetamol' => 'Take with water. Avoid alcohol while taking this medication.'
    ];
    
    return $instructions[$medication] ?? 'Follow your healthcare provider\'s instructions carefully.';
}

function generateAdministrationInstructions($dosageForm, $condition, $age) {
    $instructions = [
        'method' => '',
        'best_time' => '',
        'food_instructions' => ''
    ];
    
    switch ($dosageForm) {
        case 'tablet':
            $instructions['method'] = 'Swallow whole with a full glass of water';
            break;
        case 'capsule':
            $instructions['method'] = 'Swallow whole with water. Do not crush or chew';
            break;
        case 'liquid':
            $instructions['method'] = 'Shake well before use. Use the measuring device provided';
            break;
        case 'injection':
            $instructions['method'] = 'For healthcare professional administration only';
            break;
        default:
            $instructions['method'] = 'Follow package instructions carefully';
    }
    
    // Best time recommendations
    if ($condition === 'chronic') {
        $instructions['best_time'] = 'Take at the same time each day';
    } else {
        $instructions['best_time'] = 'Take as directed by your healthcare provider';
    }
    
    // Food instructions
    $instructions['food_instructions'] = 'Take with food unless otherwise directed';
    
    return $instructions;
}

function checkInteractions($data) {
    $currentMeds = $data['current_medications'] ?? [];
    $newMedication = $data['new_medication'] ?? '';
    $healthConditions = $data['health_conditions'] ?? [];
    $allergies = $data['allergies'] ?? '';
    
    if (empty($currentMeds) || empty($newMedication)) {
        return ['success' => false, 'message' => 'Please provide current medications and the new medication to check'];
    }
    
    // Common drug interactions database (educational purposes)
    $interactionDatabase = [
        'warfarin' => [
            'interacts_with' => ['ibuprofen', 'aspirin', 'omeprazole'],
            'severity' => 'high',
            'description' => 'Increased risk of bleeding'
        ],
        'lisinopril' => [
            'interacts_with' => ['ibuprofen', 'naproxen'],
            'severity' => 'moderate',
            'description' => 'May reduce blood pressure control and affect kidney function'
        ],
        'metformin' => [
            'interacts_with' => ['contrast_dye'],
            'severity' => 'high',
            'description' => 'Risk of lactic acidosis'
        ]
    ];
    
    $interactions = [];
    $maxSeverity = 'none';
    
    foreach ($currentMeds as $currentMed) {
        $currentMedKey = strtolower($currentMed);
        $newMedKey = strtolower($newMedication);
        
        // Check if interaction exists
        if (isset($interactionDatabase[$currentMedKey])) {
            $medInteractions = $interactionDatabase[$currentMedKey];
            if (in_array($newMedKey, $medInteractions['interacts_with'])) {
                $interactions[] = [
                    'medication1' => $currentMed,
                    'medication2' => $newMedication,
                    'severity' => $medInteractions['severity'],
                    'description' => $medInteractions['description']
                ];
                
                // Update max severity
                if ($medInteractions['severity'] === 'high') {
                    $maxSeverity = 'high';
                } elseif ($medInteractions['severity'] === 'moderate' && $maxSeverity !== 'high') {
                    $maxSeverity = 'moderate';
                }
            }
        }
    }
    
    // Check for condition-based precautions
    $precautions = checkConditionPrecautions($newMedication, $healthConditions, $allergies);
    
    return [
        'success' => true,
        'interaction_level' => $maxSeverity,
        'interactions' => $interactions,
        'precautions' => $precautions,
        'summary' => generateInteractionSummary($maxSeverity, count($interactions))
    ];
}

function checkConditionPrecautions($medication, $conditions, $allergies) {
    $precautions = [];
    
    $conditionPrecautions = [
        'hypertension' => [
            'medications' => ['decongestants', 'nsaids'],
            'precaution' => 'May increase blood pressure'
        ],
        'kidney' => [
            'medications' => ['nsaids', 'contrast_dye'],
            'precaution' => 'May affect kidney function'
        ],
        'liver' => [
            'medications' => ['paracetamol', 'statins'],
            'precaution' => 'May require dosage adjustment'
        ]
    ];
    
    $medKey = strtolower($medication);
    
    foreach ($conditions as $condition) {
        if (isset($conditionPrecautions[$condition])) {
            $precautionInfo = $conditionPrecautions[$condition];
            if (in_array($medKey, $precautionInfo['medications'])) {
                $precautions[] = $precautionInfo['precaution'] . " (due to $condition)";
            }
        }
    }
    
    // Check for allergies
    if ($allergies && stripos($allergies, $medKey) !== false) {
        $precautions[] = "Potential allergy risk - avoid this medication";
    }
    
    return $precautions;
}

function generateInteractionSummary($severity, $interactionCount) {
    if ($severity === 'high') {
        return "Significant interactions detected. Consult your healthcare provider immediately.";
    } elseif ($severity === 'moderate') {
        return "Moderate interactions found. Discuss with your healthcare provider.";
    } elseif ($interactionCount > 0) {
        return "Minor interactions noted. Monitor carefully.";
    } else {
        return "No significant interactions detected based on available information.";
    }
}

function generateSchedule($data) {
    $medications = $data['medications'] ?? [];
    $wakeTime = $data['wake_time'] ?? '07:00';
    $bedTime = $data['bed_time'] ?? '22:00';
    $mealPreference = $data['meal_preference'] ?? 'with_food';
    $scheduleDays = intval($data['schedule_days'] ?? 30);
    
    if (empty($medications)) {
        return ['success' => false, 'message' => 'Please provide medications for scheduling'];
    }
    
    // Parse medications and frequencies
    $parsedMeds = parseMedications($medications);
    
    // Generate daily schedule
    $dailySchedule = generateDailySchedule($parsedMeds, $wakeTime, $bedTime, $mealPreference);
    
    // Generate calendar for the specified duration
    $calendar = generateMedicationCalendar($parsedMeds, $scheduleDays);
    
    return [
        'success' => true,
        'daily_schedule' => $dailySchedule,
        'calendar' => $calendar,
        'schedule_period' => "Next $scheduleDays days",
        'medication_count' => count($parsedMeds)
    ];
}

function parseMedications($medicationsText) {
    $medications = [];
    $lines = explode("\n", $medicationsText);
    
    foreach ($lines as $line) {
        $line = trim($line);
        if (!empty($line)) {
            // Simple parsing - in real application, this would be more sophisticated
            $medications[] = [
                'name' => $line,
                'frequency' => extractFrequency($line),
                'with_food' => shouldTakeWithFood($line)
            ];
        }
    }
    
    return $medications;
}

function extractFrequency($medicationLine) {
    if (stripos($medicationLine, 'daily') !== false) return 'once_daily';
    if (stripos($medicationLine, 'twice') !== false) return 'twice_daily';
    if (stripos($medicationLine, 'three times') !== false) return 'three_times_daily';
    if (stripos($medicationLine, 'four times') !== false) return 'four_times_daily';
    return 'once_daily';
}

function shouldTakeWithFood($medicationLine) {
    // Simple logic - in real app, this would use a medication database
    return stripos($medicationLine, 'with food') !== false;
}

function generateDailySchedule($medications, $wakeTime, $bedTime, $mealPreference) {
    $schedule = [
        'morning' => [],
        'afternoon' => [],
        'evening' => [],
        'bedtime' => []
    ];
    
    foreach ($medications as $med) {
        switch ($med['frequency']) {
            case 'once_daily':
                $schedule['morning'][] = $med['name'];
                break;
            case 'twice_daily':
                $schedule['morning'][] = $med['name'];
                $schedule['evening'][] = $med['name'];
                break;
            case 'three_times_daily':
                $schedule['morning'][] = $med['name'];
                $schedule['afternoon'][] = $med['name'];
                $schedule['evening'][] = $med['name'];
                break;
            case 'four_times_daily':
                $schedule['morning'][] = $med['name'];
                $schedule['afternoon'][] = $med['name'];
                $schedule['evening'][] = $med['name'];
                $schedule['bedtime'][] = $med['name'];
                break;
        }
    }
    
    return $schedule;
}

function generateMedicationCalendar($medications, $days) {
    // Generate a simple calendar structure
    $calendar = [];
    $startDate = new DateTime();
    
    for ($i = 0; $i < $days; $i++) {
        $currentDate = clone $startDate;
        $currentDate->modify("+$i days");
        
        $calendar[] = [
            'date' => $currentDate->format('Y-m-d'),
            'day_name' => $currentDate->format('l'),
            'medications' => $medications // In real app, this would track taken/not taken
        ];
    }
    
    return $calendar;
}

function generateSafetyAlerts($data, $result) {
    $alerts = [];
    
    // Always include general safety alerts
    $alerts[] = "Do not exceed recommended dosages";
    $alerts[] = "Consult your doctor before making any medication changes";
    $alerts[] = "Seek immediate medical attention for severe side effects";
    
    // Method-specific alerts
    if ($data['method'] === 'dosage') {
        if ($data['age'] < 18) {
            $alerts[] = "Pediatric dosing requires careful calculation and medical supervision";
        }
        if ($data['age'] > 65) {
            $alerts[] = "Geriatric patients may require dosage adjustments";
        }
    }
    
    if ($data['method'] === 'interaction' && $result['interaction_level'] === 'high') {
        $alerts[] = "HIGH RISK: Significant drug interactions detected - contact your doctor immediately";
    }
    
    return $alerts;
}

function getEducationalInfo($data) {
    return [
        'importance' => "Always use medications as prescribed by your healthcare provider",
        'storage' => "Store medications in a cool, dry place away from children",
        'disposal' => "Dispose of unused medications properly at pharmacy take-back programs",
        'monitoring' => "Monitor for side effects and report any concerns to your doctor"
    ];
}
?>