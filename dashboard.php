<?php
require_once 'includes/config.php';
requireLogin();
$user = currentUser();
$db = getDB();

// Fetch detailed profile data
$stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user['id']]);
$fullUser = $stmt->fetch();

if ($user['role'] === 'worker') {
    $stmt = $db->prepare("SELECT * FROM worker_profiles WHERE user_id = ?");
    $stmt->execute([$user['id']]);
    $workerProfile = $stmt->fetch();
} else {
    $workerProfile = null;
}

$pageTitle = 'Dashboard';
require_once 'includes/header.php';

// Stats for Worker
$appliedJobs = $db->prepare("SELECT COUNT(*) FROM applications WHERE worker_id = ?");
$appliedJobs->execute([$user['id']]);
$appliedCount = $appliedJobs->fetchColumn();

// Stats for Employer
$postedJobsCount = $db->prepare("SELECT COUNT(*) FROM jobs WHERE employer_id = ?");
$postedJobsCount->execute([$user['id']]);
$postedCount = $postedJobsCount->fetchColumn();

$activeJobs = $db->prepare("SELECT COUNT(*) FROM jobs WHERE employer_id = ? AND status='open'");
$activeJobs->execute([$user['id']]);
$activeCount = $activeJobs->fetchColumn();

// Get recent notifications
$notifs = $db->prepare("SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT 5");
$notifs->execute([$user['id']]);
$notifications = $notifs->fetchAll();
?>

