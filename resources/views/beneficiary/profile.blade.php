@extends('layouts.beneficiary')
@section('title', 'My Profile')
@section('content')
@php
    $profileName = $user->full_name ?? $user->name ?? $user->username ?? 'Beneficiary';
    $profileInitial = strtoupper(substr($profileName, 0, 1));
@endphp

<section class="profile-hero">
    <div class="profile-avatar">{{ $profileInitial }}</div>
    <div>
        <p class="eyebrow" style="color:rgba(255,255,255,.78)">Beneficiary profile</p>
        <h1>{{ $profileName }}</h1>
        <p>Keep your contact information and beneficiary details accurate for faster verification.</p>
    </div>
</section>

<div class="grid grid-2">
    <section class="card">
        <p class="eyebrow">Account</p>
        <h2 style="margin-bottom:18px">Login and Access</h2>
        <div class="data-list">
            <div class="info-row">
                <span>Name</span>
                <strong>{{ $profileName }}</strong>
            </div>
            <div class="info-row">
                <span>Email</span>
                <strong>{{ $user->email }}</strong>
            </div>
            <div class="info-row">
                <span>Username</span>
                <strong>{{ $user->username }}</strong>
            </div>
            <div class="info-row">
                <span>Status</span>
                <strong><x-status-badge :status="$user->status" /></strong>
            </div>
        </div>
    </section>

    <section class="card">
        <p class="eyebrow">Beneficiary information</p>
        <h2 style="margin-bottom:18px">Personal Details</h2>
        <div class="data-list">
            <div class="info-row">
                <span>Barangay</span>
                <strong>{{ $application?->barangay ?? 'N/A' }}</strong>
            </div>
            <div class="info-row">
                <span>Address</span>
                <strong>{{ $application?->address ?? 'N/A' }}</strong>
            </div>
            <div class="info-row">
                <span>Classification</span>
                <strong>{{ $application?->classification?->name ?? 'N/A' }}</strong>
            </div>
            <div class="info-row">
                <span>Contact</span>
                <strong>{{ $application?->contact_number ?? 'N/A' }}</strong>
            </div>
        </div>
    </section>
</div>
@endsection
