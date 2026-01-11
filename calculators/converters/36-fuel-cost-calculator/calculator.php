<?php
// This is the frontend calculator interface for the fuel cost calculator
?>
<div class="fuel-cost-calculator-wrapper">
    <style>
        .fuel-cost-calculator-wrapper {
            max-width: 900px;
            margin: 0 auto;
            font-family: 'Inter', sans-serif;
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }

        .calculator-header {
            background: linear-gradient(135deg, #f59e0b, #ef4444);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .calculator-header h2 {
            font-size: 1.75rem;
            font-weight: 700;
            margin: 0 0 10px 0;
        }

        .calculator-header p {
            font-size: 1.1rem;
            opacity: 0.9;
            margin: 0;
        }

        .calculator-body {
            padding: 30px;
        }

        .input-card {
            background: #f8fafc;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 25px;
            border: 1px solid #e2e8f0;
        }

        .input-group {
            display: flex;
            margin-bottom: 20px;
            gap: 10px;
        }

        .input-group label {
            display: block;
            font-weight: 600;
            color: #334155;
            margin-bottom: 8px;
            font-size: 0.95rem;
        }

        .input-with-unit {
            display: flex;
            align-items: center;
            flex: 1;
        }

        .input-with-unit input {
            flex: 1;
            padding: 12px 15px;
            border: 1px solid #cbd5e1;
            border-radius: 8px 0 0 8px;
            font-size: 1rem;
            border-right: none;
        }

        .input-with-unit input:focus {
            outline: none;
            border-color: #f59e0b;
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.1);
        }

        .unit-selector {
            padding: 12px 15px;
            border: 1px solid #cbd5e1;
            border-radius: 0 8px 8px 0;
            font-size: 1rem;
            background: white;
            color: #334155;
        }

        .unit-selector:focus {
            outline: none;
            border-color: #f59e0b;
        }

        .calculate-btn {
            background: #f59e0b;
            color: white;
            border: none;
            padding: 14px 28px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
            display: block;
            margin: 0 auto;
            width: 100%;
        }

        .calculate-btn:hover {
            background: #d97706;
        }

        .result-card {
            background: linear-gradient(135deg, #f59e0b, #ef4444);
            color: white;
            padding: 25px;
            border-radius: 12px;
            text-align: center;
            margin: 25px 0;
        }

        .result-value {
            font-size: 2.5rem;
            font-weight: 700;
            margin: 10px 0;
        }

        .result-label {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        .info-section {
            background: #f0fdf4;
            padding: 25px;
            border-radius: 12px;
            margin-top: 25px;
            border-left: 4px solid #10b981;
        }

        .info-section h3 {
            color: #047857;
            margin-top: 0;
            margin-bottom: 15px;
        }

        .info-section ul {
            margin-left: 20px;
            margin-bottom: 0;
        }

        .info-section li {
            margin-bottom: 10px;
            line-height: 1.6;
        }

        @media (max-width: 768px) {
            .input-group {
                flex-direction: column;
                gap: 5px;
            }
            
            .input-with-unit {
                flex-direction: column;
            }
            
            .input-with-unit input {
                border-radius: 8px;
                border-right: 1px solid #cbd5e1;
            }
            
            .unit-selector {
                border-radius: 8px;
                margin-top: -1px;
                border-top: none;
            }
        }
    </style>

    <div class="calculator-header">
        <h2>⛽ Fuel Cost Calculator</h2>
        <p>Calculate your fuel costs for trips based on distance, efficiency, and fuel prices</p>
    </div>

    <div class="calculator-body">
        <div class="input-card">
            <div class="input-group">
                <div>
                    <label>Trip Distance</label>
                    <div class="input-with-unit">
                        <input type="number" id="trip-distance" placeholder="Enter distance" value="100" oninput="calculateFuelCost()">
                        <select class="unit-selector" id="distance-unit" onchange="calculateFuelCost()">
                            <option value="km">Kilometers</option>
                            <option value="miles">Miles</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="input-group">
                <div>
                    <label>Fuel Efficiency</label>
                    <div class="input-with-unit">
                        <input type="number" id="fuel-efficiency" placeholder="Enter efficiency" value="10" oninput="calculateFuelCost()">
                        <select class="unit-selector" id="efficiency-unit" onchange="calculateFuelCost()">
                            <option value="mpg">MPG (US)</option>
                            <option value="lp100km" selected>L/100km</option>
                            <option value="kml">km/L</option>
                            <option value="lpmile">Liters/Mile</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="input-group">
                <div>
                    <label>Gas Price</label>
                    <div class="input-with-unit">
                        <input type="number" id="gas-price" placeholder="Enter price" value="1.5" step="0.01" oninput="calculateFuelCost()">
                        <select class="unit-selector" id="price-unit" onchange="calculateFuelCost()">
                            <option value="per_gallon">Per Gallon</option>
                            <option value="per_liter" selected>Per Liter</option>
                        </select>
                    </div>
                </div>
            </div>

            <button class="calculate-btn" onclick="calculateFuelCost()">Calculate Fuel Cost</button>
        </div>

        <div class="result-card">
            <div class="result-label">Estimated Fuel Cost</div>
            <div class="result-value" id="estimated-cost">$0.00</div>
            <div class="result-label">Fuel Needed: <span id="fuel-needed">0.00</span> liters</div>
        </div>

        <div class="info-section">
            <h3>💡 Fuel Saving Tips</h3>
            <ul>
                <li><strong>Use public transportation:</strong> Reduce fuel consumption by using buses, trains, or carpooling</li>
                <li><strong>Car pool:</strong> Share rides with colleagues or friends to cut fuel costs in half</li>
                <li><strong>Use a more fuel efficient vehicle:</strong> Consider hybrid or electric vehicles for better efficiency</li>
                <li><strong>Tune the engine:</strong> Regular maintenance keeps your engine running efficiently</li>
                <li><strong>Adjust tires:</strong> Properly inflated tires reduce rolling resistance and improve fuel economy</li>
                <li><strong>Use the correct motor oil:</strong> The right viscosity oil can improve fuel efficiency</li>
                <li><strong>Plan trips carefully:</strong> Combine errands into one trip and avoid traffic congestion</li>
            </ul>
        </div>

        <div class="info-section">
            <h3>📊 Factors that Determine Fuel Price</h3>
            <ul>
                <li><strong>Government intervention:</strong> Taxes, regulations, and subsidies affect fuel prices</li>
                <li><strong>Financial markets:</strong> Crude oil trading and market speculation impact prices</li>
                <li><strong>Politics:</strong> Political instability in oil-producing regions affects supply</li>
                <li><strong>Geographic area:</strong> Location affects transportation costs and local taxes</li>
                <li><strong>Natural disasters:</strong> Disruptions to refineries or transportation can cause price spikes</li>
            </ul>
        </div>
    </div>

    <script>
        // Unit conversion factors
        const unitFactors = {
            // Distance conversions to kilometers
            distance: {
                km: 1,
                miles: 1.60934
            },
            // Efficiency conversions to L/100km (our base unit)
            efficiency: {
                mpg: function(value) { return value > 0 ? 235.214583 / value : 0; }, // Convert MPG to L/100km
                lp100km: function(value) { return value; }, // Already in L/100km
                kml: function(value) { return value > 0 ? 100 / value : 0; }, // Convert km/L to L/100km
                lpmile: function(value) { return value * 1.60934; } // Convert L/mile to L/100km
            },
            // Price conversions to per liter (our base unit)
            price: {
                per_gallon: function(value) { return value / 3.78541; }, // Convert per gallon to per liter
                per_liter: function(value) { return value; } // Already per liter
            }
        };

        function calculateFuelCost() {
            // Get input values
            const distance = parseFloat(document.getElementById('trip-distance').value) || 0;
            const efficiency = parseFloat(document.getElementById('fuel-efficiency').value) || 0;
            const price = parseFloat(document.getElementById('gas-price').value) || 0;
            
            // Get selected units
            const distanceUnit = document.getElementById('distance-unit').value;
            const efficiencyUnit = document.getElementById('efficiency-unit').value;
            const priceUnit = document.getElementById('price-unit').value;
            
            // Validate inputs
            if (distance <= 0 || efficiency <= 0 || price <= 0) {
                document.getElementById('estimated-cost').textContent = '$0.00';
                document.getElementById('fuel-needed').textContent = '0.00';
                return;
            }
            
            // Convert distance to kilometers
            const distanceInKm = distance * unitFactors.distance[distanceUnit];
            
            // Convert efficiency to L/100km (base unit)
            const efficiencyInLp100km = unitFactors.efficiency[efficiencyUnit](efficiency);
            
            // Convert price to per liter (base unit)
            const pricePerLiter = unitFactors.price[priceUnit](price);
            
            // Calculate fuel needed in liters
            let fuelNeededLiters;
            if (efficiencyUnit === 'mpg' || efficiencyUnit === 'kml') {
                // For MPG and km/L, higher number means more efficient
                fuelNeededLiters = (distanceInKm / (distanceUnit === 'miles' ? distance * 1.60934 : distance)) * efficiencyInLp100km / 100;
            } else {
                // For L/100km and L/mile, we calculate directly
                if (efficiencyUnit === 'lp100km') {
                    fuelNeededLiters = (distanceInKm * efficiencyInLp100km) / 100;
                } else { // L/mile
                    fuelNeededLiters = distanceInKm * efficiencyInLp100km / 1.60934;
                }
            }
            
            // Calculate total cost
            const totalCost = fuelNeededLiters * pricePerLiter;
            
            // Update results
            document.getElementById('estimated-cost').textContent = '$' + totalCost.toFixed(2);
            document.getElementById('fuel-needed').textContent = fuelNeededLiters.toFixed(2);
        }

        // Initialize calculation on page load
        window.onload = function() {
            calculateFuelCost();
        };
    </script>
</div>
    // Get form data
    $tripDistance = floatval($_POST['tripDistance'] ?? 0);
    $tripType = $_POST['tripType'] ?? 'round-trip';
    $monthlyMiles = floatval($_POST['monthlyMiles'] ?? 0);
    $fuelEfficiency = floatval($_POST['fuelEfficiency'] ?? 0);
    $fuelPrice = floatval($_POST['fuelPrice'] ?? 0);
    $fuelType = $_POST['fuelType'] ?? 'regular';
    $vehicleType = $_POST['vehicleType'] ?? 'sedan';
    $includeTolls = isset($_POST['includeTolls']);
    $includeMaintenance = isset($_POST['includeMaintenance']);
    $multipleVehicles = isset($_POST['multipleVehicles']);
    $tollCost = floatval($_POST['tollCost'] ?? 0);
    $maintenanceCost = floatval($_POST['maintenanceCost'] ?? 0.10);
    $fuelUsed = floatval($_POST['fuelUsed'] ?? 0);
    $distanceDriven = floatval($_POST['distanceDriven'] ?? 0);
    $calculationMode = $_POST['calculationMode'] ?? 'trip';

    // Validate inputs
    if ($fuelEfficiency <= 0 || $fuelPrice <= 0) {
        http_response_code(400);
        echo json_encode(['error' => 'Fuel efficiency and price must be greater than 0']);
        exit;
    }

    // Calculate based on mode
    switch ($calculationMode) {
        case 'trip':
            $results = calculateTripCost($tripDistance, $tripType, $fuelEfficiency, $fuelPrice, $includeTolls, $tollCost, $includeMaintenance, $maintenanceCost);
            break;
        case 'monthly':
            $results = calculateMonthlyCost($monthlyMiles, $fuelEfficiency, $fuelPrice, $includeMaintenance, $maintenanceCost);
            break;
        case 'efficiency':
            $results = calculateEfficiency($fuelUsed, $distanceDriven, $fuelPrice);
            break;
        default:
            $results = calculateTripCost($tripDistance, $tripType, $fuelEfficiency, $fuelPrice, $includeTolls, $tollCost, $includeMaintenance, $maintenanceCost);
    }

    // Calculate environmental impact
    $environmental = calculateEnvironmentalImpact($results['fuelUsed'], $fuelType);

    // Generate fuel saving tips
    $tips = generateFuelSavingTips($fuelEfficiency, $vehicleType);

    // Vehicle comparison if enabled
    $comparison = [];
    if ($multipleVehicles) {
        $vehicle2Mpg = floatval($_POST['vehicle2Mpg'] ?? 0);
        $vehicle3Mpg = floatval($_POST['vehicle3Mpg'] ?? 0);
        $comparison = calculateVehicleComparison($results, $vehicle2Mpg, $vehicle3Mpg, $fuelPrice);
    }

    // Prepare response
    $response = [
        'success' => true,
        'results' => $results,
        'environmental' => $environmental,
        'tips' => $tips,
        'comparison' => $comparison,
        'mode' => $calculationMode
    ];

    echo json_encode($response);
} else {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
}

function calculateTripCost($distance, $tripType, $mpg, $fuelPrice, $includeTolls, $tollCost, $includeMaintenance, $maintenanceCost) {
    // Adjust distance for trip type
    $totalDistance = $tripType === 'round-trip' ? $distance * 2 : $distance;
    
    // Calculate fuel required
    $fuelUsed = $totalDistance / $mpg;
    
    // Calculate fuel cost
    $fuelCost = $fuelUsed * $fuelPrice;
    
    // Calculate additional costs
    $additionalCosts = 0;
    if ($includeTolls) {
        $additionalCosts += $tollCost;
    }
    if ($includeMaintenance) {
        $additionalCosts += $totalDistance * $maintenanceCost;
    }
    
    $totalCost = $fuelCost + $additionalCosts;
    $costPerMile = $totalCost / $totalDistance;

    return [
        'totalDistance' => round($totalDistance, 1),
        'fuelUsed' => round($fuelUsed, 2),
        'fuelCost' => round($fuelCost, 2),
        'additionalCosts' => round($additionalCosts, 2),
        'totalCost' => round($totalCost, 2),
        'costPerMile' => round($costPerMile, 3),
        'mpg' => round($mpg, 1),
        'tollCost' => $tollCost,
        'maintenanceCost' => $includeMaintenance ? round($totalDistance * $maintenanceCost, 2) : 0
    ];
}

function calculateMonthlyCost($monthlyMiles, $mpg, $fuelPrice, $includeMaintenance, $maintenanceCost) {
    $fuelUsed = $monthlyMiles / $mpg;
    $fuelCost = $fuelUsed * $fuelPrice;
    
    $additionalCosts = 0;
    if ($includeMaintenance) {
        $additionalCosts = $monthlyMiles * $maintenanceCost;
    }
    
    $totalCost = $fuelCost + $additionalCosts;
    $annualCost = $totalCost * 12;
    $costPerMile = $totalCost / $monthlyMiles;

    return [
        'monthlyMiles' => round($monthlyMiles, 0),
        'fuelUsed' => round($fuelUsed, 2),
        'fuelCost' => round($fuelCost, 2),
        'additionalCosts' => round($additionalCosts, 2),
        'totalCost' => round($totalCost, 2),
        'annualCost' => round($annualCost, 2),
        'costPerMile' => round($costPerMile, 3),
        'mpg' => round($mpg, 1)
    ];
}

function calculateEfficiency($fuelUsed, $distanceDriven, $fuelPrice) {
    if ($fuelUsed <= 0 || $distanceDriven <= 0) {
        return [
            'mpg' => 0,
            'lper100km' => 0,
            'fuelCost' => 0,
            'costPerMile' => 0
        ];
    }
    
    $mpg = $distanceDriven / $fuelUsed;
    $lper100km = 235.214583 / $mpg; // Conversion from MPG to L/100km
    $fuelCost = $fuelUsed * $fuelPrice;
    $costPerMile = $fuelCost / $distanceDriven;

    return [
        'mpg' => round($mpg, 1),
        'lper100km' => round($lper100km, 1),
        'fuelCost' => round($fuelCost, 2),
        'costPerMile' => round($costPerMile, 3),
        'distanceDriven' => round($distanceDriven, 0),
        'fuelUsed' => round($fuelUsed, 2)
    ];
}

function calculateEnvironmentalImpact($fuelUsed, $fuelType) {
    // CO2 emissions in pounds per gallon (approximate)
    $co2PerGallon = [
        'regular' => 19.6,
        'midgrade' => 20.0,
        'premium' => 20.4,
        'diesel' => 22.4,
        'electric' => 0
    ];
    
    $co2Emissions = $fuelUsed * ($co2PerGallon[$fuelType] ?? 19.6);
    $treesNeeded = $co2Emissions / 48; // Average tree absorbs 48 lbs CO2 per year
    $ecoScore = max(0, 100 - ($co2Emissions / 10)); // Simple eco score

    return [
        'co2Emissions' => round($co2Emissions, 1),
        'treesNeeded' => round($treesNeeded, 1),
        'ecoScore' => min(100, round($ecoScore, 0))
    ];
}

function generateFuelSavingTips($mpg, $vehicleType) {
    $tips = [];
    
    if ($mpg < 20) {
        $tips[] = "Consider carpooling or using public transportation for daily commutes";
        $tips[] = "Plan your routes to avoid traffic and reduce idling time";
    }
    
    if ($mpg < 30) {
        $tips[] = "Check and maintain proper tire pressure - underinflated tires can reduce fuel efficiency";
        $tips[] = "Remove roof racks and carriers when not in use to reduce drag";
    }
    
    $tips[] = "Use cruise control on highways to maintain consistent speed";
    $tips[] = "Avoid rapid acceleration and hard braking - smooth driving saves fuel";
    $tips[] = "Combine errands into one trip to reduce cold starts";
    
    if ($vehicleType === 'suv' || $vehicleType === 'truck') {
        $tips[] = "Consider downsizing to a more fuel-efficient vehicle for daily use";
    }
    
    return array_slice($tips, 0, 5); // Return max 5 tips
}

function calculateVehicleComparison($baseResults, $vehicle2Mpg, $vehicle3Mpg, $fuelPrice) {
    $comparison = [];
    
    // Base vehicle
    $comparison[] = [
        'mpg' => $baseResults['mpg'],
        'fuelCost' => $baseResults['fuelCost'],
        'annualSavings' => 0
    ];
    
    // Vehicle 2
    if ($vehicle2Mpg > 0) {
        $fuelUsed2 = $baseResults['totalDistance'] / $vehicle2Mpg;
        $fuelCost2 = $fuelUsed2 * $fuelPrice;
        $annualSavings2 = ($baseResults['fuelCost'] - $fuelCost2) * 26; // Assuming 26 trips per year
        
        $comparison[] = [
            'mpg' => round($vehicle2Mpg, 1),
            'fuelCost' => round($fuelCost2, 2),
            'annualSavings' => round($annualSavings2, 2)
        ];
    }
    
    // Vehicle 3
    if ($vehicle3Mpg > 0) {
        $fuelUsed3 = $baseResults['totalDistance'] / $vehicle3Mpg;
        $fuelCost3 = $fuelUsed3 * $fuelPrice;
        $annualSavings3 = ($baseResults['fuelCost'] - $fuelCost3) * 26;
        
        $comparison[] = [
            'mpg' => round($vehicle3Mpg, 1),
            'fuelCost' => round($fuelCost3, 2),
            'annualSavings' => round($annualSavings3, 2)
        ];
    }
    
    return $comparison;
}
?>