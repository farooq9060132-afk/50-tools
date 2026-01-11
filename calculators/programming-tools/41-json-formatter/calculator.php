<?php
// calculator.php
// Purpose: JSON Formatter & Validator - Beautify & Minify JSON
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php 
    if(file_exists('seo/meta.php')) { include 'seo/meta.php'; } 
    else { echo '<title>JSON Formatter</title>'; }
    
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

        .action-buttons {
            display: flex;
            gap: 15px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
        }

        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(245, 158, 11, 0.3); }

        .btn-secondary {
            background: #F1F5F9;
            color: var(--text-dark);
        }

        .btn-secondary:hover { background: #E2E8F0; }

        .editor-section {
            background: #1E293B;
            border-radius: 16px;
            overflow: hidden;
            margin-bottom: 20px;
        }

        .editor-header {
            background: #334155;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .editor-title {
            color: white;
            font-weight: 600;
        }

        .copy-btn {
            background: #475569;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.9rem;
        }

        .copy-btn:hover { background: #64748B; }

        textarea {
            width: 100%;
            min-height: 400px;
            padding: 20px;
            background: #0F172A;
            color: #10B981;
            border: none;
            font-family: 'Courier New', monospace;
            font-size: 0.95rem;
            line-height: 1.6;
            resize: vertical;
        }

        textarea:focus { outline: none; }

        .status-bar {
            background: #FEF3C7;
            border-left: 5px solid var(--primary-color);
            padding: 15px 20px;
            border-radius: 12px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .status-valid {
            border-left-color: #10B981;
            background: #D1FAE5;
        }

        .status-error {
            border-left-color: #EF4444;
            background: #FEE2E2;
        }

        .info-cards {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin-top: 20px;
        }

        .info-card {
            background: #F8FAFC;
            padding: 20px;
            border-radius: 12px;
            text-align: center;
        }

        .info-card-value {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 5px;
        }

        .info-card-label {
            font-size: 0.85rem;
            color: var(--text-light);
        }

        @media (max-width: 768px) {
            .calc-card { padding: 30px 20px; }
            .action-buttons { flex-direction: column; }
            .btn { width: 100%; }
            .info-cards { grid-template-columns: repeat(2, 1fr); }
        }
    </style>
</head>
<body>

    <?php if(file_exists('../../header.php')) { include '../../header.php'; } ?>

    <div class="calculator-container">
        <div class="header-section">
            <h1>📋 JSON Formatter</h1>
            <p>Format, validate, and beautify JSON data</p>
        </div>

        <div class="calc-card">
            <div class="action-buttons">
                <button class="btn btn-primary" onclick="formatJSON()">
                    <i class="fas fa-magic"></i> Beautify JSON
                </button>
                <button class="btn btn-primary" onclick="minifyJSON()">
                    <i class="fas fa-compress"></i> Minify JSON
                </button>
                <button class="btn btn-secondary" onclick="validateJSON()">
                    <i class="fas fa-check-circle"></i> Validate
                </button>
                <button class="btn btn-secondary" onclick="clearJSON()">
                    <i class="fas fa-eraser"></i> Clear
                </button>
            </div>

            <div class="status-bar" id="statusBar">
                <span id="statusMessage">Enter JSON to format or validate</span>
            </div>

            <div class="editor-section">
                <div class="editor-header">
                    <span class="editor-title">JSON Editor</span>
                    <button class="copy-btn" onclick="copyJSON()">
                        <i class="fas fa-copy"></i> Copy
                    </button>
                </div>
                <textarea id="jsonInput" placeholder='Enter JSON here...
Example:
{"name":"John","age":30,"city":"New York"}'></textarea>
            </div>

            <div class="info-cards">
                <div class="info-card">
                    <div class="info-card-value" id="charCount">0</div>
                    <div class="info-card-label">Characters</div>
                </div>
                <div class="info-card">
                    <div class="info-card-value" id="lineCount">0</div>
                    <div class="info-card-label">Lines</div>
                </div>
                <div class="info-card">
                    <div class="info-card-value" id="sizeCount">0</div>
                    <div class="info-card-label">Size (bytes)</div>
                </div>
                <div class="info-card">
                    <div class="info-card-value" id="objectCount">0</div>
                    <div class="info-card-label">Objects</div>
                </div>
            </div>
        </div>
    </div>

    <?php if(file_exists('seo/schema.php')) { include 'seo/schema.php'; } ?>

    <script>
        const input = document.getElementById('jsonInput');
        
        input.addEventListener('input', updateStats);

        function formatJSON() {
            const input = document.getElementById('jsonInput');
            const statusBar = document.getElementById('statusBar');
            const statusMessage = document.getElementById('statusMessage');

            try {
                const parsed = JSON.parse(input.value);
                input.value = JSON.stringify(parsed, null, 2);
                
                statusBar.className = 'status-bar status-valid';
                statusMessage.innerHTML = '<i class="fas fa-check-circle"></i> Valid JSON - Formatted successfully!';
                
                updateStats();
            } catch (error) {
                statusBar.className = 'status-bar status-error';
                statusMessage.innerHTML = '<i class="fas fa-times-circle"></i> Error: ' + error.message;
            }
        }

        function minifyJSON() {
            const input = document.getElementById('jsonInput');
            const statusBar = document.getElementById('statusBar');
            const statusMessage = document.getElementById('statusMessage');

            try {
                const parsed = JSON.parse(input.value);
                input.value = JSON.stringify(parsed);
                
                statusBar.className = 'status-bar status-valid';
                statusMessage.innerHTML = '<i class="fas fa-check-circle"></i> Valid JSON - Minified successfully!';
                
                updateStats();
            } catch (error) {
                statusBar.className = 'status-bar status-error';
                statusMessage.innerHTML = '<i class="fas fa-times-circle"></i> Error: ' + error.message;
            }
        }

        function validateJSON() {
            const input = document.getElementById('jsonInput');
            const statusBar = document.getElementById('statusBar');
            const statusMessage = document.getElementById('statusMessage');

            try {
                JSON.parse(input.value);
                statusBar.className = 'status-bar status-valid';
                statusMessage.innerHTML = '<i class="fas fa-check-circle"></i> Valid JSON!';
            } catch (error) {
                statusBar.className = 'status-bar status-error';
                statusMessage.innerHTML = '<i class="fas fa-times-circle"></i> Invalid JSON: ' + error.message;
            }
        }

        function clearJSON() {
            document.getElementById('jsonInput').value = '';
            document.getElementById('statusBar').className = 'status-bar';
            document.getElementById('statusMessage').textContent = 'Enter JSON to format or validate';
            updateStats();
        }

        function copyJSON() {
            const input = document.getElementById('jsonInput');
            input.select();
            navigator.clipboard.writeText(input.value).then(() => {
                const btn = event.target.closest('.copy-btn');
                const originalHTML = btn.innerHTML;
                btn.innerHTML = '<i class="fas fa-check"></i> Copied!';
                setTimeout(() => {
                    btn.innerHTML = originalHTML;
                }, 2000);
            });
        }

        function updateStats() {
            const text = document.getElementById('jsonInput').value;
            
            document.getElementById('charCount').textContent = text.length.toLocaleString();
            document.getElementById('lineCount').textContent = (text.split('\n').length).toLocaleString();
            document.getElementById('sizeCount').textContent = new Blob([text]).size.toLocaleString();
            
            try {
                const parsed = JSON.parse(text);
                const objectCount = JSON.stringify(parsed).split('{').length - 1;
                document.getElementById('objectCount').textContent = objectCount;
            } catch (e) {
                document.getElementById('objectCount').textContent = '0';
            }
        }

        // Set example JSON
        window.onload = function() {
            const example = {
                "name": "John Doe",
                "age": 30,
                "email": "john@example.com",
                "address": {
                    "street": "123 Main St",
                    "city": "New York",
                    "country": "USA"
                },
                "hobbies": ["reading", "gaming", "coding"]
            };
            document.getElementById('jsonInput').value = JSON.stringify(example, null, 2);
            updateStats();
        };
    </script>

    <?php if(file_exists('../../footer.php')) { include '../../footer.php'; } ?>
</body>
</html>
