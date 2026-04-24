<?php
require_once 'includes/config.php';
if (isLoggedIn()) {
    header('Location: ' . APP_URL . '/dashboard.php');
    exit;
}
$pageTitle = 'Join Gig-Fair';
require_once 'includes/header.php';
$db = getDB();
$categories = $db->query("SELECT * FROM job_categories ORDER BY id")->fetchAll();
$role = $_GET['role'] ?? 'worker';
?>

<div class="section-sm" style="min-height: 90vh; display: flex; align-items: center; justify-content: center; padding-top: 100px;">
    <div class="card card-glass" style="width: 100%; max-width: 600px; padding: 40px; border-radius: var(--radius-xl);">
        <div style="text-align: center; margin-bottom: 30px;">
            <h1 style="font-size: 2.2rem; font-weight: 800; margin-bottom: 8px;">Create <span class="highlight">Account</span></h1>
            <p style="color: var(--gray-400); font-size: 0.95rem;">Join India's most trusted blue-collar platform</p>
        </div>

        <form id="register-form">
            <div style="display: flex; gap: 14px; margin-bottom: 24px; background: rgba(255,111,0,0.06); padding: 8px; border-radius: var(--radius-lg); border: 1px solid rgba(255,111,0,0.12);">
                <button type="button" class="btn <?= $role === 'worker' ? 'btn-primary' : 'btn-ghost' ?>" style="flex: 1; font-size: 0.88rem;" onclick="setRole('worker', this)">
                    <span class="material-icons-round">engineering</span> I'm a Worker
                </button>
                <button type="button" class="btn <?= $role === 'employer' ? 'btn-primary' : 'btn-ghost' ?>" style="flex: 1; font-size: 0.88rem;" onclick="setRole('employer', this)">
                    <span class="material-icons-round">business</span> I'm an Employer
                </button>
            </div>
            <input type="hidden" name="role" id="reg-role" value="<?= htmlspecialchars($role) ?>">

            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">Full Name</label>
                    <div class="input-icon">
                        <span class="material-icons-round icon">person</span>
                        <input type="text" name="name" class="form-control" placeholder="Ram Kumar" required>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Email Address</label>
                    <div class="input-icon">
                        <span class="material-icons-round icon">email</span>
                        <input type="email" name="email" class="form-control" placeholder="ram@mail.com" required>
                    </div>
                </div>
            </div>

            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">Mobile Number</label>
                    <div class="input-icon">
                        <span class="material-icons-round icon">smartphone</span>
                        <input type="tel" name="phone" class="form-control" placeholder="+91 9876543210">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Password (Min 6 chars)</label>
                    <div class="input-icon">
                        <span class="material-icons-round icon">lock</span>
                        <input type="password" name="password" class="form-control" placeholder="••••••••" required minlength="6">
                    </div>
                </div>
            </div>

            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">City</label>
                    <div class="input-icon">
                        <span class="material-icons-round icon">location_on</span>
                        <input type="text" name="city" class="form-control" placeholder="Chennai">
                    </div>
                </div>
                <div id="worker-fields" style="display: <?= $role === 'worker' ? 'block' : 'none' ?>;">
                    <div class="form-group">
                        <label class="form-label">Select Your Skill</label>
                        <select name="category" class="form-control" style="appearance: none; background-image: url('data:image/svg+xml;charset=US-ASCII,%3Csvg%20xmlns%3D%22http%3A//www.w3.org/2000/svg%22%20width%3D%2224%22%20height%3D%2224%22%20viewBox%3D%220%200%2024%2024%22%3E%3Cpath%20fill%3D%22%239e9e9e%22%20d%3D%22M7%2010l5%205%205-5z%22/%3E%3C/svg%3E'); background-repeat: no-repeat; background-position: right 12px center;">
                            <option value="">Select Category</option>
                            <?php foreach ($categories as $cat): ?>
                            <option value="<?= htmlspecialchars($cat['name']) ?>"><?= htmlspecialchars($cat['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>

            <div style="margin-bottom: 24px;">
                <label style="display: flex; align-items: start; gap: 10px; font-size: 0.82rem; color: var(--gray-400); cursor: pointer;">
                    <input type="checkbox" style="accent-color: var(--orange); margin-top: 4px;" required>
                    <span>By signing up, you agree to our <b>Terms of Service</b> and <b>Privacy Policy</b>. We never share your data with middlemen.</span>
                </label>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 14px;">
                Create Free Account <span class="material-icons-round">arrow_forward</span>
            </button>
        </form>

        <div style="text-align: center; margin-top: 30px; border-top: 1px solid var(--glass-border); padding-top: 24px;">
            <p style="color: var(--gray-400); font-size: 0.9rem;">
                Already have an account? 
                <a href="login.php" style="color: var(--orange); font-weight: 700; text-decoration: underline;">Log In Now</a>
            </p>
        </div>
    </div>
</div>

<script>
function setRole(role, btn) {
    document.getElementById('reg-role').value = role;
    document.getElementById('worker-fields').style.display = (role === 'worker') ? 'block' : 'none';
    
    const btns = btn.parentElement.querySelectorAll('button');
    btns.forEach(b => {
        b.classList.remove('btn-primary');
        b.classList.add('btn-ghost');
    });
    btn.classList.add('btn-primary');
    btn.classList.remove('btn-ghost');
}

document.getElementById('register-form').addEventListener('submit', async (e) => {
    e.preventDefault();
    const formData = new FormData(e.target);
    formData.append('action', 'register');

    const btn = e.target.querySelector('button[type=submit]');
    const originalText = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = `<span class="material-icons-round animate-spin">sync</span> Setting up your platform...`;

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
