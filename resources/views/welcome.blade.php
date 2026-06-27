<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Bug Tracking System</title>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
        <style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }
            body {
                font-family: 'Inter', sans-serif;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                min-height: 100vh;
                color: #333;
            }
            .navbar {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 20px 50px;
                background: rgba(255, 255, 255, 0.95);
                box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
                position: sticky;
                top: 0;
                z-index: 100;
                backdrop-filter: blur(10px);
            }
            .logo {
                font-size: 28px;
                font-weight: 800;
                color: #667eea;
                letter-spacing: -1px;
            }
            .nav-links {
                display: flex;
                gap: 30px;
                align-items: center;
            }
            .nav-links a {
                text-decoration: none;
                color: #333;
                font-weight: 500;
                transition: color 0.3s;
                font-size: 15px;
            }
            .nav-links a:hover {
                color: #667eea;
            }
            .btn-primary {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                color: white;
                padding: 10px 25px;
                border: none;
                border-radius: 8px;
                cursor: pointer;
                font-weight: 600;
                transition: transform 0.3s, box-shadow 0.3s;
                text-decoration: none;
                display: inline-block;
                font-size: 15px;
            }
            .btn-primary:hover {
                transform: translateY(-2px);
                box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
            }
            .btn-secondary {
                background: white;
                color: #667eea;
                padding: 10px 25px;
                border: 2px solid #667eea;
                border-radius: 8px;
                cursor: pointer;
                font-weight: 600;
                transition: all 0.3s;
                text-decoration: none;
                display: inline-block;
                font-size: 15px;
            }
            .btn-secondary:hover {
                background: #f8f9ff;
                transform: translateY(-2px);
            }
            .hero {
                display: flex;
                align-items: center;
                justify-content: center;
                min-height: calc(100vh - 80px);
                padding: 60px 50px;
                text-align: center;
            }
            .hero-content {
                max-width: 700px;
                color: white;
                animation: fadeInUp 0.8s ease-out;
            }
            @keyframes fadeInUp {
                from {
                    opacity: 0;
                    transform: translateY(30px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
            .hero h1 {
                font-size: 54px;
                margin-bottom: 20px;
                font-weight: 800;
                line-height: 1.2;
            }
            .hero p {
                font-size: 20px;
                margin-bottom: 40px;
                opacity: 0.95;
                line-height: 1.6;
            }
            .btn-group {
                display: flex;
                gap: 15px;
                justify-content: center;
                flex-wrap: wrap;
            }
            .features,
            .workflow-section,
            .roles-section {
                max-width: 1200px;
                margin: 0 auto;
                padding: 60px 50px;
            }
            .workflow-section,
            .roles-section {
                background: rgba(255, 255, 255, 0.95);
                border-radius: 24px;
                margin-bottom: 40px;
                box-shadow: 0 20px 50px rgba(0, 0, 0, 0.08);
            }
            .workflow-grid,
            .roles-grid,
            .features {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
                gap: 24px;
            }
            .feature-card,
            .workflow-card,
            .role-card {
                padding: 30px;
                background: #f8f9fa;
                border-radius: 18px;
                border-left: 4px solid #667eea;
                transition: all 0.3s ease;
                text-align: left;
            }
            .feature-card:hover,
            .workflow-card:hover,
            .role-card:hover {
                transform: translateY(-5px);
                box-shadow: 0 18px 35px rgba(102, 126, 234, 0.12);
            }
            .workflow-section h2,
            .roles-section h2 {
                font-size: 32px;
                margin-bottom: 30px;
                color: #2d2d2d;
                text-align: center;
            }
            .feature-icon {
                font-size: 42px;
                margin-bottom: 18px;
            }
            .feature-card h3,
            .workflow-card h3,
            .role-card h3 {
                font-size: 20px;
                margin-bottom: 12px;
                color: #333;
            }
            .feature-card p,
            .workflow-card p,
            .role-card p {
                color: #555;
                font-size: 15px;
                line-height: 1.72;
            }
            .footer {
                background: rgba(0, 0, 0, 0.1);
                color: white;
                text-align: center;
                padding: 40px;
                margin-top: 20px;
                font-size: 14px;
            }
            @media (max-width: 768px) {
                .navbar {
                    padding: 15px 20px;
                }
                .nav-links {
                    gap: 15px;
                }
                .hero {
                    padding: 40px 20px;
                }
                .hero h1 {
                    font-size: 36px;
                }
                .hero p {
                    font-size: 16px;
                }
                .features,
                .workflow-section,
                .roles-section {
                    padding: 30px 20px;
                }
            }
            /* Scroll Animation Classes */
            .fade-in-up {
                opacity: 0;
                transform: translateY(50px);
                transition: opacity 0.8s ease-out, transform 0.8s ease-out;
            }
            .fade-in-up.visible {
                opacity: 1;
                transform: translateY(0);
            }
            .slide-in-left {
                opacity: 0;
                transform: translateX(-50px);
                transition: opacity 0.8s ease-out, transform 0.8s ease-out;
            }
            .slide-in-left.visible {
                opacity: 1;
                transform: translateX(0);
            }
            .slide-in-right {
                opacity: 0;
                transform: translateX(50px);
                transition: opacity 0.8s ease-out, transform 0.8s ease-out;
            }
            .slide-in-right.visible {
                opacity: 1;
                transform: translateX(0);
            }
            .scale-in {
                opacity: 0;
                transform: scale(0.8);
                transition: opacity 0.8s ease-out, transform 0.8s ease-out;
            }
            .scale-in.visible {
                opacity: 1;
                transform: scale(1);
            }
            .delay-1 { transition-delay: 0.1s; }
            .delay-2 { transition-delay: 0.2s; }
            .delay-3 { transition-delay: 0.3s; }
            .delay-4 { transition-delay: 0.4s; }
            .delay-5 { transition-delay: 0.5s; }
            .delay-6 { transition-delay: 0.6s; }
        </style>
    </head>
    <body>
        <!-- Navbar -->
        <div class="navbar">
            <div class="logo">🐛 BugTracker</div>
            <div class="nav-links">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}">Sign In</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn-primary">Get Started</a>
                        @endif
                    @endauth
                @endif
            </div>
        </div>

        <!-- Hero Section -->
        <div class="hero">
            <div class="hero-content">
                <h1>Track. Report. Resolve.</h1>
                <p>A powerful bug tracking system to manage issues, collaborate with your team, and ship quality software faster.</p>
                <div class="btn-group">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="btn-primary">Go to Dashboard</a>
                        @else
                            <a href="{{ route('register') }}" class="btn-primary">Start Free</a>
                            <a href="{{ route('login') }}" class="btn-secondary">Sign In</a>
                        @endauth
                    @endif
                </div>
            </div>
        </div>

        <!-- Workflow Section -->
        <div class="workflow-section fade-in-up delay-1">
            <h2>Recommended User & Admin Flow</h2>
            <div class="workflow-grid">
                <div class="workflow-card fade-in-up delay-2">
                    <div class="feature-icon">🌐</div>
                    <h3>Guest Experience</h3>
                    <p>Visit the site, review the system, register an account, and sign in to get started.</p>
                </div>
                <div class="workflow-card fade-in-up delay-3">
                    <div class="feature-icon">👤</div>
                    <h3>User Experience</h3>
                    <p>Users can create issues, comment, upload attachments, track tasks, and receive notifications.</p>
                </div>
                <div class="workflow-card fade-in-up delay-4">
                    <div class="feature-icon">🛡️</div>
                    <h3>Admin Experience</h3>
                    <p>Admins approve accounts, set roles, manage users, monitor projects, and oversee issue activity.</p>
                </div>
            </div>
        </div>

        <!-- Role Structure Section -->
        <div class="roles-section fade-in-up delay-3">
            <h2>Role-Based Management</h2>
            <div class="roles-grid">
                <div class="role-card fade-in-up delay-4">
                    <div class="feature-icon">🧑‍💻</div>
                    <h3>Reporter / User</h3>
                    <p>Submit and update issues, add comments, and follow progress in their dashboard.</p>
                </div>
                <div class="role-card fade-in-up delay-5">
                    <div class="feature-icon">👨‍💼</div>
                    <h3>Manager</h3>
                    <p>Organize projects, assign team members, and keep issue priorities aligned.</p>
                </div>
                <div class="role-card fade-in-up delay-6">
                    <div class="feature-icon">🛠️</div>
                    <h3>Developer</h3>
                    <p>Work on assigned issues, update status, add comments, and resolve bugs quickly.</p>
                </div>
                <div class="role-card fade-in-up delay-1">
                    <div class="feature-icon">⭐</div>
                    <h3>Admin</h3>
                    <p>Manage accounts, configure roles, review activity logs, and enforce system policies.</p>
                </div>
            </div>
        </div>

        <!-- Benefits Section -->
        <div class="features fade-in-up delay-2">
            <div class="feature-card">
                <div class="feature-icon">📋</div>
                <h3>Consistent Workflows</h3>
                <p>Every issue flows from creation to resolution with clear status updates and user actions.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">👥</div>
                <h3>Better Collaboration</h3>
                <p>Comments, attachments, and notifications keep team members aligned and informed.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">📈</div>
                <h3>Administrative Visibility</h3>
                <p>Admins and managers can monitor project health, user activity, and issue status in one place.</p>
            </div>
        </div>

        <div class="footer">
            <p>&copy; 2026 Bug Tracking System. Built with Laravel. All rights reserved.</p>
        </div>

        <script>
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, observerOptions);

            document.querySelectorAll('.fade-in-up, .slide-in-left, .slide-in-right, .scale-in').forEach((el) => {
                observer.observe(el);
            });

            document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({ behavior: 'smooth' });
                    }
                });
            });

            window.addEventListener('scroll', () => {
                const navbar = document.querySelector('.navbar');
                if (window.scrollY > 10) {
                    navbar.style.boxShadow = '0 5px 20px rgba(0, 0, 0, 0.15)';
                } else {
                    navbar.style.boxShadow = '0 2px 10px rgba(0, 0, 0, 0.1)';
                }
            });
        </script>
    </body>
</html>
