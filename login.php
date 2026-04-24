<?php
require_once 'includes/config.php';
if (isLoggedIn()) {
    header('Location: ' . APP_URL . '/dashboard.php');
    exit;
}
$pageTitle = 'Login';
require_once 'includes/header.php';
?>

<div class="section-sm" style="min-height: 80vh; display: flex; align-items: center; justify-content: center;">
    <div class="card card-glass" style="width: 100%; max-width: 450px; padding: 40px; border-radius: var(--radius-xl);">
        <div style="text-align: center; margin-bottom: 30px;">
            <h1 style="font-size: 2rem; font-weight: 800; margin-bottom: 8px;">Welcome <span class="highlight">Back</span></h1>
            <p style="color: var(--gray-400); font-size: 0.95rem;">Log in to your Gig-Fair account</p>
        </div>

        <form id="login-form">
            <div class="form-group">
                <label class="form-label">Email Address</label>
                <div class="input-icon">
                    <span class="material-icons-round icon">email</span>
                    <input type="email" name="email" class="form-control" placeholder="example@mail.com" required>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Password</label>
                <div class="input-icon">
                    <span class="material-icons-round icon">lock</span>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
            </div>

            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px;">
                <label style="display: flex; align-items: center; gap: 8px; font-size: 0.85rem; color: var(--gray-400); cursor: pointer;">
                    <input type="checkbox" style="accent-color: var(--orange);"> Remember me
                </label>
                <a href="#" style="font-size: 0.85rem; color: var(--orange); font-weight: 600;">Forgot password?</a>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 14px;">
                Log In <span class="material-icons-round">login</span>
            </button>
        </form>

        <div style="text-align: center; margin-top: 30px; border-top: 1px solid var(--glass-border); padding-top: 24px;">
            <p style="color: var(--gray-400); font-size: 0.9rem;">
                Don't have an account? 
                <a href="register.php" style="color: var(--orange); font-weight: 700; text-decoration: underline;">Sign Up Now</a>
            </p>
        </div>
    </div>
</div>

<script>
document.getElementById('login-form').addEventListener('submit', async (e) => {
    e.preventDefault();
    const formData = new FormData(e.target);
    formData.append('action', 'login');

    const btn = e.target.querySelector('button');
    const originalText = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = `<span class="material-icons-round animate-spin">sync</span> Logging in...`;

    try {
        const res = await GigFair.api('auth.php', 'POST', formData);
        if (res.success) {
            GigFair.toast(res.message, 'success');
            setTimeout(() => window.location.href = res.redirect, 1000);
        } else {
            GigFair.toast(res.message, 'error');
            btn.disabled = false;
            btn.innerHTML = originalText;
        }
    } catch (err) {
        GigFair.toast('Something went wrong. Please try again.', 'error');
        btn.disabled = false;
        btn.innerHTML = originalText;
    }
});
</script>

<?php require_once 'includes/footer.php'; ?>
