<?php
$pageTitle = 'Home — Blue-Collar Job Marketplace';
require_once 'includes/header.php';

try {
    // Fetch categories
    $db = getDB();
    $categories = $db->query("SELECT * FROM job_categories ORDER BY id")->fetchAll();
    // Top workers
    $topWorkers = $db->query("
      SELECT u.id, u.name, u.avatar, u.city, u.phone, wp.category, wp.rating, wp.total_reviews, wp.availability, wp.daily_rate
      FROM users u
      JOIN worker_profiles wp ON wp.user_id = u.id
      WHERE u.role='worker' AND wp.availability != 'unavailable'
      ORDER BY wp.rating DESC, wp.total_reviews DESC LIMIT 8
    ")->fetchAll();
    // Stats
    $totalWorkers   = $db->query("SELECT COUNT(*) FROM users WHERE role='worker'")->fetchColumn();
    $totalJobs      = $db->query("SELECT COUNT(*) FROM jobs")->fetchColumn();
    $totalEmployers = $db->query("SELECT COUNT(*) FROM users WHERE role='employer'")->fetchColumn();
} catch (Exception $e) {
    echo "<div style='padding:100px 5%; text-align:center; color:#FF5252; background:var(--charcoal-mid); border:2px dashed var(--orange)'>
            <h2 style='color:#FFB300'>⚠️ Database Connection Error</h2>
            <p>Please ensure you have created the database 'gig_fair' and imported the 'database.sql' file.</p>
            <p style='font-size:0.85rem; color:#9E9E9E'>(Internal Error: " . $e->getMessage() . ")</p>
            <br><a href='check_db.php' class='btn btn-primary'>Run Check Tool</a>
          </div>";
    // Define empty arrays so rest of page doesn't crash
    $categories = []; $topWorkers = []; $totalWorkers = 0; $totalJobs = 0; $totalEmployers = 0;
}
?>
<style>
/* ── Hero ─────────────────────────────────────────── */
.hero {
  position: relative; min-height: 100vh;
  display: flex; align-items: center;
  overflow: hidden; padding-top: 70px;
}
.hero-video-wrap {
  position: absolute; inset: 0; z-index: 0; overflow: hidden;
  background: radial-gradient(circle at center, var(--charcoal-mid) 0%, var(--charcoal) 100%);
}
.hero-video {
  width: 100%; height: 100%; object-fit: cover;
  opacity: 0.4; filter: saturate(1.2) contrast(1.1) brightness(0.7);
}
.hero-overlay {
  position: absolute; inset: 0;
  background: linear-gradient(135deg,
    rgba(28,0,56,0.88) 0%,
    rgba(75,0,130,0.72) 40%,
    rgba(255,111,0,0.15) 100%
  );
  z-index: 1;
}
.hero-particles { position: absolute; inset: 0; z-index: 2; pointer-events: none; }
.particle {
  position: absolute; border-radius: 50%;
  background: radial-gradient(circle, rgba(255,111,0,0.6) 0%, transparent 70%);
  animation: float 4s ease-in-out infinite;
}
.hero-content {
  position: relative; z-index: 3;
  max-width: 680px; padding: 0 5%;
}
.hero-badge {
  display: inline-flex; align-items: center; gap: 8px;
  padding: 8px 18px; border-radius: var(--radius-full);
  background: rgba(255,111,0,0.15); border: 1px solid rgba(255,111,0,0.35);
  color: var(--orange); font-size: 0.82rem; font-weight: 700;
  margin-bottom: 24px; letter-spacing: 0.5px;
  animation: fadeInUp 0.5s ease;
}
.hero-title {
  font-size: clamp(2.2rem, 5.5vw, 4rem); font-weight: 900;
  line-height: 1.12; color: var(--white); margin-bottom: 22px;
  animation: fadeInUp 0.6s ease 0.1s both;
}
.hero-highlight {
  background: var(--gradient-orange);
  -webkit-background-clip: text; background-clip: text;
  -webkit-text-fill-color: transparent;
}
.hero-sub {
  font-size: 1.12rem; color: rgba(255,255,255,0.75);
  margin-bottom: 36px; line-height: 1.7;
  animation: fadeInUp 0.6s ease 0.2s both;
}
.hero-ctas {
  display: flex; flex-wrap: wrap; gap: 14px; margin-bottom: 48px;
  animation: fadeInUp 0.6s ease 0.3s both;
}
.hero-stats {
  display: flex; gap: 36px; flex-wrap: wrap;
  animation: fadeInUp 0.6s ease 0.4s both;
}
.hero-stat-val { font-size: 2rem; font-weight: 800; color: var(--orange-glow); }
.hero-stat-label { font-size: 0.82rem; color: rgba(255,255,255,0.6); margin-top: 2px; }

/* Search bar */
.hero-search {
  position: relative; z-index: 3;
  width: 100%; max-width: 800px; margin: 40px auto 0;
  padding: 0 5%;
}
.search-box {
  background: rgba(255,255,255,0.08); backdrop-filter: blur(20px);
  border: 1px solid rgba(255,255,255,0.15); border-radius: var(--radius-xl);
  padding: 8px 8px 8px 20px;
  display: flex; align-items: center; gap: 10px;
  flex-wrap: wrap;
  animation: fadeInUp 0.6s ease 0.5s both;
}
.search-box .search-input {
  flex: 1; min-width: 160px; background: transparent;
  border: none; outline: none; color: var(--white);
  font-size: 0.95rem; font-family: var(--font-main); padding: 8px 0;
}
.search-box .search-input::placeholder { color: rgba(255,255,255,0.5); }
.search-divider { width: 1px; height: 28px; background: rgba(255,255,255,0.2); }
.search-select {
  background: transparent; border: none; outline: none;
  color: rgba(255,255,255,0.8); font-family: var(--font-main); font-size: 0.9rem;
  min-width: 130px; padding: 8px 0;
}
.search-select option { background: var(--charcoal-mid); color: var(--white); }
.search-btn {
  background: var(--gradient-orange); color: var(--white);
  border: none; padding: 14px 28px; border-radius: var(--radius-lg);
  font-size: 0.95rem; font-weight: 700; cursor: pointer;
  transition: var(--transition); white-space: nowrap;
  display: flex; align-items: center; gap: 8px;
}
.search-btn:hover { transform: scale(1.04); box-shadow: var(--shadow-orange); }

/* Category Grid */
.cat-grid { display: grid; grid-template-columns: repeat(5, 1fr); gap: 18px; }
.cat-card {
  background: var(--charcoal-mid); border-radius: var(--radius-lg);
  padding: 28px 18px; text-align: center; border: 1px solid rgba(255,255,255,0.06);
  cursor: pointer; transition: var(--transition); text-decoration: none;
  display: flex; flex-direction: column; align-items: center; gap: 12px;
}
.cat-card:hover {
  transform: translateY(-6px); border-color: rgba(255,111,0,0.4);
  background: rgba(255,111,0,0.06); box-shadow: 0 12px 36px rgba(255,111,0,0.15);
}
.cat-icon {
  width: 60px; height: 60px; border-radius: var(--radius-md);
  background: rgba(255,111,0,0.1); border: 1px solid rgba(255,111,0,0.2);
  display: flex; align-items: center; justify-content: center;
  font-size: 1.6rem; color: var(--orange);
  transition: var(--transition);
}
.cat-card:hover .cat-icon {
  background: var(--gradient-orange); color: var(--white); transform: scale(1.1);
}
.cat-name { font-size: 0.88rem; font-weight: 700; color: var(--cream); }
.cat-wage { font-size: 0.76rem; color: var(--orange); font-weight: 600; }

/* Worker card */
.worker-card {
  background: var(--charcoal-mid); border-radius: var(--radius-lg);
  border: 1px solid rgba(255,255,255,0.06); padding: 24px;
  transition: var(--transition); display: flex; flex-direction: column; gap: 14px;
}
.worker-card:hover { transform: translateY(-5px); border-color: rgba(255,111,0,0.3); box-shadow: var(--shadow-lg); }
.worker-top { display: flex; align-items: flex-start; gap: 14px; }
.worker-info .name { font-size: 1.05rem; font-weight: 700; color: var(--white); }
.worker-info .category { font-size: 0.82rem; color: var(--orange); font-weight: 600; margin-top: 2px; }
.worker-info .location { font-size: 0.78rem; color: var(--gray-400); margin-top: 4px; display: flex; align-items: center; gap: 4px; }
.worker-rating { display: flex; align-items: center; gap: 6px; }
.worker-rating .score { font-weight: 800; color: var(--orange-glow); }
.worker-rating .count { font-size: 0.78rem; color: var(--gray-400); }
.worker-footer { display: flex; align-items: center; justify-content: space-between; }
.worker-wage { font-size: 0.95rem; font-weight: 700; color: var(--cream); }
.worker-wage span { font-size: 0.75rem; font-weight: 400; color: var(--gray-400); }

/* How it works */
.how-step {
  text-align: center; padding: 36px 24px;
  background: var(--charcoal-mid); border-radius: var(--radius-lg);
  border: 1px solid rgba(255,255,255,0.06);
  position: relative; transition: var(--transition);
}
.how-step:hover { border-color: rgba(255,111,0,0.3); transform: translateY(-4px); }
.how-step-num {
  position: absolute; top: -16px; left: 50%; transform: translateX(-50%);
  width: 32px; height: 32px; border-radius: 50%;
  background: var(--gradient-orange); color: var(--white);
  font-size: 0.85rem; font-weight: 800; display: flex; align-items: center; justify-content: center;
}
.how-step-icon {
  font-size: 2.5rem; margin: 16px auto 14px;
  color: var(--orange);
}
.how-step h3 { font-size: 1.05rem; font-weight: 700; margin-bottom: 8px; }
.how-step p { font-size: 0.86rem; color: var(--gray-400); line-height: 1.6; }

/* Wage board */
.wage-item {
  display: flex; align-items: center; gap: 16px;
  padding: 16px 20px; background: var(--charcoal-mid);
  border-radius: var(--radius-md); border: 1px solid rgba(255,255,255,0.06);
  transition: var(--transition);
}
.wage-item:hover { border-color: rgba(255,111,0,0.2); }
.wage-cat-name { min-width: 130px; font-weight: 600; font-size: 0.9rem; }
.wage-amount { min-width: 90px; text-align: right; font-weight: 800; color: var(--orange); }

/* Testimonials */
.testimonial-card {
  background: var(--charcoal-mid); border-radius: var(--radius-lg);
  padding: 28px; border: 1px solid rgba(255,255,255,0.06);
  position: relative; overflow: hidden;
}
.testimonial-card::before {
  content: '"'; position: absolute; top: 10px; right: 20px;
  font-size: 6rem; color: rgba(255,111,0,0.1); font-weight: 900; line-height: 1;
}
.testimonial-text { font-size: 0.92rem; color: var(--gray-200); line-height: 1.7; margin-bottom: 18px; }
.testimonial-author { display: flex; align-items: center; gap: 12px; }
.testimonial-author .name { font-weight: 700; font-size: 0.9rem; }
.testimonial-author .role { font-size: 0.78rem; color: var(--gray-400); }

/* CTA Banner */
.cta-banner {
  background: linear-gradient(135deg, var(--purple-dark) 0%, var(--purple) 50%, rgba(255,111,0,0.2) 100%);
  border-radius: var(--radius-xl); padding: 60px 5%;
  display: flex; align-items: center; justify-content: space-between;
  flex-wrap: wrap; gap: 30px;
  border: 1px solid rgba(123,47,190,0.3);
  position: relative; overflow: hidden;
}
.cta-banner::before {
  content: ''; position: absolute; right: -40px; top: -40px;
  width: 280px; height: 280px; border-radius: 50%;
  background: radial-gradient(circle, rgba(255,111,0,0.25) 0%, transparent 70%);
  pointer-events: none;
}
.cta-banner h2 { font-size: 2rem; font-weight: 900; max-width: 400px; line-height: 1.2; }
.cta-banner p { color: rgba(255,255,255,0.7); margin-top: 10px; }

@media (max-width:1024px) { .cat-grid { grid-template-columns: repeat(3,1fr); } }
@media (max-width:768px)  { .cat-grid { grid-template-columns: repeat(2,1fr); } .hero-ctas { flex-direction: column; } }
@media (max-width:480px)  { .cat-grid { grid-template-columns: repeat(2,1fr); } .hero-stats { gap: 20px; } }
</style>

<!-- ════════════════════ HERO ════════════════════ -->
<section class="hero" id="home">
  <div class="hero-video-wrap">
    <!-- Looping background video: Local file from assets -->
    <video class="hero-video" autoplay muted loop playsinline id="hero-video">
      <source src="assets/videos/hero-bg.mp4" type="video/mp4">
      <!-- Fallback remote video -->
      <source src="https://assets.mixkit.co/videos/preview/mixkit-constructor-working-with-concrete-wall-4190-large.mp4" type="video/mp4">
    </video>
    <div class="hero-overlay"></div>
  </div>

  <!-- Floating particles -->
  <div class="hero-particles" id="particles-container"></div>

  <div class="hero-content">
    <div class="hero-badge">
      <span class="material-icons-round" style="font-size:0.9rem">verified</span>
      India's #1 Blue-Collar Platform
    </div>
    <h1 class="hero-title" data-i18n="hero.title">
      Connecting <span class="hero-highlight">Blue-Collar Heroes</span> with Opportunity
    </h1>
    <p class="hero-sub" data-i18n="hero.subtitle">
      Find skilled workers or great jobs — directly, without middlemen. Fair wages, real opportunities.
    </p>
    <div class="hero-ctas">
      <a href="workers.php" class="btn btn-primary btn-lg">
        <span class="material-icons-round">search</span>
        <span data-i18n="hero.cta1">Find Workers</span>
      </a>
      <a href="<?= $isLoggedIn ? 'dashboard.php' : 'register.php' ?>" class="btn btn-ghost btn-lg">
        <span class="material-icons-round">add_circle</span>
        <span data-i18n="hero.cta2">Post a Job</span>
      </a>
    </div>
    <div class="hero-stats">
      <div>
        <div class="hero-stat-val" data-count="<?= $totalWorkers ?: 5000 ?>" data-suffix="+">0+</div>
        <div class="hero-stat-label" data-i18n="hero.workers">Workers</div>
      </div>
      <div>
        <div class="hero-stat-val" data-count="<?= $totalJobs ?: 1200 ?>" data-suffix="+">0+</div>
        <div class="hero-stat-label" data-i18n="hero.jobs">Jobs Posted</div>
      </div>
      <div>
        <div class="hero-stat-val" data-count="<?= $totalEmployers ?: 800 ?>" data-suffix="+">0+</div>
        <div class="hero-stat-label" data-i18n="hero.employers">Employers</div>
      </div>
    </div>
  </div>
</section>

<!-- ════════════════ SEARCH BAR ════════════════ -->
<div style="background:var(--charcoal);padding:0 5% 50px;margin-top:-10px;position:relative;z-index:10">
  <form id="search-form" class="search-box" style="max-width:860px;margin:0 auto">
    <span class="material-icons-round" style="color:var(--gray-400)">search</span>
    <input class="search-input" type="text" name="q" placeholder="Search electricians, plumbers, painters..." data-i18n-ph="search.placeholder">
    <div class="search-divider"></div>
    <select class="search-select" name="category">
      <option value="">All Categories</option>
      <?php foreach ($categories as $cat): ?>
        <option value="<?= htmlspecialchars($cat['name']) ?>"><?= htmlspecialchars($cat['name']) ?></option>
      <?php endforeach; ?>
    </select>
    <div class="search-divider"></div>
    <input class="search-input" type="text" name="city" placeholder="City / Location" style="max-width:150px">
    <button type="submit" class="search-btn">
      <span class="material-icons-round">travel_explore</span> Search
    </button>
  </form>
</div>

<!-- ════════════════ CATEGORIES ════════════════ -->
<section class="section" id="categories" style="padding-top:20px">
  <div class="section-header reveal">
    <div class="section-label" data-i18n="sec.categories">Job Categories</div>
    <h2 class="section-title">Browse by <span class="highlight">Skill</span></h2>
    <p class="section-subtitle">Find the right professional for every job — from electrical work to cooking.</p>
  </div>
  <div class="cat-grid">
    <?php
    $icons = ['Electrician'=>'⚡','Plumber'=>'🔧','Painter'=>'🎨','Carpenter'=>'🪚','Driver'=>'🚗','Maid'=>'🧹','Mason'=>'🧱','Welder'=>'🔥','AC Technician'=>'❄️','Cook'=>'👨‍🍳'];
    foreach ($categories as $i => $cat):
      $emoji = $icons[$cat['name']] ?? '💼';
    ?>
    <a href="workers.php?category=<?= urlencode($cat['name']) ?>" class="cat-card reveal" style="animation-delay:<?= $i * 0.05 ?>s">
      <div class="cat-icon"><?= $emoji ?></div>
      <div class="cat-name"><?= htmlspecialchars($cat['name']) ?></div>
      <div class="cat-wage">avg ₹<?= number_format($cat['avg_wage'] ?? 0) ?>/day</div>
    </a>
    <?php endforeach; ?>
  </div>
</section>

<!-- ════════════════ HOW IT WORKS ════════════════ -->
<section class="section" id="how-it-works" style="background:var(--charcoal-mid)">
  <div class="section-header reveal">
    <div class="section-label" data-i18n="sec.how">How It Works</div>
    <h2 class="section-title">Simple. <span class="highlight">Direct. Fair.</span></h2>
    <p class="section-subtitle">Four simple steps to get hired or hire someone today.</p>
  </div>
  <div class="grid-4">
    <?php foreach ([
      ['Create Profile','Sign up free and add your skills, experience & availability.','person_add','1'],
      ['Search & Connect','Employers find workers. Workers apply to jobs. No middlemen.','search','2'],
      ['Chat Directly','Message each other in real-time to discuss requirements.','chat','3'],
      ['Get Paid Fairly','Complete the job, get rated, and receive fair wages.','payments','4'],
    ] as $step): ?>
    <div class="how-step reveal">
      <div class="how-step-num"><?= $step[3] ?></div>
      <div class="how-step-icon"><span class="material-icons-round" style="font-size:2.5rem"><?= $step[2] ?></span></div>
      <h3><?= $step[0] ?></h3>
      <p><?= $step[1] ?></p>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- ════════════════ TOP WORKERS ════════════════ -->
<section class="section" id="workers">
  <div class="section-header reveal">
    <div class="section-label" data-i18n="sec.workers">Top Workers</div>
    <h2 class="section-title">Trusted <span class="highlight">Professionals</span></h2>
    <p class="section-subtitle">Highest-rated workers ready to take your job today.</p>
  </div>
  <div class="grid-4">
    <?php if (empty($topWorkers)): ?>
      <?php for($i=0;$i<4;$i++): ?>
      <div class="worker-card reveal" style="animation-delay:<?= $i*0.1 ?>s">
        <div class="worker-top">
          <div class="avatar avatar-md" style="background:var(--gradient-main)">👷</div>
          <div class="worker-info">
            <div class="name">Demo Worker <?= $i+1 ?></div>
            <div class="category">Electrician</div>
            <div class="location"><span class="material-icons-round" style="font-size:0.8rem">location_on</span>Chennai, TN</div>
          </div>
        </div>
        <div class="worker-rating">
          <div class="stars"><?= str_repeat('<span class="star material-icons-round filled" style="font-size:0.9rem">star</span>',5) ?></div>
          <span class="score">4.8</span>
          <span class="count">(42 reviews)</span>
        </div>
        <div class="worker-footer">
          <div class="worker-wage">₹700 <span>/day</span></div>
          <span class="badge badge-available">Available</span>
        </div>
        <a href="workers.php" class="btn btn-outline btn-sm">View Profile</a>
      </div>
      <?php endfor; ?>
    <?php else: ?>
      <?php foreach ($topWorkers as $i => $w): ?>
      <div class="worker-card reveal" style="animation-delay:<?= $i*0.08 ?>s">
        <div class="worker-top">
          <?php if ($w['avatar']): ?>
            <img src="<?= UPLOAD_URL . $w['avatar'] ?>" alt="<?= htmlspecialchars($w['name']) ?>" class="avatar avatar-md" data-name="<?= htmlspecialchars($w['name']) ?>">
          <?php else: ?>
            <div class="avatar avatar-md"><?= strtoupper(substr($w['name'],0,1)) ?></div>
          <?php endif; ?>
          <div class="worker-info">
            <div class="name"><?= htmlspecialchars($w['name']) ?></div>
            <div class="category"><?= htmlspecialchars($w['category']) ?></div>
            <div class="location"><span class="material-icons-round" style="font-size:0.8rem">location_on</span><?= htmlspecialchars($w['city'] ?? 'India') ?></div>
          </div>
        </div>
        <div class="worker-rating">
          <div class="stars">
            <?php for($s=1;$s<=5;$s++): ?>
              <span class="star material-icons-round <?= $s <= round($w['rating'] ?? 0) ? 'filled' : '' ?>" style="font-size:0.9rem">star</span>
            <?php endfor; ?>
          </div>
          <span class="score"><?= number_format($w['rating'] ?? 0, 1) ?></span>
          <span class="count">(<?= $w['total_reviews'] ?> reviews)</span>
        </div>
        <div class="worker-footer">
          <div class="worker-wage"><?= $w['daily_rate'] ? '₹'.number_format($w['daily_rate'] ?? 0) : 'Negotiable' ?> <span>/day</span></div>
          <span class="badge badge-<?= $w['availability'] ?>"><?= ucfirst($w['availability']) ?></span>
        </div>
        <div style="margin-top: 2px;">
           <a href="tel:<?= htmlspecialchars($w['phone']) ?>" style="display: flex; align-items: center; gap: 8px; color: var(--orange-glow); text-decoration: none; font-weight: 700; font-size: 0.9rem; padding: 6px 0;">
                <span class="material-icons-round" style="font-size: 1rem;">phone</span> <?= htmlspecialchars($w['phone'] ?: 'N/A') ?>
           </a>
        </div>
        <a href="profile.php?id=<?= $w['id'] ?>" class="btn btn-outline btn-sm">View Profile</a>
      </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
  <div style="text-align:center;margin-top:36px">
    <a href="workers.php" class="btn btn-secondary">View All Workers <span class="material-icons-round">arrow_forward</span></a>
  </div>
</section>

<!-- ════════════════ WAGE TRANSPARENCY ════════════════ -->
<section class="section" id="wages" style="background:var(--charcoal-mid)">
  <div class="section-header reveal">
    <div class="section-label" data-i18n="sec.wages">Wage Transparency</div>
    <h2 class="section-title">Know the <span class="highlight">Fair Price</span></h2>
    <p class="section-subtitle">We publish average market wages to prevent underpayment and exploitation.</p>
  </div>
  <div style="max-width:700px;margin:0 auto;display:flex;flex-direction:column;gap:14px">
    <?php
    $maxWage = max(array_column($categories,'avg_wage')) ?: 1;
    foreach ($categories as $cat):
      $pct = $cat['avg_wage'] ? round(($cat['avg_wage']/$maxWage)*100) : 0;
      $emoji = $icons[$cat['name']] ?? '💼';
    ?>
    <div class="wage-item reveal">
      <div style="font-size:1.4rem"><?= $emoji ?></div>
      <div class="wage-cat-name"><?= htmlspecialchars($cat['name']) ?></div>
      <div class="wage-bar" style="flex:1">
        <div class="wage-fill" style="width:0" data-width="<?= $pct ?>%"></div>
      </div>
      <div class="wage-amount">₹<?= number_format($cat['avg_wage'] ?? 0) ?></div>
      <div style="font-size:0.75rem;color:var(--gray-400)">/day</div>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- ════════════════ TESTIMONIALS ════════════════ -->
<section class="section" id="testimonials">
  <div class="section-header reveal">
    <div class="section-label">Real Stories</div>
    <h2 class="section-title">What Our <span class="highlight">Community</span> Says</h2>
  </div>
  <div class="grid-3">
    <?php foreach ([
      ['Ravi Kumar','Electrician, Chennai','⚡','Gig-Fair changed my life. I now get 3-4 jobs a week directly without any agent taking cut. My income doubled!','4.9'],
      ['Meena Devi','Maid, Bengaluru','🧹','I was afraid to use apps but Gig-Fair is simple. My daughter helped me register and now I have stable work every week.','5.0'],
      ['Anand Builders','Employer, Coimbatore','🏢','Best platform to find reliable workers. The rating system means I always get quality professionals. Highly recommended!','4.8'],
    ] as $t): ?>
    <div class="testimonial-card reveal">
      <div class="stars" style="margin-bottom:12px">
        <?= str_repeat('<span class="star material-icons-round filled" style="font-size:0.9rem">star</span>',5) ?>
      </div>
      <p class="testimonial-text">"<?= $t[2] ?> <?= $t[3] ?>"</p>
      <div class="testimonial-author">
        <div class="avatar avatar-sm" style="background:var(--gradient-main)"><?= $t[1][0] ?></div>
        <div>
          <div class="name"><?= $t[0] ?></div>
          <div class="role"><?= $t[1] ?></div>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- ════════════════ CTA BANNER ════════════════ -->
<section class="section-sm">
  <div class="cta-banner reveal">
    <div>
      <h2>Ready to find work or hire someone?</h2>
      <p>Join thousands of workers and employers on Gig-Fair today — free forever.</p>
    </div>
    <div style="display:flex;gap:14px;flex-wrap:wrap">
      <a href="register.php?role=worker" class="btn btn-primary btn-lg">I'm a Worker</a>
      <a href="register.php?role=employer" class="btn btn-ghost btn-lg">I'm an Employer</a>
    </div>
  </div>
</section>

<?php require_once 'includes/footer.php'; ?>

<script>
// Animate counters on load
window.addEventListener('load', () => {
  setTimeout(() => GigFair.animateCounters(), 1800);
});

// Animate wage bars on scroll
const wageFills = document.querySelectorAll('.wage-fill');
const wageObs = new IntersectionObserver((entries) => {
  entries.forEach(e => {
    if (e.isIntersecting) {
      e.target.style.width = e.target.dataset.width;
      wageObs.unobserve(e.target);
    }
  });
}, { threshold: 0.3 });
wageFills.forEach(f => wageObs.observe(f));

// Scroll reveal
const revealObs = new IntersectionObserver((entries) => {
  entries.forEach(e => { if (e.isIntersecting) { e.target.style.opacity=1; e.target.style.transform='translateY(0)'; revealObs.unobserve(e.target); } });
}, { threshold: 0.1 });
document.querySelectorAll('.reveal').forEach(el => {
  el.style.opacity = 0;
  el.style.transform = 'translateY(28px)';
  el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
  revealObs.observe(el);
});

// Floating particles
(function() {
  const container = document.getElementById('particles-container');
  if (!container) return;
  for (let i = 0; i < 16; i++) {
    const p = document.createElement('div');
    p.className = 'particle';
    const size = Math.random() * 80 + 20;
    p.style.cssText = `
      width:${size}px; height:${size}px;
      top:${Math.random()*100}%; left:${Math.random()*100}%;
      opacity:${Math.random()*0.25+0.05};
      animation-duration:${Math.random()*4+3}s;
      animation-delay:${Math.random()*3}s;
    `;
    container.appendChild(p);
  }
})();

// Video fallback — if no video, show gradient
const heroVideo = document.getElementById('hero-video');
if (heroVideo) {
  heroVideo.style.background = 'linear-gradient(135deg,#2D0050 0%,#4B0082 60%,#7B2FBE 100%)';
}
</script>
