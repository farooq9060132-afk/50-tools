<div class="unit-converter-container">
    <h1>Unit Converter</h1>
    <p>A unit converter is an essential tool for engineering, science, and daily life. Whether you are cooking, traveling, or doing homework, use this tool to convert measurements instantly.</p>
    
    <div class="converter-card">
        <div class="category-selector">
            <label for="category">Select Category:</label>
            <select id="category" onchange="changeCategory()">
                <option value="length">📏 Length</option>
                <option value="weight">⚖️ Weight</option>
                <option value="temperature">🌡️ Temperature</option>
                <option value="area">📐 Area</option>
                <option value="volume">🥤 Volume</option>
                <option value="speed">🚗 Speed</option>
                <option value="time">⏰ Time</option>
                <option value="data">💾 Digital Storage</option>
            </select>
        </div>
        
        <div class="conversion-panel">
            <div class="input-group">
                <label for="fromUnit">From:</label>
                <div class="input-row">
                    <input type="number" id="fromValue" placeholder="Enter value" oninput="convertUnits()" step="any">
                    <select id="fromUnit" onchange="convertUnits()">
                        <!-- Options populated by JavaScript -->
                    </select>
                </div>
            </div>
            
            <div class="swap-button">
                <button onclick="swapUnits()" title="Swap units">⇄</button>
            </div>
            
            <div class="input-group">
                <label for="toUnit">To:</label>
                <div class="input-row">
                    <input type="number" id="toValue" placeholder="Result" readonly>
                    <select id="toUnit" onchange="convertUnits()">
                        <!-- Options populated by JavaScript -->
                    </select>
                </div>
            </div>
        </div>
        
        <div class="result-display">
            <div id="conversionResult"></div>
        </div>
    </div>
</div>

<style>
.unit-converter-container {
    max-width: 800px;
    margin: 0 auto;
    padding: 20px;
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
}

.unit-converter-container h1 {
    color: #2c3e50;
    text-align: center;
    margin-bottom: 10px;
    font-size: 2.5rem;
    font-weight: 700;
}

.unit-converter-container p {
    text-align: center;
    color: #666;
    margin-bottom: 30px;
    font-size: 1.1rem;
    line-height: 1.6;
}

.converter-card {
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    padding: 30px;
    border: 1px solid #e1e8ed;
}

.category-selector {
    margin-bottom: 30px;
    text-align: center;
}

.category-selector label {
    display: block;
    margin-bottom: 10px;
    font-weight: 600;
    color: #2c3e50;
    font-size: 1.1rem;
}

.category-selector select {
    padding: 12px 20px;
    border: 2px solid #e1e8ed;
    border-radius: 10px;
    font-size: 1rem;
    background: #fff;
    cursor: pointer;
    transition: all 0.3s ease;
    min-width: 200px;
}

.category-selector select:focus {
    outline: none;
    border-color: #3498db;
    box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
}

.conversion-panel {
    display: flex;
    align-items: center;
    gap: 20px;
    margin-bottom: 20px;
    flex-wrap: wrap;
}

.input-group {
    flex: 1;
    min-width: 250px;
}

.input-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: #2c3e50;
}

.input-row {
    display: flex;
    gap: 10px;
}

.input-row input {
    flex: 1;
    padding: 12px 16px;
    border: 2px solid #e1e8ed;
    border-radius: 10px;
    font-size: 1rem;
    transition: all 0.3s ease;
}

.input-row input:focus {
    outline: none;
    border-color: #3498db;
    box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
}

.input-row input[readonly] {
    background-color: #f8f9fa;
    color: #2c3e50;
    font-weight: 600;
}

.input-row select {
    padding: 12px 16px;
    border: 2px solid #e1e8ed;
    border-radius: 10px;
    font-size: 1rem;
    background: #fff;
    cursor: pointer;
    transition: all 0.3s ease;
    min-width: 120px;
}

.input-row select:focus {
    outline: none;
    border-color: #3498db;
    box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
}

