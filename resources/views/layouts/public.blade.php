<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Community Request and Financial Assistance Prioritization System')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap');
        :root{--primary:#1746A2;--primary-deep:#0B1F5C;--primary-light:#2F73FF;--accent:#18A957;--accent-soft:#DDFCE8;--bg:#F5F8FF;--card:#FFFFFF;--border:#DDE6F6;--text:#0F172A;--muted:#64748B;--warning:#F59E0B;--danger:#DC2626;--success:#16A34A;--shadow:0 24px 70px rgba(15,31,92,.18)}
        *{box-sizing:border-box}
        body{margin:0;font-family:'Poppins','Segoe UI',Arial,sans-serif;background:linear-gradient(135deg,#F6FAFF 0%,#EEF5FF 45%,#EAF7F0 100%);color:var(--text);line-height:1.6}
        a{color:inherit;text-decoration:none}.container{max-width:1180px;margin:0 auto;padding:0 24px}.topbar{position:relative;z-index:5;background:rgba(255,255,255,.78);border-bottom:1px solid rgba(221,230,246,.82);backdrop-filter:blur(16px)}.nav{min-height:82px;display:flex;align-items:center;justify-content:space-between;gap:22px}.brand{display:flex;align-items:center;gap:12px;font-weight:800;color:var(--primary-deep);max-width:520px;line-height:1.25}.brand-mark{width:38px;height:38px;border-radius:8px;display:grid;place-items:center;background:linear-gradient(135deg,var(--primary-light),var(--accent));color:#fff;box-shadow:0 12px 28px rgba(47,115,255,.32);flex:0 0 auto}.brand-mark svg,.icon svg{width:20px;height:20px}.nav-menu{display:flex;align-items:center;gap:20px;color:#31415E;font-weight:600;font-size:14px}.nav-menu a:hover{color:var(--primary)}.nav-actions{display:flex;gap:10px;align-items:center;flex-wrap:wrap}.btn{display:inline-flex;align-items:center;justify-content:center;gap:9px;border:0;border-radius:8px;padding:11px 16px;font-weight:700;cursor:pointer;font-family:inherit;transition:transform .18s ease,box-shadow .18s ease,background .18s ease}.btn:hover{transform:translateY(-1px)}.btn-primary{background:linear-gradient(135deg,var(--primary),var(--primary-light));color:white;box-shadow:0 14px 28px rgba(47,115,255,.26)}.btn-outline{border:1px solid var(--border);background:rgba(255,255,255,.86);color:var(--primary-deep)}.btn-accent{background:linear-gradient(135deg,var(--accent),#45C87B);color:white;box-shadow:0 14px 28px rgba(24,169,87,.24)}.hero{position:relative;overflow:hidden;padding:64px 0 34px;background:linear-gradient(135deg,#EAF2FF 0%,#F8FBFF 46%,#E8FBF1 100%)}.hero::before{content:"";position:absolute;inset:0;background:linear-gradient(115deg,rgba(23,70,162,.09) 0%,rgba(47,115,255,.03) 42%,rgba(24,169,87,.1) 100%);pointer-events:none}.hero-grid{position:relative;display:grid;grid-template-columns:minmax(0,1fr) minmax(420px,.9fr);gap:46px;align-items:center}.eyebrow{display:inline-flex;align-items:center;gap:8px;padding:8px 12px;border-radius:999px;background:#fff;border:1px solid var(--border);color:var(--primary);font-size:13px;font-weight:700;box-shadow:0 10px 24px rgba(15,31,92,.07)}.hero h1{font-size:54px;line-height:1.06;margin:18px 0 18px;color:var(--primary-deep);max-width:760px}.hero p{font-size:17px;color:#43536D;margin:0 0 28px;max-width:650px}.hero-points{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px;margin-top:30px}.service-card,.card{background:rgba(255,255,255,.9);border:1px solid var(--border);border-radius:8px;padding:20px;box-shadow:0 14px 40px rgba(15,31,92,.08)}.service-card strong,.step strong{display:block;color:var(--primary-deep);margin-bottom:4px}.service-card span,.step span{color:var(--muted);font-size:13px}.icon{width:42px;height:42px;border-radius:8px;display:grid;place-items:center;color:#fff;background:linear-gradient(135deg,var(--primary),var(--primary-light));box-shadow:0 12px 24px rgba(23,70,162,.22);margin-bottom:12px}.icon.green{background:linear-gradient(135deg,var(--accent),#52D188)}.hero-visual{position:relative;min-height:480px}.visual-panel{position:absolute;inset:22px 0 0 0;background:#fff;border:1px solid rgba(221,230,246,.9);border-radius:8px;box-shadow:var(--shadow);overflow:hidden}.visual-panel::before{content:"";position:absolute;inset:0;background:linear-gradient(145deg,rgba(23,70,162,.08),transparent 42%,rgba(24,169,87,.09))}.panel-top{height:58px;display:flex;align-items:center;gap:8px;padding:0 22px;border-bottom:1px solid var(--border);position:relative}.dot{width:10px;height:10px;border-radius:999px;background:#CBD5E1}.panel-body{position:relative;padding:24px;display:grid;gap:16px}.summary-strip{display:grid;grid-template-columns:1fr 1fr;gap:14px}.metric{padding:16px;border-radius:8px;background:linear-gradient(135deg,#F8FBFF,#EFF6FF);border:1px solid var(--border)}.metric span{display:block;color:var(--muted);font-size:12px}.metric strong{font-size:25px;color:var(--primary-deep)}.chart-card{height:150px;border-radius:8px;border:1px solid var(--border);background:linear-gradient(180deg,#FFFFFF,#F8FAFC);display:flex;align-items:end;gap:12px;padding:18px}.bar{width:18%;border-radius:8px 8px 0 0;background:linear-gradient(180deg,var(--primary-light),var(--primary));min-height:30px}.bar:nth-child(2){height:78%;background:linear-gradient(180deg,#45C87B,var(--accent))}.bar:nth-child(3){height:58%}.bar:nth-child(4){height:36%;background:linear-gradient(180deg,#FBBF24,#F59E0B)}.approval-card{display:grid;grid-template-columns:54px 1fr auto;gap:14px;align-items:center;padding:15px;border-radius:8px;background:#F7FBFF;border:1px solid var(--border)}.avatar{width:54px;height:54px;border-radius:8px;background:linear-gradient(135deg,#DBEAFE,#DDFCE8);display:grid;place-items:center;color:var(--primary)}.status-pill{border-radius:999px;background:var(--accent-soft);color:#157347;font-weight:800;padding:7px 11px;font-size:12px}.floating-badge{position:absolute;right:18px;top:0;background:var(--primary-deep);color:#fff;border-radius:8px;padding:14px 16px;box-shadow:0 18px 40px rgba(11,31,92,.25);font-size:13px}.floating-badge strong{display:block;font-size:20px}.grid{display:grid;gap:16px}.grid-2{grid-template-columns:repeat(2,minmax(0,1fr))}.field{display:grid;gap:7px;margin-bottom:15px}.field label{font-weight:700;font-size:13px;color:#25324B}.field input,.field select,.field textarea{width:100%;border:1px solid var(--border);border-radius:8px;padding:11px 12px;background:#fff;font-family:inherit}.muted{color:var(--muted)}.alert{padding:12px 14px;border-radius:8px;margin:14px 0;border:1px solid var(--border);background:#fff}.alert-success{border-color:#BBF7D0;background:#F0FDF4}.alert-danger{border-color:#FECACA;background:#FEF2F2}.footer{padding:24px 0;color:var(--muted);font-size:13px;background:#fff;border-top:1px solid var(--border)}.steps{display:grid;grid-template-columns:repeat(3,1fr);gap:14px}.step{padding:18px;border:1px solid var(--border);border-radius:8px;background:#fff}@media(max-width:980px){.hero-grid{grid-template-columns:1fr}.hero-visual{min-height:420px}.nav{align-items:flex-start;flex-direction:column;padding:16px 0}.nav-menu{flex-wrap:wrap}.hero h1{font-size:42px}.hero-points,.steps{grid-template-columns:1fr}}@media(max-width:640px){.container{padding:0 16px}.hero{padding:36px 0 24px}.hero h1{font-size:34px}.hero-visual{min-height:380px}.summary-strip,.grid-2{grid-template-columns:1fr}.visual-panel{inset:18px 0 0}.approval-card{grid-template-columns:44px 1fr}.status-pill{grid-column:2}.brand{font-size:14px}}
    </style>
</head>
<body>
    <header class="topbar">
        <div class="container nav">
            <a href="{{ route('home') }}" class="brand">
                <span class="brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none"><path d="M12 3l7 3v5c0 4.2-2.7 7.9-7 10-4.3-2.1-7-5.8-7-10V6l7-3z" stroke="currentColor" stroke-width="2"/><path d="M8.8 12.1l2 2 4.4-4.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </span>
                <span>Community Request and Financial Assistance Prioritization System</span>
            </a>
            <nav class="nav-menu" aria-label="Public navigation">
                <a href="{{ route('home') }}">Home</a>
                <a href="{{ route('beneficiary.application.create') }}">Application</a>
                <a href="{{ route('login') }}">Portal</a>
            </nav>
            <div class="nav-actions">
                <a class="btn btn-outline" href="{{ route('beneficiary.application.create') }}">Apply for Assistance</a>
                <a class="btn btn-primary" href="{{ route('login') }}">Login</a>
            </div>
        </div>
    </header>
    <main>
        <div class="container">
            <x-alert />
        </div>
        @yield('content')
    </main>
    <footer class="footer">
        <div class="container">Local Government Unit service portal. AI-assisted recommendations are advisory only.</div>
    </footer>
</body>
</html>
