<div class="age-calculator-wrapper">
    <style>
        .age-calculator-wrapper {
            max-width: 900px;
            margin: 0 auto;
            font-family: 'Inter', sans-serif;
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }

        .calculator-header {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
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

        .input-section {
            background: #f8fafc;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 30px;
            border: 1px solid #e2e8f0;
        }

        .input-group {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 20px;
        }

        .input-field {
            flex: 1;
            min-width: 250px;
        }

        .input-field label {
            display: block;
            font-weight: 600;
            color: #334155;
            margin-bottom: 8px;
            font-size: 0.95rem;
        }

        .input-field input {
            width: 100%;
            padding: 14px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.2s;
        }

        .input-field input:focus {
            outline: none;
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
        }

        .calculate-btn {
            background: #6366f1;
            color: white;
            border: none;
            padding: 14px 28px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
            display: block;
            margin: 0 auto;
        }

        .calculate-btn:hover {
            background: #4f46e5;
        }

        .summary-card {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            color: white;
            padding: 30px;
            border-radius: 12px;
            text-align: center;
            margin-bottom: 30px;
        }

        .age-main {
            font-size: 2.5rem;
            font-weight: 700;
            margin: 10px 0;
        }

        .age-sub {
            font-size: 1.2rem;
            opacity: 0.9;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: #f1f5f9;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            border-left: 4px solid #6366f1;
        }

        .stat-value {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 5px;
        }

        .stat-label {
            font-size: 0.9rem;
            color: #64748b;
        }

        .next-birthday {
            background: #f0fdf4;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            border-left: 4px solid #10b981;
        }

        .next-birthday h4 {
            color: #047857;
            margin: 0 0 10px 0;
        }

        .next-birthday-value {
            font-size: 1.3rem;
            font-weight: 600;
            color: #047857;
        }

        @media (max-width: 640px) {
            .input-group {
                flex-direction: column;
                gap: 15px;
            }
            
            .input-field {
                min-width: 100%;
            }
            
            .age-main {
                font-size: 2rem;
            }
        }
    </style>

    <div class="calculator-header">
        <h2>🎂 Age Calculator</h2>
        <p>Calculate your exact age from your birth date</p>
    </div>

    <div class="calculator-body">
        <div class="input-section">
            <div class="input-group">
                <div class="input-field">
                    <label for="birthDate">Birth Date</label>
                    <input type="date" id="birthDate" value="<?php echo date('Y-m-d', strtotime('-25 years')); ?>" oninput="calculateAge()">
                </div>
                <div class="input-field">
                    <label for="calcDate">Calculation Date (Optional)</label>
                    <input type="date" id="calcDate" value="<?php echo date('Y-m-d'); ?>" oninput="calculateAge()">
                </div>
            </div>
            <button class="calculate-btn" onclick="calculateAge()">Calculate Age</button>
        </div>

        <div class="summary-card">
            <div class="age-main" id="ageMain">0 years</div>
            <div class="age-sub" id="ageFull">0 years, 0 months, 0 days</div>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-value" id="years">0</div>
                <div class="stat-label">Years</div>
            </div>
            <div class="stat-card">
                <div class="stat-value" id="months">0</div>
                <div class="stat-label">Months</div>
            </div>
            <div class="stat-card">
                <div class="stat-value" id="days">0</div>
                <div class="stat-label">Days</div>
            </div>
            <div class="stat-card">
                <div class="stat-value" id="totalMonths">0</div>
                <div class="stat-label">Total Months</div>
            </div>
            <div class="stat-card">
                <div class="stat-value" id="totalWeeks">0</div>
                <div class="stat-label">Total Weeks</div>
            </div>
            <div class="stat-card">
                <div class="stat-value" id="totalDays">0</div>
                <div class="stat-label">Total Days</div>
            </div>
            <div class="stat-card">
                <div class="stat-value" id="totalHours">0</div>
                <div class="stat-label">Hours</div>
            </div>
            <div class="stat-card">
                <div class="stat-value" id="totalMinutes">0</div>
                <div class="stat-label">Minutes</div>
            </div>
            <div class="stat-card">
                <div class="stat-value" id="totalSeconds">0</div>
                <div class="stat-label">Seconds</div>
            </div>
        </div>

        <div class="next-birthday">
            <h4>🎉 Next Birthday</h4>
            <div class="next-birthday-value" id="nextBirthday">0 months, 0 days</div>
        </div>
    </div>

    <script>
        function calculateAge() {
            const birthDateInput = document.getElementById('birthDate').value;
            const calcDateInput = document.getElementById('calcDate').value || new Date().toISOString().split('T')[0];
            
            if (!birthDateInput) {
                alert('Please enter a birth date');
                return;
            }
            
            const birthDate = new Date(birthDateInput);
            const calcDate = new Date(calcDateInput);
            
            // Ensure calculation date is not before birth date
            if (calcDate < birthDate) {
                alert('Calculation date cannot be before birth date');
                return;
            }
            
            // Calculate age
            let years = calcDate.getFullYear() - birthDate.getFullYear();
            let months = calcDate.getMonth() - birthDate.getMonth();
            let days = calcDate.getDate() - birthDate.getDate();
            
            // Adjust for negative days
            if (days < 0) {
                months--;
                // Get the last day of the previous month
                const prevMonth = new Date(calcDate.getFullYear(), calcDate.getMonth(), 0);
                days += prevMonth.getDate();
            }
            
            // Adjust for negative months
            if (months < 0) {
                years--;
                months += 12;
            }
            
            // Calculate totals
            const timeDiff = calcDate.getTime() - birthDate.getTime();
            const totalDays = Math.floor(timeDiff / (1000 * 3600 * 24));
            const totalWeeks = Math.floor(totalDays / 7);
            const totalMonths = years * 12 + months;
            const totalHours = totalDays * 24;
            const totalMinutes = totalHours * 60;
            const totalSeconds = totalMinutes * 60;
            
            // Calculate next birthday
            let nextBirthday = new Date(calcDate.getFullYear(), birthDate.getMonth(), birthDate.getDate());
            if (nextBirthday <= calcDate) {
                nextBirthday.setFullYear(calcDate.getFullYear() + 1);
            }
            
            // Calculate months and days to next birthday
            let nextBirthdayMonths = nextBirthday.getMonth() - calcDate.getMonth();
            let nextBirthdayDays = nextBirthday.getDate() - calcDate.getDate();
            
            if (nextBirthdayDays < 0) {
                nextBirthdayMonths--;
                const prevMonthDays = new Date(nextBirthday.getFullYear(), nextBirthday.getMonth(), 0).getDate();
                nextBirthdayDays += prevMonthDays;
            }
            
            if (nextBirthdayMonths < 0) {
                nextBirthdayMonths += 12;
            }
            
            // Handle special case for end-of-month dates (e.g. Feb 29 to Mar 1)
            if (birthDate.getDate() > 28 && nextBirthday.getDate() !== birthDate.getDate()) {
                // If birthday is on 29-31 but next birthday is on a different day due to month length,
                // adjust calculation
                const originalDay = birthDate.getDate();
                const nextDay = nextBirthday.getDate();
                
                if (originalDay !== nextDay) {
                    // Recalculate based on actual next birthday date
                    const tempDate = new Date(calcDate);
                    tempDate.setMonth(tempDate.getMonth() + nextBirthdayMonths);
                    tempDate.setDate(nextBirthdayDays);
                    
                    if (tempDate < calcDate) {
                        nextBirthdayMonths--;
                        if (nextBirthdayMonths < 0) {
                            nextBirthdayMonths += 12;
                        }
                    }
                }
            }
            
            // Update display
            document.getElementById('years').textContent = years;
            document.getElementById('months').textContent = months;
            document.getElementById('days').textContent = days;
            document.getElementById('totalDays').textContent = totalDays.toLocaleString();
            document.getElementById('totalWeeks').textContent = totalWeeks.toLocaleString();
            document.getElementById('totalMonths').textContent = totalMonths.toLocaleString();
            document.getElementById('totalHours').textContent = totalHours.toLocaleString();
            document.getElementById('totalMinutes').textContent = totalMinutes.toLocaleString();
            document.getElementById('totalSeconds').textContent = totalSeconds.toLocaleString();
            
            document.getElementById('ageMain').textContent = `${years} years`;
            document.getElementById('ageFull').textContent = `${years} years, ${months} months, ${days} days`;
            document.getElementById('nextBirthday').textContent = `${nextBirthdayMonths} months, ${nextBirthdayDays} days`;
        }

        // Calculate on page load
        window.onload = calculateAge;
    </script>
</div>