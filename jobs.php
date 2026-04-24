<?php
require_once 'includes/config.php';
$pageTitle = 'Browse Job Opportunities';
require_once 'includes/header.php';

$db = getDB();
$q = $_GET['q'] ?? '';
$category = $_GET['category'] ?? '';
$city = $_GET['city'] ?? '';
$type = $_GET['type'] ?? '';

$sql = "SELECT j.*, u.name as employer_name, u.avatar as employer_avatar, u.phone as employer_phone, c.name as category_name, c.icon as category_icon
        FROM jobs j
        JOIN users u ON j.employer_id = u.id
        JOIN job_categories c ON j.category_id = c.id
        WHERE j.status='open'";

$params = [];
if ($q) {
    $sql .= " AND (j.title LIKE ? OR j.description LIKE ?)";
    $params[] = "%$q%"; $params[] = "%$q%";
}
if ($category) {
    $sql .= " AND c.name = ?";
    $params[] = $category;
}
if ($city) {
    $sql .= " AND j.city LIKE ?";
    $params[] = "%$city%";
}
if ($type) {
    $sql .= " AND j.job_type = ?";
    $params[] = $type;
}

$sql .= " ORDER BY j.created_at DESC";

$stmt = $db->prepare($sql);
$stmt->execute($params);
$jobs = $stmt->fetchAll();

$categories = $db->query("SELECT * FROM job_categories ORDER BY name")->fetchAll();
?>

