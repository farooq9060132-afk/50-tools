<?php
// calculator.php
// Purpose: MD5 Hash Generator - Create MD5 Checksums
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php 
    if(file_exists('seo/meta.php')) { include 'seo/meta.php'; } 
    else { echo '<title>MD5 Generator</title>'; }
    
    if(file_exists('seo/og-tags.php')) { include 'seo/og-tags.php'; }
    ?>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/crypto-js/4.1.1/crypto-js.min.js"></script>
    
    <style>
        :root {
            --primary-color: #DC2626;
            --secondary-color: #B91C1C;
            --bg-gradient: linear-gradient(135deg, #FEF2F2 0%, #FEE2E2 100%);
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
            box-shadow: 0 20px 60px rgba(220, 38, 38, 0.15);
        }

        .input-section {
            background: linear-gradient(135deg, #FEF2F2, #FEE2E2);
            padding: 35px;
            border-radius: 20px;
            border: 2px solid #FECACA;
            margin-bottom: 30px;
        }

        .section-title { color: var(--secondary-color); font-size: 1.3rem; font-weight: 700; margin-bottom: 20px; }
        
        textarea {
            width: 100%;
            min-height: 150px;
            padding: 20px;
            border: 2px solid #FECACA;
            border-radius: 12px;
            font-size: 1rem;
            font-family: 'Courier New', monospace;
            resize: vertical;
        }

        textarea:focus { border-color: var(--primary-color); outline: none; }

        .btn-generate {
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

        .btn-generate:hover { transform: translateY(-2px); box-shadow: 0 10px 25px rgba(220, 38, 38, 0.3); }

        .hash-display {
            background: #1E293B;
            color: #10B981;
            padding: 30px;
            border-radius: 16px;
            font-family: 'Courier New', monospace;
            font-size: 1.3rem;
            font-weight: 700;
            text-align: center;
            word-wrap: break-word;
            margin-bottom: 20px;
            position: relative;
        }

        .copy-btn {
            position: absolute;
            top: 15px;
            right: 15px;
            background: #374151;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 0.9rem;
        }

        .copy-btn:hover { background: #4B5563; }

        .info-section {
            background: #DBEAFE;
            border-left: 5px solid #3B82F6;
            padding: 25px;
            border-radius: 16px;
            margin-top: 20px;
        }

        .info-section h3 { color: #1E40AF; margin-bottom: 15px; font-size: 1.2rem; }
        .info-section ul { margin-left: 20px; }
        .info-section li { color: var(--text-dark); margin-bottom: 10px; line-height: 1.6; }

        @media (max-width: 768px) {
            .calc-card { padding: 30px 20px; }
        }
    </style>
</head>
<body>

    <?php if(file_exists('../../header.php')) { include '../../header.php'; } ?>

    <div class="calculator-container">
        <div class="header-section">
            <h1>🔒 MD5 Hash Generator</h1>
            <p>Generate MD5 checksums from text instantly</p>
        </div>

        <div class="calc-card">
            <div class="input-section">
                <div class="section-title">Input Text</div>
                <textarea id="inputText" placeholder="Enter text to generate MD5 hash...">Hello World!</textarea>
                
                <button class="btn-generate" onclick="generateMD5()">
                    <i class="fas fa-key"></i> Generate MD5 Hash
                </button>
            </div>

            <div class="hash-display" id="hashDisplay">
                Click generate to create MD5 hash
                <button class="copy-btn" onclick="copyHash()" id="copyBtn">
                    <i class="fas fa-copy"></i> Copy
                </button>
            </div>

            <div class="info-section">
                <h3>🔐 About MD5 Hashing</h3>
                <ul>
                    <li><strong>What is MD5?</strong> MD5 (Message Digest Algorithm 5) is a widely used cryptographic hash function that produces a 128-bit (16-byte) hash value.</li>
                    <li><strong>Use Cases:</strong> File integrity verification, data checksums, password storage (not recommended for security-critical applications).</li>
                    <li><strong>Hash Length:</strong> MD5 hashes are always 32 characters long in hexadecimal format.</li>
                    <li><strong>Security Note:</strong> MD5 is not cryptographically secure for passwords. Use SHA-256 or bcrypt for security-sensitive applications.</li>
                    <li><strong>One-Way Function:</strong> MD5 is a one-way hash function - you cannot reverse the hash to get the original text.</li>
                </ul>
            </div>
        </div>
    </div>

    <?php if(file_exists('seo/schema.php')) { include 'seo/schema.php'; } ?>

    <script>
        function generateMD5() {
            const text = document.getElementById('inputText').value;
            
            if (!text) {
                alert('Please enter some text to hash');
                return;
            }

            const hash = CryptoJS.MD5(text).toString();
            
            document.getElementById('hashDisplay').innerHTML = hash + 
                '<button class="copy-btn" onclick="copyHash()" id="copyBtn"><i class="fas fa-copy"></i> Copy</button>';
        }

        function copyHash() {
            const hashText = document.getElementById('hashDisplay').textContent.replace('Copy', '').trim();
            
            navigator.clipboard.writeText(hashText).then(() => {
                const copyBtn = document.getElementById('copyBtn');
                copyBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
                setTimeout(() => {
                    copyBtn.innerHTML = '<i class="fas fa-copy"></i> Copy';
                }, 2000);
            });
        }

        // Auto-generate on load
        window.onload = generateMD5;

        // Generate on Enter key
        document.getElementById('inputText').addEventListener('keydown', function(e) {
            if (e.ctrlKey && e.key === 'Enter') {
                generateMD5();
            }
        });
    </script>

    <?php if(file_exists('../../footer.php')) { include '../../footer.php'; } ?>
</body>
</html>
