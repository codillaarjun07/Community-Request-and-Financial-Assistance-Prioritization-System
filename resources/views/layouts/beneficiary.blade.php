<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Beneficiary Portal')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        :root{
            --primary:#10266F;
            --primary-700:#183A92;
            --primary-600:#2054D8;
            --primary-500:#2F6DF6;
            --accent:#27C46B;
            --accent-dark:#159A4C;
            --warning:#F59E0B;
            --danger:#DC2626;
            --purple:#7C3AED;
            --pink:#DB2777;
            --ink:#071A4D;
            --text:#1E2B4A;
            --muted:#72809D;
            --bg:#F3F7FF;
            --surface:#FFFFFF;
            --surface-soft:#F7FAFF;
            --border:#DCE5F4;
            --shadow:0 24px 60px rgba(14,36,94,.12);
            --shadow-soft:0 14px 35px rgba(14,36,94,.08);
            --radius:22px;
            --radius-sm:14px;
            --sidebar:292px;
        }

        *{box-sizing:border-box}
        html{scroll-behavior:smooth}
        body{
            margin:0;
            min-height:100vh;
            font-family:'Poppins',Arial,Helvetica,sans-serif;
            color:var(--text);
            background:
                radial-gradient(circle at 8% 10%, rgba(47,109,246,.14), transparent 32rem),
                radial-gradient(circle at 95% 5%, rgba(39,196,107,.14), transparent 30rem),
                linear-gradient(180deg,#F8FBFF 0%,var(--bg) 100%);
        }
        a{text-decoration:none;color:inherit}
        button,input,select,textarea{font-family:inherit}
        svg{width:1.25rem;height:1.25rem;display:block}
        .muted{color:var(--muted)}
        .small{font-size:.82rem}
        .eyebrow{
            margin:0 0 .35rem;
            color:var(--primary-600);
            font-size:.78rem;
            font-weight:800;
            letter-spacing:.08em;
            text-transform:uppercase;
        }

        .portal-shell{display:flex;min-height:100vh}
        .sidebar{
            position:fixed;
            inset:24px auto 24px 24px;
            width:var(--sidebar);
            border:1px solid rgba(220,229,244,.88);
            border-radius:24px;
            background:rgba(255,255,255,.88);
            box-shadow:var(--shadow);
            backdrop-filter:blur(16px);
            z-index:20;
            overflow:hidden;
        }
        .sidebar-inner{height:100%;display:flex;flex-direction:column;padding:20px}
        .brand-block{
            display:flex;
            align-items:center;
            gap:12px;
            padding:2px 2px 20px;
        }
        .brand-logo,.mini-logo{
            display:grid;
            place-items:center;
            flex:0 0 auto;
            color:#fff;
            background:linear-gradient(135deg,#2F6DF6 0%,#27C46B 100%);
            box-shadow:0 14px 28px rgba(47,109,246,.24);
        }
        .brand-logo{width:54px;height:54px;border-radius:14px}
        .mini-logo{width:38px;height:38px;border-radius:11px}
        .brand-title{
            display:block;
            font-size:.98rem;
            line-height:1.18;
            font-weight:900;
            color:var(--ink);
        }
        .brand-subtitle{font-size:.78rem;font-weight:600;color:var(--muted)}
        .nav-section-label{
            margin:8px 10px 10px;
            color:#97A4BC;
            font-size:.68rem;
            font-weight:800;
            letter-spacing:.11em;
            text-transform:uppercase;
        }
        .side-menu{display:grid;gap:7px}
        .side-link{
            position:relative;
            display:flex;
            align-items:center;
            gap:12px;
            min-height:48px;
            padding:11px 13px;
            border-radius:15px;
            color:#42506E;
            font-weight:800;
            transition:.18s ease;
        }
        .side-link:hover{
            color:var(--primary);
            background:#EEF5FF;
            transform:translateX(2px);
        }
        .side-link.active{
            color:#fff;
            background:linear-gradient(135deg,var(--primary) 0%,var(--primary-600) 100%);
            box-shadow:0 18px 34px rgba(32,84,216,.26);
        }
        .side-link.active .nav-icon{background:rgba(255,255,255,.16);color:#fff}
        .nav-icon{
            display:grid;
            place-items:center;
            width:36px;
            height:36px;
            border-radius:12px;
            color:var(--primary-600);
            background:#F0F6FF;
            flex:0 0 auto;
        }
        .side-link-text{display:flex;flex-direction:column;gap:1px}
        .side-link-text small{font-size:.68rem;font-weight:600;color:inherit;opacity:.72}
        .sidebar-footer{
            margin-top:auto;
            padding-top:16px;
            border-top:1px solid var(--border);
        }
        .support-card{
            border-radius:18px;
            padding:16px;
            color:#fff;
            background:linear-gradient(135deg,#10266F 0%,#1F55D8 100%);
            box-shadow:0 18px 34px rgba(16,38,111,.18);
        }
        .support-card strong{display:block;font-size:.92rem;margin-bottom:4px}
        .support-card span{display:block;font-size:.76rem;opacity:.82;line-height:1.55}

        .main-area{
            flex:1;
            min-width:0;
            margin-left:calc(var(--sidebar) + 48px);
            padding:26px 28px 36px 0;
        }
        .topbar{
            position:sticky;
            top:0;
            z-index:12;
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:18px;
            min-height:76px;
            padding:14px 0 22px;
            background:linear-gradient(180deg,rgba(248,251,255,.96) 0%,rgba(248,251,255,.72) 70%,rgba(248,251,255,0) 100%);
            backdrop-filter:blur(10px);
        }
        .page-kicker{font-size:.78rem;font-weight:800;color:var(--primary-600);letter-spacing:.08em;text-transform:uppercase}
        .page-title-inline{margin:.1rem 0 0;color:var(--ink);font-size:1.08rem;font-weight:900}
        .top-actions{display:flex;align-items:center;gap:12px}
        .icon-btn,.logout{
            border:1px solid var(--border);
            background:#fff;
            color:var(--primary);
            box-shadow:var(--shadow-soft);
            transition:.18s ease;
        }
        .icon-btn{
            position:relative;
            display:grid;
            place-items:center;
            width:52px;
            height:52px;
            border-radius:15px;
        }
        .icon-btn:hover,.logout:hover{transform:translateY(-1px);border-color:#BBD0F6}
        .notification-dot{
            position:absolute;
            top:8px;
            right:8px;
            width:12px;
            height:12px;
            border-radius:999px;
            background:#EF4444;
            border:2px solid #fff;
        }
        .user-chip{
            display:flex;
            align-items:center;
            gap:12px;
            padding:9px 14px 9px 9px;
            border:1px solid var(--border);
            border-radius:17px;
            background:#fff;
            box-shadow:var(--shadow-soft);
        }
        .avatar{
            display:grid;
            place-items:center;
            width:42px;
            height:42px;
            border-radius:13px;
            color:var(--primary);
            background:#EAF6FF;
            font-weight:900;
        }
        .user-chip strong{display:block;color:var(--ink);font-size:.92rem;line-height:1.1}
        .user-chip span{font-size:.76rem;color:var(--muted);font-weight:600}
        .logout{
            border-radius:15px;
            padding:13px 16px;
            font-weight:900;
            cursor:pointer;
        }

        .content{max-width:1380px;margin:0 auto}
        .hero-card{
            position:relative;
            overflow:hidden;
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:26px;
            min-height:210px;
            padding:34px;
            border:1px solid rgba(220,229,244,.9);
            border-radius:28px;
            background:
                linear-gradient(135deg,rgba(255,255,255,.98) 0%,rgba(244,249,255,.96) 54%,rgba(231,250,241,.9) 100%);
            box-shadow:var(--shadow);
            margin-bottom:22px;
        }
        .hero-card:after{
            content:"";
            position:absolute;
            width:360px;
            height:360px;
            right:-130px;
            top:-165px;
            border-radius:50%;
            background:radial-gradient(circle,rgba(47,109,246,.18),rgba(47,109,246,0) 70%);
        }
        .hero-card > *{position:relative;z-index:1}
        .hero-copy h1{
            margin:0;
            max-width:760px;
            color:var(--ink);
            font-size:clamp(2rem,4vw,3.7rem);
            line-height:1.03;
            letter-spacing:-.05em;
            font-weight:900;
        }
        .hero-copy p{
            max-width:760px;
            margin:14px 0 0;
            color:#51607F;
            font-size:1rem;
            line-height:1.8;
            font-weight:500;
        }
        .hero-actions{display:flex;gap:12px;flex-wrap:wrap;margin-top:24px}
        .btn{
            display:inline-flex;
            align-items:center;
            justify-content:center;
            gap:9px;
            border:0;
            border-radius:14px;
            min-height:46px;
            padding:12px 18px;
            font-weight:900;
            cursor:pointer;
            transition:.18s ease;
        }
        .btn:hover{transform:translateY(-1px)}
        .btn-primary{
            color:#fff;
            background:linear-gradient(135deg,var(--accent) 0%,var(--accent-dark) 100%);
            box-shadow:0 16px 30px rgba(39,196,107,.28);
        }
        .btn-secondary{
            color:var(--primary);
            border:1px solid var(--border);
            background:#fff;
            box-shadow:var(--shadow-soft);
        }
        .hero-visual{
            min-width:250px;
            padding:22px;
            border-radius:24px;
            color:#fff;
            background:linear-gradient(135deg,var(--primary) 0%,#245CE6 100%);
            box-shadow:0 25px 50px rgba(16,38,111,.22);
        }
        .hero-visual span{display:block;font-size:.78rem;opacity:.78;font-weight:700}
        .hero-visual strong{display:block;margin-top:8px;font-size:2.35rem;line-height:1;font-weight:900}
        .hero-visual small{display:block;margin-top:10px;line-height:1.55;opacity:.85}

        .grid{display:grid;gap:18px}
        .grid-4{grid-template-columns:repeat(4,minmax(0,1fr))}
        .grid-3{grid-template-columns:repeat(3,minmax(0,1fr))}
        .grid-2{grid-template-columns:repeat(2,minmax(0,1fr))}
        .span-2{grid-column:span 2}

        .card{
            border:1px solid var(--border);
            border-radius:var(--radius);
            background:rgba(255,255,255,.94);
            box-shadow:var(--shadow-soft);
            padding:22px;
            margin-bottom:18px;
        }
        .stat{
            position:relative;
            overflow:hidden;
            min-height:155px;
            display:flex;
            flex-direction:column;
            justify-content:space-between;
        }
        .stat:before{
            content:"";
            position:absolute;
            inset:auto -38px -52px auto;
            width:135px;
            height:135px;
            border-radius:50%;
            opacity:.12;
            background:currentColor;
        }
        .stat span{display:block;color:#6C7892;font-size:.78rem;font-weight:800;letter-spacing:.04em;text-transform:uppercase}
        .stat strong{display:block;margin-top:8px;color:var(--ink);font-size:1.65rem;line-height:1.1;font-weight:900}
        .stat small{display:block;margin-top:12px;color:var(--muted);font-size:.78rem;font-weight:600;line-height:1.45}
        .stat-icon{
            display:grid;
            place-items:center;
            width:46px;
            height:46px;
            border-radius:15px;
            color:#fff;
            margin-bottom:16px;
            box-shadow:0 14px 25px rgba(14,36,94,.16);
        }
        .stat-blue{color:var(--primary-600)}
        .stat-green{color:var(--accent)}
        .stat-orange{color:var(--warning)}
        .stat-purple{color:var(--purple)}
        .stat-blue .stat-icon{background:linear-gradient(135deg,#2598E8,#1E4ED8)}
        .stat-green .stat-icon{background:linear-gradient(135deg,#35C878,#11984B)}
        .stat-orange .stat-icon{background:linear-gradient(135deg,#FF9B4A,#F97316)}
        .stat-purple .stat-icon{background:linear-gradient(135deg,#9A6AF4,#7226E5)}

        .section-card{padding:0;overflow:hidden}
        .panel-head{
            display:flex;
            align-items:flex-start;
            justify-content:space-between;
            gap:16px;
            padding:22px 22px 16px;
            border-bottom:1px solid var(--border);
        }
        .panel-head h2,.card h2,.card h3{
            margin:0;
            color:var(--ink);
            font-weight:900;
            letter-spacing:-.03em;
        }
        .panel-head h2{font-size:1.24rem}
        .panel-link{
            color:var(--primary-600);
            font-size:.82rem;
            font-weight:900;
            white-space:nowrap;
        }
        .panel-body{padding:22px}

        .table-responsive{width:100%;overflow-x:auto}
        .table{width:100%;border-collapse:separate;border-spacing:0}
        .table th{
            padding:14px 16px;
            color:#6C7892;
            background:#F4F7FD;
            font-size:.74rem;
            font-weight:900;
            letter-spacing:.06em;
            text-align:left;
            text-transform:uppercase;
            white-space:nowrap;
        }
        .table th:first-child{border-top-left-radius:14px;border-bottom-left-radius:14px}
        .table th:last-child{border-top-right-radius:14px;border-bottom-right-radius:14px}
        .table td{
            padding:16px;
            border-bottom:1px solid #EEF2F8;
            color:#31405F;
            font-size:.9rem;
            vertical-align:middle;
        }
        .table tbody tr:hover td{background:#FAFCFF}
        .table-title{display:block;color:var(--ink);font-weight:800}
        .empty-state{
            display:grid;
            place-items:center;
            min-height:180px;
            padding:28px;
            border:1px dashed #C9D7EC;
            border-radius:20px;
            background:#F8FBFF;
            color:var(--muted);
            text-align:center;
            font-weight:700;
        }
        .list-stack{display:grid;gap:14px}
        .notification-item,.info-row,.timeline-item{
            display:flex;
            gap:14px;
            padding:16px;
            border:1px solid #E4ECF8;
            border-radius:18px;
            background:#FBFDFF;
        }
        .notification-mark,.timeline-dot{
            display:grid;
            place-items:center;
            flex:0 0 auto;
            width:42px;
            height:42px;
            border-radius:14px;
            color:#fff;
            background:linear-gradient(135deg,var(--primary-600),var(--primary));
        }
        .notification-item h3{margin:0 0 4px;color:var(--ink);font-size:.96rem}
        .notification-item p{margin:0;color:#60708F;font-size:.86rem;line-height:1.6}
        .notification-item time{display:block;margin-top:8px;color:#91A0BA;font-size:.76rem;font-weight:700}

        .status-summary{
            display:flex;
            align-items:center;
            gap:18px;
            padding:24px;
            border-radius:24px;
            color:#fff;
            background:linear-gradient(135deg,var(--primary) 0%,var(--primary-600) 100%);
            box-shadow:0 22px 44px rgba(16,38,111,.22);
            margin-bottom:18px;
        }
        .status-summary .status-icon{
            display:grid;
            place-items:center;
            width:62px;
            height:62px;
            border-radius:18px;
            background:rgba(255,255,255,.16);
            flex:0 0 auto;
        }
        .status-summary h1{margin:0;font-size:1.8rem;line-height:1.1;letter-spacing:-.04em}
        .status-summary p{margin:8px 0 0;opacity:.82;line-height:1.6}
        .data-list{display:grid;gap:12px}
        .data-list .info-row{align-items:flex-start;justify-content:space-between}
        .info-row span{color:#6C7892;font-size:.8rem;font-weight:700}
        .info-row strong{color:var(--ink);font-size:.95rem;text-align:right}

        .timeline{position:relative;display:grid;gap:14px}
        .timeline-item{align-items:flex-start}
        .timeline-dot{width:38px;height:38px;border-radius:13px;background:#D7E2F5;color:var(--primary)}
        .timeline-item.done .timeline-dot{background:linear-gradient(135deg,var(--accent),var(--accent-dark));color:#fff}
        .timeline-item h3{margin:0;color:var(--ink);font-size:.95rem}
        .timeline-item p{margin:4px 0 0;color:var(--muted);font-size:.84rem;line-height:1.55}

        .profile-hero{
            display:flex;
            align-items:center;
            gap:18px;
            padding:26px;
            border-radius:26px;
            background:linear-gradient(135deg,#10266F 0%,#2258DE 100%);
            color:#fff;
            box-shadow:0 24px 50px rgba(16,38,111,.22);
            margin-bottom:18px;
        }
        .profile-avatar{
            display:grid;
            place-items:center;
            width:72px;
            height:72px;
            border-radius:22px;
            color:var(--primary);
            background:#EAF6FF;
            font-size:1.7rem;
            font-weight:900;
            flex:0 0 auto;
        }
        .profile-hero h1{margin:0;font-size:1.7rem;letter-spacing:-.04em}
        .profile-hero p{margin:6px 0 0;opacity:.82}

        .badge{
            display:inline-flex;
            align-items:center;
            justify-content:center;
            min-height:28px;
            border-radius:999px;
            padding:6px 11px;
            font-size:.72rem;
            line-height:1;
            font-weight:900;
            letter-spacing:.01em;
            white-space:nowrap;
        }
        .badge-pending,.badge-for-review,.badge-not-submitted{background:#FEF3C7;color:#92400E}
        .badge-approved,.badge-active,.badge-released,.badge-endorsed,.badge-eligible{background:#DCFCE7;color:#166534}
        .badge-rejected,.badge-cancelled,.badge-removed{background:#FEE2E2;color:#991B1B}
        .badge-for-verification,.badge-submitted,.badge-processing{background:#DBEAFE;color:#1E40AF}
        .badge-n-a,.badge-no-application{background:#F1F5F9;color:#475569}

        .alert{
            padding:14px 16px;
            border-radius:16px;
            margin-bottom:18px;
            border:1px solid var(--border);
            background:#fff;
            box-shadow:var(--shadow-soft);
            font-weight:700;
        }
        .alert-success{border-color:#BBF7D0;background:#F0FDF4;color:#166534}
        .alert-danger{border-color:#FECACA;background:#FEF2F2;color:#991B1B}

        @media(max-width:1180px){
            .grid-4{grid-template-columns:repeat(2,minmax(0,1fr))}
            .grid-3{grid-template-columns:repeat(2,minmax(0,1fr))}
            .hero-card{align-items:flex-start;flex-direction:column}
            .hero-visual{width:100%}
        }
        @media(max-width:980px){
            .portal-shell{display:block}
            .sidebar{
                position:relative;
                inset:auto;
                width:auto;
                margin:16px;
                border-radius:22px;
            }
            .sidebar-inner{height:auto}
            .side-menu{grid-template-columns:repeat(2,minmax(0,1fr))}
            .sidebar-footer{display:none}
            .main-area{margin-left:0;padding:0 16px 28px}
            .topbar{position:relative;padding:8px 0 16px}
        }
        @media(max-width:720px){
            .topbar{align-items:flex-start;flex-direction:column}
            .top-actions{width:100%;justify-content:space-between;flex-wrap:wrap}
            .user-chip{flex:1}
            .side-menu{grid-template-columns:1fr}
            .grid-4,.grid-3,.grid-2{grid-template-columns:1fr}
            .span-2{grid-column:auto}
            .hero-card{padding:24px}
            .hero-copy h1{font-size:2.25rem}
            .status-summary,.profile-hero{align-items:flex-start;flex-direction:column}
            .data-list .info-row{flex-direction:column}
            .info-row strong{text-align:left}
        }
    </style>
</head>
<body>
@php
    $currentUser = auth()->user();
    $displayName = $currentUser?->full_name ?? $currentUser?->name ?? $currentUser?->username ?? 'Beneficiary';
    $initial = strtoupper(substr($displayName, 0, 1));
@endphp

<div class="portal-shell">
    <aside class="sidebar">
        <div class="sidebar-inner">
            <a href="{{ route('beneficiary.dashboard') }}" class="brand-block">
                <span class="brand-logo">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M12 3.5 5.5 6.2v5.2c0 4.2 2.8 7.9 6.5 9.1 3.7-1.2 6.5-4.9 6.5-9.1V6.2L12 3.5Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                        <path d="m9 12 2 2 4-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
                <span>
                    <span class="brand-title">LGU Portal</span>
                    <span class="brand-subtitle">Beneficiary workspace</span>
                </span>
            </a>

            <div class="nav-section-label">Portal Menu</div>
            <nav class="side-menu" aria-label="Beneficiary navigation">
                <a class="side-link {{ request()->routeIs('beneficiary.dashboard') ? 'active' : '' }}" href="{{ route('beneficiary.dashboard') }}">
                    <span class="nav-icon">
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 13h7V4H4v9Zm9 7h7V4h-7v16ZM4 20h7v-5H4v5Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></svg>
                    </span>
                    <span class="side-link-text">Dashboard<small>Overview</small></span>
                </a>

                <a class="side-link {{ request()->routeIs('beneficiary.application.status') ? 'active' : '' }}" href="{{ route('beneficiary.application.status') }}">
                    <span class="nav-icon">
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M7 3h7l4 4v14H7V3Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/><path d="M14 3v5h5M10 13h6M10 17h6" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                    </span>
                    <span class="side-link-text">Application<small>Status</small></span>
                </a>

                <a class="side-link {{ request()->routeIs('beneficiary.assistance.history') ? 'active' : '' }}" href="{{ route('beneficiary.assistance.history') }}">
                    <span class="nav-icon">
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 7h14M5 12h14M5 17h9" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><path d="M4 4h16v16H4V4Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></svg>
                    </span>
                    <span class="side-link-text">Assistance<small>History</small></span>
                </a>

                <a class="side-link {{ request()->routeIs('beneficiary.release.status') ? 'active' : '' }}" href="{{ route('beneficiary.release.status') }}">
                    <span class="nav-icon">
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 7h16v10H4V7Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/><path d="M8 11h.01M16 13a4 4 0 0 0-4-4 4 4 0 0 0-4 4m8 0a4 4 0 0 1-4 4 4 4 0 0 1-4-4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                    </span>
                    <span class="side-link-text">Release<small>Claims</small></span>
                </a>

                <a class="side-link {{ request()->routeIs('beneficiary.notifications') ? 'active' : '' }}" href="{{ route('beneficiary.notifications') }}">
                    <span class="nav-icon">
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M18 8a6 6 0 1 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/><path d="M10 21h4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                    </span>
                    <span class="side-link-text">Notifications<small>Updates</small></span>
                </a>

                <a class="side-link {{ request()->routeIs('beneficiary.profile') ? 'active' : '' }}" href="{{ route('beneficiary.profile') }}">
                    <span class="nav-icon">
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8ZM4 21a8 8 0 0 1 16 0" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                    </span>
                    <span class="side-link-text">Profile<small>Account</small></span>
                </a>
            </nav>

            <div class="sidebar-footer">
                <div class="support-card">
                    <strong>Need assistance?</strong>
                    <span>Check your application status or visit your LGU office for verification support.</span>
                </div>
            </div>
        </div>
    </aside>

    <section class="main-area">
        <header class="topbar">
            <div>
                <div class="page-kicker">Community Request and Financial Assistance Prioritization System</div>
                <p class="page-title-inline">@yield('title', 'Beneficiary Portal')</p>
            </div>

            <div class="top-actions">
                <a class="icon-btn" href="{{ route('beneficiary.notifications') }}" aria-label="Open notifications">
                    <span class="notification-dot"></span>
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M18 8a6 6 0 1 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/><path d="M10 21h4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                </a>

                <a class="user-chip" href="{{ route('beneficiary.profile') }}">
                    <span class="avatar">{{ $initial }}</span>
                    <span>
                        <strong>{{ $displayName }}</strong>
                        <span>Beneficiary</span>
                    </span>
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="logout" type="submit">Logout</button>
                </form>
            </div>
        </header>

        <main class="content">
            <x-alert />
            @yield('content')
        </main>
    </section>
</div>
</body>
</html>
