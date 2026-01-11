<?php
// auth/forgot-password.php
$pageTitle = "Forgot Password - 90storezon";
$pageDescription = "Reset your 90storezon account password. We'll send you a password reset link to your email.";
$pageKeywords = "forgot password, reset password, 90storezon, account recovery";
?>
<?php include '../header.php'; ?>

<div class="container">
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <h1>Forgot Password</h1>
                <p>Enter your email address and we'll send you a verification code</p>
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

            <form class="auth-form" method="POST" action="process-forgot-password.php">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" class="form-input" required 
                           placeholder="Enter your email address" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                </div>

                <button type="submit" class="btn btn-primary btn-auth">Send Verification Code</button>
            </form>

            <div class="auth-footer">
                <p>Remember your password? <a href="signin.php" class="auth-link">Back to sign in</a></p>
            </div>
        </div>
    </div>
</div>

<style>
/* Reuse styles from signin.php */
</style>

<?php include '../footer.php'; ?>