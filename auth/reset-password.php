<?php
// auth/reset-password.php
session_start();

// Check if user is verified (via session from verify-code step)
if (!isset($_SESSION['verified_user_id'])) {
    $_SESSION['error'] = 'Invalid reset request. Please start the forgot password process again.';
    header('Location: forgot-password.php');
    exit;
}

$userId = $_SESSION['verified_user_id'];

$pageTitle = "Reset Password - 90storezon";
$pageDescription = "Reset your 90storezon account password.";
$pageKeywords = "reset password, 90storezon, account recovery";
?>
<?php include '../header.php'; ?>

<div class="container">
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <h1>Reset Your Password</h1>
                <p>Enter your new password</p>
            </div>

            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-error">
                    <?php echo htmlspecialchars($_SESSION['error']); ?>
                    <?php unset($_SESSION['error']); ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success">
                    <?php echo htmlspecialchars($_SESSION['success']); ?>
                    <?php unset($_SESSION['success']); ?>
                </div>
            <?php endif; ?>

            <form class="auth-form" method="POST" action="process-reset-password.php">
                <div class="form-group">
                    <label for="password">New Password</label>
                    <input type="password" id="password" name="password" class="form-input" required 
                           placeholder="Create a new password" minlength="8">
                    <div class="password-requirements">
                        <small>Must be at least 8 characters long</small>
                    </div>
                </div>

                <div class="form-group">
                    <label for="confirm_password">Confirm New Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" class="form-input" required 
                           placeholder="Confirm your new password">
                </div>

                <button type="submit" class="btn btn-primary btn-auth">Reset Password</button>
            </form>

            <div class="auth-footer">
                <p>Remember your password? <a href="signin.php" class="auth-link">Back to sign in</a></p>
            </div>
        </div>
    </div>
</div>

<style>
.password-requirements {
    margin-top: 5px;
}

.password-requirements small {
    color: #666;
    font-size: 12px;
}

/* Reuse styles from signin.php */
</style>

<?php include '../footer.php'; ?>