<div class="dashboard-layout" style="padding-top: 70px;">
    <!-- Sidebar -->
    <div class="dash-sidebar reveal">
        <div class="dash-logo">
            <h2 style="font-size: 1.2rem; font-weight: 800; color: var(--orange); display: flex; align-items: center; gap: 8px;">
                <span class="material-icons-round">dashboard</span> My Dashboard
            </h2>
        </div>
        <nav>
            <div class="dash-nav-item active" data-tab="overview">
                <span class="material-icons-round">home</span> Overview
            </div>
            <?php if ($user['role'] === 'worker'): ?>
                <div class="dash-nav-item" data-tab="my-applications">
                    <span class="material-icons-round">work</span> My Applications
                </div>
                <div class="dash-nav-item" data-tab="portfolio">
                    <span class="material-icons-round">photo_library</span> My Portfolio
                </div>
            <?php else: ?>
                <div class="dash-nav-item" data-tab="my-jobs">
                    <span class="material-icons-round">post_add</span> Posted Jobs
                </div>
                <div class="dash-nav-item" data-tab="post-job">
                    <span class="material-icons-round">add_circle</span> Post New Job
                </div>
            <?php endif; ?>
            <div class="dash-nav-item" data-tab="messages">
                <span class="material-icons-round">chat</span> Messages
            </div>
            <div class="dash-nav-item" data-tab="notifications">
                <span class="material-icons-round">notifications</span> Notifications
            </div>
            <div class="dash-nav-item" data-tab="settings">
                <span class="material-icons-round">settings</span> Profile Settings
            </div>
            <a href="api/auth.php?action=logout" style="text-decoration:none">
                <div class="dash-nav-item" style="color: var(--danger);">
                    <span class="material-icons-round">logout</span> Logout
                </div>
            </a>
        </nav>
    </div>

    <!-- Main Content -->
    <main class="dash-main">
        
        <!-- Tab: Overview -->
        <div id="tab-overview" class="dash-tab active animate-fadeIn">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 30px;">
                <h1 style="font-size: 1.6rem; font-weight: 800;">Welcome, <span class="highlight"><?= htmlspecialchars($user['name']) ?></span> 👋</h1>
                <div style="font-size: 0.85rem; color: var(--gray-400); font-weight: 600;">Today is <?= date('l, d M Y') ?></div>
            </div>

            <!-- Stats Grid -->
            <div class="grid-4" style="margin-bottom: 40px;">
                <?php if ($user['role'] === 'worker'): ?>
                    <div class="stat-card reveal">
                        <div class="stat-icon purple"><span class="material-icons-round">work_history</span></div>
                        <div>
                            <div class="stat-value"><?= $appliedCount ?></div>
                            <div class="stat-label">Applications</div>
                        </div>
                    </div>
                    <div class="stat-card reveal" style="animation-delay: 0.1s;">
                        <div class="stat-icon orange"><span class="material-icons-round">star</span></div>
                        <div>
                            <div class="stat-value"><?= number_format($workerProfile['rating'] ?? 0, 1) ?></div>
                            <div class="stat-label">Rating</div>
                        </div>
                    </div>
                    <div class="stat-card reveal" style="animation-delay: 0.2s;">
                        <div class="stat-icon green"><span class="material-icons-round">payments</span></div>
                        <div>
                            <div class="stat-value">₹<?= number_format($workerProfile['daily_rate'] ?? 0) ?></div>
                            <div class="stat-label">Daily rate</div>
                        </div>
                    </div>
                    <div class="stat-card reveal" style="animation-delay: 0.3s;">
                        <div class="stat-icon blue"><span class="material-icons-round">task_alt</span></div>
                        <div>
                            <div class="stat-value"><?= (int)($workerProfile['total_jobs'] ?? 0) ?></div>
                            <div class="stat-label">Jobs Done</div>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="stat-card reveal">
                        <div class="stat-icon purple"><span class="material-icons-round">post_add</span></div>
                        <div>
                            <div class="stat-value"><?= $postedCount ?></div>
                            <div class="stat-label">Total Posted</div>
                        </div>
                    </div>
                    <div class="stat-card reveal" style="animation-delay: 0.1s;">
                        <div class="stat-icon orange"><span class="material-icons-round">campaign</span></div>
                        <div>
                            <div class="stat-value"><?= $activeCount ?></div>
                            <div class="stat-label">Active Jobs</div>
                        </div>
                    </div>
                    <div class="stat-card reveal" style="animation-delay: 0.2s;">
                        <div class="stat-icon green"><span class="material-icons-round">people</span></div>
                        <div>
                            <div class="stat-value"><?= $postedCount * 3 ?></div>
                            <div class="stat-label">Workers Found</div>
                        </div>
                    </div>
                    <div class="stat-card reveal" style="animation-delay: 0.3s;">
                        <div class="stat-icon blue"><span class="material-icons-round">star</span></div>
                        <div>
                            <div class="stat-value">4.9</div>
                            <div class="stat-label">Employer Rep</div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <div class="grid-3" style="grid-template-columns: 2fr 1fr; gap: 30px;">
                <!-- Recent Activity / News Feed -->
                <div class="card reveal" style="padding: 30px;">
                    <h3 style="font-size: 1.2rem; font-weight: 800; margin-bottom: 25px; display: flex; align-items: center; gap: 12px;">
                        <span class="material-icons-round" style="color: var(--orange);">history</span> Recent Activity
                    </h3>
                    <div style="display: flex; flex-direction: column; gap: 20px;">
                        <div class="card card-purple" style="padding: 24px; border-radius: var(--radius-lg); border: none;">
                            <h4 style="font-size: 1.1rem; font-weight: 800; color: var(--white); margin-bottom: 8px;">Gig-Fair Skill Program</h4>
                            <p style="font-size: 0.88rem; color: var(--gray-400); line-height: 1.6;">Join workshops to learn new skills and increase your earning potential.</p>
                            <button class="btn btn-primary btn-sm" style="margin-top: 15px;">Learn More</button>
                        </div>
                    </div>
                </div>

                <!-- Notifications Panel -->
                <div class="card reveal" style="padding: 30px;">
                    <h3 style="font-size: 1.1rem; font-weight: 800; margin-bottom: 25px; display: flex; align-items: center; gap: 10px;">
                        <span class="material-icons-round" style="color: var(--orange);">notifications</span> Alerts
                    </h3>
                    <div style="display: flex; flex-direction: column; gap: 15px;">
                        <?php if (empty($notifications)): ?>
                            <p style="color: var(--gray-600); font-size: 0.85rem; text-align: center;">All caught up!</p>
                        <?php else: foreach ($notifications as $n): ?>
                            <div style="padding: 12px; background: rgba(255,111,0,0.04); border-radius: var(--radius-md); border-left: 3px solid var(--orange);">
                                <div style="font-size: 0.88rem; font-weight: 700; color: var(--white);"><?= htmlspecialchars($n['title']) ?></div>
                                <div style="font-size: 0.78rem; color: var(--gray-400); margin-top: 4px;"><?= date('h:i A', strtotime($n['created_at'])) ?></div>
                            </div>
                        <?php endforeach; endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tab: Messages -->
        <div id="tab-messages" class="dash-tab animate-fadeIn">
             <h1 style="font-size: 1.6rem; font-weight: 800; margin-bottom: 30px;">Messages <span class="highlight">Center</span></h1>
             <div class="chat-container">
                 <div class="chat-sidebar" id="chat-list">
                      <div style="padding: 20px; text-align: center; color: var(--gray-600);">No active chats.</div>
                 </div>
                 <div class="chat-window">
                      <div id="chat-messages" style="flex:1; display:flex; align-items:center; justify-content:center; flex-direction:column; gap:15px; background: rgba(0,0,0,0.1);">
                           <span class="material-icons-round" style="font-size: 4rem; color: var(--charcoal-light);">forum</span>
                           <p style="color: var(--gray-400);">Select a conversation.</p>
                      </div>
                      <div class="chat-input-area">
                           <input type="text" class="form-control" placeholder="Type a message..." disabled>
                           <button class="btn btn-primary" disabled><span class="material-icons-round">send</span></button>
                      </div>
                 </div>
             </div>
        </div>

        <!-- Tab: My Applications -->
        <div id="tab-my-applications" class="dash-tab animate-fadeIn">
             <h1 style="font-size: 1.6rem; font-weight: 800; margin-bottom: 30px;">My <span class="highlight">Applications</span></h1>
             <div class="card reveal" style="padding:0; overflow:hidden">
                 <table style="width:100%; border-collapse: collapse;">
                     <thead>
                         <tr style="background: rgba(255,255,255,0.03); text-align: left;">
                             <th style="padding: 18px 24px;">Job Opportunity</th>
                             <th style="padding: 18px 24px;">Employer</th>
                             <th style="padding: 18px 24px;">Contact</th>
                             <th style="padding: 18px 24px;">Status</th>
                         </tr>
                     </thead>
                     <tbody>
                         <?php
                         $apps = $db->prepare("SELECT a.*, j.title, u.name as emp_name, u.phone as emp_phone FROM applications a JOIN jobs j ON a.job_id = j.id JOIN users u ON j.employer_id = u.id WHERE a.worker_id = ? ORDER BY a.applied_at DESC");
                         $apps->execute([$user['id']]);
                         $applications = $apps->fetchAll();
                         if (empty($applications)): ?>
                             <tr><td colspan="3" style="padding: 40px; text-align: center; color: var(--gray-600);">No applications found.</td></tr>
                         <?php else: foreach ($applications as $app): ?>
                             <tr style="border-bottom: 1px solid rgba(255,255,255,0.04);">
                                 <td style="padding: 18px 24px; font-weight: 700;"><?= htmlspecialchars($app['title']) ?></td>
                                 <td style="padding: 18px 24px;"><?= htmlspecialchars($app['emp_name']) ?></td>
                                 <td style="padding: 18px 24px;">
                                     <a href="tel:<?= htmlspecialchars($app['emp_phone']) ?>" style="color: var(--orange); text-decoration: none; font-weight: 700; display: flex; align-items: center; gap: 4px;">
                                         <span class="material-icons-round" style="font-size: 1rem;">phone</span> <?= htmlspecialchars($app['emp_phone'] ?: 'N/A') ?>
                                     </a>
                                 </td>
                                 <td style="padding: 18px 24px;"><span class="badge badge-<?= $app['status'] ?>"><?= strtoupper($app['status']) ?></span></td>
                             </tr>
                         <?php endforeach; endif; ?>
                     </tbody>
                 </table>
             </div>
        </div>

        <!-- Tab: My Portfolio -->
        <div id="tab-portfolio" class="dash-tab animate-fadeIn">
             <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
                 <h1 style="font-size: 1.6rem; font-weight: 800;">My <span class="highlight">Work Portfolio</span></h1>
                 <button class="btn btn-primary" onclick="GigFair.openModal('add-portfolio-modal')">Add Work <span class="material-icons-round">add</span></button>
             </div>
             <div class="grid-3" style="gap: 20px;">
                 <?php
                 $pf = $db->prepare("SELECT * FROM portfolio_items WHERE worker_id = ? ORDER BY created_at DESC");
                 $pf->execute([$user['id']]);
                 $portfolioData = $pf->fetchAll();
                 if (empty($portfolioData)): ?>
                     <div class="card" style="grid-column: span 3; padding: 40px; text-align: center; color: var(--gray-600);">Upload your work samples!</div>
                 <?php else: foreach ($portfolioData as $item): ?>
                     <div class="card" style="padding: 0; overflow: hidden; position: relative;">
                         <img src="<?= UPLOAD_URL . $item['image'] ?>" style="width: 100%; height: 180px; object-fit: cover;">
                         <div style="padding: 15px;">
                             <h4 style="font-size: 0.9rem; font-weight: 800;"><?= htmlspecialchars($item['title']) ?></h4>
                             <p style="font-size: 0.75rem; color: var(--gray-600);"><?= htmlspecialchars($item['description']) ?></p>
                         </div>
                         <button style="position: absolute; top: 10px; right: 10px; background: rgba(0,0,0,0.5); color: #fff; border:none; border-radius:50%; width:30px; height:30px; cursor:pointer;" onclick="deletePortfolio(<?= $item['id'] ?>)">
                             <span class="material-icons-round" style="font-size: 1.1rem;">delete</span>
                         </button>
                     </div>
                 <?php endforeach; endif; ?>
             </div>
        </div>

        <!-- Tab: Posted Jobs (Employer) -->
        <div id="tab-my-jobs" class="dash-tab animate-fadeIn">
             <h1 style="font-size: 1.6rem; font-weight: 800; margin-bottom: 30px;">Manage <span class="highlight">Posted Jobs</span></h1>
             <div class="card reveal" style="padding:0; overflow:hidden">
                 <table style="width:100%; border-collapse: collapse;">
                     <thead>
                         <tr style="background: rgba(255,255,255,0.03); text-align: left;">
                             <th style="padding: 18px 24px;">Job Title</th>
                             <th style="padding: 18px 24px;">Applicants</th>
                             <th style="padding: 18px 24px;">Status</th>
                             <th style="padding: 18px 24px;">Action</th>
                         </tr>
                     </thead>
                     <tbody>
                         <?php
                         $mj = $db->prepare("SELECT j.*, (SELECT COUNT(*) FROM applications WHERE job_id = j.id) as app_count FROM jobs j WHERE employer_id = ? ORDER BY created_at DESC");
                         $mj->execute([$user['id']]);
                         $myJobsList = $mj->fetchAll();
                         if (empty($myJobsList)): ?>
                             <tr><td colspan="3" style="padding: 40px; text-align: center; color: var(--gray-600);">No jobs posted.</td></tr>
                         <?php else: foreach($myJobsList as $j): ?>
                             <tr style="border-bottom: 1px solid rgba(255,255,255,0.04);">
                                 <td style="padding: 18px 24px; font-weight: 700;"><?= htmlspecialchars($j['title']) ?></td>
                                 <td style="padding: 18px 24px;"><b><?= $j['app_count'] ?></b> Applied</td>
                                 <td style="padding: 18px 24px;"><span class="badge badge-<?= $j['status'] ?>"><?= strtoupper($j['status']) ?></span></td>
                                 <td style="padding: 18px 24px;">
                                     <button class="btn btn-ghost btn-sm" onclick="viewApplicants(<?= $j['id'] ?>)">View Applicants</button>
                                 </td>
                             </tr>
                         <?php endforeach; endif; ?>
                     </tbody>
                 </table>
             </div>
        </div>

        <!-- Tab: Post Job -->
        <div id="tab-post-job" class="dash-tab animate-fadeIn">
            <h1 style="font-size: 1.6rem; font-weight: 800; margin-bottom: 30px;">Post a <span class="highlight">New Job</span></h1>
            <div class="card reveal" style="max-width: 800px; padding: 40px;">
                <form id="post-job-form">
                    <div class="form-group"><label class="form-label">Job Title</label><input type="text" name="title" class="form-control" placeholder="Job Title" required></div>
                    <div class="grid-2">
                        <div class="form-group">
                            <label class="form-label">Category</label>
                            <select name="category_id" class="form-control" required>
                                <option value="">Select Category</option>
                                <?php $cats = $db->query("SELECT * FROM job_categories ORDER BY name")->fetchAll(); foreach($cats as $cat): ?>
                                    <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group"><label class="form-label">Type</label><select name="job_type" class="form-control" required><option value="one_time">One Time</option><option value="full_time">Full Time</option></select></div>
                    </div>
                    <div class="form-group"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="5" required></textarea></div>
                    <div class="grid-2">
                        <div class="form-group"><label class="form-label">Min Budget (₹)</label><input type="number" name="budget_min" class="form-control"></div>
                        <div class="form-group"><label class="form-label">Max Budget (₹)</label><input type="number" name="budget_max" class="form-control"></div>
                    </div>
                    <div class="form-group"><label class="form-label">City</label><input type="text" name="city" class="form-control" value="<?= htmlspecialchars($user['city'] ?? '') ?>" required></div>
                    <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 20px;">Post Job Opportunity</button>
                </form>
            </div>
        </div>

        <!-- Settings Tab -->
        <div id="tab-settings" class="dash-tab animate-fadeIn">
            <h1 style="font-size: 1.6rem; font-weight: 800; margin-bottom: 30px;">Account <span class="highlight">Settings</span></h1>
            <div class="card reveal" style="max-width: 800px; padding: 40px;">
                 <form id="settings-form" enctype="multipart/form-data">
                     <div style="display: flex; align-items: center; gap: 30px; margin-bottom: 40px; padding-bottom: 30px; border-bottom: 1px solid rgba(255,255,255,0.06);">
                        <div style="position: relative;">
                            <?php if ($user['avatar']): ?><img src="<?= UPLOAD_URL . $user['avatar'] ?>" id="avatar-preview" class="avatar avatar-xl" style="width:120px;height:120px;object-fit:cover;">
                            <?php else: ?><div id="avatar-preview" class="avatar avatar-xl" style="width:120px;height:120px;font-size:3rem;"><?= strtoupper(substr($user['name'],0,1)) ?></div><?php endif; ?>
                            <label for="avatar-input" style="position:absolute;bottom:0;right:0;background:var(--orange);color:#fff;width:36px;height:36px;border-radius:50%;display:flex;align-items:center;justify-content:center;cursor:pointer;border:3px solid var(--charcoal);"><span class="material-icons-round" style="font-size:1.2rem;">photo_camera</span></label>
                            <input type="file" id="avatar-input" name="avatar" style="display:none;" accept="image/*" onchange="previewAvatar(this)">
                        </div>
                        <div>
                            <h3 style="font-size:1.1rem;font-weight:700;">Profile Picture</h3>
                            <p style="font-size:0.82rem;color:var(--gray-400);margin-top:5px;">Professional photos build more trust.</p>
                            <div style="margin-top:10px;"><label for="avatar-input" class="btn btn-ghost btn-sm">Change Photo</label></div>
                        </div>
                     </div>

                     <div class="grid-2">
                         <div class="form-group" style="grid-column: span 2;"><label class="form-label">Full Name</label><input type="text" name="name" class="form-control" value="<?= htmlspecialchars($fullUser['name'] ?? '') ?>" required></div>
                         <div class="form-group" style="grid-column: span 2;"><label class="form-label">Profile Bio</label><textarea name="bio" class="form-control" rows="3" placeholder="A brief description about you or your company..."><?= htmlspecialchars($fullUser['bio'] ?? '') ?></textarea></div>
                         
                         <?php if ($user['role'] === 'employer'): ?>
                            <div class="form-group"><label class="form-label">Company Name</label><input type="text" name="company_name" class="form-control" value="<?= htmlspecialchars($fullUser['company_name'] ?? '') ?>" placeholder="e.g. Acme Constructions"></div>
                            <div class="form-group"><label class="form-label">Company/Office Address</label><input type="text" name="address" class="form-control" value="<?= htmlspecialchars($fullUser['address'] ?? '') ?>" placeholder="e.g. 123 Business Park, Chennai"></div>
                         <?php endif; ?>

                         <?php if ($user['role'] === 'worker'): ?>
                            <div class="form-group"><label class="form-label">Total Experience (Years)</label><input type="number" name="experience_yrs" class="form-control" value="<?= (int)($workerProfile['experience_yrs'] ?? 0) ?>"></div>
                            <div class="form-group"><label class="form-label">Work City</label><input type="text" name="city" class="form-control" value="<?= htmlspecialchars($fullUser['city'] ?? '') ?>"></div>
                            <div class="form-group"><label class="form-label">Daily Salary (₹ INR)</label><input type="number" name="daily_rate" class="form-control" value="<?= (int)($workerProfile['daily_rate'] ?? 0) ?>"></div>
                            <div class="form-group"><label class="form-label">Monthly Salary (₹ INR)</label><input type="number" name="monthly_rate" class="form-control" value="<?= (int)($workerProfile['monthly_rate'] ?? 0) ?>"></div>
                            <div class="form-group" style="grid-column: span 2;"><label class="form-label">Address</label><input type="text" name="address" class="form-control" value="<?= htmlspecialchars($fullUser['address'] ?? '') ?>" placeholder="e.g. No. 42, Murali St, Chennai"></div>
                         <?php endif; ?>
                         <div class="form-group"><label class="form-label">Phone Number</label><input type="tel" name="phone" class="form-control" value="<?= htmlspecialchars($fullUser['phone'] ?? '') ?>"></div>
                         <?php if ($user['role'] === 'employer'): ?>
                            <div class="form-group"><label class="form-label">Work City</label><input type="text" name="city" class="form-control" value="<?= htmlspecialchars($fullUser['city'] ?? '') ?>" placeholder="e.g. Chennai"></div>
                         <?php endif; ?>
                     </div>
                     <button type="submit" class="btn btn-primary" style="margin-top:20px;">Save Profile Changes</button>
                 </form>
            </div>
        </div>
    </main>
