<?php
// calculator.php
// Purpose: Password Strength Checker - Test Password Security
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php 
    if(file_exists('seo/meta.php')) { include 'seo/meta.php'; } 
    else { echo '<title>Password Strength Checker</title>'; }
    
    if(file_exists('seo/og-tags.php')) { include 'seo/og-tags.php'; }
    ?>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root {
            --primary-color: #EF4444;
            --secondary-color: #DC2626;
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
            box-shadow: 0 20px 60px rgba(239, 68, 68, 0.15);
        }

        .input-section {
            background: linear-gradient(135deg, #FEF2F2, #FEE2E2);
            padding: 35px;
            border-radius: 20px;
            border: 2px solid #FECACA;
            margin-bottom: 30px;
        }

        .section-title { color: var(--secondary-color); font-size: 1.3rem; font-weight: 700; margin-bottom: 20px; }
        
        .password-input-group {
            position: relative;
        }

        input[type="password"], input[type="text"] {
            width: 100%;
            padding: 20px 50px 20px 20px;
            border: 2px solid #FECACA;
            border-radius: 12px;
            font-size: 1.1rem;
            font-family: 'Courier New', monospace;
            font-weight: 600;
        }

        input:focus { border-color: var(--primary-color); outline: none; }

        .toggle-visibility {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            font-size: 1.2rem;
            color: var(--text-light);
        }

        .strength-display {
            background: linear-gradient(135deg, #1E293B, #334155);
            padding: 40px;
            border-radius: 20px;
            color: white;
            margin-bottom: 30px;
            text-align: center;
        }

        .strength-score {
            font-size: 4rem;
            font-weight: 800;
            margin: 20px 0;
        }

        .strength-label { font-size: 1.2rem; text-transform: uppercase; opacity: 0.9; }

        .analysis-cards {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .analysis-card {
            background: white;
            padding: 25px;
            border-radius: 16px;
            border-left: 5px solid var(--primary-color);
        }

        .analysis-card-title { font-size: 0.9rem; color: var(--text-light); margin-bottom: 10px; }
        .analysis-card-value { font-size: 1.8rem; font-weight: 700; color: var(--text-dark); }

        .requirements-list {
            background: #F8FAFC;
            padding: 25px;
            border-radius: 16px;
            margin-top: 20px;
        }

        .requirement-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            margin-bottom: 8px;
            background: white;
            border-radius: 10px;
        }

        .requirement-check {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.8rem;
        }

        .requirement-met { background: #10B981; color: white; }
        .requirement-not-met { background: #E5E7EB; color: #9CA3AF; }

        .tips-section {
            background: #DBEAFE;
            border-left: 5px solid #3B82F6;
            padding: 25px;
            border-radius: 16px;
            margin-top: 30px;
        }

        .tips-section h3 { color: #1E40AF; margin-bottom: 15px; font-size: 1.2rem; }
        .tips-section ul { margin-left: 20px; }
        .tips-section li { color: var(--text-dark); margin-bottom: 10px; line-height: 1.6; }

        @media (max-width: 768px) {
            .calc-card { padding: 30px 20px; }
            .analysis-cards { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <?php if(file_exists('../../header.php')) { include '../../header.php'; } ?>

    <div class="calculator-container">
        <div class="header-section">
            <h1>🛡️ Password Strength Checker</h1>
            <p>Test your password security and get improvement tips</p>
        </div>

        <div class="calc-card">
            <div class="input-section">
                <div class="section-title">Enter Your Password</div>
                
                <div class="password-input-group">
                    <input type="password" id="passwordInput" placeholder="Type your password here..." oninput="checkStrength()">
                    <button class="toggle-visibility" onclick="toggleVisibility()">
                        <i class="fas fa-eye" id="toggleIcon"></i>
                    </button>
                </div>
            </div>

            <div class="strength-display">
                <div class="strength-label">Password Strength</div>
                <div class="strength-score" id="strengthScore">0%</div>
                <div class="strength-label" id="strengthLevel">Very Weak</div>
            </div>

            <div class="analysis-cards">
                <div class="analysis-card">
                    <div class="analysis-card-title">Character Count</div>
                    <div class="analysis-card-value" id="charCount">0</div>
                </div>
                <div class="analysis-card">
                    <div class="analysis-card-title">Estimated Crack Time</div>
                    <div class="analysis-card-value" id="crackTime">Instant</div>
                </div>
                <div class="analysis-card">
                    <div class="analysis-card-title">Entropy (bits)</div>
                    <div class="analysis-card-value" id="entropy">0</div>
                </div>
                <div class="analysis-card">
                    <div class="analysis-card-title">Character Types</div>
                    <div class="analysis-card-value" id="charTypes">0</div>
                </div>
            </div>

            <div class="requirements-list">
                <h3 style="margin-bottom: 15px; color: var(--text-dark);">Security Requirements</h3>
                <div class="requirement-item">
                    <div class="requirement-check requirement-not-met" id="req1"><i class="fas fa-times"></i></div>
                    <span>At least 8 characters long</span>
                </div>
                <div class="requirement-item">
                    <div class="requirement-check requirement-not-met" id="req2"><i class="fas fa-times"></i></div>
                    <span>Contains uppercase letters (A-Z)</span>
                </div>
                <div class="requirement-item">
                    <div class="requirement-check requirement-not-met" id="req3"><i class="fas fa-times"></i></div>
                    <span>Contains lowercase letters (a-z)</span>
                </div>
                <div class="requirement-item">
                    <div class="requirement-check requirement-not-met" id="req4"><i class="fas fa-times"></i></div>
                    <span>Contains numbers (0-9)</span>
                </div>
                <div class="requirement-item">
                    <div class="requirement-check requirement-not-met" id="req5"><i class="fas fa-times"></i></div>
                    <span>Contains special characters (!@#$%)</span>
                </div>
            </div>

            <div class="tips-section">
                <h3>💡 Tips for Strong Passwords</h3>
                <ul>
                    <li>Use at least 12-16 characters for maximum security</li>
                    <li>Mix uppercase, lowercase, numbers, and symbols</li>
                    <li>Avoid common words, names, and dates</li>
                    <li>Don't reuse passwords across multiple accounts</li>
                    <li>Consider using a passphrase with random words</li>
                    <li>Use a password manager to generate and store passwords</li>
                </ul>
            </div>
        </div>
    </div>

    <?php if(file_exists('seo/schema.php')) { include 'seo/schema.php'; } ?>

    <script>
        function toggleVisibility() {
            const input = document.getElementById('passwordInput');
            const icon = document.getElementById('toggleIcon');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.className = 'fas fa-eye-slash';
            } else {
                input.type = 'password';
                icon.className = 'fas fa-eye';
            }
        }

        function checkStrength() {
            const password = document.getElementById('passwordInput').value;
            let score = 0;
            let charTypes = 0;

            // Update character count
            document.getElementById('charCount').textContent = password.length;

            // Check requirements
            const hasLength = password.length >= 8;
            const hasUpper = /[A-Z]/.test(password);
            const hasLower = /[a-z]/.test(password);
            const hasNumber = /[0-9]/.test(password);
            const hasSymbol = /[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/.test(password);

            updateRequirement('req1', hasLength);
            updateRequirement('req2', hasUpper);
            updateRequirement('req3', hasLower);
            updateRequirement('req4', hasNumber);
            updateRequirement('req5', hasSymbol);

            // Calculate score
            if (hasLength) score += 20;
            if (password.length >= 12) score += 10;
            if (password.length >= 16) score += 10;
            if (hasUpper) { score += 15; charTypes++; }
            if (hasLower) { score += 15; charTypes++; }
            if (hasNumber) { score += 15; charTypes++; }
            if (hasSymbol) { score += 15; charTypes++; }

            document.getElementById('charTypes').textContent = charTypes;

            // Calculate entropy
            let charset = 0;
            if (hasUpper) charset += 26;
            if (hasLower) charset += 26;
            if (hasNumber) charset += 10;
            if (hasSymbol) charset += 32;

            const entropy = Math.floor(password.length * Math.log2(charset || 1));
            document.getElementById('entropy').textContent = entropy;

            // Estimate crack time
            let crackTime = 'Instant';
            if (entropy > 80) crackTime = 'Centuries';
            else if (entropy > 60) crackTime = 'Years';
            else if (entropy > 40) crackTime = 'Months';
            else if (entropy > 28) crackTime = 'Days';
            else if (entropy > 20) crackTime = 'Hours';

            document.getElementById('crackTime').textContent = crackTime;

            // Update strength display
            const scoreElement = document.getElementById('strengthScore');
            const levelElement = document.getElementById('strengthLevel');
            const displayElement = document.querySelector('.strength-display');

            scoreElement.textContent = score + '%';

            if (score < 40) {
                levelElement.textContent = 'Very Weak';
                displayElement.style.background = 'linear-gradient(135deg, #EF4444, #DC2626)';
            } else if (score < 60) {
                levelElement.textContent = 'Weak';
                displayElement.style.background = 'linear-gradient(135deg, #F59E0B, #D97706)';
            } else if (score < 80) {
                levelElement.textContent = 'Medium';
                displayElement.style.background = 'linear-gradient(135deg, #3B82F6, #2563EB)';
            } else {
                levelElement.textContent = 'Strong';
                displayElement.style.background = 'linear-gradient(135deg, #10B981, #059669)';
            }
        }

        function updateRequirement(id, met) {
            const element = document.getElementById(id);
            if (met) {
                element.className = 'requirement-check requirement-met';
                element.innerHTML = '<i class="fas fa-check"></i>';
            } else {
                element.className = 'requirement-check requirement-not-met';
                element.innerHTML = '<i class="fas fa-times"></i>';
            }
        }
    </script>

    <?php if(file_exists('../../footer.php')) { include '../../footer.php'; } ?>
</body>
</html>
