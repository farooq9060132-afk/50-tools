<div class="study-planner-wrapper">
    <style>
        .study-planner-wrapper {
            max-width: 1200px;
            margin: 0 auto;
            font-family: 'Inter', sans-serif;
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }

        .planner-header {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .planner-header h2 {
            font-size: 1.75rem;
            font-weight: 700;
            margin: 0 0 10px 0;
        }

        .planner-header p {
            font-size: 1.1rem;
            opacity: 0.9;
            margin: 0;
        }

        .planner-body {
            padding: 30px;
        }

        .activity-palette {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 25px;
            padding: 20px;
            background: #f8fafc;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
        }

        .activity-btn {
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            min-width: 120px;
            text-align: center;
        }

        .activity-btn.selected {
            transform: scale(1.05);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .activity-btn-study { background: #dbeafe; color: #1e3a8a; }
        .activity-btn-sleep { background: #fce7f3; color: #831843; }
        .activity-btn-work { background: #fef3c7; color: #92400e; }
        .activity-btn-commuting { background: #dcfce7; color: #166534; }
        .activity-btn-health { background: #ddd6fe; color: #5b21b6; }
        .activity-btn-leisure { background: #fbcfe8; color: #9d174d; }
        .activity-btn-family { background: #bfdbfe; color: #1e40af; }
        .activity-btn-other { background: #e5e7eb; color: #374151; }

        .timetable-container {
            overflow-x: auto;
            margin-bottom: 25px;
        }

        .timetable {
            min-width: 1200px;
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }

        .timetable th {
            background: #f1f5f9;
            padding: 12px;
            text-align: center;
            font-weight: 600;
            color: #334155;
            border: 1px solid #e2e8f0;
            position: sticky;
            top: 0;
        }

        .timetable td {
            width: 40px;
            height: 40px;
            text-align: center;
            vertical-align: middle;
            border: 1px solid #e2e8f0;
            cursor: pointer;
            transition: all 0.1s;
            position: relative;
        }

        .timetable td:hover {
            transform: scale(1.1);
            z-index: 10;
            box-shadow: 0 0 5px rgba(99, 102, 241, 0.5);
        }

        .timetable td.hour-label {
            background: #f8fafc;
            font-size: 0.7rem;
            color: #64748b;
        }

        .timetable td.study { background-color: #dbeafe; }
        .timetable td.sleep { background-color: #fce7f3; }
        .timetable td.work { background-color: #fef3c7; }
        .timetable td.commuting { background-color: #dcfce7; }
        .timetable td.health { background-color: #ddd6fe; }
        .timetable td.leisure { background-color: #fbcfe8; }
        .timetable td.family { background-color: #bfdbfe; }
        .timetable td.other { background-color: #e5e7eb; }

        .stats-section {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: #f8fafc;
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            border-left: 4px solid #6366f1;
        }

        .stat-value {
            font-size: 2rem;
            font-weight: 700;
            color: #1e293b;
            margin: 10px 0;
        }

        .stat-label {
            font-size: 0.95rem;
            color: #64748b;
        }

        .feedback-section {
            background: #fffbeb;
            padding: 25px;
            border-radius: 12px;
            border-left: 4px solid #f59e0b;
        }

        .feedback-title {
            color: #92400e;
            font-weight: 600;
            margin-bottom: 15px;
            font-size: 1.1rem;
        }

        .feedback-content {
            color: #78350f;
            line-height: 1.6;
        }

        @media (max-width: 768px) {
            .activity-palette {
                justify-content: center;
            }
            
            .activity-btn {
                padding: 10px 15px;
                min-width: 100px;
                font-size: 0.9rem;
            }
            
            .timetable {
                min-width: 800px;
            }
        }
    </style>

    <div class="planner-header">
        <h2>📅 Study Time Planner</h2>
        <p>Visualize your week and plan your study schedule</p>
    </div>

    <div class="planner-body">
        <div class="activity-palette">
            <button class="activity-btn activity-btn-study selected" data-activity="study" onclick="selectActivity('study')">📚 Study</button>
            <button class="activity-btn activity-btn-sleep" data-activity="sleep" onclick="selectActivity('sleep')">😴 Sleep</button>
            <button class="activity-btn activity-btn-work" data-activity="work" onclick="selectActivity('work')">💼 Work</button>
            <button class="activity-btn activity-btn-commuting" data-activity="commuting" onclick="selectActivity('commuting')">🚗 Commuting</button>
            <button class="activity-btn activity-btn-health" data-activity="health" onclick="selectActivity('health')">💪 Health & Wellbeing</button>
            <button class="activity-btn activity-btn-leisure" data-activity="leisure" onclick="selectActivity('leisure')">🎮 Leisure</button>
            <button class="activity-btn activity-btn-family" data-activity="family" onclick="selectActivity('family')">👨‍👩‍👧‍👦 Family</button>
            <button class="activity-btn activity-btn-other" data-activity="other" onclick="selectActivity('other')">📦 Other</button>
        </div>

        <div class="timetable-container">
            <table class="timetable">
                <thead>
                    <tr>
                        <th>Time</th>
                        <th>Monday</th>
                        <th>Tuesday</th>
                        <th>Wednesday</th>
                        <th>Thursday</th>
                        <th>Friday</th>
                        <th>Saturday</th>
                        <th>Sunday</th>
                    </tr>
                </thead>
                <tbody id="timetable-body">
                    <!-- Table rows will be generated by JavaScript -->
                </tbody>
            </table>
        </div>

        <div class="stats-section">
            <div class="stat-card">
                <div class="stat-label">Total Study Hours</div>
                <div class="stat-value" id="total-study-hours">0</div>
                <div class="stat-desc">hours per week</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">12-Week Subjects</div>
                <div class="stat-value" id="twelve-week-subjects">0</div>
                <div class="stat-desc">@10 hrs/week</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">6-Week Subjects</div>
                <div class="stat-value" id="six-week-subjects">0</div>
                <div class="stat-desc">@20 hrs/week</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">2-Week Subjects</div>
                <div class="stat-value" id="two-week-subjects">0</div>
                <div class="stat-desc">@3 hrs/week</div>
            </div>
        </div>

        <div class="feedback-section">
            <div class="feedback-title">📋 Planning Feedback</div>
            <div class="feedback-content" id="feedback-content">
                Add study blocks to your timetable to see how many subjects you can take.
            </div>
        </div>
    </div>

    <script>
        // Current selected activity
        let currentActivity = 'study';
        // Timetable data structure
        let timetable = {};
        // Hours per day (24 hours)
        const hoursPerDay = 24;
        // Days of the week
        const daysOfWeek = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];

        // Initialize the timetable
        function initTimetable() {
            const tbody = document.getElementById('timetable-body');
            tbody.innerHTML = '';

            for (let hour = 0; hour < hoursPerDay; hour++) {
                const row = document.createElement('tr');

                // Hour label cell
                const hourCell = document.createElement('td');
                hourCell.className = 'hour-label';
                hourCell.textContent = hour + ':00';
                row.appendChild(hourCell);

                // Day cells
                for (let dayIndex = 0; dayIndex < daysOfWeek.length; dayIndex++) {
                    const day = daysOfWeek[dayIndex];
                    const cell = document.createElement('td');
                    cell.className = 'hour-cell';
                    cell.dataset.day = day;
                    cell.dataset.hour = hour;
                    
                    // Set initial class based on saved data or default
                    const cellKey = `${day}-${hour}`;
                    if (timetable[cellKey]) {
                        cell.className += ` ${timetable[cellKey]}`;
                    }
                    
                    cell.addEventListener('click', handleCellClick);
                    cell.addEventListener('mousedown', handleMouseDown);
                    row.appendChild(cell);
                }

                tbody.appendChild(row);
            }
        }

        // Handle single cell click
        function handleCellClick(event) {
            const cell = event.target;
            const day = cell.dataset.day;
            const hour = cell.dataset.hour;
            const cellKey = `${day}-${hour}`;

            // Toggle activity if clicking the same activity, otherwise set new activity
            if (timetable[cellKey] === currentActivity) {
                delete timetable[cellKey];
                cell.className = 'hour-cell';
            } else {
                timetable[cellKey] = currentActivity;
                cell.className = `hour-cell ${currentActivity}`;
            }

            updateStats();
        }

        // Variables for drag functionality
        let isDragging = false;

        // Handle mouse down for drag functionality
        function handleMouseDown(event) {
            isDragging = true;
            handleCellClick(event);

            // Prevent default selection behavior
            event.preventDefault();
        }

        // Handle mouse over during drag
        document.addEventListener('mouseover', function(event) {
            if (isDragging && event.target.classList.contains('hour-cell')) {
                const day = event.target.dataset.day;
                const hour = event.target.dataset.hour;
                const cellKey = `${day}-${hour}`;

                // Only update if it's a different cell than the one we started dragging from
                if (timetable[cellKey] !== currentActivity) {
                    timetable[cellKey] = currentActivity;
                    event.target.className = `hour-cell ${currentActivity}`;
                    updateStats();
                }
            }
        });

        // Stop dragging when mouse is released
        document.addEventListener('mouseup', function() {
            isDragging = false;
        });

        // Select an activity
        function selectActivity(activity) {
            currentActivity = activity;

            // Update button selections
            document.querySelectorAll('.activity-btn').forEach(btn => {
                btn.classList.remove('selected');
            });
            event.target.classList.add('selected');
        }

        // Update statistics based on timetable
        function updateStats() {
            // Count study hours
            let studyHours = 0;
            for (const cellKey in timetable) {
                if (timetable[cellKey] === 'study') {
                    studyHours++;
                }
            }

            // Calculate subjects based on formulas
            const twelveWeekSubjects = Math.floor(studyHours / 10);  // 10 hours/week for 12-week subject
            const sixWeekSubjects = Math.floor(studyHours / 20);     // 20 hours/week for 6-week subject
            const twoWeekSubjects = Math.floor(studyHours / 3);      // 3 hours/week for 2-week subject

            // Update DOM elements
            document.getElementById('total-study-hours').textContent = studyHours;
            document.getElementById('twelve-week-subjects').textContent = twelveWeekSubjects;
            document.getElementById('six-week-subjects').textContent = sixWeekSubjects;
            document.getElementById('two-week-subjects').textContent = twoWeekSubjects;

            // Update feedback
            updateFeedback(studyHours, twelveWeekSubjects, sixWeekSubjects, twoWeekSubjects);
        }

        // Update feedback based on study hours
        function updateFeedback(studyHours, twelveWeekSubjects, sixWeekSubjects, twoWeekSubjects) {
            const feedbackContent = document.getElementById('feedback-content');
            
            if (studyHours === 0) {
                feedbackContent.innerHTML = "Add study blocks to your timetable to see how many subjects you can take.";
                return;
            }

            let feedback = `You have <strong>${studyHours} study hours</strong> planned this week.<br><br>`;

            if (twelveWeekSubjects > 0) {
                feedback += `You can take <strong>${twelveWeekSubjects} subject(s)</strong> with 12-week duration (10 hrs/week).<br>`;
            } else {
                const missingForTwelve = 10 - studyHours;
                if (missingForTwelve > 0) {
                    feedback += `You need <strong>${missingForTwelve} more hour(s)</strong> to take 1 subject with 12-week duration (10 hrs/week).<br>`;
                }
            }

            if (sixWeekSubjects > 0) {
                feedback += `You can take <strong>${sixWeekSubjects} subject(s)</strong> with 6-week duration (20 hrs/week).<br>`;
            } else {
                const missingForSix = 20 - studyHours;
                if (missingForSix > 0) {
                    feedback += `You need <strong>${missingForSix} more hour(s)</strong> to take 1 subject with 6-week duration (20 hrs/week).<br>`;
                }
            }

            if (twoWeekSubjects > 0) {
                feedback += `You can take <strong>${twoWeekSubjects} subject(s)</strong> with 2-week duration (3 hrs/week).<br>`;
            } else {
                const missingForTwo = 3 - studyHours;
                if (missingForTwo > 0) {
                    feedback += `You need <strong>${missingForTwo} more hour(s)</strong> to take 1 subject with 2-week duration (3 hrs/week).<br>`;
                }
            }

            feedbackContent.innerHTML = feedback;
        }

        // Initialize the planner when the page loads
        window.onload = function() {
            initTimetable();
            updateStats();
        };

        // Save timetable to localStorage when user leaves the page
        window.addEventListener('beforeunload', function() {
            localStorage.setItem('studyTimetable', JSON.stringify(timetable));
        });

        // Load timetable from localStorage when the page loads
        window.addEventListener('load', function() {
            const savedTimetable = localStorage.getItem('studyTimetable');
            if (savedTimetable) {
                timetable = JSON.parse(savedTimetable);
                // Re-render the timetable with saved data
                initTimetable();
                updateStats();
            }
        });
    </script>
</div>