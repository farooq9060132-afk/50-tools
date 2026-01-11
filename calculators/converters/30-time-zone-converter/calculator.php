<?php
$pageTitle = "Time Zone Converter - Convert Times Across Different Time Zones | 90storezon";
$pageDescription = "Free online time zone converter to instantly convert times across different time zones. Supports all major time zones with analog and digital clock displays. Includes DST-aware conversion.";
$pageKeywords = "time zone converter, time converter, world time converter, utc converter, gmt converter, international time converter, dst converter, time difference calculator";
$canonicalUrl = "https://90storezon.com/time-zone-converter/";
include '../../../includes/seo/global-meta.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    <meta name="description" content="<?php echo $pageDescription; ?>">
    <meta name="keywords" content="<?php echo $pageKeywords; ?>">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="<?php echo $canonicalUrl; ?>">
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" sizes="512x512" href="/assets/icons/favicon.png">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Main Styles -->
    <link rel="stylesheet" href="/assets/css/style.css">
    
    <!-- Open Graph and Twitter Cards -->
    <meta property="og:title" content="<?php echo $pageTitle; ?>">
    <meta property="og:description" content="<?php echo $pageDescription; ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo $canonicalUrl; ?>">
    <meta property="og:site_name" content="90storezon">
    <meta property="og:image" content="https://90storezon.com/assets/icons/time-zone-converter-og.png">
    <meta property="og:locale" content="en_US">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo $pageTitle; ?>">
    <meta name="twitter:description" content="<?php echo $pageDescription; ?>">
    <meta name="twitter:image" content="https://90storezon.com/assets/icons/time-zone-converter-og.png">
</head>
<body>
<?php include '../../../header.php'; ?>

