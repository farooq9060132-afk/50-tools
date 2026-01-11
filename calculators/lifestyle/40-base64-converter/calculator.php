<?php
// calculator.php
// Purpose: Base64 Encoder & Decoder Tool
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php 
    if(file_exists('seo/meta.php')) { include 'seo/meta.php'; } 
    else { echo '<title>Base64 Converter</title>'; }
    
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
            gap: 15px;
            margin-bottom: 30px;
            justify-content: center;
        }

        .tab-btn {
            padding: 15px 40px;
            border: 2px solid #BFDBFE;
            background: white;
            border-radius: 12px;
            cursor: pointer;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            color: var(--text-dark);
        }

        .tab-btn.active {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            border-color: var(--secondary-color);
        }

        .tab-content { display: none; }
        .tab-content.active { display: block; }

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
            min-height: 150px;
            padding: 20px;
            border: 2px solid #BFDBFE;
            border-radius: 12px;
            font-size: 1rem;
            font-family: 'Courier New', monospace;
            resize: vertical;
            background: white;
        }

        textarea:focus { border-color: var(--primary-color); outline: none; }

        .action-buttons {
            display: flex;
            gap: 15px;
            margin-top: 20px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 15px 30px;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
        }

        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 10px 25px rgba(59, 130, 246, 0.3); }

        .btn-secondary {
            background: #F1F5F9;
            color: var(--text-dark);
        }

        .btn-secondary:hover { background: #E2E8F0; }

        .output-section {
            background: #F8FAFC;
            padding: 35px;
            border-radius: 20px;
            border: 2px solid #E2E8F0;
        }

        .output-text {
            background: white;
            padding: 20px;
            border-radius: 12px;
            min-height: 150px;
            font-family: 'Courier New', monospace;
            word-wrap: break-word;
            max-height: 400px;
            overflow-y: auto;
            border: 2px solid #E2E8F0;
        }

        .copy-notification {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #10B981;
            color: white;
            padding: 15px 25px;
            border-radius: 12px;
            font-weight: 600;
            opacity: 0;
            transition: opacity 0.3s ease;
            z-index: 1000;
        }

        .copy-notification.show { opacity: 1; }

        .info-box {
            background: #FEF3C7;
            border-left: 5px solid #F59E0B;
            padding: 20px;
            border-radius: 12px;
            margin-top: 30px;
        }

        .info-box h3 { color: #D97706; margin-bottom: 10px; }
        .info-box p { color: var(--text-dark); line-height: 1.6; }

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
            <h1>🔐 Base64 Converter</h1>
            <p>Encode and decode Base64 strings instantly</p>
        </div>

        <div class="calc-card">
            <div class="tab-buttons">
                <button class="tab-btn active" onclick="switchTab('encode')">
                    <i class="fas fa-lock"></i> Encode
                </button>
                <button class="tab-btn" onclick="switchTab('decode')">
                    <i class="fas fa-unlock"></i> Decode
                </button>
            </div>

            <!-- Encode Tab -->
            <div id="encodeTab" class="tab-content active">
                <div class="input-section">
                    <div class="section-title">Text to Encode</div>
                    <textarea id="encodeInput" placeholder="Enter text to encode...">Hello, World!</textarea>
                    
                    <div class="action-buttons">
                        <button class="btn btn-primary" onclick="encodeBase64()">
                            <i class="fas fa-exchange-alt"></i> Encode to Base64
                        </button>
                        <button class="btn btn-secondary" onclick="clearEncode()">
                            <i class="fas fa-eraser"></i> Clear
                        </button>
                    </div>
                </div>

                <div class="output-section">
                    <div class="section-title">Encoded Output</div>
                    <div class="output-text" id="encodeOutput"></div>
                    
                    <div class="action-buttons">
                        <button class="btn btn-primary" onclick="copyToClipboard('encodeOutput')">
                            <i class="fas fa-copy"></i> Copy Result
                        </button>
                    </div>
                </div>
            </div>

            <!-- Decode Tab -->
            <div id="decodeTab" class="tab-content">
                <div class="input-section">
                    <div class="section-title">Base64 to Decode</div>
                    <textarea id="decodeInput" placeholder="Enter Base64 string to decode...">SGVsbG8sIFdvcmxkIQ==</textarea>
                    
                    <div class="action-buttons">
                        <button class="btn btn-primary" onclick="decodeBase64()">
                            <i class="fas fa-exchange-alt"></i> Decode from Base64
                        </button>
                        <button class="btn btn-secondary" onclick="clearDecode()">
                            <i class="fas fa-eraser"></i> Clear
                        </button>
                    </div>
                </div>

                <div class="output-section">
                    <div class="section-title">Decoded Output</div>
                    <div class="output-text" id="decodeOutput"></div>
                    
                    <div class="action-buttons">
                        <button class="btn btn-primary" onclick="copyToClipboard('decodeOutput')">
                            <i class="fas fa-copy"></i> Copy Result
                        </button>
                    </div>
                </div>
            </div>

            <div class="info-box">
                <h3>What is Base64?</h3>
                <p>Base64 is an encoding scheme that converts binary data into text format using 64 different ASCII characters. It's commonly used for encoding data in URLs, emails, and HTML.</p>
            </div>
        </div>
    </div>

    <div class="copy-notification" id="copyNotification">
        <i class="fas fa-check-circle"></i> Copied to clipboard!
    </div>

    <?php if(file_exists('seo/schema.php')) { include 'seo/schema.php'; } ?>

    <script>
        function switchTab(tab) {
            // Update tab buttons
            document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
            event.target.closest('.tab-btn').classList.add('active');

            // Update tab content
            document.querySelectorAll('.tab-content').forEach(content => content.classList.remove('active'));
            if (tab === 'encode') {
                document.getElementById('encodeTab').classList.add('active');
            } else {
                document.getElementById('decodeTab').classList.add('active');
            }
        }

        function encodeBase64() {
            const input = document.getElementById('encodeInput').value;
            try {
                const encoded = btoa(unescape(encodeURIComponent(input)));
                document.getElementById('encodeOutput').textContent = encoded;
            } catch (e) {
                document.getElementById('encodeOutput').textContent = 'Error: Unable to encode text';
            }
        }

        function decodeBase64() {
            const input = document.getElementById('decodeInput').value;
            try {
                const decoded = decodeURIComponent(escape(atob(input)));
                document.getElementById('decodeOutput').textContent = decoded;
            } catch (e) {
                document.getElementById('decodeOutput').textContent = 'Error: Invalid Base64 string';
            }
        }

        function clearEncode() {
            document.getElementById('encodeInput').value = '';
            document.getElementById('encodeOutput').textContent = '';
        }

        function clearDecode() {
            document.getElementById('decodeInput').value = '';
            document.getElementById('decodeOutput').textContent = '';
        }

        function copyToClipboard(elementId) {
            const text = document.getElementById(elementId).textContent;
            if (!text) return;

            navigator.clipboard.writeText(text).then(() => {
                const notification = document.getElementById('copyNotification');
                notification.classList.add('show');
                setTimeout(() => {
                    notification.classList.remove('show');
                }, 2000);
            });
        }

        // Auto-encode on load
        window.onload = function() {
            encodeBase64();
        };
    </script>

    <?php if(file_exists('../../footer.php')) { include '../../footer.php'; } ?>
</body>
</html>
