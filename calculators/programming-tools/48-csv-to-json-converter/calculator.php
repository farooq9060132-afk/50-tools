<?php
// calculator.php
// Purpose: CSV to JSON Converter - Convert CSV Files to JSON
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php 
    if(file_exists('seo/meta.php')) { include 'seo/meta.php'; } 
    else { echo '<title>CSV to JSON Converter</title>'; }
    
    if(file_exists('seo/og-tags.php')) { include 'seo/og-tags.php'; }
    ?>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root {
            --primary-color: #3B82F6;
            --secondary-color: #2563EB;
            --bg-gradient: linear-gradient(135deg, #EFF6FF 0%, #DBEAFE 100%);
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
            box-shadow: 0 20px 60px rgba(59, 130, 246, 0.15);
        }

        .input-section {
            background: linear-gradient(135deg, #EFF6FF, #DBEAFE);
            padding: 35px;
            border-radius: 20px;
            border: 2px solid #BFDBFE;
            margin-bottom: 30px;
        }

        .section-title { color: var(--secondary-color); font-size: 1.3rem; font-weight: 700; margin-bottom: 20px; }
        
        textarea {
            width: 100%;
            min-height: 200px;
            padding: 20px;
            border: 2px solid #BFDBFE;
            border-radius: 12px;
            font-size: 0.9rem;
            font-family: 'Courier New', monospace;
            resize: vertical;
        }

        textarea:focus { border-color: var(--primary-color); outline: none; }

        .options-section {
            background: #F8FAFC;
            padding: 25px;
            border-radius: 16px;
            margin-bottom: 25px;
        }

        .option-row {
            display: flex;
            gap: 20px;
            margin-bottom: 15px;
            flex-wrap: wrap;
        }

        .option-group {
            flex: 1;
            min-width: 200px;
        }

        .option-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            color: var(--text-dark);
        }

        input, select {
            width: 100%;
            padding: 12px;
            border: 2px solid #E2E8F0;
            border-radius: 8px;
            font-size: 1rem;
        }

        input:focus, select:focus { border-color: var(--primary-color); outline: none; }

        .action-buttons {
            display: flex;
            gap: 15px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 15px 25px;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            flex: 1;
        }

        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(59, 130, 246, 0.3); }

        .btn-secondary {
            background: #F1F5F9;
            color: var(--text-dark);
        }

        .btn-secondary:hover { background: #E2E8F0; }

        .output-section {
            background: #F8FAFC;
            padding: 30px;
            border-radius: 16px;
        }

        .json-display {
            background: #1E293B;
            color: #10B981;
            padding: 20px;
            border-radius: 12px;
            font-family: 'Courier New', monospace;
            font-size: 0.9rem;
            line-height: 1.6;
            white-space: pre-wrap;
            overflow-x: auto;
            max-height: 400px;
            overflow-y: auto;
        }

        .info-section {
            background: #DBEAFE;
            border-left: 5px solid #3B82F6;
            padding: 25px;
            border-radius: 16px;
            margin-top: 25px;
        }

        .info-section h3 { color: #1E40AF; margin-bottom: 15px; }
        .info-section ul { margin-left: 20px; }
        .info-section li { color: var(--text-dark); margin-bottom: 10px; line-height: 1.6; }

        @media (max-width: 768px) {
            .calc-card { padding: 30px 20px; }
            .action-buttons { flex-direction: column; }
            .btn { width: 100%; }
            .option-row { flex-direction: column; }
        }
    </style>
</head>
<body>

    <?php if(file_exists('../../header.php')) { include '../../header.php'; } ?>

    <div class="calculator-container">
        <div class="header-section">
            <h1>📊 CSV to JSON Converter</h1>
            <p>Convert CSV data to JSON format instantly</p>
        </div>

        <div class="calc-card">
            <div class="input-section">
                <div class="section-title">CSV Input</div>
                <textarea id="csvInput" placeholder="Paste your CSV data here...">Name,Age,Email,City
John Doe,30,john@example.com,New York
Jane Smith,25,jane@example.com,Los Angeles
Bob Johnson,35,bob@example.com,Chicago</textarea>
            </div>

            <div class="options-section">
                <div class="option-row">
                    <div class="option-group">
                        <label>Delimiter</label>
                        <select id="delimiter">
                            <option value=",">Comma (,)</option>
                            <option value=";">Semicolon (;)</option>
                            <option value="\t">Tab</option>
                            <option value="|">Pipe (|)</option>
                        </select>
                    </div>
                    <div class="option-group">
                        <label>First Row</label>
                        <select id="firstRow">
                            <option value="header">Contains Headers</option>
                            <option value="data">Contains Data</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="action-buttons">
                <button class="btn btn-primary" onclick="convertCSV()">
                    <i class="fas fa-exchange-alt"></i> Convert to JSON
                </button>
                <button class="btn btn-secondary" onclick="copyJSON()">
                    <i class="fas fa-copy"></i> Copy JSON
                </button>
                <button class="btn btn-secondary" onclick="downloadJSON()">
                    <i class="fas fa-download"></i> Download JSON
                </button>
                <button class="btn btn-secondary" onclick="clearAll()">
                    <i class="fas fa-eraser"></i> Clear
                </button>
            </div>

            <div class="output-section">
                <div class="section-title">JSON Output</div>
                <div class="json-display" id="jsonOutput">Click "Convert to JSON" to see the result</div>
            </div>

            <div class="info-section">
                <h3>💡 CSV to JSON Guide</h3>
                <ul>
                    <li><strong>Headers:</strong> If your first row contains column names, select "Contains Headers"</li>
                    <li><strong>Delimiters:</strong> Common delimiters are comma, semicolon, or tab</li>
                    <li><strong>Quoted Fields:</strong> Fields with commas or special characters should be quoted</li>
                    <li><strong>Example:</strong> name,age,city → [{"name":"John","age":30,"city":"NYC"}]</li>
                    <li><strong>Valid CSV:</strong> Ensure consistent delimiters and proper quoting</li>
                </ul>
            </div>
        </div>
    </div>

    <?php if(file_exists('seo/schema.php')) { include 'seo/schema.php'; } ?>

    <script>
        function convertCSV() {
            const csvText = document.getElementById('csvInput').value.trim();
            const delimiter = document.getElementById('delimiter').value;
            const firstRowIsHeader = document.getElementById('firstRow').value === 'header';

            if (!csvText) {
                alert('Please enter CSV data');
                return;
            }

            try {
                const lines = csvText.split(/\r?\n/).filter(line => line.trim() !== '');
                
                if (lines.length === 0) {
                    document.getElementById('jsonOutput').textContent = '[]';
                    return;
                }

                let headers = [];
                let startIndex = 0;

                if (firstRowIsHeader) {
                    headers = parseCSVLine(lines[0], delimiter);
                    startIndex = 1;
                } else {
                    // Generate generic headers
                    const firstLine = parseCSVLine(lines[0], delimiter);
                    for (let i = 0; i < firstLine.length; i++) {
                        headers.push('field' + i);
                    }
                }

                const result = [];
                for (let i = startIndex; i < lines.length; i++) {
                    const values = parseCSVLine(lines[i], delimiter);
                    const obj = {};
                    
                    for (let j = 0; j < headers.length; j++) {
                        obj[headers[j]] = values[j] || '';
                    }
                    
                    result.push(obj);
                }

                const jsonOutput = JSON.stringify(result, null, 2);
                document.getElementById('jsonOutput').textContent = jsonOutput;

            } catch (error) {
                document.getElementById('jsonOutput').textContent = 'Error: ' + error.message;
            }
        }

        function parseCSVLine(line, delimiter) {
            const result = [];
            let current = '';
            let inQuotes = false;
            
            for (let i = 0; i < line.length; i++) {
                const char = line[i];
                
                if (char === '"') {
                    if (inQuotes && i + 1 < line.length && line[i + 1] === '"') {
                        // Double quotes inside quoted field
                        current += '"';
                        i++; // Skip next quote
                    } else {
                        // Toggle quote state
                        inQuotes = !inQuotes;
                    }
                } else if (char === delimiter && !inQuotes) {
                    result.push(current.trim());
                    current = '';
                } else {
                    current += char;
                }
            }
            
            result.push(current.trim());
            return result;
        }

        function copyJSON() {
            const jsonOutput = document.getElementById('jsonOutput').textContent;
            
            navigator.clipboard.writeText(jsonOutput).then(() => {
                const btn = event.target.closest('.btn');
                const originalHTML = btn.innerHTML;
                btn.innerHTML = '<i class="fas fa-check"></i> Copied!';
                setTimeout(() => {
                    btn.innerHTML = originalHTML;
                }, 2000);
            });
        }

        function downloadJSON() {
            const jsonOutput = document.getElementById('jsonOutput').textContent;
            const blob = new Blob([jsonOutput], { type: 'application/json' });
            const url = URL.createObjectURL(blob);
            
            const a = document.createElement('a');
            a.href = url;
            a.download = 'converted.json';
            document.body.appendChild(a);
            a.click();
            
            // Clean up
            setTimeout(() => {
                document.body.removeChild(a);
                URL.revokeObjectURL(url);
            }, 100);
        }

        function clearAll() {
            document.getElementById('csvInput').value = '';
            document.getElementById('jsonOutput').textContent = 'Click "Convert to JSON" to see the result';
        }

        // Auto-convert on load with example
        window.onload = convertCSV;
    </script>

    <?php if(file_exists('../../footer.php')) { include '../../footer.php'; } ?>
</body>
</html>
