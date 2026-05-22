@extends('layouts.public')
@section('title', 'Community Request and Financial Assistance Prioritization System')
@section('content')
<section class="hero">
    <div class="container hero-grid">
        <div>
            <div class="eyebrow">
                <span class="brand-mark" style="width:24px;height:24px;border-radius:6px">
                    <svg viewBox="0 0 24 24" fill="none"><path d="M12 3l7 3v5c0 4.2-2.7 7.9-7 10-4.3-2.1-7-5.8-7-10V6l7-3z" stroke="currentColor" stroke-width="2"/></svg>
                </span>
                LGU assistance portal
            </div>
            <h1>Community Request and Financial Assistance Prioritization System</h1>
            <p>Submit requests, review applications, prioritize qualified beneficiaries, and track assistance releases in one secure local government service portal.</p>
            <div class="nav-actions">
                <a class="btn btn-accent" href="{{ route('beneficiary.application.create') }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                    Apply for Assistance
                </a>
                <a class="btn btn-outline" href="{{ route('login') }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4M10 17l5-5-5-5M15 12H3" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    Staff or Beneficiary Login
                </a>
            </div>
            <div class="hero-points">
                <div class="service-card">
                    <span class="icon"><svg viewBox="0 0 24 24" fill="none"><path d="M7 3h7l4 4v14H7V3z" stroke="currentColor" stroke-width="2"/><path d="M14 3v5h5M9 13h6M9 17h4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg></span>
                    <strong>Application Review</strong>
                    <span>Clear queue for pending, approved, and rejected requests.</span>
                </div>
                <div class="service-card">
                    <span class="icon green"><svg viewBox="0 0 24 24" fill="none"><path d="M4 19V5M4 19h16M8 16V9M12 16V6M16 16v-4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg></span>
                    <strong>Priority Scoring</strong>
                    <span>Advisory AI-assisted scoring keeps the final decision human.</span>
                </div>
                <div class="service-card">
                    <span class="icon"><svg viewBox="0 0 24 24" fill="none"><path d="M9 11l3 3L22 4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg></span>
                    <strong>Release Tracking</strong>
                    <span>Beneficiaries can monitor status and payout updates.</span>
                </div>
            </div>
        </div>
        <div class="hero-visual" aria-label="Dashboard preview">
            <div class="floating-badge"><strong>96%</strong>review queue visibility</div>
            <div class="visual-panel">
                <div class="panel-top"><span class="dot"></span><span class="dot"></span><span class="dot"></span><strong style="margin-left:10px;color:var(--primary-deep)">Assistance Dashboard</strong></div>
                <div class="panel-body">
                    <div class="summary-strip">
                        <div class="metric"><span>Pending applications</span><strong>24</strong></div>
                        <div class="metric"><span>Approved beneficiaries</span><strong>138</strong></div>
                    </div>
                    <div class="chart-card">
                        <span class="bar" style="height:48%"></span>
                        <span class="bar"></span>
                        <span class="bar"></span>
                        <span class="bar"></span>
                    </div>
                    <div class="approval-card">
                        <div class="avatar"><svg width="26" height="26" viewBox="0 0 24 24" fill="none"><path d="M20 21a8 8 0 0 0-16 0M12 13a5 5 0 1 0 0-10 5 5 0 0 0 0 10z" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg></div>
                        <div><strong>Maria Reyes Santos</strong><br><span class="muted">Senior Citizen - Barangay Uno</span></div>
                        <span class="status-pill">Approved</span>
                    </div>
                    <div class="approval-card">
                        <div class="avatar"><svg width="26" height="26" viewBox="0 0 24 24" fill="none"><path d="M12 3l7 3v5c0 4.2-2.7 7.9-7 10-4.3-2.1-7-5.8-7-10V6l7-3z" stroke="currentColor" stroke-width="2"/></svg></div>
                        <div><strong>Emergency Cash Assistance</strong><br><span class="muted">Release status updated</span></div>
                        <span class="status-pill">Released</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
