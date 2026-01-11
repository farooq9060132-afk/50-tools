<?php
// calculator.php
// Purpose: Regex Tester - Test Regular Expressions Online
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php 
    if(file_exists('seo/meta.php')) { include 'seo/meta.php'; } 
    else { echo '<title>Regex Tester</title>'; }
    
    if(file_exists('seo/og-tags.php')) { include 'seo/og-tags.php'; }
    ?>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root {
            --primary-color: #10B981;
            --secondary-color: #059669;
            --bg-gradient: linear-gradient(135deg, #ECFDF5 0%, #D1FAE5 100%);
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
            box-shadow: 0 20px 60px rgba(16, 185, 129, 0.15);
        }

        .input-section {
            background: linear-gradient(135deg, #F0FDF4, #DCFCE7);
            padding: 30px;
            border-radius: 20px;
            border: 2px solid #BBF7D0;
            margin-bottom: 25px;
        }

        .section-title { color: var(--secondary-color); font-size: 1.2rem; font-weight: 700; margin-bottom: 20px; }
        
        input[type="text"], textarea {
            width: 100%;
            padding: 15px;
            border: 2px solid #BBF7D0;
            border-radius: 12px;
            font-size: 1rem;
            font-family: 'Courier New', monospace;
        }

        input:focus, textarea:focus { border-color: var(--primary-color); outline: none; }

        textarea { min-height: 150px; resize: vertical; }

        .flags-section {
            display: flex;
            gap: 15px;
            margin-top: 15px;
            flex-wrap: wrap;
        }

        .flag-checkbox {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 15px;
            background: white;
            border: 2px solid #BBF7D0;
            border-radius: 10px;
            cursor: pointer;
        }

        .flag-checkbox input { cursor: pointer; }

        .results-section {
            background: #F8FAFC;
            padding: 30px;
            border-radius: 16px;
            margin-bottom: 20px;
        }

        .match-display {
            background: #1E293B;
            color: white;
            padding: 20px;
            border-radius: 12px;
            font-family: 'Courier New', monospace;
            line-height: 1.8;
            white-space: pre-wrap;
            word-wrap: break-word;
            margin-top: 15px;
        }

        .match-highlight {
            background: #10B981;
            color: white;
            padding: 2px 4px;
            border-radius: 3px;
            font-weight: 700;
        }

        .info-cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin-bottom: 20px;
        }

        .info-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            border-left: 5px solid var(--primary-color);
        }

        .info-card-title { font-size: 0.85rem; color: var(--text-light); margin-bottom: 8px; }
        .info-card-value { font-size: 1.8rem; font-weight: 700; color: var(--text-dark); }

        .common-patterns {
            background: #DBEAFE;
            border-left: 5px solid #3B82F6;
            padding: 25px;
            border-radius: 16px;
            margin-top: 20px;
        }

        .common-patterns h3 { color: #1E40AF; margin-bottom: 15px; }

        .pattern-btn {
            display: inline-block;
            margin: 5px;
            padding: 8px 15px;
            background: white;
            border: 2px solid #BFDBFE;
            border-radius: 8px;
            cursor: pointer;
            font-size: 0.9rem;
        }

        .pattern-btn:hover { background: #EFF6FF; border-color: #3B82F6; }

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
            <h1>🔍 Regex Tester</h1>
            <p>Test and validate regular expressions in real-time</p>
        </div>

        <div class="calc-card">
            <div class="input-section">
                <div class="section-title">Regular Expression</div>
                <input type="text" id="regexInput" placeholder="Enter your regex pattern..." value="\\w+" oninput="testRegex()">
                
                <div class="flags-section">
                    <label class="flag-checkbox">
                        <input type="checkbox" id="flagG" checked onchange="testRegex()">
                        <span>g (global)</span>
                    </label>
                    <label class="flag-checkbox">
                        <input type="checkbox" id="flagI" onchange="testRegex()">
                        <span>i (case insensitive)</span>
                    </label>
                    <label class="flag-checkbox">
                        <input type="checkbox" id="flagM" onchange="testRegex()">
                        <span>m (multiline)</span>
                    </label>
                </div>
            </div>

            <div class="input-section">
                <div class="section-title">Test String</div>
                <textarea id="testString" placeholder="Enter text to test against the regex..." oninput="testRegex()">Hello World! This is a test string with numbers 123 and special chars @#$.</textarea>
            </div>

            <div class="info-cards">
                <div class="info-card">
                    <div class="info-card-title">Total Matches</div>
                    <div class="info-card-value" id="matchCount">0</div>
                </div>
                <div class="info-card">
                    <div class="info-card-title">Pattern Valid</div>
                    <div class="info-card-value" id="validStatus">Yes</div>
                </div>
                <div class="info-card">
                    <div class="info-card-title">First Match</div>
                    <div class="info-card-value" id="firstMatch" style="font-size: 1.2rem;">-</div>
                </div>
            </div>

            <div class="results-section">
                <div class="section-title">Highlighted Matches</div>
                <div class="match-display" id="matchDisplay">Enter a regex pattern to see matches highlighted</div>
            </div>

            <div class="common-patterns">
                <h3>💡 Common Regex Patterns</h3>
                <button class="pattern-btn" onclick="setPattern('^[a-zA-Z0-9]+$', 'Alphanumeric')">Alphanumeric</button>
                <button class="pattern-btn" onclick="setPattern('^[\\w\\.-]+@[a-zA-Z\\d\\.-]+\\.[a-zA-Z]{2,}$', 'Email')">Email</button>
                <button class="pattern-btn" onclick="setPattern('^https?:\\/\\/(www\\.)?[-a-zA-Z0-9@:%._\\+~#=]{1,256}\\.[a-zA-Z0-9()]{1,6}\\b', 'URL')">URL</button>
                <button class="pattern-btn" onclick="setPattern('^\\d{3}-\\d{3}-\\d{4}$', 'Phone')">Phone (US)</button>
                <button class="pattern-btn" onclick="setPattern('^(?=.*[a-z])(?=.*[A-Z])(?=.*\\d)[a-zA-Z\\d]{8,}$', 'Strong Password')">Strong Password</button>
                <button class="pattern-btn" onclick="setPattern('^\\d{4}-\\d{2}-\\d{2}$', 'Date')">Date (YYYY-MM-DD)</button>
                <button class="pattern-btn" onclick="setPattern('^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$', 'Hex Color')">Hex Color</button>
                <button class="pattern-btn" onclick="setPattern('^((25[0-5]|(2[0-4]|1\\d|[1-9]|)\\d)\\.?\\b){4}$', 'IP Address')">IP Address</button>
            </div>
        </div>
    </div>

    <?php if(file_exists('seo/schema.php')) { include 'seo/schema.php'; } ?>

    <script>
        function testRegex() {
            const regexInput = document.getElementById('regexInput').value;
            const testString = document.getElementById('testString').value;
            const flagG = document.getElementById('flagG').checked;
            const flagI = document.getElementById('flagI').checked;
            const flagM = document.getElementById('flagM').checked;

            let flags = '';
            if (flagG) flags += 'g';
            if (flagI) flags += 'i';
            if (flagM) flags += 'm';

            try {
                const regex = new RegExp(regexInput, flags);
                const matches = testString.match(regex);

                // Update match count
                const matchCount = matches ? matches.length : 0;
                document.getElementById('matchCount').textContent = matchCount;
                document.getElementById('validStatus').textContent = 'Yes';
                document.getElementById('validStatus').style.color = '#10B981';

                // Update first match
                if (matches && matches.length > 0) {
                    document.getElementById('firstMatch').textContent = matches[0].substring(0, 20) + (matches[0].length > 20 ? '...' : '');
                } else {
                    document.getElementById('firstMatch').textContent = '-';
                }

                // Highlight matches
                let highlightedText = testString;
                if (matches && matches.length > 0) {
                    const sortedMatches = [...new Set(matches)].sort((a, b) => b.length - a.length);
                    sortedMatches.forEach(match => {
                        const escapedMatch = match.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
                        highlightedText = highlightedText.replace(new RegExp(escapedMatch, flags), 
                            '<span class="match-highlight">' + match + '</span>');
                    });
                }

                document.getElementById('matchDisplay').innerHTML = highlightedText || 'No matches found';

            } catch (error) {
                document.getElementById('matchCount').textContent = '0';
                document.getElementById('validStatus').textContent = 'No';
                document.getElementById('validStatus').style.color = '#EF4444';
                document.getElementById('firstMatch').textContent = '-';
                document.getElementById('matchDisplay').textContent = 'Invalid regex pattern: ' + error.message;
            }
        }

        function setPattern(pattern, name) {
            document.getElementById('regexInput').value = pattern;
            
            // Set example test strings
            const examples = {
                'Alphanumeric': 'abc123 test456 hello',
                'Email': 'user@example.com test@domain.org invalid.email',
                'URL': 'https://www.example.com http://test.com invalid-url',
                'Phone': '123-456-7890 555-123-4567 invalid',
                'Strong Password': 'Pass123 weakpass StrongPass123',
                'Date': '2025-12-26 2024-01-01 invalid-date',
                'Hex Color': '#FF5733 #FFF #GGGGGG invalid',
                'IP Address': '192.168.1.1 10.0.0.1 999.999.999.999'
            };
            
            if (examples[name]) {
                document.getElementById('testString').value = examples[name];
            }
            
            testRegex();
        }

        window.onload = testRegex;
    </script>

    <?php if(file_exists('../../footer.php')) { include '../../footer.php'; } ?>
</body>
</html>
