<div class="bandwidth-calculator-wrapper">
    <style>
        .bandwidth-calculator-wrapper {
            max-width: 900px;
            margin: 0 auto;
            font-family: 'Inter', sans-serif;
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }

        .calculator-header {
            background: linear-gradient(135deg, #3b82f6, #6366f1);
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

        .calculator-tabs {
            display: flex;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
        }

        .tab-button {
            padding: 16px 24px;
            background: transparent;
            border: none;
            font-weight: 600;
            color: #64748b;
            cursor: pointer;
            transition: all 0.2s;
            position: relative;
        }

        .tab-button:hover {
            background: #f1f5f9;
        }

        .tab-button.active {
            color: #3b82f6;
            background: white;
        }

        .tab-button.active::after {
            content: '';
            position: absolute;
            bottom: -1px;
            left: 0;
            right: 0;
            height: 3px;
            background: #3b82f6;
        }

        .tab-content {
            display: none;
            padding: 30px;
        }

        .tab-content.active {
            display: block;
        }

        .calculator-card {
            background: #f8fafc;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 25px;
            border: 1px solid #e2e8f0;
        }

        .input-group {
            margin-bottom: 20px;
        }

        .input-group label {
            display: block;
            font-weight: 600;
            color: #334155;
            margin-bottom: 8px;
            font-size: 0.95rem;
        }

        .input-row {
            display: flex;
            gap: 15px;
            align-items: center;
            margin-bottom: 15px;
        }

        .input-field {
            flex: 1;
        }

        .input-field input, .input-field select {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.2s;
        }

        .input-field input:focus, .input-field select:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .btn-calculate {
            background: #3b82f6;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
        }

        .btn-calculate:hover {
            background: #2563eb;
        }

        .result {
            margin-top: 20px;
            padding: 16px;
            background: #eff6ff;
            border-radius: 8px;
            border-left: 4px solid #3b82f6;
            font-weight: 500;
            color: #1e40af;
        }

        .reference-section {
            margin-top: 30px;
            background: #f1f5f9;
            border-radius: 12px;
            padding: 20px;
        }

        .reference-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            cursor: pointer;
            padding: 10px;
            background: #e2e8f0;
            border-radius: 8px;
            margin-bottom: 15px;
        }

        .reference-header h3 {
            margin: 0;
            font-size: 1.1rem;
            color: #334155;
        }

        .reference-content {
            display: none;
        }

        .reference-content.active {
            display: block;
        }

        .reference-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        .reference-table th, .reference-table td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #cbd5e1;
        }

        .reference-table th {
            background: #e2e8f0;
            font-weight: 600;
        }

        .reference-table tr:nth-child(even) {
            background: #f8fafc;
        }

        @media (max-width: 768px) {
            .input-row {
                flex-direction: column;
                align-items: stretch;
            }
            
            .input-field {
                width: 100%;
                margin-bottom: 10px;
            }
            
            .calculator-tabs {
                flex-wrap: wrap;
            }
            
            .tab-button {
                flex: 1;
                min-width: 120px;
                font-size: 0.9rem;
                padding: 12px 10px;
            }
        }
    </style>

    <div class="calculator-header">
        <h2>📶 Bandwidth Calculator</h2>
        <p>Convert data units, calculate download times, and estimate hosting bandwidth</p>
    </div>

    <div class="calculator-tabs">
        <button class="tab-button active" data-tab="converter">Data Unit Converter</button>
        <button class="tab-button" data-tab="time">Download/Upload Time</button>
        <button class="tab-button" data-tab="website">Website Bandwidth</button>
        <button class="tab-button" data-tab="hosting">Hosting Converter</button>
    </div>

    <!-- Data Unit Converter Tab -->
    <div class="tab-content active" id="converter-tab">
        <div class="calculator-card">
            <h3>Data Unit Converter</h3>
            <p>Convert between different data units (bits, bytes, and their multiples)</p>
            
            <div class="input-row">
                <div class="input-field">
                    <label>From Value</label>
                    <input type="number" id="converter-value" placeholder="Enter value" oninput="convertDataUnit()">
                </div>
                <div class="input-field">
                    <label>From Unit</label>
                    <select id="converter-from-unit" onchange="convertDataUnit()">
                        <option value="bit">Bit (b)</option>
                        <option value="kilobit">Kilobit (kb)</option>
                        <option value="megabit">Megabit (Mb)</option>
                        <option value="gigabit">Gigabit (Gb)</option>
                        <option value="terabit">Terabit (Tb)</option>
                        <option value="byte">Byte (B)</option>
                        <option value="kilobyte">Kilobyte (kB)</option>
                        <option value="megabyte">Megabyte (MB)</option>
                        <option value="gigabyte">Gigabyte (GB)</option>
                        <option value="terabyte">Terabyte (TB)</option>
                    </select>
                </div>
                <div class="input-field">
                    <label>To Unit</label>
                    <select id="converter-to-unit" onchange="convertDataUnit()">
                        <option value="bit">Bit (b)</option>
                        <option value="kilobit">Kilobit (kb)</option>
                        <option value="megabit">Megabit (Mb)</option>
                        <option value="gigabit">Gigabit (Gb)</option>
                        <option value="terabit">Terabit (Tb)</option>
                        <option value="byte">Byte (B)</option>
                        <option value="kilobyte">Kilobyte (kB)</option>
                        <option value="megabyte">Megabyte (MB)</option>
                        <option value="gigabyte">Gigabyte (GB)</option>
                        <option value="terabyte">Terabyte (TB)</option>
                    </select>
                </div>
            </div>
            
            <div class="result" id="converter-result">
                Enter a value to convert
            </div>
        </div>
    </div>

    <!-- Download/Upload Time Tab -->
    <div class="tab-content" id="time-tab">
        <div class="calculator-card">
            <h3>Download/Upload Time Calculator</h3>
            <p>Calculate the time required to download/upload a file based on connection speed</p>
            
            <div class="input-row">
                <div class="input-field">
                    <label>File Size</label>
                    <input type="number" id="file-size" placeholder="Enter file size" oninput="calculateTime()">
                </div>
                <div class="input-field">
                    <label>Size Unit</label>
                    <select id="file-size-unit" onchange="calculateTime()">
                        <option value="kilobyte">Kilobyte (kB)</option>
                        <option value="megabyte">Megabyte (MB)</option>
                        <option value="gigabyte">Gigabyte (GB)</option>
                        <option value="terabyte">Terabyte (TB)</option>
                    </select>
                </div>
            </div>
            
            <div class="input-row">
                <div class="input-field">
                    <label>Bandwidth Speed</label>
                    <input type="number" id="bandwidth-speed" placeholder="Enter speed" oninput="calculateTime()">
                </div>
                <div class="input-field">
                    <label>Speed Unit</label>
                    <select id="bandwidth-unit" onchange="calculateTime()">
                        <option value="kilobit">Kilobit/s (kbps)</option>
                        <option value="megabit">Megabit/s (Mbps)</option>
                        <option value="gigabit">Gigabit/s (Gbps)</option>
                    </select>
                </div>
            </div>
            
            <div class="result" id="time-result">
                Enter values to calculate time
            </div>
        </div>
    </div>

    <!-- Website Bandwidth Tab -->
    <div class="tab-content" id="website-tab">
        <div class="calculator-card">
            <h3>Website Bandwidth Calculator</h3>
            <p>Estimate the bandwidth needed for your website based on traffic and page size</p>
            
            <div class="input-row">
                <div class="input-field">
                    <label>Page Views</label>
                    <input type="number" id="page-views" placeholder="Enter page views" oninput="calculateWebsiteBandwidth()">
                </div>
                <div class="input-field">
                    <label>Time Period</label>
                    <select id="page-views-period" onchange="calculateWebsiteBandwidth()">
                        <option value="second">Per Second</option>
                        <option value="minute">Per Minute</option>
                        <option value="hour">Per Hour</option>
                        <option value="day">Per Day</option>
                        <option value="month">Per Month</option>
                    </select>
                </div>
            </div>
            
            <div class="input-row">
                <div class="input-field">
                    <label>Page Size</label>
                    <input type="number" id="page-size" placeholder="Enter page size" oninput="calculateWebsiteBandwidth()">
                </div>
                <div class="input-field">
                    <label>Size Unit</label>
                    <select id="page-size-unit" onchange="calculateWebsiteBandwidth()">
                        <option value="kilobyte">Kilobyte (kB)</option>
                        <option value="megabyte">Megabyte (MB)</option>
                    </select>
                </div>
            </div>
            
            <div class="input-row">
                <div class="input-field">
                    <label>Redundancy Factor</label>
                    <input type="number" id="redundancy-factor" placeholder="Enter factor (e.g. 1.2)" value="1.2" oninput="calculateWebsiteBandwidth()">
                </div>
            </div>
            
            <div class="result" id="website-result">
                Enter values to calculate bandwidth
            </div>
        </div>
    </div>

    <!-- Hosting Bandwidth Converter Tab -->
    <div class="tab-content" id="hosting-tab">
        <div class="calculator-card">
            <h3>Hosting Bandwidth Converter</h3>
            <p>Convert monthly data usage to equivalent bandwidth speed</p>
            
            <div class="input-row">
                <div class="input-field">
                    <label>Monthly Data Usage</label>
                    <input type="number" id="monthly-data" placeholder="Enter data" oninput="calculateHostingBandwidth()">
                </div>
                <div class="input-field">
                    <label>Data Unit</label>
                    <select id="monthly-data-unit" onchange="calculateHostingBandwidth()">
                        <option value="gigabyte">Gigabyte (GB)</option>
                        <option value="terabyte">Terabyte (TB)</option>
                    </select>
                </div>
            </div>
            
            <div class="result" id="hosting-result">
                Enter values to convert to bandwidth
            </div>
        </div>
    </div>

    <!-- Reference Section -->
    <div class="reference-section">
        <div class="reference-header" onclick="toggleReference()">
            <h3>📋 Common Internet Connection Speeds Reference</h3>
            <span>▼</span>
        </div>
        <div class="reference-content" id="reference-content">
            <table class="reference-table">
                <thead>
                    <tr>
                        <th>Connection Type</th>
                        <th>Download Speed</th>
                        <th>Upload Speed</th>
                        <th>Typical Use</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Dial-up</td>
                        <td>56 Kbps</td>
                        <td>56 Kbps</td>
                        <td>Basic web browsing</td>
                    </tr>
                    <tr>
                        <td>DSL</td>
                        <td>1-100 Mbps</td>
                        <td>1-10 Mbps</td>
                        <td>General internet use</td>
                    </tr>
                    <tr>
                        <td>Cable</td>
                        <td>10-500 Mbps</td>
                        <td>1-50 Mbps</td>
                        <td>Streaming, gaming</td>
                    </tr>
                    <tr>
                        <td>Fiber</td>
                        <td>25-1000 Mbps</td>
                        <td>25-1000 Mbps</td>
                        <td>High-demand applications</td>
                    </tr>
                    <tr>
                        <td>4G LTE</td>
                        <td>10-50 Mbps</td>
                        <td>5-20 Mbps</td>
                        <td>Mobile broadband</td>
                    </tr>
                    <tr>
                        <td>5G</td>
                        <td>100-1000 Mbps</td>
                        <td>50-100 Mbps</td>
                        <td>Ultra-fast mobile</td>
                    </tr>
                    <tr>
                        <td>Satellite</td>
                        <td>10-100 Mbps</td>
                        <td>3-20 Mbps</td>
                        <td>Rural areas</td>
                    </tr>
                </tbody>
            </table>
            
            <table class="reference-table" style="margin-top: 20px;">
                <thead>
                    <tr>
                        <th>Mobile Connection</th>
                        <th>Download Speed</th>
                        <th>Upload Speed</th>
                        <th>Technology</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>2G (EDGE)</td>
                        <td>100-200 Kbps</td>
                        <td>100-200 Kbps</td>
                        <td>Enhanced Data Rates</td>
                    </tr>
                    <tr>
                        <td>3G</td>
                        <td>2-14 Mbps</td>
                        <td>1-5 Mbps</td>
                        <td>Universal Mobile Telecommunications</td>
                    </tr>
                    <tr>
                        <td>4G/LTE</td>
                        <td>10-50 Mbps</td>
                        <td>5-20 Mbps</td>
                        <td>Long Term Evolution</td>
                    </tr>
                    <tr>
                        <td>4G+/LTE-A</td>
                        <td>50-300 Mbps</td>
                        <td>20-50 Mbps</td>
                        <td>Advanced 4G</td>
                    </tr>
                    <tr>
                        <td>5G</td>
                        <td>100-1000 Mbps</td>
                        <td>50-100 Mbps</td>
                        <td>Fifth Generation</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        // Tab switching functionality
        document.querySelectorAll('.tab-button').forEach(button => {
            button.addEventListener('click', () => {
                // Remove active class from all buttons and tabs
                document.querySelectorAll('.tab-button').forEach(btn => btn.classList.remove('active'));
                document.querySelectorAll('.tab-content').forEach(tab => tab.classList.remove('active'));
                
                // Add active class to clicked button
                button.classList.add('active');
                
                // Show corresponding tab content
                const tabId = button.getAttribute('data-tab');
                document.getElementById(`${tabId}-tab`).classList.add('active');
            });
        });

        // Data unit conversion constants
        const dataUnitFactors = {
            'bit': 1,
            'kilobit': 1000,
            'megabit': 1000000,
            'gigabit': 1000000000,
            'terabit': 1000000000000,
            'byte': 8,
            'kilobyte': 8000,
            'megabyte': 8000000,
            'gigabyte': 8000000000,
            'terabyte': 8000000000000
        };

        // Convert data units
        function convertDataUnit() {
            const value = parseFloat(document.getElementById('converter-value').value);
            const fromUnit = document.getElementById('converter-from-unit').value;
            const toUnit = document.getElementById('converter-to-unit').value;
            
            if (isNaN(value)) {
                document.getElementById('converter-result').innerHTML = 'Enter a value to convert';
                return;
            }
            
            // Convert to bits first, then to target unit
            const valueInBits = value * dataUnitFactors[fromUnit];
            const result = valueInBits / dataUnitFactors[toUnit];
            
            document.getElementById('converter-result').innerHTML = 
                `${value} ${getUnitLabel(fromUnit)} = <strong>${result.toFixed(6)}</strong> ${getUnitLabel(toUnit)}`;
        }

        // Get display label for unit
        function getUnitLabel(unit) {
            const labels = {
                'bit': 'Bit (b)',
                'kilobit': 'Kilobit (kb)',
                'megabit': 'Megabit (Mb)',
                'gigabit': 'Gigabit (Gb)',
                'terabit': 'Terabit (Tb)',
                'byte': 'Byte (B)',
                'kilobyte': 'Kilobyte (kB)',
                'megabyte': 'Megabyte (MB)',
                'gigabyte': 'Gigabyte (GB)',
                'terabyte': 'Terabyte (TB)'
            };
            return labels[unit] || unit;
        }

        // Calculate download/upload time
        function calculateTime() {
            const fileSize = parseFloat(document.getElementById('file-size').value);
            const fileSizeUnit = document.getElementById('file-size-unit').value;
            const bandwidth = parseFloat(document.getElementById('bandwidth-speed').value);
            const bandwidthUnit = document.getElementById('bandwidth-unit').value;
            
            if (isNaN(fileSize) || isNaN(bandwidth) || bandwidth <= 0) {
                document.getElementById('time-result').innerHTML = 'Enter valid values to calculate time';
                return;
            }
            
            // Convert file size to bits
            let fileSizeInBits;
            switch(fileSizeUnit) {
                case 'kilobyte':
                    fileSizeInBits = fileSize * 8 * 1000; // 8 bits per byte, 1000 bytes per kB
                    break;
                case 'megabyte':
                    fileSizeInBits = fileSize * 8 * 1000 * 1000;
                    break;
                case 'gigabyte':
                    fileSizeInBits = fileSize * 8 * 1000 * 1000 * 1000;
                    break;
                case 'terabyte':
                    fileSizeInBits = fileSize * 8 * 1000 * 1000 * 1000 * 1000;
                    break;
                default:
                    fileSizeInBits = fileSize;
            }
            
            // Convert bandwidth to bits per second
            let bandwidthInBps;
            switch(bandwidthUnit) {
                case 'kilobit':
                    bandwidthInBps = bandwidth * 1000;
                    break;
                case 'megabit':
                    bandwidthInBps = bandwidth * 1000 * 1000;
                    break;
                case 'gigabit':
                    bandwidthInBps = bandwidth * 1000 * 1000 * 1000;
                    break;
                default:
                    bandwidthInBps = bandwidth;
            }
            
            // Calculate time in seconds
            const timeInSeconds = fileSizeInBits / bandwidthInBps;
            
            // Convert to days, hours, minutes, seconds
            const days = Math.floor(timeInSeconds / (24 * 3600));
            const hours = Math.floor((timeInSeconds % (24 * 3600)) / 3600);
            const minutes = Math.floor((timeInSeconds % 3600) / 60);
            const seconds = Math.floor(timeInSeconds % 60);
            
            let result = `Time required: `;
            if (days > 0) result += `${days} days `;
            if (hours > 0) result += `${hours} hours `;
            if (minutes > 0) result += `${minutes} minutes `;
            result += `${seconds} seconds`;
            
            document.getElementById('time-result').innerHTML = result;
        }

        // Calculate website bandwidth
        function calculateWebsiteBandwidth() {
            const pageViews = parseFloat(document.getElementById('page-views').value);
            const pageViewsPeriod = document.getElementById('page-views-period').value;
            const pageSize = parseFloat(document.getElementById('page-size').value);
            const pageSizeUnit = document.getElementById('page-size-unit').value;
            const redundancyFactor = parseFloat(document.getElementById('redundancy-factor').value) || 1.2;
            
            if (isNaN(pageViews) || isNaN(pageSize) || isNaN(redundancyFactor)) {
                document.getElementById('website-result').innerHTML = 'Enter valid values to calculate bandwidth';
                return;
            }
            
            // Convert page size to bytes
            let pageSizeInBytes;
            switch(pageSizeUnit) {
                case 'kilobyte':
                    pageSizeInBytes = pageSize * 1000;
                    break;
                case 'megabyte':
                    pageSizeInBytes = pageSize * 1000 * 1000;
                    break;
                default:
                    pageSizeInBytes = pageSize;
            }
            
            // Convert page views to per second
            let pageViewsPerSecond;
            switch(pageViewsPeriod) {
                case 'second':
                    pageViewsPerSecond = pageViews;
                    break;
                case 'minute':
                    pageViewsPerSecond = pageViews / 60;
                    break;
                case 'hour':
                    pageViewsPerSecond = pageViews / (60 * 60);
                    break;
                case 'day':
                    pageViewsPerSecond = pageViews / (24 * 60 * 60);
                    break;
                case 'month':
                    pageViewsPerSecond = pageViews / (30 * 24 * 60 * 60); // Approximate month as 30 days
                    break;
                default:
                    pageViewsPerSecond = pageViews;
            }
            
            // Calculate bandwidth in bytes per second
            const bandwidthBytesPerSecond = pageViewsPerSecond * pageSizeInBytes * redundancyFactor;
            
            // Convert to Mbit/s
            const bandwidthMbitPerSecond = (bandwidthBytesPerSecond * 8) / (1000 * 1000);
            
            // Calculate monthly data usage in GB
            const monthlyDataGB = (bandwidthBytesPerSecond * 30 * 24 * 60 * 60) / (1000 * 1000 * 1000);
            
            document.getElementById('website-result').innerHTML = 
                `Required bandwidth: <strong>${bandwidthMbitPerSecond.toFixed(2)}</strong> Mbit/s<br>
                Monthly data usage: <strong>${monthlyDataGB.toFixed(2)}</strong> GB/month`;
        }

        // Calculate hosting bandwidth
        function calculateHostingBandwidth() {
            const monthlyData = parseFloat(document.getElementById('monthly-data').value);
            const monthlyDataUnit = document.getElementById('monthly-data-unit').value;
            
            if (isNaN(monthlyData)) {
                document.getElementById('hosting-result').innerHTML = 'Enter valid values to convert to bandwidth';
                return;
            }
            
            // Convert monthly data to bytes
            let monthlyDataInBytes;
            switch(monthlyDataUnit) {
                case 'gigabyte':
                    monthlyDataInBytes = monthlyData * 1000 * 1000 * 1000;
                    break;
                case 'terabyte':
                    monthlyDataInBytes = monthlyData * 1000 * 1000 * 1000 * 1000;
                    break;
                default:
                    monthlyDataInBytes = monthlyData;
            }
            
            // Calculate seconds in a month (approximate as 30 days)
            const secondsInMonth = 30 * 24 * 60 * 60;
            
            // Calculate average data per second
            const dataPerSecond = monthlyDataInBytes / secondsInMonth;
            
            // Convert to Mbit/s
            const bandwidthMbitPerSecond = (dataPerSecond * 8) / (1000 * 1000);
            
            document.getElementById('hosting-result').innerHTML = 
                `Equivalent bandwidth: <strong>${bandwidthMbitPerSecond.toFixed(2)}</strong> Mbit/s`;
        }

        // Toggle reference section
        function toggleReference() {
            const content = document.getElementById('reference-content');
            const header = document.querySelector('.reference-header span');
            
            if (content.classList.contains('active')) {
                content.classList.remove('active');
                header.textContent = '▼';
            } else {
                content.classList.add('active');
                header.textContent = '▲';
            }
        }

        // Initialize with sample data
        window.onload = function() {
            document.getElementById('converter-value').value = '1';
            document.getElementById('file-size').value = '100';
            document.getElementById('bandwidth-speed').value = '50';
            document.getElementById('page-views').value = '1000';
            document.getElementById('page-size').value = '1';
            document.getElementById('monthly-data').value = '100';
            convertDataUnit();
        };
    </script>
</div>