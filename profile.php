<?php
require_once 'includes/config.php';
$id = $_GET['id'] ?? 0;
if (!$id) { header('Location: workers.php'); exit; }

$db = getDB();
$stmt = $db->prepare("SELECT u.*, wp.* FROM users u JOIN worker_profiles wp ON u.id = wp.user_id WHERE u.id = ? AND u.role='worker'");
$stmt->execute([$id]);
$worker = $stmt->fetch();

if (!$worker) { header('Location: workers.php'); exit; }

$pageTitle = $worker['name'] . ' Profile';
require_once 'includes/header.php';

// Fetch portfolio items
$stmt = $db->prepare("SELECT * FROM portfolio_items WHERE worker_id = ? ORDER BY created_at DESC");
$stmt->execute([$id]);
$portfolio = $stmt->fetchAll();

// Fetch reviews
$stmt = $db->prepare("SELECT r.*, u.name as reviewer_name, u.avatar as reviewer_avatar FROM reviews r JOIN users u ON r.reviewer_id = u.id WHERE r.worker_id = ? ORDER BY r.created_at DESC");
$stmt->execute([$id]);
$reviews = $stmt->fetchAll();
?>

<div class="section-sm" style="padding-top: 100px;">
    <!-- Profile Header Banner -->
    <div class="card reveal" style="padding: 0; overflow: hidden; position: relative; margin-bottom: 40px; border-radius: var(--radius-xl);">
        <div style="height: 180px; background: var(--gradient-main); position: relative; overflow: hidden;">
            <div style="position: absolute; inset: 0; background: url('https://www.transparenttextures.com/patterns/cubes.png'); opacity: 0.1;"></div>
            <div style="position: absolute; right: 40px; top: 40px; opacity: 0.15; transform: scale(3.5);"><span class="material-icons-round" style="font-size: 5rem; color: var(--white);">engineering</span></div>
        </div>
        
        <div style="padding: 0 40px 30px; position: relative;">
            <div style="display: flex; align-items: flex-end; gap: 30px; margin-top: -80px; flex-wrap: wrap;">
                <?php if ($worker['avatar']): ?>
                    <img src="<?= UPLOAD_URL . $worker['avatar'] ?>" class="avatar avatar-xl" style="border: 6px solid var(--charcoal); box-shadow: var(--shadow-lg);" alt="<?= htmlspecialchars($worker['name']) ?>">
                <?php else: ?>
                    <div class="avatar avatar-xl" style="border: 6px solid var(--charcoal); box-shadow: var(--shadow-lg); font-size: 4rem;"><?= strtoupper(substr($worker['name'],0,1)) ?></div>
                <?php endif; ?>

                <div style="flex: 1; padding-bottom: 5px;">
                    <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 10px;">
                        <h1 style="font-size: 2.2rem; font-weight: 800; color: var(--white);"><?= htmlspecialchars($worker['name']) ?></h1>
                        <span class="badge badge-<?= $worker['availability'] ?>" style="padding: 6px 14px; font-size: 0.85rem; font-weight: 800;"><?= strtoupper($worker['availability']) ?></span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 20px; flex-wrap: wrap; color: var(--gray-400); font-weight: 600; font-size: 1rem;">
                        <span style="display: flex; align-items: center; gap: 6px;"><span class="material-icons-round" style="color: var(--orange);">engineering</span> <?= htmlspecialchars($worker['category']) ?></span>
                        <span style="display: flex; align-items: center; gap: 6px;"><span class="material-icons-round" style="color: var(--orange);">location_on</span> <?= htmlspecialchars($worker['city']) ?></span>
                        <a href="tel:<?= htmlspecialchars($worker['phone']) ?>" style="display: flex; align-items: center; gap: 6px; color: inherit; text-decoration: none;"><span class="material-icons-round" style="color: var(--orange);">phone</span> <?= htmlspecialchars($worker['phone'] ?: 'No Phone') ?></a>
                        <span style="display: flex; align-items: center; gap: 6px;"><span class="material-icons-round" style="color: var(--orange);">star</span> <?= number_format($worker['rating'] ?? 0, 1) ?> (<?= $worker['total_reviews'] ?? 0 ?> Reviews)</span>
                    </div>
                </div>

                <div style="display: flex; gap: 15px; margin-bottom: 5px;">
                    <button class="btn btn-ghost" onclick="copyProfileLink()"><span class="material-icons-round">share</span> Share</button>
                    <?php if ($isLoggedIn && $user['role'] === 'employer'): ?>
                        <button class="btn btn-primary btn-lg" onclick="openHiringModal()">Hire Now <span class="material-icons-round">arrow_forward</span></button>
                    <?php elseif (!$isLoggedIn): ?>
                        <a href="login.php" class="btn btn-primary btn-lg">Login to Hire</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Layout Grid -->
    <div class="grid-3" style="grid-template-columns: 1fr 2fr; gap: 40px; align-items: start;">
        
        <!-- Sidebar: Info Cards -->
        <div style="display: flex; flex-direction: column; gap: 20px;">
            <div class="card reveal" style="padding: 24px;">
                <h3 style="font-size: 1.1rem; border-bottom: 1px solid rgba(255,255,255,0.06); padding-bottom: 15px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
                    <span class="material-icons-round" style="color: var(--orange);">info</span> Worker Details
                </h3>
                <div style="display: flex; flex-direction: column; gap: 18px;">
                    <div style="display:flex; justify-content:space-between; align-items:center;">
                        <span style="color: var(--gray-400); font-size: 0.9rem;">Experience</span>
                        <span style="font-weight: 700; color: var(--white);"><?= (int)($worker['experience_yrs'] ?? 0) ?>+ Years</span>
                    </div>
                    <div style="display:flex; justify-content:space-between; align-items:center;">
                        <span style="color: var(--gray-400); font-size: 0.9rem;">Daily Rate</span>
                        <span style="font-weight: 700; color: var(--success); font-size: 1.1rem;">
                            <?= $worker['daily_rate'] ? '₹' . number_format($worker['daily_rate']) : 'Negotiable' ?>
                        </span>
                    </div>
                    <div style="display:flex; justify-content:space-between; align-items:center;">
                        <span style="color: var(--gray-400); font-size: 0.9rem;">Hourly Rate</span>
                        <span style="font-weight: 700; color: var(--info);">
                            <?= $worker['hourly_rate'] ? '₹' . number_format($worker['hourly_rate']) : 'Negotiable' ?>
                        </span>
                    </div>
                    <div style="display:flex; justify-content:space-between; align-items:center;">
                        <span style="color: var(--gray-400); font-size: 0.9rem;">Languages</span>
                        <span style="font-weight: 700; color: var(--white);"><?= htmlspecialchars($worker['languages'] ?: 'English') ?></span>
                    </div>
                    <div style="display:flex; justify-content:space-between; align-items:center;">
                        <span style="color: var(--gray-400); font-size: 0.9rem;">Total Jobs</span>
                        <span style="font-weight: 700; color: var(--white);"><?= (int)($worker['total_jobs'] ?? 0) ?> Completed</span>
                    </div>
                    <div style="display:flex; justify-content:space-between; align-items:center; border-top: 1px solid rgba(255,255,255,0.06); padding-top: 15px; margin-top: 5px;">
                        <span style="color: var(--gray-400); font-size: 0.9rem;">Direct Contact</span>
                        <a href="tel:<?= htmlspecialchars($worker['phone']) ?>" style="font-weight: 700; color: var(--orange); text-decoration: none; display: flex; align-items: center; gap: 5px;">
                            <span class="material-icons-round" style="font-size: 1.1rem;">phone</span> <?= htmlspecialchars($worker['phone'] ?: 'N/A') ?>
                        </a>
                    </div>
                </div>
            </div>

            <div class="card card-purple reveal" style="padding: 24px;">
                <h3 style="font-size: 1.1rem; border-bottom: 1px solid rgba(123,47,190,0.2); padding-bottom: 15px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
                    <span class="material-icons-round" style="color: var(--orange);">terminal</span> Skills & Tools
                </h3>
                <div class="skill-chips">
                    <?php 
                    $skills = explode(',', $worker['skills'] ?: '');
                    foreach ($skills as $skill): if (!$skill) continue;
                    ?>
                        <span class="tag tag-orange"><?= htmlspecialchars(trim($skill)) ?></span>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <div class="card reveal" style="padding: 24px;">
                <h3 style="font-size: 1.1rem; border-bottom: 1px solid rgba(255,255,255,0.06); padding-bottom: 15px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
                    <span class="material-icons-round" style="color: var(--orange);">location_on</span> Area Coverage
                </h3>
                <p style="font-size: 0.92rem; color: var(--gray-400); line-height: 1.6;"><?= htmlspecialchars($worker['address'] ?: 'Available for work in and around ' . $worker['city']) ?></p>
            </div>
        </div>

        <!-- Main Content: Bio, Portfolio, Reviews -->
        <div style="display: flex; flex-direction: column; gap: 30px;">
            
            <!-- Bio Section -->
            <div class="card reveal" style="padding: 30px;">
                <h2 style="font-size: 1.4rem; font-weight: 800; margin-bottom: 18px; display: flex; align-items: center; gap: 12px;">
                    <span class="material-icons-round" style="color: var(--orange);">description</span> About Me
                </h2>
                <div style="font-size: 1rem; line-height: 1.8; color: var(--gray-200);">
                    <?= nl2br(htmlspecialchars($worker['bio'] ?: "I am a skilled " . $worker['category'] . " based in " . $worker['city'] . ". I take pride in delivering quality work on time and ensuring customer satisfaction with a fair pricing model.")) ?>
                </div>
            </div>

            <!-- Portfolio Section -->
            <div class="card reveal" style="padding: 30px;">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 25px;">
                    <h2 style="font-size: 1.4rem; font-weight: 800; display: flex; align-items: center; gap: 12px;">
                        <span class="material-icons-round" style="color: var(--orange);">photo_library</span> Work Portfolio
                    </h2>
                    <span style="font-size: 0.85rem; color: var(--gray-400); font-weight: 600;">(<?= count($portfolio) ?> Items)</span>
                </div>
                
                <?php if (empty($portfolio)): ?>
                    <div style="text-align:center; padding: 40px; background: rgba(255,111,0,0.05); border: 2px dashed rgba(255,111,0,0.1); border-radius: var(--radius-lg);">
                        <p style="color: var(--gray-400); font-style: italic;">No portfolio images uploaded yet.</p>
                    </div>
                <?php else: ?>
                    <div class="grid-2" style="gap: 20px;">
                        <?php foreach ($portfolio as $item): ?>
                        <div class="card" style="padding: 0; overflow: hidden; border: 1px solid rgba(255,255,255,0.06);">
                            <img src="<?= UPLOAD_URL . $item['image'] ?>" style="width: 100%; height: 200px; object-fit: cover;" alt="<?= htmlspecialchars($item['title']) ?>">
                            <div style="padding: 15px;">
                                <h4 style="font-size: 0.95rem; font-weight: 700; margin-bottom: 4px;"><?= htmlspecialchars($item['title']) ?></h4>
                                <p style="font-size:0.78rem; color: var(--gray-400); line-height: 1.5;"><?= htmlspecialchars($item['description']) ?></p>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Reviews Section -->
            <div class="card reveal" style="padding: 30px;">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 25px;">
                    <h2 style="font-size: 1.4rem; font-weight: 800; display: flex; align-items: center; gap: 12px;">
                        <span class="material-icons-round" style="color: var(--orange);">reviews</span> Verified Reviews
                    </h2>
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <div class="stars">
                            <?php for($i=1;$i<=5;$i++): ?>
                                <span class="star material-icons-round <?= $i <= round($worker['rating'] ?? 0) ? 'filled' : '' ?>" style="font-size:1.1rem">star</span>
                            <?php endfor; ?>
                        </div>
                        <span style="font-weight: 800; font-size: 1.2rem; color: var(--orange-glow);"><?= number_format($worker['rating'] ?? 0, 1) ?></span>
                    </div>
                </div>

                <?php if (empty($reviews)): ?>
                    <div style="text-align:center; padding: 40px; background: rgba(75,0,130,0.05); border-radius: var(--radius-lg);">
                        <p style="color: var(--gray-400); font-style: italic;">No reviews yet. Be the first to hire and rate this worker!</p>
                    </div>
                <?php else: ?>
                    <div style="display: flex; flex-direction: column; gap: 18px;">
                        <?php foreach ($reviews as $rev): ?>
                        <div style="padding: 20px; background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.05); border-radius: var(--radius-lg);">
                            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;">
                                <div style="display: flex; align-items: center; gap: 12px;">
                                    <?php if ($rev['reviewer_avatar']): ?>
                                        <img src="<?= UPLOAD_URL . $rev['reviewer_avatar'] ?>" class="avatar avatar-sm" alt="">
                                    <?php else: ?>
                                        <div class="avatar avatar-sm"><?= strtoupper(substr($rev['reviewer_name'],0,1)) ?></div>
                                    <?php endif; ?>
                                    <div>
                                        <div style="font-weight: 700; font-size: 0.9rem;"><?= htmlspecialchars($rev['reviewer_name']) ?></div>
                                        <div style="font-size: 0.75rem; color: var(--gray-600);"><?= date('d F Y', strtotime($rev['created_at'])) ?></div>
                                    </div>
                                </div>
                                <div class="stars">
                                    <?php for($i=1;$i<=5;$i++): ?>
                                        <span class="star material-icons-round <?= $i <= (int)$rev['rating'] ? 'filled' : '' ?>" style="font-size:0.85rem">star</span>
                                    <?php endfor; ?>
                                </div>
                            </div>
                            <p style="font-size: 0.9rem; color: var(--gray-200); line-height: 1.6; font-style: italic;">"<?= htmlspecialchars($rev['comment']) ?>"</p>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

        </div>
    </div>
