<?php
// Start session
session_start();

// Include user manager
require_once 'user-manager.php';

// Check if request method is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: forgot-password.php');
    exit;
}

// Get form data
$email = trim($_POST['email'] ?? '');

// Validate input
$errors = [];

if (empty($email)) {
    $errors[] = 'Please enter your email address.';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please enter a valid email address.';
}

// Process forgot password if no errors
if (empty($errors)) {
    try {
        $userManager = new UserManager();
        
        // Check if user exists by email
        $user = $userManager->getUserByEmail($email);
        
        if ($user) {
            // Generate a 6-digit verification code
            $verificationCode = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
            $expiry = time() + (10 * 60); // 10 minutes expiry
            
            // Store verification code (in a real app, you'd store this in a database)
            // For this implementation, we'll use a simple file-based approach
            $codeData = [
                'user_id' => $user['id'],
                'code' => $verificationCode,
                'expiry' => $expiry
            ];
            
            // Create a verification codes file
            $verificationFile = __DIR__ . '/../data/verification_codes.json';
            $verificationCodes = [];
            
            if (file_exists($verificationFile)) {
                $content = file_get_contents($verificationFile);
                $verificationCodes = json_decode($content, true);
                $verificationCodes = is_array($verificationCodes) ? $verificationCodes : [];
            }
            
            $verificationCodes[$email] = $codeData;
            
            // Save verification codes to file
            file_put_contents($verificationFile, json_encode($verificationCodes, JSON_PRETTY_PRINT));
            
            // In a real application, you would send an email here with the verification code
            // For this demo, we'll just store the email in session and show success message
            $_SESSION['reset_email'] = $email;
            $_SESSION['success'] = 'A 6-digit verification code has been sent to your email address.';
            
            // Redirect to verify code page
            header('Location: verify-code.php');
            exit;
        } else {
            $errors[] = 'No account found with that email address.';
        }
    } catch (Exception $e) {
        error_log('Forgot password error: ' . $e->getMessage());
        $errors[] = 'An error occurred. Please try again.';
    }
}

// Handle errors
if (!empty($errors)) {
    // Store errors in session and redirect back to forgot password
    $_SESSION['error'] = implode('<br>', $errors);
    $_SESSION['form_data'] = $_POST;
    header('Location: forgot-password.php');
    exit;
}
?>