</div>

<style>
.dash-tab { display: none; }
.dash-tab.active { display: block; }
</style>

<script>
function switchTab(tabId) {
    document.querySelectorAll('.dash-nav-item').forEach(item => {
        item.classList.remove('active');
        if (item.dataset.tab === tabId) item.classList.add('active');
    });
    document.querySelectorAll('.dash-tab').forEach(tab => tab.style.display = 'none');
    const target = document.getElementById('tab-' + tabId);
    if (target) {
        target.style.display = 'block';
        window.location.hash = tabId;
    }
}

document.querySelectorAll('.dash-nav-item').forEach(item => {
    item.addEventListener('click', () => {
        const tab = item.dataset.tab;
        if (tab) switchTab(tab);
    });
});

function previewAvatar(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.getElementById('avatar-preview');
            if (preview.tagName === 'IMG') {
                preview.src = e.target.result;
            } else {
                preview.outerHTML = `<img src="${e.target.result}" id="avatar-preview" class="avatar avatar-xl" style="width: 120px; height: 120px; object-fit: cover;">`;
            }
        }
        reader.readAsDataURL(input.files[0]);
    }
}

// Handle Settings Update
const settingsForm = document.getElementById('settings-form');
if (settingsForm) {
    settingsForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const formData = new FormData(settingsForm);
        formData.append('action', 'update_profile');
        
        const btn = settingsForm.querySelector('button[type="submit"]');
        btn.disabled = true;
        btn.innerHTML = `<span class="material-icons-round animate-spin">sync</span> Updating...`;

        try {
            const res = await GigFair.api('auth.php', 'POST', formData);
            if (res.success) {
                GigFair.toast('Profile updated successfully!', 'success');
                setTimeout(() => window.location.reload(), 1500);
            } else {
                GigFair.toast(res.message, 'error');
                btn.disabled = false;
                btn.innerHTML = `Save Profile Changes`;
            }
        } catch (err) {
            GigFair.toast('Something went wrong.', 'error');
            btn.disabled = false;
            btn.innerHTML = `Save Profile Changes`;
        }
    });
}
// Initial tab from hash
window.addEventListener('DOMContentLoaded', () => {
    const hash = window.location.hash.substring(1);
    if (hash) switchTab(hash);
});

