<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: signin.php');
    exit;
}

// Include user manager
require_once 'user-manager.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: settings.php');
    exit;
}

$action = $_POST['action'] ?? '';

switch ($action) {
    case 'update_profile':
        updateProfile();
        break;
    case 'change_password':
        changePassword();
        break;
    case 'update_preferences':
        updatePreferences();
        break;
    default:
        $_SESSION['error'] = 'Invalid action.';
        header('Location: settings.php');
        exit;
}

function updateProfile() {
    $name = trim($_POST['name'] ?? '');
    
    if (empty($name)) {
        $_SESSION['error'] = 'Name is required.';
        header('Location: settings.php#profile');
        exit;
    }
    
    try {
        $userManager = new UserManager();
        
        // Get current user data
        $user = $userManager->getUserById($_SESSION['user_id']);
        
        if (!$user) {
            $_SESSION['error'] = 'User not found.';
            header('Location: settings.php#profile');
            exit;
        }
        
        // Update user's name
        $user = $userManager->getUserById($_SESSION['user_id']);
        
        if ($user) {
            // Remove the user from storage
            $users = $userManager->getAllUsers();
            foreach ($users as $key => $u) {
                if ($u['id'] === $_SESSION['user_id']) {
                    unset($users[$key]);
                    break;
                }
            }
            $users = array_values($users); // Reindex array
            
            // Add updated user
            $updatedUser = [
                'id' => $user['id'],
                'name' => $name,
                'email' => $user['email'],
                'password_hash' => $user['password_hash'],
                'newsletter' => $user['newsletter'] ?? false,
                'created_at' => $user['created_at']
            ];
            $users[] = $updatedUser;
            
            // Save updated users data
            file_put_contents($userManager->usersFile, json_encode($users, JSON_PRETTY_PRINT));
        }
        
        // Update session data
        $_SESSION['user_name'] = $name;
        
        $_SESSION['success'] = 'Profile updated successfully.';
        header('Location: settings.php#profile');
        exit;
        
    } catch (Exception $e) {
        error_log('Profile update error: ' . $e->getMessage());
        $_SESSION['error'] = 'Failed to update profile. Please try again.';
        header('Location: settings.php#profile');
        exit;
    }
}

function changePassword() {
    $currentPassword = $_POST['current_password'] ?? '';
    $newPassword = $_POST['new_password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    
    // Validate input
    if (empty($currentPassword)) {
        $_SESSION['error'] = 'Current password is required.';
        header('Location: settings.php#security');
        exit;
    }
    
    if (empty($newPassword)) {
        $_SESSION['error'] = 'New password is required.';
        header('Location: settings.php#security');
        exit;
    }
    
    if (strlen($newPassword) < 8) {
        $_SESSION['error'] = 'New password must be at least 8 characters long.';
        header('Location: settings.php#security');
        exit;
    }
    
    if ($newPassword !== $confirmPassword) {
        $_SESSION['error'] = 'New passwords do not match.';
        header('Location: settings.php#security');
        exit;
    }
    
    try {
        $userManager = new UserManager();
        
        // Verify current password
        $user = $userManager->getUserById($_SESSION['user_id']);
        
        if (!$user || !password_verify($currentPassword, $user['password_hash'])) {
            $_SESSION['error'] = 'Current password is incorrect.';
            header('Location: settings.php#security');
            exit;
        }
        
        // Update password
        $user = $userManager->getUserById($_SESSION['user_id']);
        
        if ($user) {
            // Remove the user from storage
            $users = $userManager->getAllUsers();
            foreach ($users as $key => $u) {
                if ($u['id'] === $_SESSION['user_id']) {
                    unset($users[$key]);
                    break;
                }
            }
            $users = array_values($users); // Reindex array
            
            // Add updated user with new password
            $updatedUser = [
                'id' => $user['id'],
                'name' => $user['name'],
                'email' => $user['email'],
                'password_hash' => password_hash($newPassword, PASSWORD_DEFAULT),
                'newsletter' => $user['newsletter'] ?? false,
                'created_at' => $user['created_at']
            ];
            $users[] = $updatedUser;
            
            // Save updated users data
            file_put_contents($userManager->usersFile, json_encode($users, JSON_PRETTY_PRINT));
            
            $result = true;
        } else {
            $result = false;
        }
        
        if ($result) {
            $_SESSION['success'] = 'Password changed successfully.';
            header('Location: settings.php#security');
            exit;
        } else {
            $_SESSION['error'] = 'Failed to change password. Please try again.';
            header('Location: settings.php#security');
            exit;
        }
        
    } catch (Exception $e) {
        error_log('Password change error: ' . $e->getMessage());
        $_SESSION['error'] = 'Failed to change password. Please try again.';
        header('Location: settings.php#security');
        exit;
    }
}

function updatePreferences() {
    $emailNotifications = isset($_POST['email_notifications']);
    $newsletter = isset($_POST['newsletter']);
    
    try {
        $userManager = new UserManager();
        
        // Get current user data
        $user = $userManager->getUserById($_SESSION['user_id']);
        
        if (!$user) {
            $_SESSION['error'] = 'User not found.';
            header('Location: settings.php#notifications');
            exit;
        }
        
        // Update user's preferences
        $user = $userManager->getUserById($_SESSION['user_id']);
        
        if ($user) {
            // Remove the user from storage
            $users = $userManager->getAllUsers();
            foreach ($users as $key => $u) {
                if ($u['id'] === $_SESSION['user_id']) {
                    unset($users[$key]);
                    break;
                }
            }
            $users = array_values($users); // Reindex array
            
            // Add updated user with new preferences
            $updatedUser = [
                'id' => $user['id'],
                'name' => $user['name'],
                'email' => $user['email'],
                'password_hash' => $user['password_hash'],
                'newsletter' => $newsletter,
                'created_at' => $user['created_at']
            ];
            $users[] = $updatedUser;
            
            // Save updated users data
            file_put_contents($userManager->usersFile, json_encode($users, JSON_PRETTY_PRINT));
        }
        
        // Update session data
        $_SESSION['user_newsletter'] = $newsletter;
        
        $_SESSION['success'] = 'Preferences updated successfully.';
        header('Location: settings.php#notifications');
        exit;
        
    } catch (Exception $e) {
        error_log('Preferences update error: ' . $e->getMessage());
        $_SESSION['error'] = 'Failed to update preferences. Please try again.';
        header('Location: settings.php#notifications');
        exit;
    }
}
?>