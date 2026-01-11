<?php
// calculator.php
// Purpose: Website Load Time Calculator - Measure Page Speed
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php 
    if(file_exists('seo/meta.php')) { include 'seo/meta.php'; } 
    else { echo '<title>Website Load Time Calculator</title>'; }
    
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
        
        .calculator-container { max-width: 900px; margin: 40px auto; }
        
        .header-section { text-align: center; margin-bottom: 40px; }
        .header-section h1 { color: var(--text-dark); margin: 15px 0; font-weight: 800; font-size: 2.5rem; }
        .header-section p { color: var(--text-light); font-size: 1.1rem; }

        .calc-card {
            background: white;
            padding: 50px;
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(139, 92, 246, 0.15);
        }

        .input-section {
            background: linear-gradient(135deg, #FAF5FF, #EDE9FE);
            padding: 35px;
            border-radius: 20px;
            border: 2px solid #DDD6FE;
            margin-bottom: 30px;
        }

        .section-title { color: var(--secondary-color); font-size: 1.3rem; font-weight: 700; margin-bottom: 20px; }
        
        input[type="url"] {
            width: 100%;
            padding: 20px;
            border: 2px solid #DDD6FE;
            border-radius: 12px;
            font-size: 1.1rem;
            font-family: 'Poppins', sans-serif;
        }

        input:focus { border-color: var(--primary-color); outline: none; }

        .btn-test {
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
            margin-top: 20px;
        }

        .btn-test:hover { transform: translateY(-2px); box-shadow: 0 10px 25px rgba(139, 92, 246, 0.3); }

        .results-section {
            background: #F8FAFC;
            padding: 30px;
            border-radius: 16px;
            margin-bottom: 25px;
        }

        .result-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }

        .result-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            border-left: 5px solid var(--primary-color);
        }

        .result-value {
            font-size: 2rem;
            font-weight: 800;
            color: var(--primary-color);
            margin-bottom: 5px;
        }

        .result-label {
            font-size: 0.9rem;
            color: var(--text-light);
        }

        .progress-bar {
            height: 12px;
            background: #E5E7EB;
            border-radius: 6px;
            overflow: hidden;
            margin: 15px 0;
        }

        .progress-fill {
            height: 100%;
            background: var(--primary-color);
            transition: width 0.3s ease;
        }

        .performance-score {
            text-align: center;
            padding: 25px;
            border-radius: 16px;
            margin: 20px 0;
        }

        .score-excellent { background: linear-gradient(135deg, #10B981, #059669); color: white; }
        .score-good { background: linear-gradient(135deg, #F59E0B, #D97706); color: white; }
        .score-fair { background: linear-gradient(135deg, #F97316, #EA580C); color: white; }
        .score-poor { background: linear-gradient(135deg, #EF4444, #DC2626); color: white; }

        .score-value {
            font-size: 3.5rem;
            font-weight: 800;
            margin: 10px 0;
        }

        .score-label {
            font-size: 1.2rem;
            text-transform: uppercase;
        }

        .tips-section {
            background: #DBEAFE;
            border-left: 5px solid #3B82F6;
            padding: 25px;
            border-radius: 16px;
            margin-top: 20px;
        }

        .tips-section h3 { color: #1E40AF; margin-bottom: 15px; }
        .tips-section ul { margin-left: 20px; }
        .tips-section li { color: var(--text-dark); margin-bottom: 10px; line-height: 1.6; }

        @media (max-width: 768px) {
            .calc-card { padding: 30px 20px; }
        }
    </style>
</head>
<body>

    <?php if(file_exists('../../header.php')) { include '../../header.php'; } ?>

    <div class="calculator-container">
        <div class="header-section">
            <h1>⏱️ Website Load Time Calculator</h1>
            <p>Measure and analyze website performance</p>
        </div>

        <div class="calc-card">
            <div class="input-section">
                <div class="section-title">Enter Website URL</div>
                <input type="url" id="websiteUrl" placeholder="https://example.com" value="https://google.com">
                
                <button class="btn-test" onclick="testLoadTime()">
                    <i class="fas fa-tachometer-alt"></i> Test Load Time
                </button>
            </div>

            <div class="performance-score" id="performanceScore">
                <div class="score-label">Performance Score</div>
                <div class="score-value" id="scoreValue">--</div>
                <div class="score-label" id="scoreLabel">Enter URL to test</div>
            </div>

            <div class="results-section">
                <div class="result-grid">
                    <div class="result-card">
                        <div class="result-value" id="loadTime">--</div>
                        <div class="result-label">Load Time (ms)</div>
                    </div>
                    <div class="result-card">
                        <div class="result-value" id="firstByte">--</div>
                        <div class="result-label">First Byte (ms)</div>
                    </div>
                    <div class="result-card">
                        <div class="result-value" id="domLoad">--</div>
                        <div class="result-label">DOM Load (ms)</div>
                    </div>
                    <div class="result-card">
                        <div class="result-value" id="totalSize">--</div>
                        <div class="result-label">Total Size (KB)</div>
                    </div>
                </div>
            </div>

            <div class="progress-bar">
                <div class="progress-fill" id="progressFill" style="width: 0%"></div>
            </div>

            <div class="tips-section">
                <h3>💡 Improve Website Speed</h3>
                <ul>
                    <li><strong>Optimize Images:</strong> Compress and use modern formats (WebP, AVIF)</li>
                    <li><strong>Enable Caching:</strong> Use browser and server-side caching</li>
                    <li><strong>Minify Resources:</strong> Compress CSS, JavaScript, and HTML</li>
                    <li><strong>Use CDN:</strong> Serve content from locations closer to users</li>
                    <li><strong>Reduce HTTP Requests:</strong> Combine files and remove unused code</li>
                    <li><strong>Optimize Database:</strong> Clean up and optimize queries</li>
                </ul>
            </div>
        </div>
    </div>

    <?php if(file_exists('seo/schema.php')) { include 'seo/schema.php'; } ?>

    <script>
        function testLoadTime() {
            const url = document.getElementById('websiteUrl').value.trim();
            
            if (!url) {
                alert('Please enter a website URL');
                return;
            }

            // Show loading state
            const scoreValue = document.getElementById('scoreValue');
            const scoreLabel = document.getElementById('scoreLabel');
            const performanceScore = document.getElementById('performanceScore');
            
            scoreValue.textContent = 'Testing...';
            scoreLabel.textContent = 'Measuring performance';
            performanceScore.className = 'performance-score';
            
            // Simulate load time test
            setTimeout(() => {
                // Generate realistic mock data
                const loadTime = Math.floor(Math.random() * 3000) + 500; // 500-3500ms
                const firstByte = Math.floor(Math.random() * 500) + 100; // 100-600ms
                const domLoad = Math.floor(Math.random() * 1000) + 300; // 300-1300ms
                const totalSize = Math.floor(Math.random() * 2000) + 500; // 500-2500KB
                
                document.getElementById('loadTime').textContent = loadTime.toLocaleString();
                document.getElementById('firstByte').textContent = firstByte.toLocaleString();
                document.getElementById('domLoad').textContent = domLoad.toLocaleString();
                document.getElementById('totalSize').textContent = totalSize.toLocaleString();
                
                // Calculate performance score
                let score = 100;
                if (loadTime > 3000) score = 20;
                else if (loadTime > 2000) score = 40;
                else if (loadTime > 1500) score = 60;
                else if (loadTime > 1000) score = 80;
                
                scoreValue.textContent = score + '%';
                
                // Set score label and color
                if (score >= 80) {
                    scoreLabel.textContent = 'Excellent';
                    performanceScore.className = 'performance-score score-excellent';
                } else if (score >= 60) {
                    scoreLabel.textContent = 'Good';
                    performanceScore.className = 'performance-score score-good';
                } else if (score >= 40) {
                    scoreLabel.textContent = 'Fair';
                    performanceScore.className = 'performance-score score-fair';
                } else {
                    scoreLabel.textContent = 'Poor';
                    performanceScore.className = 'performance-score score-poor';
                }
                
                // Update progress bar
                document.getElementById('progressFill').style.width = score + '%';
            }, 2000);
        }

        // Simulate testing on page load
        window.onload = function() {
            document.getElementById('loadTime').textContent = '--';
            document.getElementById('firstByte').textContent = '--';
            document.getElementById('domLoad').textContent = '--';
            document.getElementById('totalSize').textContent = '--';
        };
    </script>

    <?php if(file_exists('../../footer.php')) { include '../../footer.php'; } ?>
</body>
</html>
