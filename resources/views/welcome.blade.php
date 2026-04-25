{{-- Add these to your layouts.app or at the top of this file --}}
<link href="https://fonts.googleapis.com/css2?family=Crimson+Text:ital,wght@0,600;0,700;1,600&family=Inter:wght@400;600;800&display=swap" rel="stylesheet">

@extends('layouts.app')

@section('content')
<div class="landing-wrapper">
    <nav class="ub-navbar">
        <div class="nav-container">
            <div class="nav-brand">
                <img src="{{ asset('images/ub_logo.png') }}" alt="UB Logo" class="nav-logo-small">
                <div class="brand-text">
                    <span class="brand-main">University of Botswana</span>
                    <span class="brand-sub">Computer Science & ICT</span>
                </div>
            </div>
            <div class="nav-links">
                @auth
                    <a href="{{ route('login') }}" class="nav-btn">Login</a>
                @else
                    <a href="{{ route('login') }}" class="nav-btn">Login</a>
                @endauth
            </div>
        </div>
    </nav>

    <section class="hero-section">
        <div class="hero-grid">
            <div class="hero-text-area">
                <div class="badge">Faculty of Science</div>
                <h1 class="hero-title">Teaching Assistant <br><span class="highlight">Management System</span></h1>
                <p class="hero-description">
                    A dedicated platform for the Department of Computer Science to manage module allocations, TA availability, and leave workflows with high efficiency.
                </p>
                <div class="hero-actions">
                    <a href="{{ route('login') }}" class="btn-login-hero">Staff Login</a>
                    <a href="#features" class="btn-link">Learn More &darr;</a>
                </div>
            </div>

            <div class="hero-visual">
                <div class="glass-card">
                    <div class="card-header">
                        <div class="dots"><span class="red"></span><span class="yellow"></span><span class="green"></span></div>
                        <div class="status-indicator">● System Active</div>
                    </div>
                    <div class="mock-ui-container">
                        <img src="{{ asset('images/dashboard_mockup.jpg') }}" 
                             alt="Dashboard Preview" 
                             class="dashboard-preview-img">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="features" class="features-section">
        <div class="section-container">
            <div class="section-header">
                <h2>Streamlined Administration</h2>
                <p>Designed to reduce manual overhead for coordinators and assistants.</p>
            </div>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="icon-wrap">📅</div>
                    <h3>Smart Scheduling</h3>
                    <p>Conflict-free module allocation based on real-time availability logs.</p>
                </div>
                <div class="feature-card">
                    <div class="icon-wrap">📩</div>
                    <h3>Leave Requests</h3>
                    <p>Submit and track academic leave applications through a structured digital workflow.</p>
                </div>
                <div class="feature-card">
                    <div class="icon-wrap">📊</div>
                    <h3>Resource Insights</h3>
                    <p>Instant oversight of departmental coverage and TA workloads.</p>
                </div>
            </div>
        </div>
    </section>

    <footer class="minimal-footer">
        <p>&copy; {{ date('Y') }} University of Botswana • Department of Computer Science & ICT</p>
    </footer>
</div>


