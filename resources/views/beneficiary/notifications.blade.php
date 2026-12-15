@extends('layouts.beneficiary')
@section('title', 'Notifications')
@section('content')
<section class="hero-card">
    <div class="hero-copy">
        <p class="eyebrow">Portal inbox</p>
        <h1>Notifications</h1>
        <p>Read updates about your application review, beneficiary listing, and assistance release schedule.</p>
    </div>
    <div class="hero-visual">
        <span>Total messages</span>
        <strong>{{ $notifications->count() }}</strong>
        <small>Latest LGU notices connected to your account.</small>
    </div>
</section>

<section class="card section-card">
    <div class="panel-head">
        <div>
            <p class="eyebrow">Inbox</p>
            <h2>Recent Updates</h2>
        </div>
    </div>

    <div class="panel-body">
        <div class="list-stack">
        @forelse($notifications as $notification)
            <article class="notification-item">
                <span class="notification-mark">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M18 8a6 6 0 1 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/><path d="M10 21h4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                </span>
                <div>
                    <h3>{{ $notification->title }}</h3>
                    <p>{{ $notification->message }}</p>
                    <time>{{ $notification->created_at?->format('M d, Y h:i A') ?? 'Recently' }}</time>
                </div>
            </article>
        @empty
            <div class="empty-state">No notifications.</div>
        @endforelse
        </div>
    </div>
</section>
@endsection
