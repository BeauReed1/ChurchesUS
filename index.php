<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ChurchesUS — Free Digital Prayer Form & Sanctuary Display Platform</title>
    <style>
        :root {
            --primary: #0284c7;
            --primary-dark: #0369a1;
            --bg-light: #f8fafc;
            --text-dark: #0f172a;
            --text-muted: #475569;
            --card-bg: #ffffff;
            --border: #e2e8f0;
            --accent-amber: #d97706;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            line-height: 1.6;
            color: var(--text-dark);
            background-color: var(--bg-light);
        }
        a { text-decoration: none; }
        .container { max-width: 1100px; margin: 0 auto; padding: 0 20px; }

        /* Navigation */
        header {
            background: var(--card-bg);
            border-bottom: 1px solid var(--border);
            padding: 12px 0;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .nav-wrap {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .logo {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-size: 1.35rem;
            font-weight: 800;
            color: var(--primary);
            letter-spacing: -0.5px;
        }
        .logo img {
            height: 46px;
            width: auto;
            display: block;
            border-radius: 6px;
            object-fit: contain;
        }
        .nav-links { display: flex; gap: 20px; align-items: center; }
        .nav-links a { color: var(--text-muted); font-weight: 500; font-size: 0.95rem; }
        .nav-links a:hover { color: var(--primary); }
        .btn {
            display: inline-block;
            background: var(--primary);
            color: #fff !important;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            font-size: 0.95rem;
            transition: background 0.2s ease, transform 0.1s ease;
        }
        .btn:hover { background: var(--primary-dark); transform: translateY(-1px); }
        .btn-lg { padding: 15px 30px; font-size: 1.1rem; border-radius: 10px; }
        .btn-support { background: var(--accent-amber); }
        .btn-support:hover { background: #b45309; }

        /* Hero Section */
        .hero {
            text-align: center;
            padding: 80px 20px 70px;
            background: linear-gradient(180deg, #e0f2fe 0%, var(--bg-light) 100%);
        }
        .hero-logo {
            max-width: 240px;
            width: 100%;
            height: auto;
            margin: 0 auto 22px;
            display: block;
            border-radius: 12px;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.08);
        }
        .badge {
            display: inline-block;
            background: #bae6fd;
            color: #0369a1;
            font-size: 0.82rem;
            font-weight: 700;
            padding: 5px 14px;
            border-radius: 999px;
            margin-bottom: 18px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .hero h1 {
            font-size: 2.75rem;
            font-weight: 800;
            line-height: 1.15;
            max-width: 780px;
            margin: 0 auto 20px;
            color: #0c4a6e;
        }
        .hero p {
            font-size: 1.15rem;
            color: var(--text-muted);
            max-width: 650px;
            margin: 0 auto 32px;
        }
        .hero-actions { display: flex; gap: 14px; justify-content: center; flex-wrap: wrap; }

        /* Sections */
        section { padding: 70px 0; }
        .section-header { text-align: center; max-width: 680px; margin: 0 auto 48px; }
        .section-header h2 { font-size: 2rem; font-weight: 800; margin-bottom: 12px; }
        .section-header p { color: var(--text-muted); font-size: 1.05rem; }

        /* Grids & Cards */
        .grid-2 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(340px, 1fr));
            gap: 28px;
        }
        .grid-3 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 24px;
        }
        .card {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 28px;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.03);
        }
        .card-icon {
            font-size: 1.75rem;
            margin-bottom: 14px;
            display: inline-block;
        }
        .card h3 { font-size: 1.25rem; margin-bottom: 10px; }
        .card p { color: var(--text-muted); font-size: 0.96rem; }

        /* Portal Comparison Cards */
        .portal-list {
            list-style: none;
            margin: 18px 0 24px;
            text-align: left;
        }
        .portal-list li {
            padding: 7px 0;
            color: var(--text-dark);
            font-size: 0.95rem;
            border-bottom: 1px solid #f1f5f9;
        }
        .portal-list li:last-child { border-bottom: none; }
        .portal-list li.muted-item { color: #94a3b8; text-decoration: line-through; }

        /* How It Works */
        .steps { background: var(--card-bg); border-top: 1px solid var(--border); border-bottom: 1px solid var(--border); }
        .step-num {
            width: 36px;
            height: 36px;
            background: var(--primary);
            color: #fff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            margin-bottom: 16px;
        }

        /* Community Funding Banner */
        .funding-box {
            background: #fffbeb;
            border: 2px solid #fde68a;
            border-radius: 16px;
            padding: 45px 35px;
            text-align: center;
            max-width: 850px;
            margin: 0 auto;
        }
        .funding-box h2 { color: #92400e; margin-bottom: 14px; font-size: 1.85rem; }
        .funding-box p { color: #78350f; max-width: 650px; margin: 0 auto 24px; font-size: 1.05rem; }

        /* Footer */
        footer {
            background: #0f172a;
            color: #94a3b8;
            padding: 40px 20px;
            text-align: center;
            font-size: 0.9rem;
        }
        footer strong { color: #f8fafc; }
        footer a { color: #38bdf8; }
        .powered-by { margin-top: 12px; font-size: 0.85rem; color: #64748b; }

        /* Signup Choice Modal */
        .modal-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.65);
            z-index: 1000;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .modal-backdrop.active { display: flex; }
        .modal-box {
            background: #ffffff;
            border-radius: 16px;
            max-width: 720px;
            width: 100%;
            padding: 32px;
            position: relative;
            box-shadow: 0 20px 40px rgba(15, 23, 42, 0.25);
            animation: popIn 0.18s ease-out;
        }
        @keyframes popIn {
            from { opacity: 0; transform: scale(0.95); }
            to { opacity: 1; transform: scale(1); }
        }
        .modal-close {
            position: absolute;
            top: 16px;
            right: 18px;
            background: none;
            border: none;
            font-size: 1.5rem;
            color: var(--text-muted);
            cursor: pointer;
        }
        .choice-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 20px;
            margin-top: 24px;
        }
        .choice-card {
            border: 2px solid var(--border);
            border-radius: 12px;
            padding: 24px;
            text-align: center;
            transition: border-color 0.2s, transform 0.15s;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .choice-card:hover {
            border-color: var(--primary);
            transform: translateY(-2px);
        }

        @media (max-width: 640px) {
            .hero h1 { font-size: 2rem; }
            .nav-links a:not(.btn) { display: none; }
            .logo img { height: 38px; }
        }
    </style>
</head>
<body>

    <!-- Top Navigation -->
    <header>
        <div class="container nav-wrap">
            <a href="index.php" class="logo">
                <img src="https://i.ibb.co/CgwbmzT/IMG-2654.jpg" alt="ChurchesUS Logo">
                <span>ChurchesUS</span>
            </a>
            <nav class="nav-links">
                <a href="#portals">Portal Options</a>
                <a href="#features">Features</a>
                <a href="#how-it-works">How It Works</a>
                <a href="#support">Community Funded</a>
                <button type="button" class="btn" onclick="openSignupModal()">Sign Up Today</button>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <img src="https://i.ibb.co/CgwbmzT/IMG-2654.jpg" alt="ChurchesUS" class="hero-logo">
            <span class="badge">100% Free Digital Prayer Form &amp; Platform Company</span>
            <h1>The Dedicated Prayer Form Platform for Churches &amp; Gospel Radio</h1>
            <p>We are a dedicated prayer form and platform company. We provide local churches with custom digital prayer forms, admin dashboards, and sanctuary TV displays—and give gospel radio stations streamlined web &amp; on-air prayer form collection tools.</p>
            <div class="hero-actions">
                <button type="button" class="btn btn-lg" onclick="openSignupModal()">Sign Up Today →</button>
                <a href="#portals" class="btn btn-lg" style="background: #ffffff; color: #0f172a !important; border: 1px solid #cbd5e1;">Compare Church vs. Radio Portals</a>
            </div>
        </div>
    </section>

    <!-- Two Portals Comparison Section -->
    <section id="portals" style="background: #ffffff; border-bottom: 1px solid var(--border);">
        <div class="container">
            <div class="section-header">
                <h2>Choose Your Prayer Platform Portal</h2>
                <p>As a specialized prayer form company, we configure your portal instantly based on whether you are a local church ministry or a gospel radio station.</p>
            </div>

            <div class="grid-2">
                <!-- Church Portal Card -->
                <div class="card" style="border: 2px solid #bae6fd;">
                    <span class="card-icon">⛪</span>
                    <h3>Local Church Prayer Portal</h3>
                    <p>Designed for churches looking for a complete digital prayer form system with sanctuary display capabilities.</p>
                    <ul class="portal-list">
                        <li>✅ <strong>Customizable Digital Prayer Form</strong> (Mobile &amp; QR ready)</li>
                        <li>✅ <strong>Full Admin Moderation Dashboard</strong></li>
                        <li>✅ <strong>Live Sanctuary &amp; Lobby TV Display Wall</strong></li>
                        <li>✅ <strong>Answered Prayer Celebrations &amp; Urgent Banners</strong></li>
                        <li>✅ <strong>Complete Data &amp; Database Isolation</strong></li>
                    </ul>
                    <a href="signup.php?type=church" class="btn" style="width: 100%; text-align: center;">Create Church Portal →</a>
                </div>

                <!-- Radio Station Portal Card -->
                <div class="card">
                    <span class="card-icon">📻</span>
                    <h3>Gospel Radio Prayer Form Portal</h3>
                    <p>Designed for Christian and gospel radio broadcasters gathering listener prayer requests on-air and online.</p>
                    <ul class="portal-list">
                        <li>✅ <strong>Customizable Listener Prayer Form</strong></li>
                        <li>✅ <strong>Dedicated Broadcaster Admin Dashboard</strong></li>
                        <li>✅ <strong>On-Air Moderation, Pinning &amp; CSV Export</strong></li>
                        <li>✅ <strong>Complete Station Data Isolation</strong></li>
                        <li class="muted-item">Sanctuary TV Wall Display (Not included for radio)</li>
                    </ul>
                    <a href="signup.php?type=radio" class="btn" style="width: 100%; text-align: center; background: #0f172a;">Create Radio Portal →</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features">
        <div class="container">
            <div class="section-header">
                <h2>Built Specifically for Prayer Form Management</h2>
                <p>Everything your ministry or station needs to collect, review, and display prayer requests securely.</p>
            </div>

            <div class="grid-3">
                <div class="card">
                    <span class="card-icon">📝</span>
                    <h3>Editable Prayer Forms</h3>
                    <p>Easily edit form titles, submission categories, anonymous options, and custom welcome messages directly from your admin panel.</p>
                </div>

                <div class="card">
                    <span class="card-icon">📺</span>
                    <h3>Sanctuary TV Wall (Churches)</h3>
                    <p>Churches get a dedicated TV display view to project approved prayer requests onto lobby or sanctuary screens automatically.</p>
                </div>

                <div class="card">
                    <span class="card-icon">🛡️</span>
                    <h3>Admin Dashboard Only (Radio)</h3>
                    <p>Radio stations receive a streamlined admin dashboard and request form tailored specifically for hosts and DJs handling listener calls.</p>
                </div>

                <div class="card">
                    <span class="card-icon">🔒</span>
                    <h3>Complete Data Isolation</h3>
                    <p>Every organization gets its own secure, isolated web directory (<code>churchesus.42web.io/your-name</code>) and private database tables.</p>
                </div>

                <div class="card">
                    <span class="card-icon">✨</span>
                    <h3>Answered Prayer Tracking</h3>
                    <p>Mark requests as answered with praise testimonies, keep pastoral or on-air follow-up records, and export logs to CSV anytime.</p>
                </div>

                <div class="card">
                    <span class="card-icon">⚡</span>
                    <h3>Built-In Spam Protection</h3>
                    <p>Automatic rate-limiting and custom word filters keep spam bots off your prayer submission forms.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section id="how-it-works" class="steps">
        <div class="container">
            <div class="section-header">
                <h2>Up and Running in Under 60 Seconds</h2>
                <p>Our automated provisioning system builds your custom prayer form portal instantly.</p>
            </div>

            <div class="grid-3">
                <div class="card">
                    <div class="step-num">1</div>
                    <h3>Choose Organization Type</h3>
                    <p>Select whether you are registering a local church or a gospel radio station, and enter your desired web folder name.</p>
                </div>

                <div class="card">
                    <div class="step-num">2</div>
                    <h3>Instant Auto-Setup</h3>
                    <p>Our platform automatically provisions your private directory and configures your prayer form database tables.</p>
                </div>

                <div class="card">
                    <div class="step-num">3</div>
                    <h3>Customize &amp; Collect</h3>
                    <p>Log into your admin dashboard, customize your prayer form settings, and share your link with your congregation or listeners.</p>
                </div>
            </div>

            <div style="text-align: center; margin-top: 42px;">
                <button type="button" class="btn btn-lg" onclick="openSignupModal()">Sign Up Today →</button>
            </div>
        </div>
    </section>

    <!-- Community Funded Section -->
    <section id="support">
        <div class="container">
            <div class="funding-box">
                <h2>💛 100% Community Funded</h2>
                <p>As a prayer form platform company, we believe every ministry—no matter its size or budget—deserves reliable digital tools. We don't charge monthly fees; instead, this project stays active through generous community support.</p>
                <p style="font-size: 0.95rem;"><strong>Want to help us stay active?</strong> Your support directly funds faster dedicated servers, software enhancements, and reliable uptime for every church and radio station on the platform.</p>
                <a href="#donate-link" class="btn btn-lg btn-support">Support &amp; Fund This Project</a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <p><strong>ChurchesUS</strong> — The Dedicated Prayer Form &amp; Platform Company for Churches &amp; Gospel Radio.</p>
            <p style="margin-top: 8px;">
                <a href="signup.php?type=church">Church Portal Signup</a> &nbsp;•&nbsp;
                <a href="signup.php?type=radio">Radio Portal Signup</a> &nbsp;•&nbsp;
                <a href="#portals">Portal Options</a> &nbsp;•&nbsp;
                <a href="#support">Fund Us</a>
            </p>
            <p class="powered-by">
                Hosted &amp; Powered by <a href="https://www.infinityfree.com" target="_blank" rel="noopener">InfinityFree</a> (Infrastructure powered by <a href="https://ifastnet.com" target="_blank" rel="noopener">iFastNet</a>)
            </p>
        </div>
    </footer>

    <!-- Portal Selection Modal -->
    <div id="signupModal" class="modal-backdrop" onclick="closeModalOnBackdrop(event)">
        <div class="modal-box">
            <button type="button" class="modal-close" onclick="closeSignupModal()" aria-label="Close">&times;</button>
            <div style="text-align: center;">
                <span class="badge" style="margin-bottom: 10px;">Step 1 of 2</span>
                <h2 style="font-size: 1.75rem; color: #0f172a;">Select Your Prayer Platform Portal</h2>
                <p style="color: var(--text-muted); margin-top: 6px;">Choose whether you are registering a local church or a gospel radio station.</p>
            </div>

            <div class="choice-grid">
                <div class="choice-card">
                    <div>
                        <div style="font-size: 2.25rem; margin-bottom: 10px;">⛪</div>
                        <h3 style="margin-bottom: 8px;">I am a Church</h3>
                        <p style="font-size: 0.9rem; color: var(--text-muted); margin-bottom: 18px;">
                            Includes your <strong>Digital Prayer Form</strong>, <strong>Admin Dashboard</strong>, AND the <strong>Sanctuary TV Wall Display</strong>.
                        </p>
                    </div>
                    <a href="signup.php?type=church" class="btn" style="width: 100%;">Create Church Portal →</a>
                </div>

                <div class="choice-card">
                    <div>
                        <div style="font-size: 2.25rem; margin-bottom: 10px;">📻</div>
                        <h3 style="margin-bottom: 8px;">I am a Radio Station</h3>
                        <p style="font-size: 0.9rem; color: var(--text-muted); margin-bottom: 18px;">
                            Includes your <strong>Editable Prayer Form</strong> and <strong>Admin Dashboard</strong> (no Sanctuary TV display).
                        </p>
                    </div>
                    <a href="signup.php?type=radio" class="btn" style="width: 100%; background: #0f172a;">Create Radio Portal →</a>
                </div>
            </div>
        </div>
    </div>

    <script>
        function openSignupModal() {
            document.getElementById('signupModal').classList.add('active');
        }
        function closeSignupModal() {
            document.getElementById('signupModal').classList.remove('active');
        }
        function closeModalOnBackdrop(e) {
            if (e.target.id === 'signupModal') {
                closeSignupModal();
            }
        }
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') closeSignupModal();
        });
    </script>

</body>
</html>