<style>
/* ===================== UB Professional Theme ===================== */
:root {
    --ub-blue: #004a99;
    --ub-dark: #003366;
    --ub-yellow: #ffcc00;
    --text-main: #1a202c;
    --text-body: #2d3748;
    --bg-soft: #f8fafc;
    --bg-gradient: linear-gradient(120deg, #eaf2fb 0%, #f8fafc 100%);
}

body, .landing-wrapper {
    min-height: 100vh;
    background: var(--bg-gradient);
    font-family: 'Inter', system-ui, -apple-system, sans-serif;
    color: var(--text-main);
    line-height: 1.5;
    position: relative;
}

/* Animated background circles */
.animated-bg {
    position: fixed;
    top: 0; left: 0; width: 100vw; height: 100vh;
    z-index: 0;
    pointer-events: none;
}
.animated-bg span {
    position: absolute;
    border-radius: 50%;
    opacity: 0.13;
    filter: blur(2px);
    animation: float 12s infinite alternate;
}
.animated-bg .circle1 { background: var(--ub-blue); width: 320px; height: 320px; left: 2vw; top: 8vh; animation-delay: 0s; }
.animated-bg .circle2 { background: var(--ub-yellow); width: 180px; height: 180px; right: 8vw; top: 18vh; animation-delay: 2s; }
.animated-bg .circle3 { background: var(--ub-dark); width: 120px; height: 120px; left: 30vw; bottom: 10vh; animation-delay: 4s; }
@keyframes float {
    0% { transform: translateY(0) scale(1); }
    100% { transform: translateY(-30px) scale(1.08); }
}

/* Typography */
.hero-title, .section-header h2, .feature-card h3, .brand-main {
    font-family: 'Crimson Text', serif;
}

/* Nav Styles */
.ub-navbar {
    background: #fff;
    padding: 1rem 5%;
    border-bottom: 2px solid #edf2f7;
    position: sticky;
    top: 0;
    z-index: 10;
    box-shadow: 0 2px 12px rgba(0,0,0,0.03);
}
.nav-container {
    display: flex;
    justify-content: space-between;
    align-items: center;
    max-width: 1200px;
    margin: 0 auto;
}
.nav-logo-small { height: 48px; width: auto; }
.brand-main { display: block; font-weight: 700; color: var(--ub-blue); font-size: 1.2rem; }
.brand-sub { font-size: 0.85rem; color: #718096; font-weight: 600; font-family: 'Inter', sans-serif; }
.nav-btn {
    background: var(--ub-blue);
    color: #fff;
    padding: 10px 24px;
    border-radius: 6px;
    text-decoration: none;
    font-weight: 700;
    box-shadow: 0 2px 8px rgba(0,74,153,0.08);
    transition: 0.2s ease;
}
.nav-btn:hover { background: var(--ub-dark); color: var(--ub-yellow); }

/* Hero Section */
.hero-section {
    padding: 90px 5% 110px;
    max-width: 1200px;
    margin: 0 auto;
    position: relative;
    z-index: 1;
}
.hero-grid {
    display: grid;
    grid-template-columns: 1.1fr 0.9fr;
    gap: 60px;
    align-items: center;
}

.badge {
    background: var(--ub-yellow);
    color: var(--ub-dark);
    padding: 7px 18px;
    border-radius: 6px;
    font-size: 0.85rem;
    font-weight: 800;
    text-transform: uppercase;
    display: inline-block;
    margin-bottom: 22px;
}


.hero-title {
    font-size: 3.7rem;
    line-height: 1.08;
    font-weight: 800;
    margin-bottom: 28px;
    color: var(--ub-blue);
    letter-spacing: 0.5px;
    text-shadow: 0 2px 12px rgba(0,74,153,0.07);
}
.hero-title .highlight { color: var(--ub-yellow); }

.hero-description {
    font-size: 1.2rem;
    color: var(--text-body);
    margin-bottom: 40px;
    max-width: 550px;
}


.btn-login-hero {
    background: var(--ub-blue);
    color: #fff;
    padding: 18px 44px;
    border-radius: 10px;
    text-decoration: none;
    font-weight: 900;
    font-size: 1.13rem;
    display: inline-block;
    box-shadow: 0 10px 24px rgba(0, 74, 153, 0.18);
    transition: 0.2s, box-shadow 0.3s;
    border: none;
    letter-spacing: 0.5px;
}
.btn-login-hero:hover, .btn-login-hero:focus {
    background: var(--ub-yellow);
    color: var(--ub-dark);
    transform: translateY(-3px) scale(1.03);
    box-shadow: 0 16px 32px rgba(0, 74, 153, 0.22);
}

.btn-link {
    margin-left: 25px;
    color: var(--ub-blue);
    text-decoration: none;
    font-weight: 700;
}

/* FIX: Visual Mockup Image Handling */
.glass-card {
    background: #fff;
    border-radius: 20px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 40px 60px -15px rgba(0, 0, 0, 0.15);
    overflow: hidden;
}

.card-header {
    background: #f8fafc;
    padding: 15px 20px;
    display: flex;
    justify-content: space-between;
    border-bottom: 1px solid #e2e8f0;
}

.dots { display: flex; gap: 6px; }
.dots span { height: 10px; width: 10px; border-radius: 50%; }
.dots .red { background: #ff5f56; }
.dots .yellow { background: #ffbd2e; }
.dots .green { background: #27c93f; }
.status-indicator { font-size: 0.7rem; font-weight: 700; color: #48bb78; }

.mock-ui-container {
    position: relative;
    width: 100%;
    line-height: 0;
}

.dashboard-preview-img {
    width: 100%;
    height: auto;
    display: block;
    object-fit: cover;
}

/* Features Section */
.features-section { padding: 100px 5%; background: var(--bg-soft); }
.section-container { max-width: 1200px; margin: 0 auto; }
.section-header { text-align: center; margin-bottom: 60px; }
.section-header h2 { font-size: 2.5rem; font-weight: 700; color: var(--ub-blue); margin-bottom: 15px; }
.section-header p { color: #64748b; font-size: 1.1rem; font-family: 'Inter', sans-serif; }

.features-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px; }

.feature-card {
    background: #fff;
    padding: 44px 32px 36px 32px;
    border-radius: 18px;
    border: 1.5px solid #e2e8f0;
    box-shadow: 0 6px 24px rgba(0,74,153,0.07);
    transition: 0.22s;
    position: relative;
}
.feature-card:hover {
    transform: translateY(-8px) scale(1.03);
    border-color: var(--ub-yellow);
    box-shadow: 0 16px 32px rgba(0,74,153,0.13);
}
.icon-wrap {
    font-size: 2.6rem;
    margin-bottom: 22px;
    color: var(--ub-blue);
    background: var(--ub-yellow);
    border-radius: 50%;
    width: 54px; height: 54px;
    display: flex; align-items: center; justify-content: center;
    box-shadow: 0 2px 8px rgba(0,0,0,0.07);
}
.feature-card h3 {
    font-size: 1.5rem;
    font-weight: 800;
    margin-bottom: 15px;
    color: var(--ub-blue);
}

/* Footer */

.minimal-footer {
    padding: 50px 5%;
    text-align: center;
    border-top: 1.5px solid #edf2f7;
    color: #94a3b8;
    font-size: 1rem;
    font-weight: 700;
    background: #fff;
    letter-spacing: 0.2px;
}

@media (max-width: 992px) {
    .hero-grid { grid-template-columns: 1fr; text-align: center; gap: 32px; }
    .hero-title { font-size: 2.2rem; }
    .features-grid { grid-template-columns: 1fr; }
    .glass-card { margin: 0 auto; }
}
</style>

<!-- Animated background circles -->
<div class="animated-bg">
    <span class="circle1"></span>
    <span class="circle2"></span>
    <span class="circle3"></span>
</div>
</style>
@endsection