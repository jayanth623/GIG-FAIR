<?php
require_once 'includes/config.php';
$pageTitle = 'Find Skilled Workers';
require_once 'includes/header.php';

$db = getDB();
$q = $_GET['q'] ?? '';
$category = $_GET['category'] ?? '';
$city = $_GET['city'] ?? '';
$sort = $_GET['sort'] ?? 'rating_desc';

$sql = "SELECT u.id, u.name, u.avatar, u.city, u.phone, wp.category, wp.rating, wp.total_reviews, wp.availability, wp.daily_rate, wp.experience_yrs
        FROM users u
        JOIN worker_profiles wp ON wp.user_id = u.id
        WHERE u.role='worker'";

$params = [];
if ($q) {
    $sql .= " AND (u.name LIKE ? OR wp.skills LIKE ? OR wp.category LIKE ?)";
    $params[] = "%$q%"; $params[] = "%$q%"; $params[] = "%$q%";
}
if ($category) {
    $sql .= " AND wp.category = ?";
    $params[] = $category;
}
if ($city) {
    $sql .= " AND u.city LIKE ?";
    $params[] = "%$city%";
}

switch ($sort) {
    case 'rating_desc': $sql .= " ORDER BY wp.rating DESC, wp.total_reviews DESC"; break;
    case 'rate_asc':   $sql .= " ORDER BY wp.daily_rate ASC"; break;
    case 'rate_desc':  $sql .= " ORDER BY wp.daily_rate DESC"; break;
    case 'exp_desc':   $sql .= " ORDER BY wp.experience_yrs DESC"; break;
    default:           $sql .= " ORDER BY wp.rating DESC"; break;
}

$stmt = $db->prepare($sql);
$stmt->execute($params);
$workers = $stmt->fetchAll();

$categories = $db->query("SELECT * FROM job_categories ORDER BY name")->fetchAll();
?>

