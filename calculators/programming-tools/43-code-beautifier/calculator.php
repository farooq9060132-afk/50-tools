<?php
// calculator.php
// Purpose: Code Beautifier - Format HTML, CSS, JavaScript
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php 
    if(file_exists('seo/meta.php')) { include 'seo/meta.php'; } 
    else { echo '<title>Code Beautifier</title>'; }
    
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

        .tab-buttons {
            display: flex;
            gap: 10px;
            margin-bottom: 25px;
        }

        .tab-btn {
            flex: 1;
            padding: 15px;
            border: 2px solid #BFDBFE;
            background: white;
            border-radius: 12px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .tab-btn.active {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            border-color: var(--secondary-color);
        }

        .action-buttons {
            display: flex;
            gap: 15px;
            margin-bottom: 25px;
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

        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(59, 130, 246, 0.3); }

        .btn-secondary {
            background: #F1F5F9;
            color: var(--text-dark);
        }

        .btn-secondary:hover { background: #E2E8F0; }

        .editor-section {
            background: #1E293B;
            border-radius: 16px;
            overflow: hidden;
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
        }

        .copy-btn:hover { background: #64748B; }

        textarea {
            width: 100%;
            min-height: 450px;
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

        .options-section {
            background: #F8FAFC;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 20px;
        }

        .option-row {
            display: flex;
            gap: 20px;
            align-items: center;
            margin-bottom: 15px;
        }

        .option-row label {
            font-weight: 600;
            color: var(--text-dark);
            min-width: 120px;
        }

        .option-row input, .option-row select {
            flex: 1;
            padding: 10px;
            border: 2px solid #E2E8F0;
            border-radius: 8px;
        }

        .info-bar {
            background: #DBEAFE;
            border-left: 5px solid var(--primary-color);
            padding: 15px 20px;
            border-radius: 12px;
            margin-top: 20px;
            display: flex;
            justify-content: space-between;
        }

        @media (max-width: 768px) {
            .calc-card { padding: 30px 20px; }
            .tab-buttons { flex-direction: column; }
            .action-buttons { flex-direction: column; }
            .btn { width: 100%; }
        }
    </style>
</head>
<body>

    <?php if(file_exists('../../header.php')) { include '../../header.php'; } ?>

    <div class="calculator-container">
        <div class="header-section">
            <h1>💻 Code Beautifier</h1>
            <p>Format and beautify HTML, CSS, and JavaScript code</p>
        </div>

        <div class="calc-card">
            <div class="tab-buttons">
                <button class="tab-btn active" onclick="switchLanguage('html')">HTML</button>
                <button class="tab-btn" onclick="switchLanguage('css')">CSS</button>
                <button class="tab-btn" onclick="switchLanguage('javascript')">JavaScript</button>
            </div>

            <div class="action-buttons">
                <button class="btn btn-primary" onclick="beautifyCode()">
                    <i class="fas fa-magic"></i> Beautify Code
                </button>
                <button class="btn btn-primary" onclick="minifyCode()">
                    <i class="fas fa-compress"></i> Minify Code
                </button>
                <button class="btn btn-secondary" onclick="clearCode()">
                    <i class="fas fa-eraser"></i> Clear
                </button>
            </div>

            <div class="options-section">
                <div class="option-row">
                    <label>Indent Size:</label>
                    <select id="indentSize">
                        <option value="2" selected>2 spaces</option>
                        <option value="4">4 spaces</option>
                        <option value="tab">Tab</option>
                    </select>
                </div>
            </div>

            <div class="editor-section">
                <div class="editor-header">
                    <span class="editor-title" id="editorTitle">HTML Editor</span>
                    <button class="copy-btn" onclick="copyCode()">
                        <i class="fas fa-copy"></i> Copy
                    </button>
                </div>
                <textarea id="codeInput" placeholder="Paste your code here..."></textarea>
            </div>

            <div class="info-bar">
                <span>Lines: <strong id="lineCount">0</strong></span>
                <span>Characters: <strong id="charCount">0</strong></span>
                <span>Size: <strong id="sizeCount">0</strong> bytes</span>
            </div>
        </div>
    </div>

    <?php if(file_exists('seo/schema.php')) { include 'seo/schema.php'; } ?>

    <script>
        let currentLanguage = 'html';
        const input = document.getElementById('codeInput');

        input.addEventListener('input', updateStats);

        function switchLanguage(lang) {
            currentLanguage = lang;
            
            document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
            event.target.classList.add('active');
            
            document.getElementById('editorTitle').textContent = lang.toUpperCase() + ' Editor';
            
            // Set example code
            const examples = {
                'html': '<div class="container"><h1>Hello World</h1><p>This is a paragraph.</p></div>',
                'css': 'body{margin:0;padding:0;font-family:Arial,sans-serif;}.container{max-width:1200px;margin:0 auto;}',
                'javascript': 'function hello(){console.log("Hello World");const x=10;if(x>5){return true;}return false;}'
            };
            
            input.value = examples[lang];
            updateStats();
        }

        function beautifyCode() {
            const code = input.value;
            const indentSize = document.getElementById('indentSize').value;
            const indent = indentSize === 'tab' ? '\t' : ' '.repeat(parseInt(indentSize));

            try {
                let beautified = '';
                
                if (currentLanguage === 'html') {
                    beautified = beautifyHTML(code, indent);
                } else if (currentLanguage === 'css') {
                    beautified = beautifyCSS(code, indent);
                } else {
                    beautified = beautifyJS(code, indent);
                }
                
                input.value = beautified;
                updateStats();
            } catch (e) {
                alert('Error beautifying code: ' + e.message);
            }
        }

        function beautifyHTML(html, indent) {
            let formatted = '';
            let level = 0;
            const tags = html.match(/<[^>]+>/g) || [];
            
            html = html.replace(/>\s+</g, '><');
            
            const parts = html.split(/(<[^>]+>)/);
            
            parts.forEach(part => {
                if (part.startsWith('</')) {
                    level--;
                    formatted += '\n' + indent.repeat(Math.max(0, level)) + part;
                } else if (part.startsWith('<') && !part.startsWith('<!')) {
                    formatted += '\n' + indent.repeat(level) + part;
                    if (!part.endsWith('/>') && !part.match(/<(br|hr|img|input|meta|link)/i)) {
                        level++;
                    }
                } else if (part.trim()) {
                    formatted += '\n' + indent.repeat(level) + part.trim();
                }
            });
            
            return formatted.trim();
        }

        function beautifyCSS(css, indent) {
            css = css.replace(/\s*{\s*/g, ' {\n' + indent);
            css = css.replace(/;\s*/g, ';\n' + indent);
            css = css.replace(/\s*}\s*/g, '\n}\n\n');
            return css.trim();
        }

        function beautifyJS(js, indent) {
            let formatted = '';
            let level = 0;
            
            js = js.replace(/\s*{\s*/g, ' {\n');
            js = js.replace(/;\s*/g, ';\n');
            js = js.replace(/\s*}\s*/g, '\n}\n');
            
            const lines = js.split('\n');
            
            lines.forEach(line => {
                line = line.trim();
                if (line.includes('}')) level--;
                formatted += indent.repeat(Math.max(0, level)) + line + '\n';
                if (line.includes('{')) level++;
            });
            
            return formatted.trim();
        }

        function minifyCode() {
            let code = input.value;
            
            code = code.replace(/\s+/g, ' ');
            code = code.replace(/>\s+</g, '><');
            code = code.replace(/;\s+/g, ';');
            code = code.replace(/{\s+/g, '{');
            code = code.replace(/\s+}/g, '}');
            
            input.value = code.trim();
            updateStats();
        }

        function clearCode() {
            input.value = '';
            updateStats();
        }

        function copyCode() {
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
            const text = input.value;
            document.getElementById('lineCount').textContent = (text.split('\n').length).toLocaleString();
            document.getElementById('charCount').textContent = text.length.toLocaleString();
            document.getElementById('sizeCount').textContent = new Blob([text]).size.toLocaleString();
        }

        window.onload = function() {
            switchLanguage('html');
        };
    </script>

    <?php if(file_exists('../../footer.php')) { include '../../footer.php'; } ?>
</body>
</html>
