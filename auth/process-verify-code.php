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
$verification_code = trim($_POST['verification_code'] ?? '');

// Validate input
$errors = [];

if (empty($verification_code)) {
    $errors[] = 'Please enter the verification code.';
} elseif (!is_numeric($verification_code) || strlen($verification_code) !== 6) {
    $errors[] = 'Please enter a valid 6-digit verification code.';
}

// Process verification if no errors
if (empty($errors)) {
    try {
        // Check if verification code is valid (in a real app, this would be in database)
        // For this implementation, we'll use a simple file-based approach
        $verificationFile = __DIR__ . '/../data/verification_codes.json';
        $verificationCodes = [];
        
        if (file_exists($verificationFile)) {
            $content = file_get_contents($verificationFile);
            $verificationCodes = json_decode($content, true);
            $verificationCodes = is_array($verificationCodes) ? $verificationCodes : [];
        }
        
        $email = $_SESSION['reset_email'] ?? '';
        $codeData = $verificationCodes[$email] ?? null;
        
        if ($codeData && $codeData['code'] === $verification_code && $codeData['expiry'] > time()) {
            // Code is valid, remove it from storage
            unset($verificationCodes[$email]);
            file_put_contents($verificationFile, json_encode($verificationCodes, JSON_PRETTY_PRINT));
            
            // Store user ID in session for next step
            $_SESSION['verified_user_id'] = $codeData['user_id'];
            
            // Redirect to reset password page
            header('Location: reset-password.php');
            exit;
        } else {
            $errors[] = 'Invalid or expired verification code.';
        }
    } catch (Exception $e) {
        error_log('Verification code error: ' . $e->getMessage());
        $errors[] = 'An error occurred. Please try again.';
    }
}

// Handle errors
if (!empty($errors)) {
    // Store errors in session and redirect back to verify code page
    $_SESSION['error'] = implode('<br>', $errors);
    header('Location: verify-code.php');
    exit;
}
?>