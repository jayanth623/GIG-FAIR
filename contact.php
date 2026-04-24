<?php
require_once 'includes/config.php';
$pageTitle = 'Contact Us';
require_once 'includes/header.php';
?>

<div class="section-sm" style="padding-top: 120px;">
    <div class="section-header reveal">
        <div class="section-label">Get In Touch</div>
        <h1 class="section-title">We're Here to <span class="highlight">Help</span></h1>
        <p class="section-subtitle">Have questions or need assistance? Reach out to our dedicated support team any time.</p>
    </div>

    <div class="grid-2" style="gap: 60px; align-items: start;">
        <div class="reveal">
            <div class="card card-purple" style="padding: 40px; border-radius: var(--radius-xl);">
                <h2 style="font-size: 1.5rem; font-weight: 800; margin-bottom: 25px;">Send us a <span class="highlight">Message</span></h2>
                <form id="contact-form">
                    <div class="form-group">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" class="form-control" placeholder="Ram Kumar" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control" placeholder="ram@mail.com" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Subject</label>
                        <select name="subject" class="form-control" required>
                            <option value="">Select Topic</option>
                            <option value="worker_support">Worker Support</option>
                            <option value="employer_support">Employer Support</option>
                            <option value="report_issue">Report an Issue</option>
                            <option value="partnerships">Partnerships</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Your Message</label>
                        <textarea name="message" class="form-control" rows="5" placeholder="How can we help you?" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 20px; padding: 14px;">Send message <span class="material-icons-round">send</span></button>
                </form>
            </div>
        </div>

        <div style="display: flex; flex-direction: column; gap: 30px;" class="reveal" style="animation-delay: 0.1s;">
            <div class="card" style="padding: 30px; display: flex; gap: 20px;">
                <div class="stat-icon orange" style="width: 50px; height: 50px; border-radius: 50%;"><span class="material-icons-round">mail</span></div>
                <div>
                    <h3 style="font-size: 1.1rem; font-weight: 700; margin-bottom: 6px;">Email Support</h3>
                    <p style="color: var(--gray-400); font-size: 0.9rem;">Our team typically responds within 24 hours.</p>
                    <a href="mailto:support@gig-fair.com" style="color: var(--orange); font-weight: 700; display: block; margin-top: 8px;">support@gig-fair.com</a>
                </div>
            </div>

            <div class="card" style="padding: 30px; display: flex; gap: 20px;">
                <div class="stat-icon purple" style="width: 50px; height: 50px; border-radius: 50%;"><span class="material-icons-round">call</span></div>
                <div>
                    <h3 style="font-size: 1.1rem; font-weight: 700; margin-bottom: 6px;">Phone Support</h3>
                    <p style="color: var(--gray-400); font-size: 0.9rem;">Available Mon-Fri, 9am to 6pm IST.</p>
                    <a href="tel:+911234567890" style="color: var(--purple-light); font-weight: 700; display: block; margin-top: 8px;">+91 1800-GIG-FAIR</a>
                </div>
            </div>

            <div class="card" style="padding: 30px; display: flex; gap: 20px;">
                <div class="stat-icon blue" style="width: 50px; height: 50px; border-radius: 50%;"><span class="material-icons-round">location_on</span></div>
                <div>
                    <h3 style="font-size: 1.1rem; font-weight: 700; margin-bottom: 6px;">Corporate Office</h3>
                    <p style="color: var(--gray-400); font-size: 0.9rem;">Tidel Park, Tharamani, Chennai, Tamil Nadu 600113</p>
                </div>
            </div>

            <!-- Social Connect -->
            <div style="padding: 30px; background: rgba(255,111,0,0.06); border-radius: var(--radius-lg); text-align: center;">
                <p style="font-size: 0.95rem; font-weight: 700; margin-bottom: 20px;">Follow our community for daily updates</p>
                <div style="display: flex; gap: 15px; justify-content: center;">
                    <a href="#" class="social-link" style="width: 44px; height: 44px;"><span class="material-icons-round">facebook</span></a>
                    <a href="#" class="social-link" style="width: 44px; height: 44px;"><span style="font-weight: 900;">X</span></a>
                    <a href="#" class="social-link" style="width: 44px; height: 44px;"><span class="material-icons-round">photo_camera</span></a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('contact-form').addEventListener('submit', (e) => {
    e.preventDefault();
    const btn = e.target.querySelector('button');
    btn.disabled = true;
    btn.innerHTML = `<span class="material-icons-round animate-spin">sync</span> Sending...`;

    setTimeout(() => {
        GigFair.toast('Thank you for reaching out! We will contact you soon.', 'success');
        e.target.reset();
        btn.disabled = false;
        btn.innerHTML = `Send message <span class="material-icons-round">send</span>`;
    }, 1500);
});
</script>

<?php require_once 'includes/footer.php'; ?>