// Handle Post Job
const postJobForm = document.getElementById('post-job-form');
if (postJobForm) {
    postJobForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const formData = new FormData(postJobForm);
        formData.append('action', 'post_job');
        
        const btn = postJobForm.querySelector('button');
        btn.disabled = true;
        btn.innerHTML = `<span class="material-icons-round animate-spin">sync</span> Posting...`;

        try {
            const res = await GigFair.api('jobs.php', 'POST', formData);
            if (res.success) {
                GigFair.toast('Job posted successfully!', 'success');
                postJobForm.reset();
                switchTab('my-jobs');
            } else {
                GigFair.toast(res.message, 'error');
                btn.disabled = false;
                btn.innerHTML = `Post Job Opportunity <span class="material-icons-round">campaign</span>`;
            }
        } catch (err) {
            GigFair.toast('Something went wrong.', 'error');
            btn.disabled = false;
        }
    });
}
</script>
<!-- Portfolio Modal -->
<div class="modal-overlay" id="add-portfolio-modal">
    <div class="modal card-glass" style="max-width: 500px;">
        <div class="modal-header">
            <h3 class="modal-title">Add Work to Portfolio</h3>
            <span class="material-icons-round modal-close" onclick="GigFair.closeModal('add-portfolio-modal')">close</span>
        </div>
        <form id="portfolio-form" enctype="multipart/form-data">
            <input type="hidden" name="action" value="add_portfolio">
            <div class="form-group">
                <label class="form-label">Project Title</label>
                <input type="text" name="title" class="form-control" placeholder="House Wiring, Office Painting..." required>
            </div>
            <div class="form-group">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="3" placeholder="Briefly describe the work you did..."></textarea>
            </div>
            <div class="form-group">
                <label class="form-label">Project Image</label>
                <input type="file" name="image" class="form-control" accept="image/*" required>
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 14px; margin-top: 20px;">
                Upload Project <span class="material-icons-round">upload</span>
            </button>
        </form>
    </div>
