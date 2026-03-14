<?php
require_once __DIR__ . '/config/session.php';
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
        <div class="auth-icon">🏍️</div>
        <h1>Join RiderSafe</h1>
        <p>Create an account and build your safety network. Stay safe on every ride.</p>
    </div>
    <div class="auth-right">
        <div class="auth-card">
            <h2>Create Account</h2>
            <?php if (!empty($_GET['error'])): ?>
                <div style="background:rgba(224,82,82,0.1);border:1px solid rgba(224,82,82,0.3);color:#e05252;padding:10px 14px;border-radius:8px;font-size:13px;font-weight:600;margin-bottom:16px;">
                    <?php echo htmlspecialchars($_GET['error']); ?>
                </div>
            <?php endif; ?>
            <form action="/RIDERSAFE_Project/process/register_process.php" method="POST">
                <div class="input-group">
                    <label>Full Name</label>
                    <input type="text" name="fullname" required placeholder="Juan Dela Cruz">
                </div>
                <div class="input-group">
                    <label>Email Address</label>
                    <input type="email" name="email" required placeholder="you@email.com">
                </div>
                <div class="input-group">
                    <label>Password</label>
                    <input type="password" name="password" required placeholder="Min. 8 characters">
                </div>
                <div class="input-group">
                    <label>I am a...</label>
                    <div class="role-select">
                        <label><input type="radio" name="account_type" value="rider" checked> 🏍️ Rider</label>
                        <label><input type="radio" name="account_type" value="contact"> 👤 Contact</label>
                    </div>
                </div>
                <button class="btn btn-primary full" type="submit">Create Account</button>
                <p class="auth-link">Already have an account? <a href="/RIDERSAFE_Project/login.php">Login</a></p>
            </form>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