<main class="main-content">
    <div class="container">
        <div class="calculator-container">
            <div class="calculator-header">
                <h1>Time Zone Converter</h1>
                <p>Instantly convert times across different time zones with DST support</p>
            </div>
            
            <style>
                .time-zone-converter {
                    background: #ffffff;
                    border-radius: 16px;
                    padding: 30px;
                    box-shadow: 0 8px 32px rgba(0,0,0,0.1);
                    border: 1px solid #e0e0e0;
                    max-width: 1000px;
                    margin: 20px auto;
                }
                
                .converter-grid {
                    display: grid;
                    grid-template-columns: 1fr 1fr;
                    gap: 30px;
                    margin-bottom: 30px;
                }
                
                @media (max-width: 768px) {
                    .converter-grid {
                        grid-template-columns: 1fr;
                    }
                }
                
                .input-section, .result-section {
                    background: #f8f9fa;
                    border-radius: 12px;
                    padding: 20px;
                    border: 1px solid #e0e0e0;
                }
                
                .input-group {
                    margin-bottom: 15px;
                }
                
                .input-group label {
                    display: block;
                    font-weight: 600;
                    margin-bottom: 5px;
                    color: #333;
                }
                
                .input-row {
                    display: flex;
                    gap: 10px;
                    margin-bottom: 10px;
                }
                
                .input-row input, .input-row select {
                    padding: 10px;
                    border: 1px solid #e0e0e0;
                    border-radius: 6px;
                    font-size: 14px;
                    flex: 1;
                }
                
                .time-format-toggle {
                    display: flex;
                    gap: 10px;
                    margin: 10px 0 20px 0;
                }
                
                .format-option {
                    padding: 8px 15px;
                    background: #e9ecef;
                    border: 1px solid #dee2e6;
                    border-radius: 6px;
                    cursor: pointer;
                    text-align: center;
                    flex: 1;
                }
                
                .format-option.active {
                    background: #0052FF;
                    color: white;
                    border-color: #0052FF;
                }
                
                .clock-container {
                    display: flex;
                    justify-content: space-around;
                    margin: 30px 0;
                    flex-wrap: wrap;
                    gap: 20px;
                }
                
                .clock-card {
                    background: #f8f9fa;
                    border-radius: 12px;
                    padding: 20px;
                    text-align: center;
                    border: 1px solid #e0e0e0;
                    flex: 1;
                    min-width: 250px;
                }
                
                .clock-type-toggle {
                    display: flex;
                    gap: 10px;
                    margin: 10px 0 20px 0;
                }
                
                .clock-option {
                    padding: 8px 15px;
                    background: #e9ecef;
                    border: 1px solid #dee2e6;
                    border-radius: 6px;
                    cursor: pointer;
                    text-align: center;
                    flex: 1;
                    font-size: 14px;
                }
                
                .clock-option.active {
                    background: #0052FF;
                    color: white;
                    border-color: #0052FF;
                }
                
                .analog-clock {
                    width: 150px;
                    height: 150px;
                    border: 4px solid #0052FF;
                    border-radius: 50%;
                    position: relative;
                    margin: 0 auto;
                }
                
                .analog-clock::before {
                    content: '';
                    position: absolute;
                    top: 50%;
                    left: 50%;
                    width: 4px;
                    height: 4px;
                    background: #333;
                    border-radius: 50%;
                    transform: translate(-50%, -50%);
                    z-index: 10;
                }
                
                .hour-hand, .minute-hand, .second-hand {
                    position: absolute;
                    transform-origin: bottom center;
                    left: 50%;
                    bottom: 50%;
                    transform: translateX(-50%);
                    border-radius: 4px;
                }
                
                .hour-hand {
                    width: 4px;
                    height: 40px;
                    background: #333;
                    z-index: 8;
                }
                
                .minute-hand {
                    width: 3px;
                    height: 60px;
                    background: #666;
                    z-index: 7;
                }
                
                .second-hand {
                    width: 1px;
                    height: 70px;
                    background: #ff0000;
                    z-index: 6;
                }
                
                .digital-clock {
                    font-size: 36px;
                    font-weight: 700;
                    color: #0052FF;
                    margin: 10px 0;
                    font-family: monospace;
                }
                
                .time-zone-info {
                    font-size: 18px;
                    color: #666;
                    margin-top: 10px;
                }
                
                .convert-button {
                    background: #333333;
                    color: white;
                    border: none;
                    padding: 14px 24px;
                    border-radius: 8px;
                    font-size: 16px;
                    font-weight: 600;
                    cursor: pointer;
                    transition: all 0.3s ease;
                    width: 100%;
                    margin: 20px 0;
                }
                
                .convert-button:hover {
                    background: #0041cc;
                    transform: translateY(-2px);
                    box-shadow: 0 4px 12px rgba(0,82,255,0.3);
                }
                
                .current-time-button {
                    background: #28a745;
                    color: white;
                    border: none;
                    padding: 10px 15px;
                    border-radius: 6px;
                    cursor: pointer;
                    font-size: 14px;
                    margin-bottom: 15px;
                    width: 100%;
                }
                
                .current-time-button:hover {
                    background: #218838;
                }
                
                .result-display {
                    font-size: 24px;
                    font-weight: 700;
                    color: #0052FF;
                    text-align: center;
                    margin: 20px 0;
                }
                
                .info-section {
                    margin-top: 40px;
                    padding: 25px;
                    background: #f8f9fa;
                    border-radius: 12px;
                    border-left: 4px solid #0052FF;
                }
                
                .info-section h3 {
                    color: #333;
                    margin-top: 0;
                }
                
                .info-section ul {
                    padding-left: 20px;
                }
                
                .info-section li {
                    margin-bottom: 10px;
                    line-height: 1.6;
                }
                
                .timezone-grid {
                    display: grid;
                    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
                    gap: 10px;
                    margin-top: 15px;
                }
                
                .timezone-item {
                    background: #e9ecef;
                    padding: 8px;
                    border-radius: 6px;
                    font-size: 13px;
                    text-align: center;
                }
            </style>
            
            <div class="time-zone-converter">
                <div class="converter-grid">
                    <div class="input-section">
                        <h3>From Time Zone</h3>
                        
                        <button class="current-time-button" id="currentTimeBtn">Use My Current Time</button>
                        
                        <div class="input-group">
                            <label for="fromDate">Date</label>
                            <input type="date" id="fromDate">
                        </div>
                        
                        <div class="input-group">
                            <label for="fromTime">Time</label>
                            <input type="time" id="fromTime">
                        </div>
                        
                        <div class="time-format-toggle">
                            <div class="format-option active" data-format="24h">24-Hour</div>
                            <div class="format-option" data-format="12h">12-Hour</div>
                        </div>
                        
                        <div class="input-group">
                            <label for="fromTimezone">Time Zone</label>
                            <select id="fromTimezone">
                                <option value="Pacific/Kwajalein">(GMT-12:00) International Date Line West</option>
                                <option value="Pacific/Pago_Pago">(GMT-11:00) Midway Island, Samoa</option>
                                <option value="Pacific/Honolulu">(GMT-10:00) Hawaii</option>
                                <option value="America/Anchorage">(GMT-09:00) Alaska</option>
                                <option value="America/Los_Angeles">(GMT-08:00) Pacific Time (US & Canada)</option>
                                <option value="America/Denver">(GMT-07:00) Mountain Time (US & Canada)</option>
                                <option value="America/Chicago">(GMT-06:00) Central Time (US & Canada)</option>
                                <option value="America/New_York">(GMT-05:00) Eastern Time (US & Canada)</option>
                                <option value="America/Halifax">(GMT-04:00) Atlantic Time (Canada)</option>
                                <option value="America/Santiago">(GMT-03:00) Brazil, Buenos Aires, Georgetown</option>
                                <option value="Atlantic/South_Georgia">(GMT-02:00) Mid-Atlantic</option>
                                <option value="Atlantic/Azores">(GMT-01:00) Azores, Cape Verde Islands</option>
                                <option value="Europe/London">(GMT) Western Europe Time, London, Lisbon, Casablanca</option>
                                <option value="Europe/Paris">(GMT+01:00) Central European Time, Amsterdam, Berlin</option>
                                <option value="Europe/Helsinki">(GMT+02:00) Eastern European Time, Cairo, Athens</option>
                                <option value="Asia/Baghdad">(GMT+03:00) Baghdad, Kuwait, Moscow, St. Petersburg</option>
                                <option value="Asia/Tehran">(GMT+03:30) Tehran</option>
                                <option value="Asia/Dubai">(GMT+04:00) Abu Dhabi, Muscat, Baku, Tbilisi</option>
                                <option value="Asia/Kabul">(GMT+04:30) Kabul</option>
                                <option value="Asia/Karachi">(GMT+05:00) Ekaterinburg, Islamabad, Karachi, Tashkent</option>
                                <option value="Asia/Calcutta">(GMT+05:30) Bombay, Calcutta, Madras, New Delhi</option>
                                <option value="Asia/Katmandu">(GMT+05:45) Katmandu</option>
                                <option value="Asia/Yekaterinburg">(GMT+06:00) Almaty, Dhaka, Colombo</option>
                                <option value="Asia/Rangoon">(GMT+06:30) Yangon, Cocos Islands</option>
                                <option value="Asia/Bangkok">(GMT+07:00) Bangkok, Hanoi, Jakarta</option>
                                <option value="Asia/Hong_Kong">(GMT+08:00) Beijing, Perth, Singapore, Hong Kong</option>
                                <option value="Asia/Tokyo">(GMT+09:00) Tokyo, Seoul, Osaka, Sapporo, Yakutsk</option>
                                <option value="Australia/Darwin">(GMT+09:30) Adelaide, Darwin</option>
                                <option value="Australia/Sydney">(GMT+10:00) Eastern Australia, Guam, Vladivostok</option>
                                <option value="Asia/Magadan">(GMT+11:00) Magadan, Solomon Islands, New Caledonia</option>
                                <option value="Pacific/Fiji">(GMT+12:00) Auckland, Wellington, Fiji, Kamchatka</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="result-section">
                        <h3>To Time Zone</h3>
                        
                        <div class="input-group">
                            <label for="toDate">Date</label>
                            <input type="text" id="toDate" readonly style="background: #e9ecef;">
                        </div>
                        
                        <div class="input-group">
                            <label for="toTime">Time</label>
                            <input type="text" id="toTime" readonly style="background: #e9ecef;">
                        </div>
                        
                        <div class="input-group">
                            <label for="toTimezone">Time Zone</label>
                            <select id="toTimezone">
                                <option value="Pacific/Kwajalein">(GMT-12:00) International Date Line West</option>
                                <option value="Pacific/Pago_Pago">(GMT-11:00) Midway Island, Samoa</option>
                                <option value="Pacific/Honolulu">(GMT-10:00) Hawaii</option>
                                <option value="America/Anchorage">(GMT-09:00) Alaska</option>
                                <option value="America/Los_Angeles">(GMT-08:00) Pacific Time (US & Canada)</option>
                                <option value="America/Denver">(GMT-07:00) Mountain Time (US & Canada)</option>
                                <option value="America/Chicago">(GMT-06:00) Central Time (US & Canada)</option>
                                <option value="America/New_York">(GMT-05:00) Eastern Time (US & Canada)</option>
                                <option value="America/Halifax">(GMT-04:00) Atlantic Time (Canada)</option>
                                <option value="America/Santiago">(GMT-03:00) Brazil, Buenos Aires, Georgetown</option>
                                <option value="Atlantic/South_Georgia">(GMT-02:00) Mid-Atlantic</option>
                                <option value="Atlantic/Azores">(GMT-01:00) Azores, Cape Verde Islands</option>
                                <option value="Europe/London">(GMT) Western Europe Time, London, Lisbon, Casablanca</option>
                                <option value="Europe/Paris">(GMT+01:00) Central European Time, Amsterdam, Berlin</option>
                                <option value="Europe/Helsinki">(GMT+02:00) Eastern European Time, Cairo, Athens</option>
                                <option value="Asia/Baghdad">(GMT+03:00) Baghdad, Kuwait, Moscow, St. Petersburg</option>
                                <option value="Asia/Tehran">(GMT+03:30) Tehran</option>
                                <option value="Asia/Dubai">(GMT+04:00) Abu Dhabi, Muscat, Baku, Tbilisi</option>
                                <option value="Asia/Kabul">(GMT+04:30) Kabul</option>
                                <option value="Asia/Karachi">(GMT+05:00) Ekaterinburg, Islamabad, Karachi, Tashkent</option>
                                <option value="Asia/Calcutta">(GMT+05:30) Bombay, Calcutta, Madras, New Delhi</option>
                                <option value="Asia/Katmandu">(GMT+05:45) Katmandu</option>
                                <option value="Asia/Yekaterinburg">(GMT+06:00) Almaty, Dhaka, Colombo</option>
                                <option value="Asia/Rangoon">(GMT+06:30) Yangon, Cocos Islands</option>
                                <option value="Asia/Bangkok">(GMT+07:00) Bangkok, Hanoi, Jakarta</option>
                                <option value="Asia/Hong_Kong">(GMT+08:00) Beijing, Perth, Singapore, Hong Kong</option>
                                <option value="Asia/Tokyo">(GMT+09:00) Tokyo, Seoul, Osaka, Sapporo, Yakutsk</option>
                                <option value="Australia/Darwin">(GMT+09:30) Adelaide, Darwin</option>
                                <option value="Australia/Sydney">(GMT+10:00) Eastern Australia, Guam, Vladivostok</option>
                                <option value="Asia/Magadan">(GMT+11:00) Magadan, Solomon Islands, New Caledonia</option>
                                <option value="Pacific/Fiji">(GMT+12:00) Auckland, Wellington, Fiji, Kamchatka</option>
                            </select>
                        </div>
                        
                        <div class="result-display" id="resultDisplay">
                            Select time and zones to convert
                        </div>
                    </div>
                </div>
                
                <div class="clock-container">
                    <div class="clock-card">
                        <h4>From Time</h4>
                        <div class="clock-type-toggle">
                            <div class="clock-option active" data-clock="analog">Analog</div>
                            <div class="clock-option" data-clock="digital">Digital</div>
                        </div>
                        <div class="analog-clock" id="fromAnalogClock" style="display: block;">
                            <div class="hour-hand" id="fromHourHand"></div>
                            <div class="minute-hand" id="fromMinuteHand"></div>
                            <div class="second-hand" id="fromSecondHand"></div>
                        </div>
                        <div class="digital-clock" id="fromDigitalClock" style="display: none;">00:00:00</div>
                        <div class="time-zone-info" id="fromTimeZoneInfo">Local Time</div>
                    </div>
                    
                    <div class="clock-card">
                        <h4>To Time</h4>
                        <div class="clock-type-toggle">
                            <div class="clock-option active" data-clock="analog">Analog</div>
                            <div class="clock-option" data-clock="digital">Digital</div>
                        </div>
                        <div class="analog-clock" id="toAnalogClock" style="display: block;">
                            <div class="hour-hand" id="toHourHand"></div>
                            <div class="minute-hand" id="toMinuteHand"></div>
                            <div class="second-hand" id="toSecondHand"></div>
                        </div>
                        <div class="digital-clock" id="toDigitalClock" style="display: none;">00:00:00</div>
                        <div class="time-zone-info" id="toTimeZoneInfo">Converted Time</div>
                    </div>
                </div>
                
                <button class="convert-button" id="convertBtn">Convert Time</button>
                
                <div class="info-section">
                    <h3>About Time Zones and Conversion</h3>
                    <p>Time zones are regions of the Earth that observe a uniform standard time for legal, commercial, and social purposes. They follow the lines of longitude and help synchronize time across different geographical locations.</p>
                    
                    <h4>Greenwich Mean Time (GMT) vs Coordinated Universal Time (UTC)</h4>
                    <p>GMT is a time zone officially used in some European and African countries, while UTC is a time standard used worldwide. GMT is based on the Earth's rotation relative to the sun, whereas UTC is based on atomic time measurements. UTC is more precise and serves as the basis for civil time.</p>
                    
                    <h4>Daylight Saving Time (DST)</h4>
                    <p>Many countries observe Daylight Saving Time by moving their clocks forward by one hour during warmer months to make better use of natural daylight. This practice shifts sunrise and sunset times but does not change the total amount of daylight hours. Not all countries observe DST, and the start/end dates vary by region.</p>
                    
                    <h4>Major Time Zones Around the World</h4>
                    <div class="timezone-grid">
                        <div class="timezone-item">UTC-12: International Date Line West</div>
                        <div class="timezone-item">UTC-11: Midway Island, Samoa</div>
                        <div class="timezone-item">UTC-10: Hawaii</div>
                        <div class="timezone-item">UTC-09: Alaska</div>
                        <div class="timezone-item">UTC-08: Pacific Time</div>
                        <div class="timezone-item">UTC-07: Mountain Time</div>
                        <div class="timezone-item">UTC-06: Central Time</div>
                        <div class="timezone-item">UTC-05: Eastern Time</div>
                        <div class="timezone-item">UTC-04: Atlantic Time</div>
                        <div class="timezone-item">UTC-03: Brazil, Buenos Aires</div>
                        <div class="timezone-item">UTC-02: Mid-Atlantic</div>
                        <div class="timezone-item">UTC-01: Azores, Cape Verde</div>
                        <div class="timezone-item">UTC±00: London, Lisbon, Casablanca</div>
                        <div class="timezone-item">UTC+01: Central Europe, Paris</div>
                        <div class="timezone-item">UTC+02: Eastern Europe, Cairo</div>
                        <div class="timezone-item">UTC+03: Moscow, Baghdad, Kuwait</div>
                        <div class="timezone-item">UTC+04: Abu Dhabi, Muscat, Baku</div>
                        <div class="timezone-item">UTC+05: Karachi, Tashkent, Maldives</div>
                        <div class="timezone-item">UTC+05:30: India, Sri Lanka</div>
                        <div class="timezone-item">UTC+06: Almaty, Dhaka, Colombo</div>
                        <div class="timezone-item">UTC+07: Bangkok, Jakarta, Hanoi</div>
                        <div class="timezone-item">UTC+08: Beijing, Singapore, Perth</div>
                        <div class="timezone-item">UTC+09: Tokyo, Seoul, Yakutsk</div>
                        <div class="timezone-item">UTC+10: Eastern Australia, Guam</div>
                        <div class="timezone-item">UTC+11: Solomon Islands, New Caledonia</div>
                        <div class="timezone-item">UTC+12: Auckland, Fiji, Kamchatka</div>
                    </div>
                    
                    <p>Our time zone converter accounts for Daylight Saving Time when specific city time zones are selected. For general UTC offsets, it provides standard time conversion. Always verify the current DST status of your destination when planning important events across time zones.</p>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include '../../../footer.php'; ?>