<div class="section-sm" style="padding-top: 100px;">
    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 30px; gap: 20px; flex-wrap: wrap;">
        <div>
            <h1 style="font-size: 2rem; font-weight: 800;"><span class="highlight">Find Skilled</span> Professionals</h1>
            <p style="color: var(--gray-400);">Browse through thousands of verified workers across India.</p>
        </div>
        <div style="display: flex; gap: 10px; align-items: center;">
            <label style="font-size: 0.85rem; font-weight: 600; color: var(--gray-400);">Sort by:</label>
            <select class="form-control" style="width: 160px;" onchange="location.href='?<?= http_build_query(array_merge($_GET, ['sort' => ''])) ?>'.replace('sort=', 'sort='+this.value)">
                <option value="rating_desc" <?= $sort == 'rating_desc' ? 'selected' : '' ?>>Top Rated</option>
                <option value="rate_asc" <?= $sort == 'rate_asc' ? 'selected' : '' ?>>Price: Low to High</option>
                <option value="rate_desc" <?= $sort == 'rate_desc' ? 'selected' : '' ?>>Price: High to Low</option>
                <option value="exp_desc" <?= $sort == 'exp_desc' ? 'selected' : '' ?>>Most Experienced</option>
            </select>
        </div>
    </div>

    <div class="dashboard-layout" style="padding-top: 0; min-height: auto; gap: 30px;">
        <!-- Filters Sidebar -->
        <div class="card card-purple reveal" style="width: 300px; min-width: 300px; height: fit-content; padding: 24px; position: sticky; top: 100px;">
            <h3 style="font-size: 1.1rem; font-weight: 700; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
                <span class="material-icons-round" style="color: var(--orange);">filter_list</span> Filter Results
            </h3>
            
            <form action="workers.php" method="GET">
                <div class="form-group">
                    <label class="form-label">Search Keywords</label>
                    <input type="text" name="q" class="form-control" placeholder="Skill or name..." value="<?= htmlspecialchars($q) ?>">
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
                    <input type="text" name="city" class="form-control" placeholder="Chennai, Coimbatore..." value="<?= htmlspecialchars($city) ?>">
                </div>

                <div class="form-group" style="margin-top: 30px;">
                    <button type="submit" class="btn btn-primary" style="width: 100%;">Apply Filters</button>
                    <a href="workers.php" class="btn btn-ghost" style="width: 100%; margin-top: 10px;">Reset All</a>
                </div>
            </form>
        </div>

        <!-- Workers Grid -->
        <div style="flex: 1;">
            <?php if (empty($workers)): ?>
                <div class="card" style="padding: 60px; text-align: center;">
                    <span class="material-icons-round" style="font-size: 4rem; color: var(--gray-600); margin-bottom: 20px;">search_off</span>
                    <h2>No Workers Found</h2>
                    <p style="color: var(--gray-400); margin-top: 10px;">Try adjusting your filters or search keywords.</p>
                </div>
            <?php else: ?>
                <div class="grid-3" style="grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));">
                <?php foreach ($workers as $w): ?>
                    <div class="worker-card animate-fadeInUp">
                        <div class="worker-top">
                            <?php if ($w['avatar']): ?>
                                <img src="<?= UPLOAD_URL . $w['avatar'] ?>" alt="<?= htmlspecialchars($w['name']) ?>" class="avatar avatar-md" data-name="<?= htmlspecialchars($w['name']) ?>">
                            <?php else: ?>
                                <div class="avatar avatar-md" data-name="<?= htmlspecialchars($w['name']) ?>"><?= strtoupper(substr($w['name'],0,1)) ?></div>
                            <?php endif; ?>
                            <div class="worker-info">
                                <div class="name"><?= htmlspecialchars($w['name']) ?></div>
                                <div class="category"><?= htmlspecialchars($w['category']) ?></div>
                                <div class="location"><span class="material-icons-round" style="font-size:0.8rem">location_on</span><?= htmlspecialchars($w['city'] ?? 'India') ?></div>
                            </div>
                        </div>
                        <div style="margin: 10px 0;">
                            <div style="font-size: 0.82rem; color: var(--gray-400); margin-bottom: 6px;">Skills & Exp:</div>
                            <div style="font-weight: 600; font-size: 0.88rem;"><?= (int)$w['experience_yrs'] ?>+ Years Experience</div>
                        </div>
                        <div class="worker-rating">
                            <div class="stars">
                                <?php for($s=1;$s<=5;$s++): ?>
                                    <span class="star material-icons-round <?= $s <= round($w['rating'] ?? 0) ? 'filled' : '' ?>" style="font-size:0.95rem">star</span>
                                <?php endfor; ?>
                            </div>
                            <span class="score"><?= number_format($w['rating'] ?? 0, 1) ?></span>
                            <span class="count">(<?= $w['total_reviews'] ?>)</span>
                        </div>
                        <div style="margin-top: 10px; padding: 10px; background: rgba(255,111,0,0.05); border-radius: var(--radius-md); border-left: 3px solid var(--orange);">
                           <a href="tel:<?= htmlspecialchars($w['phone']) ?>" style="display: flex; align-items: center; gap: 8px; color: var(--orange); text-decoration: none; font-weight: 700; font-size: 0.95rem;">
                                <span class="material-icons-round" style="font-size: 1.1rem;">phone</span> <?= htmlspecialchars($w['phone'] ?: 'N/A') ?>
                           </a>
                        </div>
                        <div class="worker-footer" style="border-top: 1px solid rgba(255,255,255,0.06); padding-top: 15px; margin-top: 5px;">
                            <div class="worker-wage"><?= $w['daily_rate'] ? '₹'.number_format($w['daily_rate'] ?? 0) : 'Negotiable' ?> <span>/day</span></div>
                            <span class="badge badge-<?= $w['availability'] ?>"><?= ucfirst($w['availability']) ?></span>
                        </div>
                        <a href="profile.php?id=<?= $w['id'] ?>" class="btn btn-primary btn-sm" style="margin-top: 10px; width: 100%;">View Full Profile</a>
                    </div>
                <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
