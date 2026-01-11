<?php
// calculator.php
// Purpose: Character Counter - Count Words, Letters & Characters
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php 
    if(file_exists('seo/meta.php')) { include 'seo/meta.php'; } 
    else { echo '<title>Character Counter</title>'; }
    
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
        
        .calculator-container { max-width: 1200px; margin: 40px auto; }
        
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

        .section-title { color: var(--secondary-color); font-size: 1.3rem; font-weight: 700; margin-bottom: 20px; }
        
        textarea {
            width: 100%;
            min-height: 250px;
            padding: 20px;
            border: 2px solid #FDE68A;
            border-radius: 12px;
            font-size: 1rem;
            font-family: 'Poppins', sans-serif;
            resize: vertical;
        }

        textarea:focus { border-color: var(--primary-color); outline: none; }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 16px;
            text-align: center;
            border-left: 5px solid var(--primary-color);
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        .stat-value {
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--primary-color);
            margin-bottom: 8px;
        }

        .stat-label {
            font-size: 0.9rem;
            color: var(--text-light);
            text-transform: uppercase;
        }

        .progress-bar {
            height: 8px;
            background: #E5E7EB;
            border-radius: 4px;
            overflow: hidden;
            margin-top: 15px;
        }

        .progress-fill {
            height: 100%;
            background: var(--primary-color);
            transition: width 0.3s ease;
        }

        .reading-time {
            background: #DBEAFE;
            border-left: 5px solid #3B82F6;
            padding: 25px;
            border-radius: 16px;
            margin-top: 20px;
        }

        .reading-time h3 { color: #1E40AF; margin-bottom: 15px; }
        .reading-time p { color: var(--text-dark); line-height: 1.6; }

        .examples-section {
            background: #F8FAFC;
            padding: 25px;
            border-radius: 16px;
            margin-top: 20px;
        }

        .examples-section h3 { color: var(--secondary-color); margin-bottom: 15px; }
        .examples-section ul { margin-left: 20px; }
        .examples-section li { margin-bottom: 8px; color: var(--text-dark); line-height: 1.6; }

        @media (max-width: 768px) {
            .calc-card { padding: 30px 20px; }
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
        }
    </style>
</head>
<body>

    <?php if(file_exists('../../header.php')) { include '../../header.php'; } ?>

    <div class="calculator-container">
        <div class="header-section">
            <h1>📝 Character Counter</h1>
            <p>Count characters, words, and get detailed text statistics</p>
        </div>

        <div class="calc-card">
            <div class="input-section">
                <div class="section-title">Enter Your Text</div>
                <textarea id="textInput" placeholder="Start typing or paste your text here..." oninput="updateStats()">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</textarea>
            </div>

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-value" id="charCount">0</div>
                    <div class="stat-label">Characters</div>
                    <div class="progress-bar">
                        <div class="progress-fill" id="charProgress" style="width: 0%"></div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-value" id="wordCount">0</div>
                    <div class="stat-label">Words</div>
                    <div class="progress-bar">
                        <div class="progress-fill" id="wordProgress" style="width: 0%"></div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-value" id="sentenceCount">0</div>
                    <div class="stat-label">Sentences</div>
                    <div class="progress-bar">
                        <div class="progress-fill" id="sentenceProgress" style="width: 0%"></div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-value" id="paragraphCount">0</div>
                    <div class="stat-label">Paragraphs</div>
                    <div class="progress-bar">
                        <div class="progress-fill" id="paragraphProgress" style="width: 0%"></div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-value" id="letterCount">0</div>
                    <div class="stat-label">Letters</div>
                    <div class="progress-bar">
                        <div class="progress-fill" id="letterProgress" style="width: 0%"></div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-value" id="spaceCount">0</div>
                    <div class="stat-label">Spaces</div>
                    <div class="progress-bar">
                        <div class="progress-fill" id="spaceProgress" style="width: 0%"></div>
                    </div>
                </div>
            </div>

            <div class="reading-time">
                <h3><i class="fas fa-clock"></i> Reading Time</h3>
                <p>Estimated reading time: <strong id="readingTime">0 minutes</strong> (at 200 words per minute)</p>
            </div>

            <div class="examples-section">
                <h3><i class="fas fa-lightbulb"></i> Common Limits</h3>
                <ul>
                    <li><strong>Twitter:</strong> 280 characters</li>
                    <li><strong>Facebook:</strong> 63,206 characters</li>
                    <li><strong>LinkedIn:</strong> 3,000 characters</li>
                    <li><strong>Email Subject:</strong> 50-70 characters</li>
                    <li><strong>SEO Title:</strong> 50-60 characters</li>
                    <li><strong>SEO Description:</strong> 150-160 characters</li>
                </ul>
            </div>
        </div>
    </div>

    <?php if(file_exists('seo/schema.php')) { include 'seo/schema.php'; } ?>

    <script>
        function updateStats() {
            const text = document.getElementById('textInput').value;
            
            // Calculate character count (including spaces)
            const charCount = text.length;
            
            // Calculate word count
            const wordCount = text.trim() === '' ? 0 : text.trim().split(/\s+/).length;
            
            // Calculate sentence count
            const sentenceCount = text.split(/[.!?]+/).filter(s => s.trim().length > 0).length;
            
            // Calculate paragraph count
            const paragraphCount = text.split(/\n\s*\n/).filter(p => p.trim().length > 0).length;
            
            // Calculate letter count (only alphabetic characters)
            const letterCount = (text.match(/[a-zA-Z]/g) || []).length;
            
            // Calculate space count
            const spaceCount = (text.match(/\s/g) || []).length;
            
            // Calculate reading time (200 words per minute)
            const readingTime = Math.ceil(wordCount / 200);
            
            // Update display
            document.getElementById('charCount').textContent = charCount.toLocaleString();
            document.getElementById('wordCount').textContent = wordCount.toLocaleString();
            document.getElementById('sentenceCount').textContent = sentenceCount.toLocaleString();
            document.getElementById('paragraphCount').textContent = paragraphCount.toLocaleString();
            document.getElementById('letterCount').textContent = letterCount.toLocaleString();
            document.getElementById('spaceCount').textContent = spaceCount.toLocaleString();
            document.getElementById('readingTime').textContent = readingTime + ' minute' + (readingTime !== 1 ? 's' : '');
            
            // Update progress bars (arbitrary max values)
            document.getElementById('charProgress').style.width = Math.min(100, (charCount / 1000) * 100) + '%';
            document.getElementById('wordProgress').style.width = Math.min(100, (wordCount / 200) * 100) + '%';
            document.getElementById('sentenceProgress').style.width = Math.min(100, (sentenceCount / 50) * 100) + '%';
            document.getElementById('paragraphProgress').style.width = Math.min(100, (paragraphCount / 20) * 100) + '%';
            document.getElementById('letterProgress').style.width = Math.min(100, (letterCount / 800) * 100) + '%';
            document.getElementById('spaceProgress').style.width = Math.min(100, (spaceCount / 400) * 100) + '%';
        }

        // Update stats on page load and on input
        window.onload = updateStats;
        document.getElementById('textInput').addEventListener('input', updateStats);
    </script>

    <?php if(file_exists('../../footer.php')) { include '../../footer.php'; } ?>
</body>
</html>
