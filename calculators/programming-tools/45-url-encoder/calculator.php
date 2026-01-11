<?php
// calculator.php
// Purpose: URL Encoder & Decoder - Encode URLs Online
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php 
    if(file_exists('seo/meta.php')) { include 'seo/meta.php'; } 
    else { echo '<title>URL Encoder</title>'; }
    
    if(file_exists('seo/og-tags.php')) { include 'seo/og-tags.php'; }
    ?>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root {
            --primary-color: #14B8A6;
            --secondary-color: #0D9488;
            --bg-gradient: linear-gradient(135deg, #F0FDFA 0%, #CCFBF1 100%);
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
        
        .calculator-container { max-width: 1000px; margin: 40px auto; }
        
        .header-section { text-align: center; margin-bottom: 40px; }
        .header-section h1 { color: var(--text-dark); margin: 15px 0; font-weight: 800; font-size: 2.5rem; }
        .header-section p { color: var(--text-light); font-size: 1.1rem; }

        .calc-card {
            background: white;
            padding: 50px;
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(20, 184, 166, 0.15);
        }

        .tab-buttons {
            display: flex;
            gap: 15px;
            margin-bottom: 30px;
        }

        .tab-btn {
            flex: 1;
            padding: 15px;
            border: 2px solid #99F6E4;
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

        .input-section {
            background: linear-gradient(135deg, #F0FDFA, #CCFBF1);
            padding: 35px;
            border-radius: 20px;
            border: 2px solid #99F6E4;
            margin-bottom: 25px;
        }

        .section-title { color: var(--secondary-color); font-size: 1.2rem; font-weight: 700; margin-bottom: 20px; }
        
        textarea {
            width: 100%;
            min-height: 150px;
            padding: 20px;
            border: 2px solid #99F6E4;
            border-radius: 12px;
            font-size: 1rem;
            font-family: 'Courier New', monospace;
            resize: vertical;
        }

        textarea:focus { border-color: var(--primary-color); outline: none; }

        .action-buttons {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }

        .btn {
            flex: 1;
            padding: 15px;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
        }

        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(20, 184, 166, 0.3); }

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

        .info-box {
            background: #DBEAFE;
            border-left: 5px solid #3B82F6;
            padding: 20px;
            border-radius: 12px;
            margin-top: 25px;
        }

        .info-box h3 { color: #1E40AF; margin-bottom: 12px; }
        .info-box p { color: var(--text-dark); line-height: 1.6; margin-bottom: 10px; }

        @media (max-width: 768px) {
            .calc-card { padding: 30px 20px; }
            .tab-buttons { flex-direction: column; }
            .action-buttons { flex-direction: column; }
        }
    </style>
</head>
<body>

    <?php if(file_exists('../../header.php')) { include '../../header.php'; } ?>

    <div class="calculator-container">
        <div class="header-section">
            <h1>🔗 URL Encoder & Decoder</h1>
            <p>Encode and decode URLs for safe transmission</p>
        </div>

        <div class="calc-card">
            <div class="tab-buttons">
                <button class="tab-btn active" onclick="switchMode('encode')">
                    <i class="fas fa-lock"></i> Encode
                </button>
                <button class="tab-btn" onclick="switchMode('decode')">
                    <i class="fas fa-unlock"></i> Decode
                </button>
            </div>

            <div class="input-section">
                <div class="section-title" id="inputTitle">Text to Encode</div>
                <textarea id="inputText" placeholder="Enter URL or text to encode...">https://example.com/search?q=hello world&filter=new</textarea>
                
                <div class="action-buttons">
                    <button class="btn btn-primary" onclick="processURL()" id="actionBtn">
                        <i class="fas fa-exchange-alt"></i> Encode URL
                    </button>
                    <button class="btn btn-secondary" onclick="copyResult()">
                        <i class="fas fa-copy"></i> Copy Result
                    </button>
                    <button class="btn btn-secondary" onclick="clearAll()">
                        <i class="fas fa-eraser"></i> Clear
                    </button>
                </div>
            </div>

            <div class="output-section">
                <div class="section-title">Result</div>
                <textarea id="outputText" readonly placeholder="Result will appear here..."></textarea>
            </div>

            <div class="info-box">
                <h3>💡 About URL Encoding</h3>
                <p><strong>URL Encoding</strong> (also called percent-encoding) converts special characters into a format that can be transmitted over the Internet.</p>
                <p><strong>Why encode URLs?</strong> URLs can only contain certain characters from the ASCII set. Other characters must be encoded using the % symbol followed by hexadecimal values.</p>
                <p><strong>Common encodings:</strong> Space → %20, @ → %40, # → %23, & → %26, = → %3D</p>
            </div>
        </div>
    </div>

    <?php if(file_exists('seo/schema.php')) { include 'seo/schema.php'; } ?>

    <script>
        let currentMode = 'encode';

        function switchMode(mode) {
            currentMode = mode;
            
            document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
            event.target.closest('.tab-btn').classList.add('active');
            
            if (mode === 'encode') {
                document.getElementById('inputTitle').textContent = 'Text to Encode';
                document.getElementById('actionBtn').innerHTML = '<i class="fas fa-exchange-alt"></i> Encode URL';
                document.getElementById('inputText').placeholder = 'Enter URL or text to encode...';
            } else {
                document.getElementById('inputTitle').textContent = 'Text to Decode';
                document.getElementById('actionBtn').innerHTML = '<i class="fas fa-exchange-alt"></i> Decode URL';
                document.getElementById('inputText').placeholder = 'Enter encoded URL to decode...';
            }
            
            document.getElementById('outputText').value = '';
        }

        function processURL() {
            const input = document.getElementById('inputText').value;
            
            if (!input.trim()) {
                alert('Please enter some text');
                return;
            }

            try {
                let result;
                if (currentMode === 'encode') {
                    result = encodeURIComponent(input);
                } else {
                    result = decodeURIComponent(input);
                }
                
                document.getElementById('outputText').value = result;
            } catch (error) {
                alert('Error: ' + error.message);
            }
        }

        function copyResult() {
            const output = document.getElementById('outputText');
            if (!output.value) {
                alert('No result to copy');
                return;
            }
            
            output.select();
            navigator.clipboard.writeText(output.value).then(() => {
                const btn = event.target.closest('.btn');
                const originalHTML = btn.innerHTML;
                btn.innerHTML = '<i class="fas fa-check"></i> Copied!';
                setTimeout(() => {
                    btn.innerHTML = originalHTML;
                }, 2000);
            });
        }

        function clearAll() {
            document.getElementById('inputText').value = '';
            document.getElementById('outputText').value = '';
        }

        // Auto-process on load
        window.onload = processURL;
    </script>

    <?php if(file_exists('../../footer.php')) { include '../../footer.php'; } ?>
</body>
</html>