</div>

<!-- Hiring Modal -->
<div class="modal-overlay" id="hire-modal">
    <div class="modal card-glass" style="max-width: 500px;">
        <div class="modal-header">
            <h3 class="modal-title">Send Job Offer to <?= htmlspecialchars($worker['name']) ?></h3>
            <span class="material-icons-round modal-close" onclick="GigFair.closeModal('hire-modal')">close</span>
        </div>
        <form id="hire-form">
            <input type="hidden" name="worker_id" value="<?= $id ?>">
            <div class="form-group">
                <label class="form-label">Job Title</label>
                <input type="text" name="title" class="form-control" placeholder="e.g. Electrical wiring for new house" required>
            </div>
            <div class="form-group">
                <label class="form-label">Offer Amount (₹)</label>
                <input type="number" name="budget" class="form-control" placeholder="<?= number_format($worker['daily_rate'] ?? 0) ?>" value="<?= $worker['daily_rate'] ?? 0 ?>" required>
            </div>
            <div class="form-group">
                <label class="form-label">Message / Details</label>
                <textarea name="message" class="form-control" rows="4" placeholder="Describe the job and requirements..." required></textarea>
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 14px; margin-top: 20px;">
                Send Direct Message <span class="material-icons-round">send</span>
            </button>
        </form>
    </div>
