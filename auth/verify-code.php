<?php
// auth/verify-code.php
session_start();

// Check if email is provided in session
if (!isset($_SESSION['reset_email'])) {
    $_SESSION['error'] = 'Invalid request. Please start the forgot password process again.';
    header('Location: forgot-password.php');
    exit;
}

$email = $_SESSION['reset_email'];

$pageTitle = "Verify Code - 90storezon";
$pageDescription = "Enter the verification code sent to your email to reset your password.";
$pageKeywords = "verify code, reset password, 90storezon, account recovery";
?>
<?php include '../header.php'; ?>

<div class="container">
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <h1>Verify Your Code</h1>
                <p>A 6-digit verification code has been sent to <?php echo htmlspecialchars($email); ?></p>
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

            <form class="auth-form" method="POST" action="process-verify-code.php">
                <div class="form-group">
                    <label for="verification_code">6-Digit Verification Code</label>
                    <input type="text" id="verification_code" name="verification_code" class="form-input" required 
                           placeholder="Enter 6-digit code" maxlength="6" pattern="[0-9]{6}">
                </div>

                <button type="submit" class="btn btn-primary btn-auth">Verify Code</button>
            </form>

            <div class="auth-footer">
                <p>Didn't receive the code? <a href="forgot-password.php" class="auth-link">Resend code</a></p>
                <p>Remember your password? <a href="signin.php" class="auth-link">Back to sign in</a></p>
            </div>
        </div>
    </div>
</div>

<style>
/* Reuse styles from signin.php */
</style>

<?php include '../footer.php'; ?>