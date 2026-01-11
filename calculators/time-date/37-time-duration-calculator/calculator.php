<?php
// calculator.php
// Purpose: Time Duration Calculator - Calculate Time Differences
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php 
    if(file_exists('seo/meta.php')) { include 'seo/meta.php'; } 
    else { echo '<title>Time Duration Calculator</title>'; }
    
    if(file_exists('seo/og-tags.php')) { include 'seo/og-tags.php'; }
    ?>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root {
            --primary-color: #F59E0B;
            --secondary-color: #D97706;
            --bg-gradient: linear-gradient(135deg, #FFFBEB 0%, #FEF3C7 100%);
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
        
        .calculator-container { max-width: 900px; margin: 40px auto; }
        
        .header-section { text-align: center; margin-bottom: 40px; }
        .header-section h1 { color: var(--text-dark); margin: 15px 0; font-weight: 800; font-size: 2.5rem; }
        .header-section p { color: var(--text-light); font-size: 1.1rem; }

        .calc-card {
            background: white;
            padding: 50px;
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(245, 158, 11, 0.15);
        }

        .input-section {
            background: linear-gradient(135deg, #FFFBEB, #FEF3C7);
            padding: 35px;
            border-radius: 20px;
            border: 2px solid #FDE68A;
            margin-bottom: 30px;
        }

        .section-title { color: var(--secondary-color); font-size: 1.3rem; font-weight: 700; margin-bottom: 25px; }
        
        .time-inputs {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 25px;
        }

        .time-group {
            margin-bottom: 20px;
        }

        .time-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 10px;
            color: var(--text-dark);
        }

        input[type="time"] {
            width: 100%;
            padding: 15px;
            border: 2px solid #FDE68A;
            border-radius: 12px;
            font-size: 1.1rem;
            font-family: 'Poppins', sans-serif;
        }

        input:focus { border-color: var(--primary-color); outline: none; }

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
        }

        .btn-calculate:hover { transform: translateY(-2px); box-shadow: 0 10px 25px rgba(245, 158, 11, 0.3); }

        .results-section {
            background: #F8FAFC;
            padding: 30px;
            border-radius: 16px;
            margin-bottom: 25px;
        }

        .duration-display {
            text-align: center;
            padding: 30px;
            background: linear-gradient(135deg, #F59E0B, #D97706);
            color: white;
            border-radius: 16px;
            margin-bottom: 25px;
        }

        .duration-value {
            font-size: 3.5rem;
            font-weight: 800;
            margin: 15px 0;
        }

        .duration-label {
            font-size: 1.1rem;
            text-transform: uppercase;
            opacity: 0.9;
        }

        .time-breakdown {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
        }

        .time-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            border-left: 5px solid var(--primary-color);
        }

        .time-value {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 5px;
        }

        .time-label {
            font-size: 0.9rem;
            color: var(--text-light);
        }

        .examples-section {
            background: #DBEAFE;
            border-left: 5px solid #3B82F6;
            padding: 25px;
            border-radius: 16px;
            margin-top: 20px;
        }

        .examples-section h3 { color: #1E40AF; margin-bottom: 15px; }
        .examples-section ul { margin-left: 20px; }
        .examples-section li { color: var(--text-dark); margin-bottom: 10px; line-height: 1.6; }

        @media (max-width: 768px) {
            .calc-card { padding: 30px 20px; }
            .time-inputs { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <?php if(file_exists('../../header.php')) { include '../../header.php'; } ?>

    <div class="calculator-container">
        <div class="header-section">
            <h1>⏰ Time Duration Calculator</h1>
            <p>Calculate the difference between two times</p>
        </div>

        <div class="calc-card">
            <div class="input-section">
                <div class="section-title">Enter Start and End Times</div>
                
                <div class="time-inputs">
                    <div class="time-group">
                        <label>Start Time</label>
                        <input type="time" id="startTime" value="09:00" onchange="calculateDuration()">
                    </div>
                    <div class="time-group">
                        <label>End Time</label>
                        <input type="time" id="endTime" value="17:00" onchange="calculateDuration()">
                    </div>
                </div>
                
                <button class="btn-calculate" onclick="calculateDuration()">
                    <i class="fas fa-calculator"></i> Calculate Duration
                </button>
            </div>

            <div class="results-section">
                <div class="duration-display">
                    <div class="duration-label">Total Duration</div>
                    <div class="duration-value" id="totalDuration">00:00:00</div>
                    <div class="duration-label" id="durationText">Enter times to calculate</div>
                </div>

                <div class="time-breakdown">
                    <div class="time-card">
                        <div class="time-value" id="hours">0</div>
                        <div class="time-label">Hours</div>
                    </div>
                    <div class="time-card">
                        <div class="time-value" id="minutes">0</div>
                        <div class="time-label">Minutes</div>
                    </div>
                    <div class="time-card">
                        <div class="time-value" id="seconds">0</div>
                        <div class="time-label">Seconds</div>
                    </div>
                    <div class="time-card">
                        <div class="time-value" id="totalMinutes">0</div>
                        <div class="time-label">Total Minutes</div>
                    </div>
                </div>
            </div>

            <div class="examples-section">
                <h3>💡 Common Time Calculations</h3>
                <ul>
                    <li><strong>Work Day:</strong> 9:00 AM to 5:00 PM = 8 hours</li>
                    <li><strong>Lunch Break:</strong> 12:00 PM to 1:00 PM = 1 hour</li>
                    <li><strong>Meeting:</strong> 10:30 AM to 11:15 AM = 45 minutes</li>
                    <li><strong>Movie:</strong> 2:00 PM to 4:30 PM = 2.5 hours</li>
                    <li><strong>Flight:</strong> 6:00 AM to 9:30 AM = 3.5 hours</li>
                </ul>
            </div>
        </div>
    </div>

    <?php if(file_exists('seo/schema.php')) { include 'seo/schema.php'; } ?>

    <script>
        function calculateDuration() {
            const startTime = document.getElementById('startTime').value;
            const endTime = document.getElementById('endTime').value;
            
            if (!startTime || !endTime) {
                alert('Please enter both start and end times');
                return;
            }

            // Convert time strings to Date objects for today
            const start = new Date(`2000-01-01T${startTime}`);
            const end = new Date(`2000-01-01T${endTime}`);
            
            // If end time is earlier than start time, assume next day
            if (end < start) {
                end.setDate(end.getDate() + 1);
            }
            
            // Calculate difference in milliseconds
            let diff = end - start;
            
            // Handle negative time (when start > end)
            if (diff < 0) {
                diff = 0;
            }
            
            // Convert to hours, minutes, seconds
            const hours = Math.floor(diff / (1000 * 60 * 60));
            const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((diff % (1000 * 60)) / 1000);
            const totalMinutes = Math.floor(diff / (1000 * 60));
            
            // Format time string
            const formattedTime = `${hours.toString().padStart(2, '0')}:${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
            
            // Update display
            document.getElementById('totalDuration').textContent = formattedTime;
            document.getElementById('hours').textContent = hours;
            document.getElementById('minutes').textContent = minutes;
            document.getElementById('seconds').textContent = seconds;
            document.getElementById('totalMinutes').textContent = totalMinutes;
            
            // Update duration text
            let durationText = '';
            if (hours > 0) {
                durationText = `${hours} hour${hours !== 1 ? 's' : ''}`;
                if (minutes > 0) {
                    durationText += ` and ${minutes} minute${minutes !== 1 ? 's' : ''}`;
                }
            } else if (minutes > 0) {
                durationText = `${minutes} minute${minutes !== 1 ? 's' : ''}`;
            } else {
                durationText = `${seconds} second${seconds !== 1 ? 's' : ''}`;
            }
            
            document.getElementById('durationText').textContent = durationText;
        }

        // Calculate on page load
        window.onload = calculateDuration;
    </script>

    <?php if(file_exists('../../footer.php')) { include '../../footer.php'; } ?>
</body>
</html>
