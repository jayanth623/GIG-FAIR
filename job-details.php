<?php
require_once 'includes/config.php';
$id = $_GET['id'] ?? 0;
if (!$id) { header('Location: jobs.php'); exit; }

$db = getDB();
$stmt = $db->prepare("SELECT j.*, u.name as employer_name, u.avatar as employer_avatar, u.city as employer_city, u.phone as employer_phone, c.name as category_name, c.icon as category_icon
                      FROM jobs j
                      JOIN users u ON j.employer_id = u.id
                      JOIN job_categories c ON j.category_id = c.id
                      WHERE j.id = ?");
$stmt->execute([$id]);
$job = $stmt->fetch();

if (!$job) { header('Location: jobs.php'); exit; }

$pageTitle = $job['title'];
require_once 'includes/header.php';
?>

<div class="section-sm" style="padding-top: 120px;">
    <div style="display: flex; gap: 40px; align-items: start; flex-wrap: wrap;">
        
        <!-- Main Job Info -->
        <div style="flex: 2; display: flex; flex-direction: column; gap: 30px;">
            <div class="card reveal" style="padding: 40px; border-radius: var(--radius-xl);">
                <div style="display: flex; gap: 20px; align-items: center; margin-bottom: 25px;">
                    <div class="stat-icon orange" style="width: 70px; height: 70px; font-size: 2.2rem; border-radius: var(--radius-xl);">
                        <span class="material-icons-round"><?= htmlspecialchars($job['category_icon'] ?? 'work') ?></span>
                    </div>
                    <div>
                        <h1 style="font-size: 2.2rem; font-weight: 800; color: var(--white); margin-bottom: 8px;"><?= htmlspecialchars($job['title']) ?></h1>
                        <div style="display: flex; align-items: center; gap: 20px; font-weight: 700; font-size: 0.95rem; color: var(--success);">
                            <span>₹<?= number_format($job['budget_min'] ?? 0) ?> - ₹<?= number_format($job['budget_max'] ?? 0) ?></span>
                            <span style="color: var(--gray-400); font-weight: 400;">•</span>
                            <span style="color: var(--orange);"><?= ucfirst(str_replace('_', ' ', $job['job_type'])) ?></span>
                            <span style="color: var(--gray-400); font-weight: 400;">•</span>
                            <span style="color: var(--gray-400);"><?= htmlspecialchars($job['city']) ?></span>
                        </div>
                    </div>
                </div>

                <div style="border-top: 1px solid rgba(255,255,255,0.06); padding-top: 30px;">
                    <h3 style="font-size: 1.2rem; font-weight: 800; margin-bottom: 15px; display: flex; align-items: center; gap: 10px;">
                        <span class="material-icons-round" style="color: var(--orange);">description</span> Job Description
                    </h3>
                    <div style="font-size: 1.05rem; line-height: 1.8; color: var(--gray-200);">
                        <?= nl2br(htmlspecialchars($job['description'])) ?>
                    </div>
                </div>

                <div style="border-top: 1px solid rgba(255,255,255,0.06); padding-top: 30px; margin-top: 30px;">
                     <h3 style="font-size: 1.1rem; font-weight: 800; margin-bottom: 15px;">Required Skills</h3>
                     <div class="skill-chips">
                          <span class="tag tag-orange"><?= htmlspecialchars($job['category_name']) ?> Specialist</span>
                          <span class="tag tag-purple">On-site work</span>
                          <span class="tag">Verified Employer</span>
                     </div>
                </div>
            </div>
            
            <!-- Map / Location -->
            <div class="card reveal" style="padding: 30px;">
                 <h3 style="font-size: 1.1rem; font-weight: 800; margin-bottom: 15px; display: flex; align-items: center; gap: 10px;">
                    <span class="material-icons-round" style="color: var(--orange);">location_on</span> Job Location
                 </h3>
                 <p style="color: var(--gray-400); font-size: 0.9rem; margin-bottom: 15px;"><?= htmlspecialchars($job['location'] ?: $job['city']) ?></p>
                 <div style="height: 250px; background: rgba(0,0,0,0.2); border-radius: var(--radius-md); display: flex; align-items: center; justify-content: center; border: 1px solid rgba(255,111,0,0.1);">
                      <div style="text-align: center;">
                           <span class="material-icons-round" style="font-size: 3rem; color: var(--orange); margin-bottom: 10px;">public</span>
                           <p style="font-size: 0.82rem; color: var(--gray-600);">Interactive map for this job location is pinned to: <br><b><?= htmlspecialchars($job['city']) ?></b></p>
                      </div>
                 </div>
            </div>
        </div>

        <!-- Sidebar: Employer Info & Application -->
        <div style="flex: 1; min-width: 320px; display: flex; flex-direction: column; gap: 24px;">
            <div class="card reveal" style="padding: 30px; border: 1px solid rgba(255,111,0,0.2); background: rgba(255,111,0,0.03);">
                 <h3 style="font-size: 1.1rem; font-weight: 800; margin-bottom: 20px;">Interested?</h3>
                 <?php if ($isLoggedIn && $user['role'] === 'worker'): ?>
                     <button class="btn btn-primary btn-lg" style="width: 100%;" onclick="applyToJob(<?= $job['id'] ?>)">Apply for this Job <span class="material-icons-round">arrow_forward</span></button>
                 <?php elseif (!$isLoggedIn): ?>
                     <a href="login.php" class="btn btn-primary btn-lg" style="width: 100%;">Login to Apply</a>
                 <?php else: ?>
                     <p style="color:var(--gray-600); font-size: 0.85rem; text-align:center;">Employers cannot apply for jobs.</p>
                 <?php endif; ?>
                 <p style="color: var(--gray-400); font-size: 0.78rem; text-align: center; margin-top: 15px;">Employers get notified instantly upon application.</p>
            </div>

            <div class="card reveal" style="padding: 30px;">
                <h3 style="font-size: 1.1rem; font-weight: 800; margin-bottom: 20px; border-bottom: 1px solid rgba(255,255,255,0.06); padding-bottom: 12px;">Employer Info</h3>
                <div style="display: flex; gap: 15px; align-items: center; margin-bottom: 20px;">
                    <div class="avatar avatar-md"><?= strtoupper(substr($job['employer_name'],0,1)) ?></div>
                    <div>
                        <div style="font-weight: 800; color: var(--white); font-size: 1.1rem;"><?= htmlspecialchars($job['employer_name']) ?></div>
                        <div style="font-size: 0.82rem; color: var(--gray-600);">Hiring for <?= (int)$postedCount ?> jobs</div>
                    </div>
                </div>
                <div style="display: flex; flex-direction: column; gap: 12px; font-size: 0.88rem; color: var(--gray-400);">
                    <div style="display: flex; justify-content: space-between;">
                        <span>Member Since</span>
                        <span style="color: var(--white); font-weight: 700;">Jan 2026</span>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <span>Verification</span>
                        <span style="color: var(--success); font-weight: 700; display:flex; align-items:center; gap:4px;"><span class="material-icons-round" style="font-size: 0.9rem;">verified</span> Verified</span>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <span>Avg Rating</span>
                        <span style="color: var(--orange-glow); font-weight: 700;">4.8 ⭐</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; border-top: 1px solid rgba(255,255,255,0.06); padding-top: 15px; margin-top: 5px;">
                        <span>Direct Contact</span>
                        <a href="tel:<?= htmlspecialchars($job['employer_phone']) ?>" style="color: var(--orange); font-weight: 800; text-decoration: none; display: flex; align-items: center; gap: 4px;">
                            <span class="material-icons-round" style="font-size: 1rem;">phone</span> <?= htmlspecialchars($job['employer_phone'] ?: 'N/A') ?>
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="card reveal" style="padding: 30px; background: var(--charcoal-mid);">
                 <h3 style="font-size: 1.1rem; font-weight: 800; margin-bottom: 15px;">Safety Tips</h3>
                 <ul style="font-size: 0.82rem; color: var(--gray-400); display: flex; flex-direction: column; gap: 10px; padding-left: 15px; list-style-type: circle;">
                      <li>Never share your OTP or bank details before reaching job site.</li>
                      <li>Check employer ratings before applying.</li>
                      <li>Agree on work hours and wages via direct chat first.</li>
                 </ul>
            </div>
        </div>
    </div>
</div>

<script>
async function applyToJob(jobId) {
    if (!confirm('Submit your application for this position?')) return;
    try {
        const formData = new FormData();
        formData.append('action', 'apply_job');
        formData.append('job_id', jobId);
        
        const res = await GigFair.api('jobs.php', 'POST', formData);
        if (res.success) {
            GigFair.toast('Application submitted! Good luck hero!', 'success');
            setTimeout(() => window.location.href='dashboard.php#my-applications', 1500);
        } else {
            GigFair.toast(res.message, 'error');
        }
    } catch (err) {
        GigFair.toast('Network error. Check your connection.', 'error');
    }
}
</script>

<?php require_once 'includes/footer.php'; ?>
