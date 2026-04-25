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
/* ============================================================
    FIXED THEME WITH CUSTOM TYPOGRAPHY
   ============================================================ */
:root {
    --ub-blue: #004a99;
    --ub-dark: #003366;
    --text-main: #1a202c;
    --text-body: #2d3748;
    --bg-soft: #f8fafc;
}

.landing-wrapper {
    background: #ffffff;
    font-family: 'Inter', system-ui, -apple-system, sans-serif;
    color: var(--text-main);
    line-height: 1.5;
}

/* Matching the serif font from the "Departmental Management System" header */
.hero-title, 
.section-header h2, 
.feature-card h3,
.brand-main {
    font-family: 'Crimson Text', serif;
}

/* Nav Styles */
.ub-navbar {
    background: #fff;
    padding: 1rem 5%;
    border-bottom: 2px solid #edf2f7;
    position: sticky;
    top: 0;
    z-index: 1000;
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
    transition: 0.2s ease;
}

.nav-btn:hover { background: var(--ub-dark); }

/* Hero Section */
.hero-section {
    padding: 80px 5% 100px;
    max-width: 1200px;
    margin: 0 auto;
}

.hero-grid {
    display: grid;
    grid-template-columns: 1.1fr 0.9fr;
    gap: 60px;
    align-items: center;
}

.badge {
    background: #e2e8f0;
    color: var(--ub-blue);
    padding: 6px 14px;
    border-radius: 4px;
    font-size: 0.8rem;
    font-weight: 800;
    text-transform: uppercase;
    display: inline-block;
    margin-bottom: 20px;
}

.hero-title {
    font-size: 3.5rem;
    line-height: 1.1;
    font-weight: 700;
    margin-bottom: 25px;
    color: #000;
}

.hero-title .highlight { color: var(--ub-blue); }

.hero-description {
    font-size: 1.2rem;
    color: var(--text-body);
    margin-bottom: 40px;
    max-width: 550px;
}

.btn-login-hero {
    background: var(--ub-blue);
    color: #fff;
    padding: 18px 40px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 800;
    font-size: 1.1rem;
    display: inline-block;
    box-shadow: 0 10px 20px rgba(0, 74, 153, 0.2);
    transition: 0.3s;
}

.btn-login-hero:hover {
    transform: translateY(-4px);
    box-shadow: 0 15px 30px rgba(0, 74, 153, 0.3);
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
    padding: 40px;
    border-radius: 16px;
    border: 1px solid #e2e8f0;
    transition: 0.3s;
}

.feature-card:hover { transform: translateY(-8px); border-color: var(--ub-blue); }
.icon-wrap { font-size: 2.5rem; margin-bottom: 20px; }
.feature-card h3 { font-size: 1.5rem; font-weight: 700; margin-bottom: 15px; color: var(--ub-blue); }

/* Footer */
.minimal-footer { padding: 50px 5%; text-align: center; border-top: 1px solid #edf2f7; color: #94a3b8; font-size: 0.9rem; font-weight: 600; }

@media (max-width: 992px) {
    .hero-grid { grid-template-columns: 1fr; text-align: center; }
    .hero-title { font-size: 2.5rem; }
    .features-grid { grid-template-columns: 1fr; }
}
</style>
@endsection