<div class="section-sm" style="padding-top: 100px;">
    <div style="display: flex; align-items: start; justify-content: space-between; margin-bottom: 30px; gap: 20px; flex-wrap: wrap;">
        <div>
            <h1 style="font-size: 2rem; font-weight: 800;"><span class="highlight">Latest Job</span> Feed</h1>
            <p style="color: var(--gray-400);">Browse and apply for the latest blue-collar jobs in India.</p>
        </div>
        <a href="<?= $isLoggedIn ? 'dashboard.php#post-job' : 'register.php?role=employer' ?>" class="btn btn-primary btn-lg">
            Post a Job <span class="material-icons-round">add_circle</span>
        </a>
    </div>

    <div class="dashboard-layout" style="padding-top: 0; min-height: auto; gap: 30px;">
        <!-- Filters Sidebar -->
        <div class="card card-purple reveal" style="width: 320px; min-width: 320px; height: fit-content; padding: 24px; position: sticky; top: 100px;">
            <h3 style="font-size: 1.1rem; font-weight: 700; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
                <span class="material-icons-round" style="color: var(--orange);">search</span> Find Jobs
            </h3>
            
            <form action="jobs.php" method="GET">
                <div class="form-group">
                    <label class="form-label">Job Title / Keywords</label>
                    <input type="text" name="q" class="form-control" placeholder="Plumbing work, AC..." value="<?= htmlspecialchars($q) ?>">
                </div>

                <div class="form-group">
                    <label class="form-label">Category</label>
                    <select name="category" class="form-control">
                        <option value="">All Categories</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= htmlspecialchars($cat['name']) ?>" <?= $category == $cat['name'] ? 'selected' : '' ?>><?= htmlspecialchars($cat['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Location (City)</label>
                    <input type="text" name="city" class="form-control" placeholder="Bangalore, Chennai..." value="<?= htmlspecialchars($city) ?>">
                </div>

                <div class="form-group">
                    <label class="form-label">Job Type</label>
                    <select name="type" class="form-control">
                        <option value="">Any Type</option>
                        <option value="one_time" <?= $type == 'one_time' ? 'selected' : '' ?>>One Time Job</option>
                        <option value="part_time" <?= $type == 'part_time' ? 'selected' : '' ?>>Part Time</option>
                        <option value="full_time" <?= $type == 'full_time' ? 'selected' : '' ?>>Full Time</option>
                        <option value="contract" <?= $type == 'contract' ? 'selected' : '' ?>>Contract</option>
                    </select>
                </div>

                <div class="form-group" style="margin-top: 30px;">
                    <button type="submit" class="btn btn-primary" style="width: 100%;">Search Jobs</button>
                    <a href="jobs.php" class="btn btn-ghost" style="width: 100%; margin-top: 10px;">Reset All</a>
                </div>
            </form>
        </div>

        <!-- Jobs List -->
        <div style="flex: 1;">
            <?php if (empty($jobs)): ?>
                <div class="card" style="padding: 60px; text-align: center;">
                    <span class="material-icons-round" style="font-size: 4rem; color: var(--gray-600); margin-bottom: 20px;">work_off</span>
                    <h2>No Open Jobs Found</h2>
                    <p style="color: var(--gray-400); margin-top: 10px;">Try adjusting your filters or search keywords.</p>
                </div>
            <?php else: ?>
                <div style="display: flex; flex-direction: column; gap: 20px;">
                <?php foreach ($jobs as $j): ?>
                    <div class="card reveal" style="padding: 24px; display: flex; flex-direction: column; gap: 15px;">
                        <div style="display: flex; align-items: flex-start; justify-content: space-between; flex-wrap: wrap; gap: 10px;">
                            <div style="display: flex; gap: 18px; align-items: start;">
                                <div class="stat-icon orange" style="width: 60px; height: 60px; font-size: 1.8rem; border-radius: var(--radius-lg);">
                                    <span class="material-icons-round"><?= htmlspecialchars($j['category_icon'] ?? 'work') ?></span>
                                </div>
                                <div style="flex: 1;">
                                    <h3 style="font-size: 1.2rem; font-weight: 800; margin-bottom: 4px; color: var(--white);"><?= htmlspecialchars($j['title']) ?></h3>
                                    <div style="display: flex; align-items: center; gap: 15px; flex-wrap: wrap; font-size: 0.82rem; color: var(--gray-400);">
                                        <span style="display: flex; align-items: center; gap: 5px;"><span class="material-icons-round" style="font-size: 1rem; color: var(--orange);">business</span> <?= htmlspecialchars($j['employer_name']) ?></span>
                                        <a href="tel:<?= htmlspecialchars($j['employer_phone']) ?>" style="display: flex; align-items: center; gap: 5px; color: var(--orange); text-decoration: none; font-weight: 700;"><span class="material-icons-round" style="font-size: 1rem;">phone</span> <?= htmlspecialchars($j['employer_phone'] ?: 'N/A') ?></a>
                                        <span style="display: flex; align-items: center; gap: 5px;"><span class="material-icons-round" style="font-size: 1rem; color: var(--orange);">location_on</span> <?= htmlspecialchars($j['city']) ?></span>
                                        <span style="display: flex; align-items: center; gap: 5px;"><span class="material-icons-round" style="font-size: 1rem; color: var(--orange);">history</span> <?= date('d M Y', strtotime($j['created_at'])) ?></span>
                                    </div>
                                </div>
                            </div>
                            <div style="text-align: right; min-width: 140px;">
                                <div style="font-size: 1.15rem; font-weight: 800; color: var(--success);">₹<?= number_format($j['budget_min'] ?? 0) ?> - ₹<?= number_format($j['budget_max'] ?? 0) ?></div>
                                <div style="font-size: 0.78rem; font-weight: 600; color: var(--gray-400); margin-top: 3px;"><?= ucfirst(str_replace('_', ' ', $j['job_type'])) ?></div>
                            </div>
                        </div>

                        <div style="font-size: 0.92rem; color: var(--gray-400); line-height: 1.6; margin-top: 5px;">
                            <?= nl2br(htmlspecialchars(strlen($j['description']) > 240 ? substr($j['description'], 0, 240) . '...' : $j['description'])) ?>
                        </div>

                        <div style="display: flex; justify-content: space-between; align-items: center; padding-top: 15px; border-top: 1px solid rgba(255,255,255,0.06);">
                            <div class="tag tag-orange"><span class="material-icons-round" style="font-size: 0.9rem;">check_circle</span> Verified Post</div>
                            <div style="display: flex; gap: 10px;">
                                <a href="job-details.php?id=<?= $j['id'] ?>" class="btn btn-ghost btn-sm">View Details</a>
                                <?php if ($isLoggedIn && $user['role'] === 'worker'): ?>
                                    <button class="btn btn-primary btn-sm" onclick="applyToJob(<?= $j['id'] ?>)">Apply Now</button>
                                <?php elseif (!$isLoggedIn): ?>
                                    <a href="login.php" class="btn btn-primary btn-sm">Login to Apply</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
async function applyToJob(jobId) {
    if (!confirm('Are you sure you want to apply for this job?')) return;
    try {
        const formData = new FormData();
        formData.append('action', 'apply_job');
        formData.append('job_id', jobId);
        
        const res = await GigFair.api('jobs.php', 'POST', formData);
        if (res.success) {
            GigFair.toast(res.message, 'success');
        } else {
            GigFair.toast(res.message, 'error');
        }
    } catch (err) {
        GigFair.toast('Something went wrong. Please try again.', 'error');
    }
}
</script>

<?php require_once 'includes/footer.php'; ?>
