<?php
$pageTitle = "GPA Calculator - Calculate and Plan Your Academic Performance | 90storezon";
$pageDescription = "Free online GPA calculator to calculate your current GPA and plan for future academic goals. Supports 4.0 and 4.3 grading scales with customizable course entries.";
$pageKeywords = "gpa calculator, grade point average calculator, academic calculator, college gpa calculator, university gpa calculator, gpa planner, grade calculator";
$canonicalUrl = "https://90storezon.com/gpa-calculator/";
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
    
    <!-- Chart.js for visualization -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <!-- Open Graph and Twitter Cards -->
    <meta property="og:title" content="<?php echo $pageTitle; ?>">
    <meta property="og:description" content="<?php echo $pageDescription; ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo $canonicalUrl; ?>">
    <meta property="og:site_name" content="90storezon">
    <meta property="og:image" content="https://90storezon.com/assets/icons/gpa-calculator-og.png">
    <meta property="og:locale" content="en_US">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo $pageTitle; ?>">
    <meta name="twitter:description" content="<?php echo $pageDescription; ?>">
    <meta name="twitter:image" content="https://90storezon.com/assets/icons/gpa-calculator-og.png">
</head>
<body>
<?php include '../../../header.php'; ?>

<main class="main-content">
    <div class="container">
        <div class="calculator-container">
            <div class="calculator-header">
                <h1>GPA Calculator</h1>
                <p>Calculate your current GPA and plan for future academic goals</p>
            </div>
            
            <style>
                .gpa-calculator {
                    background: #ffffff;
                    border-radius: 16px;
                    padding: 30px;
                    box-shadow: 0 8px 32px rgba(0,0,0,0.1);
                    border: 1px solid #e0e0e0;
                    max-width: 1000px;
                    margin: 20px auto;
                }
                
                .calculator-tabs {
                    display: flex;
                    gap: 10px;
                    margin-bottom: 20px;
                    flex-wrap: wrap;
                }
                
                .tab-button {
                    padding: 12px 20px;
                    background: #f8f9fa;
                    border: 1px solid #e0e0e0;
                    border-radius: 8px;
                    cursor: pointer;
                    font-weight: 600;
                    transition: all 0.3s ease;
                    flex: 1;
                    text-align: center;
                }
                
                .tab-button.active {
                    background: #0052FF;
                    color: white;
                    border-color: #0052FF;
                }
                
                .tab-button:hover:not(.active) {
                    background: #e8eaed;
                }
                
                .tab-content {
                    display: none;
                }
                
                .tab-content.active {
                    display: block;
                }
                
                .input-section {
                    margin-bottom: 20px;
                }
                
                .course-grid {
                    display: grid;
                    gap: 15px;
                    margin-bottom: 20px;
                }
                
                .course-row {
                    display: grid;
                    grid-template-columns: 2fr 1fr 1fr auto;
                    gap: 10px;
                    align-items: center;
                    padding: 15px;
                    background: #f8f9fa;
                    border-radius: 8px;
                    border: 1px solid #e0e0e0;
                }
                
                .course-row input, .course-row select {
                    padding: 10px;
                    border: 1px solid #e0e0e0;
                    border-radius: 6px;
                    font-size: 14px;
                }
                
                .remove-course {
                    background: #dc3545;
                    color: white;
                    border: none;
                    padding: 8px 12px;
                    border-radius: 6px;
                    cursor: pointer;
                    font-size: 12px;
                }
                
                .add-course {
                    background: #28a745;
                    color: white;
                    border: none;
                    padding: 12px 20px;
                    border-radius: 8px;
                    cursor: pointer;
                    font-weight: 600;
                    margin: 10px 0;
                    width: 100%;
                }
                
                .add-course:hover {
                    background: #218838;
                }
                
                .settings-panel {
                    background: #f8f9fa;
                    border: 1px solid #e0e0e0;
                    border-radius: 8px;
                    padding: 15px;
                    margin: 20px 0;
                }
                
                .settings-toggle {
                    background: #0052FF;
                    color: white;
                    border: none;
                    padding: 10px 15px;
                    border-radius: 6px;
                    cursor: pointer;
                    font-weight: 600;
                    margin-bottom: 10px;
                    width: 100%;
                    text-align: left;
                }
                
                .grading-scale {
                    display: flex;
                    gap: 15px;
                    margin-top: 10px;
                    flex-wrap: wrap;
                }
                
                .scale-option {
                    display: flex;
                    align-items: center;
                    gap: 5px;
                }
                
                .gpa-display {
                    text-align: center;
                    margin: 30px 0;
                }
                
                .gpa-value {
                    font-size: 48px;
                    font-weight: 700;
                    color: #0052FF;
                    margin: 10px 0;
                }
                
                .gpa-label {
                    font-size: 18px;
                    color: #666;
                    font-weight: 500;
                }
                
                .gauge-container {
                    margin: 30px auto;
                    width: 200px;
                    height: 100px;
                    position: relative;
                }
                
                .gauge {
                    width: 200px;
                    height: 100px;
                    background: #e0e0e0;
                    border-radius: 100px 100px 0 0;
                    position: relative;
                    overflow: hidden;
                }
                
                .gauge-fill {
                    height: 100%;
                    width: 0%;
                    background: linear-gradient(90deg, #0052FF, #00c853);
                    transition: width 1s ease-in-out;
                }
                
                .gauge-center {
                    position: absolute;
                    top: 50%;
                    left: 50%;
                    transform: translate(-50%, -50%);
                    font-size: 24px;
                    font-weight: bold;
                    color: #333;
                }
                
                .results-grid {
                    display: grid;
                    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
                    gap: 15px;
                    margin: 20px 0;
                }
                
                .result-card {
                    background: #f8f9fa;
                    border: 1px solid #e0e0e0;
                    border-radius: 12px;
                    padding: 15px;
                    text-align: center;
                }
                
                .result-value {
                    font-size: 24px;
                    font-weight: 700;
                    color: #0052FF;
                    margin: 5px 0;
                }
                
                .result-label {
                    font-size: 14px;
                    color: #666;
                    font-weight: 500;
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
                
                @media (max-width: 768px) {
                    .gpa-calculator {
                        padding: 20px;
                        margin: 10px;
                    }
                    
                    .course-row {
                        grid-template-columns: 1fr;
                        gap: 10px;
                    }
                    
                    .calculator-tabs {
                        flex-direction: column;
                    }
                    
                    .gauge-container {
                        width: 180px;
                        height: 90px;
                    }
                    
                    .gauge {
                        width: 180px;
                        height: 90px;
                    }
                    
                    .gauge-center {
                        font-size: 20px;
                    }
                }
            </style>
            
            <div class="gpa-calculator">
                <div class="calculator-tabs">
                    <button class="tab-button active" data-tab="calculator">GPA Calculator</button>
                    <button class="tab-button" data-tab="planner">GPA Planner</button>
                </div>
                
                <!-- GPA Calculator Tab -->
                <div id="calculator" class="tab-content active">
                    <div class="input-section">
                        <h3>Add Your Courses</h3>
                        <div class="course-grid" id="courseGrid">
                            <!-- Course rows will be added here dynamically -->
                        </div>
                        
                        <button id="addCourse" class="add-course">+ Add Course</button>
                        
                        <div class="settings-panel">
                            <button class="settings-toggle" id="toggleSettings">Grading Scale Settings</button>
                            <div id="settingsContent" style="display: none; margin-top: 10px;">
                                <div class="grading-scale">
                                    <div class="scale-option">
                                        <input type="radio" id="scale43" name="gradingScale" value="43" checked>
                                        <label for="scale43">4.3 Scale (A+ = 4.3)</label>
                                    </div>
                                    <div class="scale-option">
                                        <input type="radio" id="scale40" name="gradingScale" value="40">
                                        <label for="scale40">4.0 Scale (A = 4.0)</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="gpa-display">
                        <div class="gauge-container">
                            <div class="gauge">
                                <div class="gauge-fill" id="gaugeFill"></div>
                                <div class="gauge-center" id="gaugeValue">0.0</div>
                            </div>
                        </div>
                        <div class="gpa-value" id="gpaValue">0.00</div>
                        <div class="gpa-label">Current GPA</div>
                    </div>
                    
                    <div class="results-grid">
                        <div class="result-card">
                            <div class="result-label">Total Credits</div>
                            <div class="result-value" id="totalCredits">0</div>
                        </div>
                        <div class="result-card">
                            <div class="result-label">Total Grade Points</div>
                            <div class="result-value" id="totalGradePoints">0.00</div>
                        </div>
                        <div class="result-card">
                            <div class="result-label">Courses</div>
                            <div class="result-value" id="courseCount">0</div>
                        </div>
                    </div>
                </div>
                
                <!-- GPA Planner Tab -->
                <div id="planner" class="tab-content">
                    <div class="input-section">
                        <h3>Plan Your Future GPA</h3>
                        <div class="input-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;">
                            <div class="input-group">
                                <label for="currentGpa">Current GPA</label>
                                <input type="number" id="currentGpa" step="0.01" min="0" max="4.3" placeholder="e.g., 3.5">
                            </div>
                            <div class="input-group">
                                <label for="targetGpa">Target GPA</label>
                                <input type="number" id="targetGpa" step="0.01" min="0" max="4.3" placeholder="e.g., 3.7">
                            </div>
                            <div class="input-group">
                                <label for="currentCredits">Current Credits</label>
                                <input type="number" id="currentCredits" min="0" placeholder="e.g., 60">
                            </div>
                            <div class="input-group">
                                <label for="additionalCredits">Additional Credits</label>
                                <input type="number" id="additionalCredits" min="0" placeholder="e.g., 15">
                            </div>
                        </div>
                        
                        <button id="calculatePlanner" class="add-course" style="margin-top: 20px;">Calculate Required GPA</button>
                        
                        <div class="gpa-display" id="plannerResult" style="display: none;">
                            <div class="gpa-value" id="requiredGpa">0.00</div>
                            <div class="gpa-label">Required GPA for Future Courses</div>
                        </div>
                    </div>
                </div>
                
                <div class="info-section">
                    <h3>Academic Success Tips</h3>
                    <p>Maximize your academic performance with these evidence-based strategies:</p>
                    <ul>
                        <li><strong>Consistent Study Schedule:</strong> Establish a regular study routine to maintain steady progress throughout the semester.</li>
                        <li><strong>Active Participation:</strong> Engage in class discussions, ask questions, and participate in study groups to deepen your understanding.</li>
                        <li><strong>Time Management:</strong> Use planners or digital tools to organize assignments, exams, and study sessions effectively.</li>
                        <li><strong>Seek Help When Needed:</strong> Don't hesitate to visit professors during office hours or utilize tutoring services when struggling with material.</li>
                        <li><strong>Balance Workload:</strong> Distribute your study time across subjects to avoid cramming before exams.</li>
                        <li><strong>Take Breaks:</strong> Regular breaks during study sessions improve focus and retention.</li>
                        <li><strong>Review Regularly:</strong> Review notes and materials regularly rather than only before exams to enhance long-term retention.</li>
                    </ul>
                    <p>Remember that GPA is just one measure of academic success. Focus on learning and understanding concepts rather than just chasing grades. A balanced approach to academics, including proper sleep, nutrition, and stress management, contributes significantly to overall academic performance.</p>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include '../../../footer.php'; ?>
</body>

<script>
// Tab switching functionality
document.querySelectorAll('.tab-button').forEach(button => {
    button.addEventListener('click', () => {
        // Remove active class from all buttons and content
        document.querySelectorAll('.tab-button').forEach(btn => btn.classList.remove('active'));
        document.querySelectorAll('.tab-content').forEach(content => content.classList.remove('active'));
        
        // Add active class to clicked button
        button.classList.add('active');
        
        // Show corresponding content
        const tabId = button.getAttribute('data-tab');
        document.getElementById(tabId).classList.add('active');
    });
});

// Toggle settings panel
document.getElementById('toggleSettings').addEventListener('click', function() {
    const content = document.getElementById('settingsContent');
    if (content.style.display === 'none') {
        content.style.display = 'block';
        this.textContent = 'Hide Grading Scale Settings';
    } else {
        content.style.display = 'none';
        this.textContent = 'Grading Scale Settings';
    }
});

// Grading scale mapping
const gradeScale43 = {
    'A+': 4.3, 'A': 4.0, 'A-': 3.7,
    'B+': 3.3, 'B': 3.0, 'B-': 2.7,
    'C+': 2.3, 'C': 2.0, 'C-': 1.7,
    'D+': 1.3, 'D': 1.0, 'D-': 0.7,
    'F': 0.0
};

const gradeScale40 = {
    'A+': 4.0, 'A': 4.0, 'A-': 3.7,
    'B+': 3.3, 'B': 3.0, 'B-': 2.7,
    'C+': 2.3, 'C': 2.0, 'C-': 1.7,
    'D+': 1.3, 'D': 1.0, 'D-': 0.7,
    'F': 0.0
};

// Add course functionality
document.getElementById('addCourse').addEventListener('click', function() {
    const courseGrid = document.getElementById('courseGrid');
    const courseCount = courseGrid.children.length;
    
    const courseRow = document.createElement('div');
    courseRow.className = 'course-row';
    courseRow.innerHTML = `
        <input type="text" placeholder="Course Name (Optional)" class="course-name">
        <input type="number" placeholder="Credits" class="course-credits" min="0" step="0.5">
        <select class="course-grade">
            <option value="">Select Grade</option>
            <option value="A+">A+</option>
            <option value="A">A</option>
            <option value="A-">A-</option>
            <option value="B+">B+</option>
            <option value="B">B</option>
            <option value="B-">B-</option>
            <option value="C+">C+</option>
            <option value="C">C</option>
            <option value="C-">C-</option>
            <option value="D+">D+</option>
            <option value="D">D</option>
            <option value="D-">D-</option>
            <option value="F">F</option>
        </select>
        <button class="remove-course">Remove</button>
    `;
    
    courseGrid.appendChild(courseRow);
    
    // Add event listener to the remove button
    courseRow.querySelector('.remove-course').addEventListener('click', function() {
        courseRow.remove();
        calculateGPA();
    });
    
    // Add event listeners to inputs to trigger calculation
    const inputs = courseRow.querySelectorAll('input, select');
    inputs.forEach(input => {
        input.addEventListener('input', calculateGPA);
    });
});

// Initial course row
document.getElementById('addCourse').click();

// Calculate GPA function
function calculateGPA() {
    const scale43 = document.getElementById('scale43').checked;
    const gradeScale = scale43 ? gradeScale43 : gradeScale40;
    
    let totalCredits = 0;
    let totalGradePoints = 0;
    let courseCount = 0;
    
    const courseRows = document.querySelectorAll('.course-row');
    courseRows.forEach(row => {
        const creditsInput = row.querySelector('.course-credits');
        const gradeSelect = row.querySelector('.course-grade');
        
        const credits = parseFloat(creditsInput.value) || 0;
        const grade = gradeSelect.value;
        
        if (credits > 0 && grade && gradeScale[grade] !== undefined) {
            totalCredits += credits;
            totalGradePoints += credits * gradeScale[grade];
            courseCount++;
        }
    });
    
    const gpa = totalCredits > 0 ? totalGradePoints / totalCredits : 0;
    
    // Update display
    document.getElementById('gpaValue').textContent = gpa.toFixed(2);
    document.getElementById('totalCredits').textContent = totalCredits;
    document.getElementById('totalGradePoints').textContent = totalGradePoints.toFixed(2);
    document.getElementById('courseCount').textContent = courseCount;
    
    // Update gauge
    const gaugeFill = document.getElementById('gaugeFill');
    const gaugeValue = document.getElementById('gaugeValue');
    
    // Calculate percentage (max GPA is 4.3)
    const percentage = Math.min(100, (gpa / 4.3) * 100);
    gaugeFill.style.width = percentage + '%';
    gaugeValue.textContent = gpa.toFixed(1);
}

// Add event listeners to all inputs that affect GPA calculation
document.addEventListener('input', function(e) {
    if (e.target.classList.contains('course-credits') || 
        e.target.classList.contains('course-grade') || 
        e.target.name === 'gradingScale') {
        calculateGPA();
    }
});

// GPA Planner functionality
document.getElementById('calculatePlanner').addEventListener('click', function() {
    const currentGpa = parseFloat(document.getElementById('currentGpa').value) || 0;
    const targetGpa = parseFloat(document.getElementById('targetGpa').value) || 0;
    const currentCredits = parseFloat(document.getElementById('currentCredits').value) || 0;
    const additionalCredits = parseFloat(document.getElementById('additionalCredits').value) || 0;
    
    if (currentGpa <= 0 || targetGpa <= 0 || currentCredits <= 0 || additionalCredits <= 0) {
        alert('Please fill in all fields with positive values');
        return;
    }
    
    // Calculate required GPA for future courses
    const totalCredits = currentCredits + additionalCredits;
    const requiredTotalPoints = targetGpa * totalCredits;
    const currentPoints = currentGpa * currentCredits;
    const pointsNeeded = requiredTotalPoints - currentPoints;
    const requiredGpa = pointsNeeded / additionalCredits;
    
    document.getElementById('requiredGpa').textContent = requiredGpa.toFixed(2);
    document.getElementById('plannerResult').style.display = 'block';
});

// Initialize with one course row
document.addEventListener('DOMContentLoaded', function() {
    calculateGPA();
});
</script>

<!-- JSON-LD Schema Markup -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebApplication",
  "name": "GPA Calculator - Calculate and Plan Your Academic Performance | 90storezon",
  "description": "Free online GPA calculator to calculate your current GPA and plan for future academic goals. Supports 4.0 and 4.3 grading scales with customizable course entries.",
  "url": "https://90storezon.com/gpa-calculator/",
  "applicationCategory": "EducationalApplication",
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
    "GPA Calculation",
    "GPA Planning",
    "Multiple Grading Scales",
    "Dynamic Course Entry",
    "Visual GPA Gauge",
    "Academic Performance Tracking"
  ]
}
</script>

</html>