.swap-button {
    display: flex;
    align-items: center;
    justify-content: center;
}

.swap-button button {
    background: #3498db;
    color: white;
    border: none;
    border-radius: 50%;
    width: 50px;
    height: 50px;
    font-size: 1.5rem;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 4px 12px rgba(52, 152, 219, 0.3);
}

.swap-button button:hover {
    background: #2980b9;
    transform: rotate(180deg);
}

.result-display {
    background: #f8f9fa;
    border-radius: 10px;
    padding: 20px;
    text-align: center;
    border: 2px solid #e9ecef;
}

#conversionResult {
    font-size: 1.2rem;
    color: #2c3e50;
    font-weight: 600;
    min-height: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
}

@media (max-width: 768px) {
    .conversion-panel {
        flex-direction: column;
    }
    
    .input-group {
        min-width: 100%;
    }
    
    .swap-button {
        order: 3;
        margin: 10px 0;
    }
    
    .swap-button button {
        transform: rotate(90deg);
    }
    
    .swap-button button:hover {
        transform: rotate(270deg);
    }
}
</style>

<script>
const conversionFactors = {
    length: {
        km: 1000,
        m: 1,
        cm: 0.01,
        mm: 0.001,
        mile: 1609.344,
        yard: 0.9144,
        foot: 0.3048,
        inch: 0.0254
    },
    weight: {
        ton: 1000000,
        kg: 1000,
        g: 1,
        mg: 0.001,
        lb: 453.592,
        oz: 28.3495
    },
    temperature: {
        celsius: { base: true },
        fahrenheit: { base: false },
        kelvin: { base: false }
    },
    area: {
        'km²': 1000000,
        'm²': 1,
        'cm²': 0.0001,
        'mm²': 0.000001,
        hectare: 10000,
        acre: 4046.86,
        'ft²': 0.092903,
        'in²': 0.00064516
    },
    volume: {
        'l': 1,
        'ml': 0.001,
        'm³': 1000,
        'cm³': 0.001,
        gallon: 3.78541,
        quart: 0.946353,
        pint: 0.473176,
        cup: 0.236588,
        'fl oz': 0.0295735
    },
    speed: {
        'km/h': 1,
        'm/s': 3.6,
        'mph': 1.60934,
        'ft/s': 1.09728,
        knot: 1.852
    },
    time: {
        sec: 1,
        min: 60,
        hour: 3600,
        day: 86400,
        week: 604800,
        year: 31536000
    },
    data: {
        bit: 1,
        byte: 8,
        KB: 8192,
        MB: 8388608,
        GB: 8589934592,
        TB: 8796093022208
    }
};

const unitLabels = {
    length: {
        km: 'Kilometers',
        m: 'Meters',
        cm: 'Centimeters',
        mm: 'Millimeters',
        mile: 'Miles',
        yard: 'Yards',
        foot: 'Feet',
        inch: 'Inches'
    },
    weight: {
        ton: 'Tons',
        kg: 'Kilograms',
        g: 'Grams',
        mg: 'Milligrams',
        lb: 'Pounds',
        oz: 'Ounces'
    },
    temperature: {
        celsius: 'Celsius (°C)',
        fahrenheit: 'Fahrenheit (°F)',
        kelvin: 'Kelvin (K)'
    },
    area: {
        'km²': 'Square Kilometers',
        'm²': 'Square Meters',
        'cm²': 'Square Centimeters',
        'mm²': 'Square Millimeters',
        hectare: 'Hectares',
        acre: 'Acres',
        'ft²': 'Square Feet',
        'in²': 'Square Inches'
    },
    volume: {
        'l': 'Liters',
        'ml': 'Milliliters',
        'm³': 'Cubic Meters',
        'cm³': 'Cubic Centimeters',
        gallon: 'Gallons',
        quart: 'Quarts',
        pint: 'Pints',
        cup: 'Cups',
        'fl oz': 'Fluid Ounces'
    },
    speed: {
        'km/h': 'Kilometers per Hour',
        'm/s': 'Meters per Second',
        'mph': 'Miles per Hour',
        'ft/s': 'Feet per Second',
        knot: 'Knots'
    },
    time: {
        sec: 'Seconds',
        min: 'Minutes',
        hour: 'Hours',
        day: 'Days',
        week: 'Weeks',
        year: 'Years'
    },
    data: {
        bit: 'Bits',
        byte: 'Bytes',
        KB: 'Kilobytes',
        MB: 'Megabytes',
        GB: 'Gigabytes',
        TB: 'Terabytes'
    }
};