</body>

<script>
// Set current date and time by default
document.addEventListener('DOMContentLoaded', function() {
    const now = new Date();
    const dateStr = now.getFullYear() + '-' + 
                   String(now.getMonth() + 1).padStart(2, '0') + '-' + 
                   String(now.getDate()).padStart(2, '0');
    const timeStr = String(now.getHours()).padStart(2, '0') + ':' + 
                   String(now.getMinutes()).padStart(2, '0');
    
    document.getElementById('fromDate').value = dateStr;
    document.getElementById('fromTime').value = timeStr;
    
    // Set default time zones
    document.getElementById('fromTimezone').value = Intl.DateTimeFormat().resolvedOptions().timeZone;
    document.getElementById('toTimezone').value = 'Europe/London';
    
    // Update clocks with current time
    updateClocks();
    
    // Perform initial conversion
    convertTime();
});

// Time format toggle
document.querySelectorAll('.format-option').forEach(option => {
    option.addEventListener('click', function() {
        document.querySelectorAll('.format-option').forEach(opt => opt.classList.remove('active'));
        this.classList.add('active');
        convertTime();
    });
});

// Clock type toggle
document.querySelectorAll('.clock-option').forEach(option => {
    option.addEventListener('click', function() {
        const clockType = this.getAttribute('data-clock');
        const parentCard = this.closest('.clock-card');
        
        if (clockType === 'analog') {
            parentCard.querySelector('.analog-clock').style.display = 'block';
            parentCard.querySelector('.digital-clock').style.display = 'none';
        } else {
            parentCard.querySelector('.analog-clock').style.display = 'none';
            parentCard.querySelector('.digital-clock').style.display = 'block';
        }
        
        document.querySelectorAll('.clock-option').forEach(opt => opt.classList.remove('active'));
        this.classList.add('active');
    });
});

