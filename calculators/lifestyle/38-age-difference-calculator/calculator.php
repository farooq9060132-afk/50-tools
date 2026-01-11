<?php
// calculator.php
// Purpose: Age Difference Calculator - Calculate Age Gap Between Two People
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php 
    if(file_exists('seo/meta.php')) { include 'seo/meta.php'; } 
    else { echo '<title>Age Difference Calculator</title>'; }
    
    if(file_exists('seo/og-tags.php')) { include 'seo/og-tags.php'; }
    ?>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root {
            --primary-color: #8B5CF6;
            --secondary-color: #7C3AED;
            --bg-gradient: linear-gradient(135deg, #FAF5FF 0%, #EDE9FE 100%);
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
            box-shadow: 0 20px 60px rgba(139, 92, 246, 0.15);
            display: flex;
            gap: 50px;
            flex-wrap: wrap;
        }

        .col-left, .col-right { flex: 1; min-width: 320px; }

        .input-section {
            background: linear-gradient(135deg, #FAF5FF, #EDE9FE);
            padding: 35px;
            border-radius: 20px;
            border: 2px solid #DDD6FE;
            margin-bottom: 25px;
        }

        .section-title { color: var(--secondary-color); font-size: 1.3rem; font-weight: 700; margin-bottom: 25px; }
        .input-group { margin-bottom: 25px; }
        .input-group label { display: block; font-weight: 600; margin-bottom: 10px; color: var(--text-dark); }

        input, select {
            width: 100%; padding: 15px; border: 2px solid #DDD6FE; border-radius: 12px; font-size: 1rem;
            font-family: 'Poppins', sans-serif; font-weight: 500; background: white; color: var(--text-dark);
        }

        input:focus, select:focus { border-color: var(--primary-color); outline: none; }

        .results-display {
            background: linear-gradient(135deg, #8B5CF6, #7C3AED);
            padding: 40px;
            border-radius: 20px;
            color: white;
            margin-bottom: 30px;
            text-align: center;
        }

        .result-value { font-size: 3rem; font-weight: 800; margin: 15px 0; }
        .result-label { font-size: 0.9rem; text-transform: uppercase; opacity: 0.9; }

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
        .info-card-value { font-size: 1.5rem; font-weight: 700; color: var(--text-dark); }

        .person-card {
            background: linear-gradient(135deg, #F3F4F6, #E5E7EB);
            padding: 20px;
            border-radius: 16px;
            margin-bottom: 15px;
        }

        .person-name { font-weight: 700; color: var(--secondary-color); font-size: 1.1rem; margin-bottom: 10px; }
        .person-age { font-size: 1.3rem; font-weight: 600; color: var(--text-dark); }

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
            <h1>📅 Age Difference Calculator</h1>
            <p>Calculate the age gap between two people</p>
        </div>

        <div class="calc-card">
            <div class="col-left">
                <div class="input-section">
                    <div class="section-title">Person 1 Details</div>

                    <div class="input-group">
                        <label>Name (Optional)</label>
                        <input type="text" id="person1Name" value="Person 1" oninput="calculateAge()">
                    </div>

                    <div class="input-group">
                        <label>Date of Birth</label>
                        <input type="date" id="person1DOB" oninput="calculateAge()">
                    </div>
                </div>

                <div class="input-section">
                    <div class="section-title">Person 2 Details</div>

                    <div class="input-group">
                        <label>Name (Optional)</label>
                        <input type="text" id="person2Name" value="Person 2" oninput="calculateAge()">
                    </div>

                    <div class="input-group">
                        <label>Date of Birth</label>
                        <input type="date" id="person2DOB" oninput="calculateAge()">
                    </div>
                </div>
            </div>

            <div class="col-right">
                <div class="results-display">
                    <div class="result-label">Age Difference</div>
                    <div class="result-value" id="ageDifference">0 Years</div>
                    <div class="result-label" id="detailedDiff">0 months, 0 days</div>
                </div>

                <div id="personCards"></div>

                <div class="info-cards">
                    <div class="info-card">
                        <div class="info-card-title">Total Days</div>
                        <div class="info-card-value" id="totalDays">0</div>
                    </div>
                    <div class="info-card">
                        <div class="info-card-title">Total Months</div>
                        <div class="info-card-value" id="totalMonths">0</div>
                    </div>
                    <div class="info-card">
                        <div class="info-card-title">Total Years</div>
                        <div class="info-card-value" id="totalYears">0</div>
                    </div>
                    <div class="info-card">
                        <div class="info-card-title">Older Person</div>
                        <div class="info-card-value" id="olderPerson">-</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php if(file_exists('seo/schema.php')) { include 'seo/schema.php'; } ?>

    <script>
        // Set default dates
        window.onload = function() {
            const today = new Date();
            const date1 = new Date(today.getFullYear() - 30, today.getMonth(), today.getDate());
            const date2 = new Date(today.getFullYear() - 25, today.getMonth(), today.getDate());
            
            document.getElementById('person1DOB').value = date1.toISOString().split('T')[0];
            document.getElementById('person2DOB').value = date2.toISOString().split('T')[0];
            
            calculateAge();
        };

        function calculateAge() {
            const person1Name = document.getElementById('person1Name').value || 'Person 1';
            const person2Name = document.getElementById('person2Name').value || 'Person 2';
            const dob1 = new Date(document.getElementById('person1DOB').value);
            const dob2 = new Date(document.getElementById('person2DOB').value);

            if (!document.getElementById('person1DOB').value || !document.getElementById('person2DOB').value) {
                return;
            }

            const today = new Date();

            // Calculate current ages
            const age1 = calculateAgeFromDate(dob1, today);
            const age2 = calculateAgeFromDate(dob2, today);

            // Determine older person
            const older = dob1 < dob2 ? { name: person1Name, dob: dob1 } : { name: person2Name, dob: dob2 };
            const younger = dob1 < dob2 ? { name: person2Name, dob: dob2 } : { name: person1Name, dob: dob1 };

            // Calculate age difference
            const diff = calculateAgeFromDate(older.dob, younger.dob);

            // Calculate total days, months, years
            const totalDays = Math.floor((younger.dob - older.dob) / (1000 * 60 * 60 * 24));
            const totalMonths = diff.years * 12 + diff.months;
            const totalYears = diff.years + (diff.months / 12);

            // Display results
            document.getElementById('ageDifference').textContent = `${diff.years} Years`;
            document.getElementById('detailedDiff').textContent = `${diff.months} months, ${diff.days} days`;
            document.getElementById('totalDays').textContent = totalDays.toLocaleString();
            document.getElementById('totalMonths').textContent = totalMonths;
            document.getElementById('totalYears').textContent = totalYears.toFixed(1);
            document.getElementById('olderPerson').textContent = older.name;

            // Display person cards
            document.getElementById('personCards').innerHTML = `
                <div class="person-card">
                    <div class="person-name">${person1Name}</div>
                    <div class="person-age">${age1.years} years, ${age1.months} months, ${age1.days} days old</div>
                </div>
                <div class="person-card">
                    <div class="person-name">${person2Name}</div>
                    <div class="person-age">${age2.years} years, ${age2.months} months, ${age2.days} days old</div>
                </div>
            `;
        }

        function calculateAgeFromDate(fromDate, toDate) {
            let years = toDate.getFullYear() - fromDate.getFullYear();
            let months = toDate.getMonth() - fromDate.getMonth();
            let days = toDate.getDate() - fromDate.getDate();

            if (days < 0) {
                months--;
                const prevMonth = new Date(toDate.getFullYear(), toDate.getMonth(), 0);
                days += prevMonth.getDate();
            }

            if (months < 0) {
                years--;
                months += 12;
            }

            return { years, months, days };
        }
    </script>

    <?php if(file_exists('../../footer.php')) { include '../../footer.php'; } ?>
</body>
</html>