</div>

<script>
// Portfolio Handling
const pfForm = document.getElementById('portfolio-form');
if (pfForm) {
    pfForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const formData = new FormData(pfForm);
        const btn = pfForm.querySelector('button');
        btn.disabled = true;
        btn.innerHTML = `<span class="material-icons-round animate-spin">sync</span> Uploading...`;
        try {
            const res = await GigFair.api('portfolio.php', 'POST', formData);
            if (res.success) {
                GigFair.toast('Project added to portfolio!', 'success');
                setTimeout(() => window.location.reload(), 1500);
            } else {
                GigFair.toast(res.message, 'error');
                btn.disabled = false;
                btn.innerHTML = `Upload Project <span class="material-icons-round">upload</span>`;
            }
        } catch (err) {
            GigFair.toast('Upload failed.', 'error');
            btn.disabled = false;
        }
    });
}

async function deletePortfolio(id) {
    if (!confirm('Are you sure you want to remove this project?')) return;
    try {
        const res = await GigFair.api('portfolio.php?action=delete&id=' + id, 'POST');
        if (res.success) {
            GigFair.toast('Project removed.', 'success');
            setTimeout(() => window.location.reload(), 1000);
        }
    } catch (err) { GigFair.toast('Error deleting item.', 'error'); }
}

