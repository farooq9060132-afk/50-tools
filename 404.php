<?php
// 404.php
// Purpose: Custom 404 Error Page

// Set 404 status header
http_response_code(404);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Page Not Found | Calculator Tools</title>
    
    <!-- Include global meta tags -->
    <?php if(file_exists('includes/seo/global-meta.php')) { include 'includes/seo/global-meta.php'; } ?>
    
    <!-- Include header scripts -->
    <?php if(file_exists('includes/seo/header-scripts.php')) { include 'includes/seo/header-scripts.php'; } ?>
    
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
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .error-container {
            text-align: center;
            max-width: 600px;
            background: white;
            padding: 50px;
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(59, 130, 246, 0.15);
        }
        
        .error-code {
            font-size: 6rem;
            font-weight: 800;
            color: var(--primary-color);
            margin-bottom: 20px;
            line-height: 1;
        }
        
        .error-title {
            font-size: 2rem;
            color: var(--text-dark);
            margin-bottom: 15px;
            font-weight: 700;
        }
        
        .error-message {
            color: var(--text-light);
            font-size: 1.1rem;
            margin-bottom: 30px;
            line-height: 1.6;
        }
        
        .btn-home {
            display: inline-block;
            padding: 15px 30px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            text-decoration: none;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.3s ease;
        }
        
        .btn-home:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(59, 130, 246, 0.3);
        }
        
        .calculator-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 40px;
        }
        
        .calculator-card {
            background: #F8FAFC;
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            transition: all 0.3s ease;
        }
        
        .calculator-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(59, 130, 246, 0.15);
        }
        
        .calculator-link {
            text-decoration: none;
            color: var(--text-dark);
            font-weight: 600;
        }
        
        @media (max-width: 768px) {
            .error-container {
                padding: 30px 20px;
            }
            
            .error-code {
                font-size: 4rem;
            }
            
            .error-title {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="error-container">
        <div class="error-code">404</div>
        <h1 class="error-title">Page Not Found</h1>
        <p class="error-message">Sorry, the page you are looking for might have been removed, had its name changed, or is temporarily unavailable.</p>
        
        <a href="./" class="btn-home">Return to Homepage</a>
        
        <div class="calculator-grid">
            <div class="calculator-card">
                <a href="/loan-calculator" class="calculator-link">Financial Calculators</a>
            </div>
            <div class="calculator-card">
                <a href="/bmi-calculator" class="calculator-link">Health Calculators</a>
            </div>
            <div class="calculator-card">
                <a href="/age-calculator" class="calculator-link">Education Calculators</a>
            </div>
            <div class="calculator-card">
                <a href="/currency-converter" class="calculator-link">Utility Calculators</a>
            </div>
        </div>
    </div>
</body>
</html>