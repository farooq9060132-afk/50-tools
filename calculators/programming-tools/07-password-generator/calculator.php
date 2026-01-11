<?php
// calculator.php
// Purpose: Password Generator - Create Strong Random Passwords
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php 
    if(file_exists('seo/meta.php')) { include 'seo/meta.php'; } 
    else { echo '<title>Password Generator</title>'; }
    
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
        
        .calculator-container { max-width: 800px; margin: 40px auto; }
        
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
            padding: 30px;
            border-radius: 20px;
            border: 2px solid #DDD6FE;
            margin-bottom: 25px;
        }

        .section-title { color: var(--secondary-color); font-size: 1.2rem; font-weight: 700; margin-bottom: 20px; }
        .input-group { margin-bottom: 20px; }
        .input-group label { display: block; font-weight: 600; margin-bottom: 10px; color: var(--text-dark); }

        .slider-container {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        input[type="range"] {
            flex: 1;
            height: 8px;
            border-radius: 5px;
            background: #DDD6FE;
            outline: none;
        }

        input[type="range"]::-webkit-slider-thumb {
            appearance: none;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: var(--primary-color);
            cursor: pointer;
        }

        .length-display {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-color);
            min-width: 60px;
        }

        .options-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-bottom: 20px;
        }

        .checkbox-label {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 15px;
            background: white;
            border: 2px solid #DDD6FE;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .checkbox-label:hover { border-color: var(--primary-color); background: #FAF5FF; }

        .checkbox-label input[type="checkbox"] {
            width: 20px;
            height: 20px;
            cursor: pointer;
        }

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
        }

        .btn-generate:hover { transform: translateY(-2px); box-shadow: 0 10px 25px rgba(139, 92, 246, 0.3); }

        .password-display {
            background: #1E293B;
            color: #10B981;
            padding: 25px;
            border-radius: 16px;
            font-family: 'Courier New', monospace;
            font-size: 1.3rem;
            font-weight: 700;
            text-align: center;
            margin: 25px 0;
            word-wrap: break-word;
            position: relative;
        }

        .copy-btn {
            position: absolute;
            top: 10px;
            right: 10px;
            background: #374151;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 0.9rem;
        }

        .copy-btn:hover { background: #4B5563; }

        .strength-meter {
            margin: 20px 0;
        }

        .strength-bar {
            height: 12px;
            background: #E5E7EB;
            border-radius: 10px;
            overflow: hidden;
            margin-top: 10px;
        }

        .strength-fill {
            height: 100%;
            transition: all 0.3s ease;
        }

        .strength-weak { width: 33%; background: #EF4444; }
        .strength-medium { width: 66%; background: #F59E0B; }
        .strength-strong { width: 100%; background: #10B981; }

        .tips-section {
            background: #DBEAFE;
            border-left: 5px solid #3B82F6;
            padding: 20px;
            border-radius: 12px;
            margin-top: 25px;
        }

        .tips-section h3 { color: #1E40AF; margin-bottom: 12px; font-size: 1.1rem; }
        .tips-section ul { margin-left: 20px; }
        .tips-section li { color: var(--text-dark); margin-bottom: 8px; line-height: 1.6; }

        @media (max-width: 768px) {
            .calc-card { padding: 30px 20px; }
            .options-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <?php if(file_exists('../../header.php')) { include '../../header.php'; } ?>

    <div class="calculator-container">
        <div class="header-section">
            <h1>🔐 Password Generator</h1>
            <p>Create strong, secure passwords instantly</p>
        </div>

        <div class="calc-card">
            <div class="input-section">
                <div class="section-title">Password Settings</div>

                <div class="input-group">
                    <label>Password Length</label>
                    <div class="slider-container">
                        <input type="range" id="length" min="8" max="64" value="16" oninput="updateLength(); generatePassword()">
                        <span class="length-display" id="lengthDisplay">16</span>
                    </div>
                </div>

                <div class="options-grid">
                    <label class="checkbox-label">
                        <input type="checkbox" id="uppercase" checked onchange="generatePassword()">
                        <span>Uppercase (A-Z)</span>
                    </label>
                    <label class="checkbox-label">
                        <input type="checkbox" id="lowercase" checked onchange="generatePassword()">
                        <span>Lowercase (a-z)</span>
                    </label>
                    <label class="checkbox-label">
                        <input type="checkbox" id="numbers" checked onchange="generatePassword()">
                        <span>Numbers (0-9)</span>
                    </label>
                    <label class="checkbox-label">
                        <input type="checkbox" id="symbols" checked onchange="generatePassword()">
                        <span>Symbols (!@#$%^&*)</span>
                    </label>
                </div>

                <button class="btn-generate" onclick="generatePassword()">
                    <i class="fas fa-key"></i> Generate Password
                </button>
            </div>

            <div class="password-display" id="passwordDisplay">
                Click generate to create password
                <button class="copy-btn" onclick="copyPassword()" id="copyBtn">
                    <i class="fas fa-copy"></i> Copy
                </button>
            </div>

            <div class="strength-meter">
                <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                    <span style="font-weight: 600; color: var(--text-dark);">Strength:</span>
                    <span style="font-weight: 700; color: var(--primary-color);" id="strengthText">Strong</span>
                </div>
                <div class="strength-bar">
                    <div class="strength-fill strength-strong" id="strengthBar"></div>
                </div>
            </div>

            <div class="tips-section">
                <h3>🛡️ Password Security Tips</h3>
                <ul>
                    <li>Use at least 12-16 characters for strong passwords</li>
                    <li>Include a mix of uppercase, lowercase, numbers, and symbols</li>
                    <li>Never reuse passwords across different accounts</li>
                    <li>Change passwords regularly, especially for important accounts</li>
                    <li>Use a password manager to store passwords securely</li>
                </ul>
            </div>
        </div>
    </div>

    <?php if(file_exists('seo/schema.php')) { include 'seo/schema.php'; } ?>

    <script>
        function updateLength() {
            const length = document.getElementById('length').value;
            document.getElementById('lengthDisplay').textContent = length;
        }

        function generatePassword() {
            const length = parseInt(document.getElementById('length').value);
            const uppercase = document.getElementById('uppercase').checked;
            const lowercase = document.getElementById('lowercase').checked;
            const numbers = document.getElementById('numbers').checked;
            const symbols = document.getElementById('symbols').checked;

            let charset = '';
            if (uppercase) charset += 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
            if (lowercase) charset += 'abcdefghijklmnopqrstuvwxyz';
            if (numbers) charset += '0123456789';
            if (symbols) charset += '!@#$%^&*()_+-=[]{}|;:,.<>?';

            if (charset === '') {
                alert('Please select at least one character type');
                return;
            }

            let password = '';
            for (let i = 0; i < length; i++) {
                password += charset.charAt(Math.floor(Math.random() * charset.length));
            }

            document.getElementById('passwordDisplay').innerHTML = password + 
                '<button class="copy-btn" onclick="copyPassword()" id="copyBtn"><i class="fas fa-copy"></i> Copy</button>';
            
            updateStrength(password);
        }

        function updateStrength(password) {
            let strength = 0;
            const strengthBar = document.getElementById('strengthBar');
            const strengthText = document.getElementById('strengthText');

            if (password.length >= 12) strength += 25;
            if (password.length >= 16) strength += 25;
            if (/[a-z]/.test(password) && /[A-Z]/.test(password)) strength += 20;
            if (/[0-9]/.test(password)) strength += 15;
            if (/[!@#$%^&*()_+\-=\[\]{}|;:,.<>?]/.test(password)) strength += 15;

            if (strength < 50) {
                strengthBar.className = 'strength-fill strength-weak';
                strengthText.textContent = 'Weak';
                strengthText.style.color = '#EF4444';
            } else if (strength < 80) {
                strengthBar.className = 'strength-fill strength-medium';
                strengthText.textContent = 'Medium';
                strengthText.style.color = '#F59E0B';
            } else {
                strengthBar.className = 'strength-fill strength-strong';
                strengthText.textContent = 'Strong';
                strengthText.style.color = '#10B981';
            }
        }

        function copyPassword() {
            const passwordText = document.getElementById('passwordDisplay').textContent;
            const cleanPassword = passwordText.replace('Copy', '').trim();
            
            navigator.clipboard.writeText(cleanPassword).then(() => {
                const copyBtn = document.getElementById('copyBtn');
                copyBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
                setTimeout(() => {
                    copyBtn.innerHTML = '<i class="fas fa-copy"></i> Copy';
                }, 2000);
            });
        }

        window.onload = generatePassword;
    </script>

    <?php if(file_exists('../../footer.php')) { include '../../footer.php'; } ?>
</body>
</html>