// Current time button
document.getElementById('currentTimeBtn').addEventListener('click', function() {
    const now = new Date();
    const dateStr = now.getFullYear() + '-' + 
                   String(now.getMonth() + 1).padStart(2, '0') + '-' + 
                   String(now.getDate()).padStart(2, '0');
    const timeStr = String(now.getHours()).padStart(2, '0') + ':' + 
                   String(now.getMinutes()).padStart(2, '0');
    
    document.getElementById('fromDate').value = dateStr;
    document.getElementById('fromTime').value = timeStr;
    
    convertTime();
});

// Convert button
document.getElementById('convertBtn').addEventListener('click', convertTime);

// Auto-update on input change
document.getElementById('fromDate').addEventListener('change', convertTime);
document.getElementById('fromTime').addEventListener('change', convertTime);
document.getElementById('fromTimezone').addEventListener('change', convertTime);
document.getElementById('toTimezone').addEventListener('change', convertTime);

// Convert time function
function convertTime() {
    const fromDate = document.getElementById('fromDate').value;
    const fromTime = document.getElementById('fromTime').value;
    const fromTz = document.getElementById('fromTimezone').value;
    const toTz = document.getElementById('toTimezone').value;
    
    if (!fromDate || !fromTime) {
        document.getElementById('resultDisplay').textContent = 'Please enter date and time';
        return;
    }
    
    // Combine date and time
    const dateTimeStr = fromDate + 'T' + fromTime;
    const fromDateTime = new Date(dateTimeStr);
    
    // Convert to target timezone
    try {
        // Use Intl.DateTimeFormat to handle time zone conversion
        const fromFormatter = new Intl.DateTimeFormat('en-US', {
            timeZone: fromTz,
            year: 'numeric',
            month: '2-digit',
            day: '2-digit',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: false
        });
        
        const toFormatter = new Intl.DateTimeFormat('en-US', {
            timeZone: toTz,
            year: 'numeric',
            month: '2-digit',
            day: '2-digit',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: false
        });
        
        // Format in from timezone
        const fromFormatted = fromFormatter.formatToParts(fromDateTime);
        const fromObj = {};
        fromFormatted.forEach(part => {
            fromObj[part.type] = part.value;
        });
        
        // Create new date object with from values
        const convertedDate = new Date(
            fromObj.year + '-' + fromObj.month + '-' + fromObj.day + 'T' + 
            fromObj.hour + ':' + fromObj.minute + ':' + fromObj.second
        );
        
        // Format in to timezone
        const toFormatted = toFormatter.formatToParts(convertedDate);
        const toObj = {};
        toFormatted.forEach(part => {
            toObj[part.type] = part.value;
        });
        
        // Format the result
        const toTimeStr = toObj.hour + ':' + toObj.minute;
        const toDateStr = toObj.year + '-' + toObj.month + '-' + toObj.day;
        
        // Update result fields
        document.getElementById('toDate').value = toDateStr;
        document.getElementById('toTime').value = toTimeStr;
        
        // Format time for display based on 12/24 hour setting
        const is24Hour = document.querySelector('.format-option.active').dataset.format === '24h';
        let displayTime = toTimeStr;
        
        if (!is24Hour) {
            const [hours, minutes] = toTimeStr.split(':');
            const hour = parseInt(hours, 10);
            const ampm = hour >= 12 ? 'PM' : 'AM';
            const displayHour = hour % 12 || 12;
            displayTime = displayHour + ':' + minutes + ' ' + ampm;
        }
        
        // Update result display
        document.getElementById('resultDisplay').innerHTML = 
            'Converted: ' + fromTime + ' (' + fromTz + ') = ' + 
            displayTime + ' (' + toTz + ')';
        
        // Update clocks
        updateClocks(fromDateTime, convertedDate, fromTz, toTz);
        
        // Update time zone info
        document.getElementById('fromTimeZoneInfo').textContent = getTimeZoneAbbr(fromTz);
        document.getElementById('toTimeZoneInfo').textContent = getTimeZoneAbbr(toTz);
    } catch (error) {
        console.error('Time conversion error:', error);
        document.getElementById('resultDisplay').textContent = 'Error converting time';
    }
}

