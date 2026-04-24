<?php
require_once 'includes/config.php';
$pageTitle = 'About Us';
require_once 'includes/header.php';
?>

<div class="section-sm" style="padding-top: 120px;">
    <div class="section-header reveal">
        <div class="section-label">Our Story</div>
        <h1 class="section-title">Bridging the Gap for <span class="highlight">India's Workers</span></h1>
        <p class="section-subtitle">We believe every skilled worker deserves a fair chance and transparency. No middleman. No commission. Just work.</p>
    </div>

    <div class="grid-2" style="align-items: center; gap: 60px; margin-bottom: 80px;">
        <div class="reveal">
            <img src="https://images.unsplash.com/photo-1621905251189-08b45d6a269e?q=80&w=1469&auto=format&fit=crop" style="width: 100%; border-radius: var(--radius-xl); box-shadow: var(--shadow-lg);" alt="Our Skilled Professionals">
        </div>
        <div class="reveal" style="animation-delay: 0.1s;">
            <h2 style="font-size: 1.8rem; font-weight: 800; margin-bottom: 20px;">Our <span class="highlight">Vision</span></h2>
            <p style="color: var(--gray-400); line-height: 1.8; margin-bottom: 25px;">India is powered by millions of dedicated blue-collar workers who build our cities, repair our homes, and keep our lives running. For too long, these workers have been exploited by middlemen who take a huge cut of their hard-earned wages.</p>
            <p style="color: var(--gray-400); line-height: 1.8;"><b>Gig-Fair</b> was founded to change this. We provide a direct, transparent platform where workers can showcase their skills, set their own rates, and connect directly with local employers. Our 0% commission model ensures that every rupee earned goes directly into the worker's pocket.</p>
            
            <div style="display: flex; gap: 30px; margin-top: 40px; justify-content: start;">
                <div>
                    <div style="font-size: 2rem; font-weight: 800; color: var(--orange);">0%</div>
                    <div style="font-size: 0.85rem; color: var(--gray-600); font-weight: 600;">COMMISSION</div>
                </div>
                <div>
                    <div style="font-size: 2rem; font-weight: 800; color: var(--orange);">5K+</div>
                    <div style="font-size: 0.85rem; color: var(--gray-600); font-weight: 600;">ACTIVE WORKERS</div>
                </div>
                <div>
                    <div style="font-size: 2rem; font-weight: 800; color: var(--orange);">24/7</div>
                    <div style="font-size: 0.85rem; color: var(--gray-600); font-weight: 600;">SUPPORT</div>
                </div>
            </div>
        </div>
    </div>

    <div class="section reveal" style="background: var(--charcoal-mid); border-radius: var(--radius-xl); padding: 80px 40px;">
        <div class="section-header">
            <h2 class="section-title">Our <span class="highlight">Core Values</span></h2>
        </div>
        <div class="grid-3">
            <div class="card" style="padding: 30px; border: 1px solid rgba(255,111,0,0.1);">
                <span class="material-icons-round" style="font-size: 3rem; color: var(--orange); margin-bottom: 20px;">account_balance</span>
                <h3 style="margin-bottom: 15px;">Fair Wages</h3>
                <p style="color: var(--gray-400); font-size: 0.9rem; line-height: 1.7;">We fight against underpayment by providing market wage transparency to all our users.</p>
            </div>
            <div class="card" style="padding: 30px; border: 1px solid rgba(255,111,0,0.1);">
                <span class="material-icons-round" style="font-size: 3rem; color: var(--orange); margin-bottom: 20px;">verified</span>
                <h3 style="margin-bottom: 15px;">Trust & Safety</h3>
                <p style="color: var(--gray-400); font-size: 0.9rem; line-height: 1.7;">Our rating and review system ensures only the most reliable and skilled professionals get hired.</p>
            </div>
            <div class="card" style="padding: 30px; border: 1px solid rgba(255,111,0,0.1);">
                <span class="material-icons-round" style="font-size: 3rem; color: var(--orange); margin-bottom: 20px;">diversity_1</span>
                <h3 style="margin-bottom: 15px;">Direct Access</h3>
                <p style="color: var(--gray-400); font-size: 0.9rem; line-height: 1.7;">We eliminate the middlemen, allowing employers and workers to talk and agree on terms directly.</p>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
