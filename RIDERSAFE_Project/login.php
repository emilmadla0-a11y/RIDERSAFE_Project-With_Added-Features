<?php
require_once __DIR__ . '/config/session.php';
// Already logged in? Go to dashboard
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['account_type'] === 'rider') {
        header('Location: /RIDERSAFE_Project/rider_home.php');
    } else {
        header('Location: /RIDERSAFE_Project/contact_home.php');
    }
    exit();
}
?>
<?php require_once __DIR__ . '/includes/header.php'; ?>
<?php require_once __DIR__ . '/includes/navbar.php'; ?>

<section class="auth-wrapper">
    <div class="auth-left">
        <div class="auth-branding">
            <img src="/RIDERSAFE_Project/assets/logo.png" alt="RiderSafe Logo" class="login-hero-logo">
        </div>
        <h1>Welcome Back</h1>
        <p>Login and continue your safety monitoring. Your riders are counting on you.</p>
    </div>
    <div class="auth-right">
        <div class="auth-card">
            <h2>Login</h2>
            <?php if (!empty($_GET['error'])): ?>
                <div style="background:rgba(224,82,82,0.1);border:1px solid rgba(224,82,82,0.3);color:#e05252;padding:10px 14px;border-radius:8px;font-size:13px;font-weight:600;margin-bottom:16px;">
                    <?php echo htmlspecialchars($_GET['error']); ?>
                </div>
            <?php endif; ?>
            <form action="/RIDERSAFE_Project/process/login_process.php" method="POST">
                <div class="input-group">
                    <label>Email Address</label>
                    <input type="email" name="email" required placeholder="you@email.com">
                </div>
                <div class="input-group">
                    <label>Password</label>
                    <input type="password" name="password" required placeholder="••••••••">
                </div>
                <button class="btn btn-primary full" type="submit" style="margin-top:4px;">Login</button>
                <p class="auth-link">Don't have an account? <a href="/RIDERSAFE_Project/register.php">Register</a></p>
            </form>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>