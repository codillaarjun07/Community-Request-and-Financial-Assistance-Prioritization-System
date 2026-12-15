@extends('layouts.auth')
@section('title', 'Login')
@section('content')
<section class="auth-shell">
    <div class="auth-form">
        <a class="auth-brand" href="{{ route('home') }}">
            <span class="brand-mark" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none"><path d="M12 3l7 3v5c0 4.2-2.7 7.9-7 10-4.3-2.1-7-5.8-7-10V6l7-3z" stroke="currentColor" stroke-width="2"/><path d="M8.8 12.1l2 2 4.4-4.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </span>
            <span>LGU Assistance Portal</span>
        </a>
        <div class="card">
            <h1>Welcome back</h1>
            <p>Sign in to review requests, manage releases, or check your beneficiary status.</p>
            <form method="POST" action="{{ route('login.store') }}">
                @csrf
                <div class="field">
                    <label for="login">Email or Username</label>
                    <div class="input-shell">
                        <svg viewBox="0 0 24 24" fill="none"><path d="M4 4h16v16H4V4z" stroke="currentColor" stroke-width="2"/><path d="M4 7l8 6 8-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        <input id="login" name="login" value="{{ old('login') }}" placeholder="admin@example.test" required autofocus>
                    </div>
                    @error('login')<div class="error">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label for="password">Password</label>
                    <div class="input-shell">
                        <svg viewBox="0 0 24 24" fill="none"><path d="M7 11V8a5 5 0 0 1 10 0v3" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><path d="M5 11h14v10H5V11z" stroke="currentColor" stroke-width="2"/><path d="M12 15v2" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                        <input id="password" name="password" type="password" placeholder="Enter password" required>
                    </div>
                    @error('password')<div class="error">{{ $message }}</div>@enderror
                </div>
                <div class="row">
                    <label><input type="checkbox" name="remember" value="1"> Remember me</label>
                    <span>Local access only</span>
                </div>
                <button class="btn">Login</button>
            </form>
            <a class="link" href="{{ route('home') }}">Return to public portal</a>
        </div>
    </div>
    <aside class="auth-visual" aria-label="Portal status preview">
        <div class="visual-content">
            <h2>One portal for applications, approvals, and releases.</h2>
            <p>Role-based access keeps staff tools and beneficiary records separated while the workflow stays easy to follow.</p>
            <div class="login-dashboard">
                <div class="dashboard-row">
                    <span class="dash-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M9 11l3 3L22 4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11" stroke="currentColor" stroke-width="2"/></svg></span>
                    <div><strong>Application approved</strong><span>Beneficiary account activated</span></div>
                    <span class="pill">Active</span>
                </div>
                <div class="dashboard-row">
                    <span class="dash-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M4 19V5M4 19h16M8 16V9M12 16V6M16 16v-4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg></span>
                    <div><strong>Priority score ready</strong><span>Advisory only for LGU personnel</span></div>
                    <span class="pill">92</span>
                </div>
                <div class="mini-chart" aria-hidden="true">
                    <span class="bar" style="height:42%"></span><span class="bar"></span><span class="bar"></span><span class="bar"></span>
                </div>
            </div>
        </div>
    </aside>
</section>
@endsection
