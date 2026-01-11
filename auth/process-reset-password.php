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
$password = $_POST['password'] ?? '';
$confirmPassword = $_POST['confirm_password'] ?? '';

// Validate input
$errors = [];

if (empty($password)) {
    $errors[] = 'Please enter a new password.';
} elseif (strlen($password) < 8) {
    $errors[] = 'Password must be at least 8 characters long.';
} elseif ($password !== $confirmPassword) {
    $errors[] = 'Passwords do not match.';
}

// Process password reset if no errors
if (empty($errors)) {
    try {
        // Check if user is verified via session (from verify-code step)
        if (!isset($_SESSION['verified_user_id'])) {
            $errors[] = 'Invalid reset request. Please start the forgot password process again.';
        } else {
            $userId = $_SESSION['verified_user_id'];
            // Update user's password
            $userManager = new UserManager();
            $user = $userManager->getUserById($userId);
            
            if ($user) {
                // Update the user's password
                $result = $userManager->updateUserPassword($user['id'], $password);
                
                if ($result) {
                    // Clear the verified user session
                    unset($_SESSION['verified_user_id']);
                    
                    $_SESSION['success'] = 'Your password has been reset successfully. You can now sign in with your new password.';
                    header('Location: signin.php');
                    exit;
                } else {
                    $errors[] = 'Failed to update password. Please try again.';
                }
            } else {
                $errors[] = 'User not found.';
            }
        }
    } catch (Exception $e) {
        error_log('Password reset error: ' . $e->getMessage());
        $errors[] = 'An error occurred. Please try again.';
    }
}

// Handle errors
if (!empty($errors)) {
    // Store errors in session and redirect back to reset password
    $_SESSION['error'] = implode('<br>', $errors);
    header('Location: reset-password.php');
    exit;
}
?>