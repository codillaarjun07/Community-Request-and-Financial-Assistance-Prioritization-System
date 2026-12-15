@props([
    'title' => 'Filters',
    'buttonLabel' => 'Filters',
])

@php
    $dropdownId = 'filter-dropdown-' . uniqid();
    $activeFilterCount = collect(request()->query())
        ->except(['page', 'search'])
        ->filter(function ($value) {
            if (is_array($value)) {
                return collect($value)->filter(fn ($item) => filled($item))->isNotEmpty();
            }

            return filled($value);
        })
        ->count();
    $clearFilterUrl = filled(request('search'))
        ? url()->current() . '?' . http_build_query(['search' => request('search')])
        : url()->current();
@endphp

<form method="GET" class="filter-toolbar-form">
    <div class="filter-toolbar-card">
        @isset($search)
            <div class="filter-search-area">
                {{ $search }}
            </div>
        @else
            <div class="filter-search-area filter-search-area-empty">
                <span>Use filters to narrow the table results.</span>
            </div>
        @endisset

        <div class="filter-dropdown-wrap">
            <button class="btn btn-primary filter-toggle-button" type="button" data-filter-toggle="{{ $dropdownId }}" aria-expanded="false" aria-controls="{{ $dropdownId }}">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M4 6h16M7 12h10M10 18h4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
                <span>{{ $buttonLabel }}</span>
                @if($activeFilterCount > 0)
                    <strong>{{ $activeFilterCount }}</strong>
                @endif
            </button>

            <section class="filter-dropdown-panel" id="{{ $dropdownId }}" hidden aria-hidden="true" aria-labelledby="{{ $dropdownId }}-title">
                <header class="filter-dropdown-head">
                    <div>
                        <p>Advanced Filters</p>
                        <h2 id="{{ $dropdownId }}-title">{{ $title }}</h2>
                    </div>
                    <button class="filter-close-button" type="button" data-filter-close aria-label="Close filters">
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="m6 6 12 12M18 6 6 18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    </button>
                </header>

                <div class="filter-dropdown-fields">
                    {{ $slot }}
                </div>

                <div class="filter-dropdown-actions">
                    <a class="btn btn-outline" href="{{ $clearFilterUrl }}">Clear Filters</a>
                    <button class="btn btn-outline" type="button" data-filter-close>Cancel</button>
                    <button class="btn btn-primary" type="submit">Apply Filters</button>
                </div>
            </section>
        </div>
    </div>
</form>

@once
    <style>
        .filter-toolbar-form{margin:0 0 20px}
        .filter-toolbar-card{
            position:relative;
            display:grid;
            grid-template-columns:minmax(260px,1fr) auto;
            gap:14px;
            align-items:end;
            padding:16px;
            border:1px solid var(--border);
            border-radius:8px;
            background:#fff;
            box-shadow:var(--shadow);
        }
        .filter-search-area .field{margin-bottom:0}
        .filter-search-area-empty{
            align-self:center;
            color:var(--muted);
            font-size:13px;
            font-weight:700;
        }
        .filter-dropdown-wrap{position:relative;display:flex;justify-content:flex-end}
        .filter-toggle-button{
            min-height:46px;
            white-space:nowrap;
        }
        .filter-toggle-button svg{width:19px;height:19px}
        .filter-toggle-button strong{
            display:grid;
            place-items:center;
            min-width:22px;
            height:22px;
            padding:0 6px;
            border-radius:999px;
            background:#fff;
            color:var(--primary-deep);
            font-size:12px;
            line-height:1;
        }
        .filter-dropdown-panel[hidden]{display:none}
        .filter-dropdown-panel{
            position:absolute;
            top:calc(100% + 14px);
            right:0;
            z-index:220;
            width:min(620px,calc(100vw - 64px));
            border:1px solid rgba(226,234,246,.94);
            border-radius:8px;
            background:#fff;
            box-shadow:0 26px 70px rgba(7,17,31,.22);
        }
        .filter-dropdown-panel::before{
            content:"";
            position:absolute;
            top:-9px;
            right:28px;
            width:16px;
            height:16px;
            transform:rotate(45deg);
            border-left:1px solid rgba(226,234,246,.94);
            border-top:1px solid rgba(226,234,246,.94);
            background:#F8FBFF;
        }
        .filter-dropdown-head{
            position:relative;
            display:flex;
            align-items:flex-start;
            justify-content:space-between;
            gap:16px;
            padding:20px 20px 14px;
            border-bottom:1px solid var(--border);
            border-radius:8px 8px 0 0;
            background:linear-gradient(135deg,#F8FBFF,#EEF5FF);
        }
        .filter-dropdown-head p{
            margin:0 0 4px;
            color:var(--primary);
            font-size:12px;
            font-weight:900;
            letter-spacing:.08em;
            text-transform:uppercase;
        }
        .filter-dropdown-head h2{
            margin:0;
            color:var(--primary-deep);
            font-size:22px;
            line-height:1.15;
        }
        .filter-close-button{
            display:grid;
            place-items:center;
            width:40px;
            height:40px;
            border:1px solid var(--border);
            border-radius:8px;
            background:#fff;
            color:var(--primary-deep);
            cursor:pointer;
        }
        .filter-close-button svg{width:19px;height:19px}
        .filter-dropdown-fields{
            display:grid;
            grid-template-columns:repeat(2,minmax(0,1fr));
            gap:14px;
            padding:20px;
            max-height:min(52vh,420px);
            overflow:auto;
        }
        .filter-dropdown-fields .field{margin-bottom:0}
        .filter-dropdown-actions{
            display:flex;
            justify-content:flex-end;
            gap:10px;
            padding:16px 20px 20px;
            border-top:1px solid var(--border);
        }
        @media(max-width:760px){
            .filter-toolbar-card{grid-template-columns:1fr}
            .filter-dropdown-wrap{justify-content:stretch}
            .filter-toggle-button{width:100%}
            .filter-dropdown-panel{
                left:0;
                right:auto;
                width:100%;
            }
            .filter-dropdown-panel::before{right:calc(50% - 8px)}
            .filter-dropdown-fields{grid-template-columns:1fr}
            .filter-dropdown-actions{flex-direction:column}
            .filter-dropdown-actions .btn{width:100%}
        }
    </style>
    <script>
        function closeFilterDropdowns(exceptId = null) {
            document.querySelectorAll('.filter-dropdown-panel:not([hidden])').forEach((panel) => {
                if (exceptId && panel.id === exceptId) return;

                panel.hidden = true;
                panel.setAttribute('aria-hidden', 'true');
                const toggle = document.querySelector(`[data-filter-toggle="${panel.id}"]`);
                if (toggle) toggle.setAttribute('aria-expanded', 'false');
            });
        }

        document.addEventListener('click', (event) => {
            const toggle = event.target.closest('[data-filter-toggle]');
            if (toggle) {
                const panel = document.getElementById(toggle.dataset.filterToggle);
                if (! panel) return;

                const shouldOpen = panel.hidden;
                closeFilterDropdowns(panel.id);
                panel.hidden = ! shouldOpen;
                panel.setAttribute('aria-hidden', shouldOpen ? 'false' : 'true');
                toggle.setAttribute('aria-expanded', shouldOpen ? 'true' : 'false');
                return;
            }

            if (event.target.closest('[data-filter-close]')) {
                const panel = event.target.closest('.filter-dropdown-panel');
                if (panel) closeFilterDropdowns();
                return;
            }

            if (! event.target.closest('.filter-dropdown-wrap')) {
                closeFilterDropdowns();
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') closeFilterDropdowns();
        });
    </script>
@endonce