</div>

<script>
function copyProfileLink() {
    navigator.clipboard.writeText(window.location.href);
    GigFair.toast('Profile link copied to clipboard!', 'success');
}

function openHiringModal() {
    GigFair.openModal('hire-modal');
}

document.getElementById('hire-form').addEventListener('submit', async (e) => {
    e.preventDefault();
    const formData = new FormData(e.target);
    formData.append('action', 'direct_hire');

    const btn = e.target.querySelector('button');
    btn.disabled = true;
    btn.innerHTML = `<span class="material-icons-round animate-spin">sync</span> Sending...`;

    try {
        const res = await GigFair.api('messages.php', 'POST', formData);
        if (res.success) {
            GigFair.toast('Message sent successfully!', 'success');
            GigFair.closeModal('hire-modal');
            setTimeout(() => window.location.href = 'dashboard.php#messages', 1000);
        } else {
            GigFair.toast(res.message, 'error');
            btn.disabled = false;
            btn.innerHTML = `Send Direct Message <span class="material-icons-round">send</span>`;
        }
    } catch (err) {
        GigFair.toast('Something went wrong.', 'error');
        btn.disabled = false;
        btn.innerHTML = `Send Direct Message <span class="material-icons-round">send</span>`;
    }
});
</script>

<?php require_once 'includes/footer.php'; ?>
