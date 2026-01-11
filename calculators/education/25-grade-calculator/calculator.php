<div class="grade-calculator-wrapper">
    <style>
        .grade-calculator-wrapper {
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

        .input-section {
            background: #f8fafc;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 30px;
            border: 1px solid #e2e8f0;
        }

        .section-title {
            color: #3b82f6;
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 20px;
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

        .input-group input, .input-group select {
            width: 100%;
            padding: 14px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.2s;
        }

        .input-group input:focus, .input-group select:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .assignment-row {
            display: flex;
            gap: 15px;
            margin-bottom: 15px;
            align-items: center;
            flex-wrap: wrap;
        }

        .assignment-field {
            flex: 1;
            min-width: 150px;
        }

        .btn-actions {
            display: flex;
            gap: 12px;
            margin-top: 20px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-primary {
            background: #3b82f6;
            color: white;
        }

        .btn-primary:hover {
            background: #2563eb;
        }

        .btn-secondary {
            background: #f1f5f9;
            color: #334155;
        }

        .btn-secondary:hover {
            background: #e2e8f0;
        }

        .btn-danger {
            background: #ef4444;
            color: white;
        }

        .btn-danger:hover {
            background: #dc2626;
        }

        .results-section {
            background: #f1f5f9;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 20px;
        }

        .gpa-display {
            background: linear-gradient(135deg, #3b82f6, #6366f1);
            color: white;
            padding: 25px;
            border-radius: 12px;
            text-align: center;
            margin-bottom: 25px;
        }

        .gpa-value {
            font-size: 2.5rem;
            font-weight: 700;
            margin: 10px 0;
        }

        .gpa-label {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }

        .stat-card {
            background: white;
            padding: 18px;
            border-radius: 10px;
            text-align: center;
            border-left: 4px solid #3b82f6;
        }

        .stat-value {
            font-size: 1.4rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 5px;
        }

        .stat-label {
            font-size: 0.9rem;
            color: #64748b;
        }

        .assignments-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .assignments-table th, .assignments-table td {
            padding: 12px;
            text-align: center;
            border: 1px solid #cbd5e1;
        }

        .assignments-table th {
            background: #e2e8f0;
            font-weight: 600;
        }

        .assignments-table tr:nth-child(even) {
            background: #f8fafc;
        }

        .grade-breakdown {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-top: 20px;
        }

        .grade-item {
            background: white;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            border-left: 4px solid #10b981;
        }

        .grade-letter {
            font-size: 1.8rem;
            font-weight: 700;
            color: #047857;
        }

        .grade-desc {
            font-size: 0.9rem;
            color: #64748b;
        }

        @media (max-width: 640px) {
            .assignment-row {
                flex-direction: column;
                align-items: stretch;
            }
            
            .assignment-field {
                width: 100%;
            }
            
            .btn-actions {
                flex-direction: column;
            }
            
            .btn {
                width: 100%;
            }
        }
    </style>

    <div class="calculator-header">
        <h2>🎓 Grade Calculator</h2>
        <p>Calculate your grades and plan for finals</p>
    </div>

    <div class="calculator-tabs">
        <button class="tab-button active" data-tab="weighted">Weighted Grade Calculator</button>
        <button class="tab-button" data-tab="final">Final Exam Calculator</button>
    </div>

    <!-- Weighted Grade Calculator Tab -->
    <div class="tab-content active" id="weighted-tab">
        <div class="input-section">
            <div class="section-title">Add Assignments</div>
            
            <div class="assignment-row">
                <div class="assignment-field">
                    <label>Name</label>
                    <input type="text" id="assignment-name" placeholder="Assignment name">
                </div>
                <div class="assignment-field">
                    <label>Grade</label>
                    <input type="text" id="assignment-grade" placeholder="Grade (e.g. 85 or B+)" oninput="validateGradeInput(this)">
                </div>
                <div class="assignment-field">
                    <label>Weight (%)</label>
                    <input type="number" id="assignment-weight" placeholder="Weight" min="0" max="100">
                </div>
            </div>
            
            <div class="btn-actions">
                <button class="btn btn-primary" onclick="addAssignment()">Add Assignment</button>
                <button class="btn btn-secondary" onclick="clearAssignments()">Clear All</button>
                <button class="btn btn-secondary" onclick="calculateWeightedGrade()">Calculate</button>
            </div>
        </div>

        <div class="results-section">
            <div class="gpa-display">
                <div class="gpa-label">Calculated Grade</div>
                <div class="gpa-value" id="calculated-grade">--</div>
                <div class="gpa-label">Letter Grade: <span id="letter-grade">--</span></div>
            </div>

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-value" id="total-weight">0%</div>
                    <div class="stat-label">Total Weight</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value" id="assignment-count">0</div>
                    <div class="stat-label">Total Assignments</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value" id="avg-grade">--</div>
                    <div class="stat-label">Average Grade</div>
                </div>
            </div>
        </div>

        <div class="input-section">
            <div class="section-title">Final Grade Planning</div>
            <div class="input-group">
                <label>Desired Grade (%)</label>
                <input type="number" id="desired-grade" placeholder="Enter your target grade" min="0" max="100" oninput="calculateGradePlanning()">
            </div>
            <div id="grade-planning-result" style="margin-top: 15px; padding: 15px; background: #d1fae5; border-radius: 8px; display: none;">
                <strong>Grade Planning Result:</strong> <span id="grade-planning-text"></span>
            </div>
        </div>

        <div class="input-section">
            <div class="section-title">Assignment List</div>
            <table class="assignments-table">
                <thead>
                    <tr>
                        <th>Assignment</th>
                        <th>Grade</th>
                        <th>Weight (%)</th>
                        <th>Contribution</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="assignments-body">
                    <!-- Assignments will be added here -->
                </tbody>
            </table>
        </div>
    </div>

    <!-- Final Exam Calculator Tab -->
    <div class="tab-content" id="final-tab">
        <div class="input-section">
            <div class="section-title">Final Exam Calculator</div>
            
            <div class="input-group">
                <label>Current Grade (%)</label>
                <input type="number" id="current-grade" placeholder="Enter your current grade" min="0" max="100" oninput="calculateFinalExam()">
            </div>
            
            <div class="input-group">
                <label>Desired Grade (%)</label>
                <input type="number" id="desired-final-grade" placeholder="Enter your target grade" min="0" max="100" oninput="calculateFinalExam()">
            </div>
            
            <div class="input-group">
                <label>Final Exam Weight (%)</label>
                <input type="number" id="exam-weight" placeholder="Enter final exam weight" min="0" max="100" oninput="calculateFinalExam()">
            </div>
            
            <div class="btn-actions">
                <button class="btn btn-primary" onclick="calculateFinalExam()">Calculate Needed Grade</button>
                <button class="btn btn-secondary" onclick="resetFinalExam()">Reset</button>
            </div>
        </div>

        <div class="results-section">
            <div class="gpa-display">
                <div class="gpa-label">Grade Needed on Final</div>
                <div class="gpa-value" id="needed-grade">--</div>
                <div class="gpa-label">Letter Grade: <span id="needed-letter-grade">--</span></div>
            </div>

            <div class="grade-breakdown">
                <div class="grade-item">
                    <div class="grade-letter" id="current-letter">--</div>
                    <div class="grade-desc">Current Grade</div>
                </div>
                <div class="grade-item">
                    <div class="grade-letter" id="target-letter">--</div>
                    <div class="grade-desc">Target Grade</div>
                </div>
                <div class="grade-item">
                    <div class="grade-letter" id="final-weight">--</div>
                    <div class="grade-desc">Final Weight</div>
                </div>
            </div>
        </div>
    </div>

    <script>
        let assignments = [];
        
        // Letter grade conversion
        const letterGradeMap = {
            'A+': { gpa: 4.3, min: 97, max: 100 },
            'A': { gpa: 4.0, min: 93, max: 96 },
            'A-': { gpa: 3.7, min: 90, max: 92 },
            'B+': { gpa: 3.3, min: 87, max: 89 },
            'B': { gpa: 3.0, min: 83, max: 86 },
            'B-': { gpa: 2.7, min: 80, max: 82 },
            'C+': { gpa: 2.3, min: 77, max: 79 },
            'C': { gpa: 2.0, min: 73, max: 76 },
            'C-': { gpa: 1.7, min: 70, max: 72 },
            'D+': { gpa: 1.3, min: 67, max: 69 },
            'D': { gpa: 1.0, min: 63, max: 66 },
            'D-': { gpa: 0.7, min: 60, max: 62 },
            'F': { gpa: 0, min: 0, max: 59 }
        };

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

        // Validate grade input to accept both numbers and letters
        function validateGradeInput(input) {
            let value = input.value.toUpperCase();
            
            // Check if it's a valid letter grade
            if (Object.keys(letterGradeMap).includes(value)) {
                input.style.borderColor = '#10B981';
            } 
            // Check if it's a number between 0 and 100
            else if (!isNaN(value) && parseFloat(value) >= 0 && parseFloat(value) <= 100) {
                input.style.borderColor = '#10B981';
            } 
            // Invalid input
            else if (value !== '') {
                input.style.borderColor = '#EF4444';
            } else {
                input.style.borderColor = '#CBD5E1';
            }
        }

        // Convert grade to numeric value
        function convertGradeToNumeric(grade) {
            grade = grade.toString().toUpperCase();
            
            // If it's already a number, return it
            if (!isNaN(grade) && !isNaN(parseFloat(grade))) {
                return parseFloat(grade);
            }
            
            // If it's a letter grade, return the midpoint
            if (letterGradeMap[grade]) {
                const range = letterGradeMap[grade];
                return (range.min + range.max) / 2;
            }
            
            return 0; // default to 0 if invalid
        }

        // Convert numeric grade to letter
        function convertNumericToLetter(numericGrade) {
            numericGrade = parseFloat(numericGrade);
            
            for (const [letter, info] of Object.entries(letterGradeMap)) {
                if (numericGrade >= info.min && numericGrade <= info.max) {
                    return letter;
                }
            }
            
            return 'F'; // default to F if below 60
        }

        // Add assignment
        function addAssignment() {
            const name = document.getElementById('assignment-name').value.trim();
            const grade = document.getElementById('assignment-grade').value.trim();
            const weight = parseFloat(document.getElementById('assignment-weight').value);

            if (!name || !grade || isNaN(weight)) {
                alert('Please fill in all fields');
                return;
            }

            // Validate grade input
            let numericGrade = convertGradeToNumeric(grade);
            if (numericGrade < 0 || numericGrade > 100) {
                alert('Grade must be between 0 and 100 or a valid letter grade');
                return;
            }

            if (weight < 0 || weight > 100) {
                alert('Weight must be between 0 and 100');
                return;
            }

            const assignment = {
                name,
                grade: grade,
                numericGrade: numericGrade,
                weight: weight,
                contribution: (numericGrade * weight) / 100
            };

            assignments.push(assignment);
            updateAssignmentsTable();
            calculateWeightedGrade();

            // Reset form
            document.getElementById('assignment-name').value = '';
            document.getElementById('assignment-grade').value = '';
            document.getElementById('assignment-weight').value = '';
            document.getElementById('assignment-grade').style.borderColor = '#CBD5E1';
        }

        // Remove assignment
        function removeAssignment(index) {
            assignments.splice(index, 1);
            updateAssignmentsTable();
            calculateWeightedGrade();
        }

        // Update assignments table
        function updateAssignmentsTable() {
            const tbody = document.getElementById('assignments-body');
            tbody.innerHTML = '';

            assignments.forEach((assignment, index) => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${assignment.name}</td>
                    <td>${assignment.grade}</td>
                    <td>${assignment.weight}%</td>
                    <td>${assignment.contribution.toFixed(2)}%</td>
                    <td>
                        <button class="btn btn-danger" onclick="removeAssignment(${index})" style="padding: 5px 10px; font-size: 0.8rem;">Remove</button>
                    </td>
                `;
                tbody.appendChild(row);
            });
        }

        // Calculate weighted grade
        function calculateWeightedGrade() {
            if (assignments.length === 0) {
                document.getElementById('calculated-grade').textContent = '--';
                document.getElementById('letter-grade').textContent = '--';
                document.getElementById('total-weight').textContent = '0%';
                document.getElementById('assignment-count').textContent = '0';
                document.getElementById('avg-grade').textContent = '--';
                return;
            }

            let totalWeight = 0;
            let weightedSum = 0;
            let totalGrade = 0;

            assignments.forEach(assignment => {
                totalWeight += assignment.weight;
                weightedSum += (assignment.numericGrade * assignment.weight) / 100;
                totalGrade += assignment.numericGrade;
            });

            const calculatedGrade = weightedSum * 100 / (totalWeight > 0 ? totalWeight : 1); // Avoid division by zero
            const letterGrade = convertNumericToLetter(calculatedGrade);
            const avgGrade = totalGrade / assignments.length;

            document.getElementById('calculated-grade').textContent = calculatedGrade.toFixed(2) + '%';
            document.getElementById('letter-grade').textContent = letterGrade;
            document.getElementById('total-weight').textContent = totalWeight.toFixed(2) + '%';
            document.getElementById('assignment-count').textContent = assignments.length;
            document.getElementById('avg-grade').textContent = avgGrade.toFixed(2) + '%';
        }

        // Calculate grade planning
        function calculateGradePlanning() {
            const desiredGrade = parseFloat(document.getElementById('desired-grade').value);
            if (isNaN(desiredGrade) || desiredGrade < 0 || desiredGrade > 100) {
                document.getElementById('grade-planning-result').style.display = 'none';
                return;
            }

            if (assignments.length === 0) {
                document.getElementById('grade-planning-text').textContent = 'Add assignments first to see planning results.';
                document.getElementById('grade-planning-result').style.display = 'block';
                return;
            }

            // Calculate current weighted sum and total weight
            let currentWeightedSum = 0;
            let totalWeight = 0;

            assignments.forEach(assignment => {
                currentWeightedSum += (assignment.numericGrade * assignment.weight) / 100;
                totalWeight += assignment.weight;
            });

            // Calculate remaining weight
            const remainingWeight = 100 - totalWeight;

            if (remainingWeight <= 0) {
                document.getElementById('grade-planning-text').textContent = 'All weight has been assigned.';
                document.getElementById('grade-planning-result').style.display = 'block';
                return;
            }

            // Calculate what grade is needed on the remaining weight to reach the desired grade
            const neededGrade = (desiredGrade - currentWeightedSum) / (remainingWeight / 100);

            if (neededGrade > 100) {
                document.getElementById('grade-planning-text').textContent = 
                    `It's not possible to achieve ${desiredGrade}% with remaining weight. You would need ${neededGrade.toFixed(2)}% on remaining assignments.`;
            } else if (neededGrade < 0) {
                document.getElementById('grade-planning-text').textContent = 
                    `You can achieve ${desiredGrade}% with any passing grade on remaining assignments.`;
            } else {
                document.getElementById('grade-planning-text').textContent = 
                    `You need ${neededGrade.toFixed(2)}% on remaining assignments to achieve ${desiredGrade}%.`;
            }

            document.getElementById('grade-planning-result').style.display = 'block';
        }

        // Clear assignments
        function clearAssignments() {
            assignments = [];
            updateAssignmentsTable();
            calculateWeightedGrade();
            document.getElementById('grade-planning-result').style.display = 'none';
        }

        // Calculate final exam grade
        function calculateFinalExam() {
            const currentGrade = parseFloat(document.getElementById('current-grade').value);
            const desiredGrade = parseFloat(document.getElementById('desired-final-grade').value);
            const examWeight = parseFloat(document.getElementById('exam-weight').value);

            if (isNaN(currentGrade) || isNaN(desiredGrade) || isNaN(examWeight)) {
                document.getElementById('needed-grade').textContent = '--';
                document.getElementById('needed-letter-grade').textContent = '--';
                document.getElementById('current-letter').textContent = '--';
                document.getElementById('target-letter').textContent = '--';
                document.getElementById('final-weight').textContent = '--';
                return;
            }

            if (examWeight <= 0 || examWeight > 100) {
                document.getElementById('needed-grade').textContent = 'Invalid weight';
                document.getElementById('needed-letter-grade').textContent = '--';
                return;
            }

            // Calculate grade needed on final exam
            // Formula: (Goal - Current * (1 - Weight)) / Weight
            const currentWeight = 100 - examWeight;
            const neededGrade = (desiredGrade - (currentGrade * currentWeight / 100)) / (examWeight / 100);

            document.getElementById('needed-grade').textContent = neededGrade.toFixed(2) + '%';
            document.getElementById('needed-letter-grade').textContent = convertNumericToLetter(neededGrade);
            document.getElementById('current-letter').textContent = convertNumericToLetter(currentGrade);
            document.getElementById('target-letter').textContent = convertNumericToLetter(desiredGrade);
            document.getElementById('final-weight').textContent = examWeight + '%';

            // Color code based on difficulty
            const neededElement = document.getElementById('needed-grade');
            if (neededGrade > 100) {
                neededElement.style.color = '#EF4444';
            } else if (neededGrade > 90) {
                neededElement.style.color = '#F59E0B';
            } else if (neededGrade > 70) {
                neededElement.style.color = '#10B981';
            } else {
                neededElement.style.color = '#3B82F6';
            }
        }

        // Reset final exam calculator
        function resetFinalExam() {
            document.getElementById('current-grade').value = '';
            document.getElementById('desired-final-grade').value = '';
            document.getElementById('exam-weight').value = '';
            document.getElementById('needed-grade').textContent = '--';
            document.getElementById('needed-letter-grade').textContent = '--';
            document.getElementById('current-letter').textContent = '--';
            document.getElementById('target-letter').textContent = '--';
            document.getElementById('final-weight').textContent = '--';
        }

        // Initialize with some example data
        window.onload = function() {
            // Example for weighted calculator
            document.getElementById('assignment-name').value = 'Homework';
            document.getElementById('assignment-grade').value = '90';
            document.getElementById('assignment-weight').value = '30';
        };
    </script>
</div>