function changeCategory() {
    const category = document.getElementById('category').value;
    const fromUnit = document.getElementById('fromUnit');
    const toUnit = document.getElementById('toUnit');
    
    // Clear existing options
    fromUnit.innerHTML = '';
    toUnit.innerHTML = '';
    
    // Populate with new options
    const units = Object.keys(conversionFactors[category]);
    units.forEach(unit => {
        const option1 = new Option(unitLabels[category][unit], unit);
        const option2 = new Option(unitLabels[category][unit], unit);
        fromUnit.add(option1);
        toUnit.add(option2);
    });
    
    // Set default selections
    if (units.length > 1) {
        toUnit.selectedIndex = 1;
    }
    
    // Clear inputs and result
    document.getElementById('fromValue').value = '';
    document.getElementById('toValue').value = '';
    document.getElementById('conversionResult').textContent = '';
}

function convertUnits() {
    const category = document.getElementById('category').value;
    const fromValue = parseFloat(document.getElementById('fromValue').value);
    const fromUnit = document.getElementById('fromUnit').value;
    const toUnit = document.getElementById('toUnit').value;
    const toValueInput = document.getElementById('toValue');
    const resultDiv = document.getElementById('conversionResult');
    
    if (isNaN(fromValue) || fromValue === '') {
        toValueInput.value = '';
        resultDiv.textContent = '';
        return;
    }
    
    let result;
    
    if (category === 'temperature') {
        result = convertTemperature(fromValue, fromUnit, toUnit);
    } else {
        const factors = conversionFactors[category];
        const baseValue = fromValue * factors[fromUnit];
        result = baseValue / factors[toUnit];
    }
    
    // Format result
    const formattedResult = formatNumber(result);
    toValueInput.value = formattedResult;
    
    // Display conversion
    const fromLabel = unitLabels[category][fromUnit];
    const toLabel = unitLabels[category][toUnit];
    resultDiv.textContent = `${formatNumber(fromValue)} ${fromLabel} = ${formattedResult} ${toLabel}`;
}

function convertTemperature(value, from, to) {
    let celsius;
    
    // Convert to Celsius first
    switch (from) {
        case 'celsius':
            celsius = value;
            break;
        case 'fahrenheit':
            celsius = (value - 32) * 5/9;
            break;
        case 'kelvin':
            celsius = value - 273.15;
            break;
    }
    
    // Convert from Celsius to target
    switch (to) {
        case 'celsius':
            return celsius;
        case 'fahrenheit':
            return celsius * 9/5 + 32;
        case 'kelvin':
            return celsius + 273.15;
    }
}

function formatNumber(num) {
    if (Math.abs(num) >= 1000000) {
        return num.toExponential(6);
    } else if (Math.abs(num) < 0.001 && num !== 0) {
        return num.toExponential(6);
    } else {
        return parseFloat(num.toFixed(8)).toString();
    }
}

function swapUnits() {
    const fromUnit = document.getElementById('fromUnit');
    const toUnit = document.getElementById('toUnit');
    const fromValue = document.getElementById('fromValue');
    const toValue = document.getElementById('toValue');
    
    // Swap unit selections
    const tempUnit = fromUnit.value;
    fromUnit.value = toUnit.value;
    toUnit.value = tempUnit;
    
    // Swap values
    const tempValue = fromValue.value;
    fromValue.value = toValue.value;
    toValue.value = tempValue;
    
    // Recalculate
    convertUnits();
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    changeCategory();
});
</script>