async function viewApplicants(jobId) {
    const modal = document.getElementById('applicants-modal');
    const list = document.getElementById('applicants-list');
    list.innerHTML = `<div style="padding:40px; text-align:center;"><span class="material-icons-round animate-spin">sync</span> Loading applicants...</div>`;
    GigFair.openModal('applicants-modal');
    
    try {
        const res = await GigFair.api('jobs.php?action=get_applicants&job_id=' + jobId);
        if (res.success && res.data.length > 0) {
            list.innerHTML = res.data.map(app => `
                <div style="padding: 20px; border-bottom: 1px solid rgba(255,255,255,0.06); display: flex; align-items: center; justify-content: space-between;">
                    <div style="display: flex; align-items: center; gap: 15px;">
                        <div class="avatar avatar-sm">${(app.name || '?')[0].toUpperCase()}</div>
                        <div>
                            <div style="font-weight: 700;">${app.name}</div>
                            <div style="font-size: 0.75rem; color: var(--gray-400);">${app.city || 'India'}</div>
                        </div>
                    </div>
                    <a href="tel:${app.phone}" style="color: var(--orange); text-decoration: none; font-weight: 800; display: flex; align-items: center; gap: 5px; background: rgba(255,111,0,0.1); padding: 8px 12px; border-radius: var(--radius-md);">
                        <span class="material-icons-round" style="font-size: 1.1rem;">phone</span> ${app.phone || 'N/A'}
                    </a>
                </div>
            `).join('');
        } else {
            list.innerHTML = `<div style="padding:40px; text-align:center; color: var(--gray-600);">No one has applied for this job yet.</div>`;
        }
    } catch (err) {
        list.innerHTML = `<div style="padding:40px; text-align:center; color: var(--error);">Error loading applicants.</div>`;
    }
}
</script>

<!-- Applicants Modal -->
<div class="modal-overlay" id="applicants-modal">
    <div class="modal card-glass" style="max-width: 600px;">
        <div class="modal-header">
            <h3 class="modal-title">Job Applicants</h3>
            <span class="material-icons-round modal-close" onclick="GigFair.closeModal('applicants-modal')">close</span>
        </div>
        <div id="applicants-list" style="max-height: 400px; overflow-y: auto;">
            <!-- Applicants will be loaded here -->
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