// Update analog clocks
function updateClocks(fromDate = new Date(), toDate = new Date(), fromTz = null, toTz = null) {
    // Update from clock
    const fromHours = fromDate.getHours();
    const fromMinutes = fromDate.getMinutes();
    const fromSeconds = fromDate.getSeconds();
    
    const fromHourDeg = (fromHours % 12) * 30 + fromMinutes * 0.5;
    const fromMinDeg = fromMinutes * 6 + fromSeconds * 0.1;
    const fromSecDeg = fromSeconds * 6;
    
    document.getElementById('fromHourHand').style.transform = `translateX(-50%) rotate(${fromHourDeg}deg)`;
    document.getElementById('fromMinuteHand').style.transform = `translateX(-50%) rotate(${fromMinDeg}deg)`;
    document.getElementById('fromSecondHand').style.transform = `translateX(-50%) rotate(${fromSecDeg}deg)`;
    
    // Update digital clock if visible
    if (document.getElementById('fromDigitalClock').style.display !== 'none') {
        const fromTimeStr = String(fromHours).padStart(2, '0') + ':' + 
                           String(fromMinutes).padStart(2, '0') + ':' + 
                           String(fromSeconds).padStart(2, '0');
        document.getElementById('fromDigitalClock').textContent = fromTimeStr;
    }
    
    // Update to clock
    const toHours = toDate.getHours();
    const toMinutes = toDate.getMinutes();
    const toSeconds = toDate.getSeconds();
    
    const toHourDeg = (toHours % 12) * 30 + toMinutes * 0.5;
    const toMinDeg = toMinutes * 6 + toSeconds * 0.1;
    const toSecDeg = toSeconds * 6;
    
    document.getElementById('toHourHand').style.transform = `translateX(-50%) rotate(${toHourDeg}deg)`;
    document.getElementById('toMinuteHand').style.transform = `translateX(-50%) rotate(${toMinDeg}deg)`;
    document.getElementById('toSecondHand').style.transform = `translateX(-50%) rotate(${toSecDeg}deg)`;
    
    // Update digital clock if visible
    if (document.getElementById('toDigitalClock').style.display !== 'none') {
        const toTimeStr = String(toHours).padStart(2, '0') + ':' + 
                         String(toMinutes).padStart(2, '0') + ':' + 
                         String(toSeconds).padStart(2, '0');
        document.getElementById('toDigitalClock').textContent = toTimeStr;
    }
}

// Get timezone abbreviation
function getTimeZoneAbbr(timeZone) {
    const date = new Date();
    const formatter = new Intl.DateTimeFormat('en', {
        timeZone: timeZone,
        timeZoneName: 'short'
    });
    
    const parts = formatter.formatToParts(date);
    const timeZonePart = parts.find(part => part.type === 'timeZoneName');
    
    return timeZonePart ? timeZonePart.value : timeZone;
}

// Update clocks every second
setInterval(() => {
    const now = new Date();
    updateClocks(now, now);
}, 1000);
</script>

<!-- JSON-LD Schema Markup -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebApplication",
  "name": "Time Zone Converter - Convert Times Across Different Time Zones | 90storezon",
  "description": "Free online time zone converter to instantly convert times across different time zones. Supports all major time zones with analog and digital clock displays. Includes DST-aware conversion.",
  "url": "https://90storezon.com/time-zone-converter/",
  "applicationCategory": "UtilityApplication",
  "operatingSystem": "Any",
  "offers": {
    "@type": "Offer",
    "price": "0",
    "priceCurrency": "USD"
  },
  "creator": {
    "@type": "Organization",
    "name": "90storezon",
    "url": "https://90storezon.com/"
  },
  "featureList": [
    "Time Zone Conversion",
    "Analog and Digital Clocks",
    "DST-Aware Conversion",
    "Real-Time Updates",
    "Major Time Zones Support",
    "24/12 Hour Format"
  ]
}
</script>

</html>