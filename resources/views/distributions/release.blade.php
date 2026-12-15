@extends('layouts.admin')
@section('title', 'Release Assistance')
@section('content')
<x-page-header title="Release Assistance" subtitle="{{ $allotment->project_name }}">
    <x-slot:action>
        <div class="actions">
            <a class="btn btn-outline" href="{{ route('distributions.index') }}">Back to Distribution</a>
            <a class="btn btn-outline" href="{{ route('distributions.report', ['allotment_id' => $allotment->id]) }}">Generate Report</a>
        </div>
    </x-slot:action>
</x-page-header>

<div class="release-summary-grid">
    <div class="release-summary-card">
        <span>Total Beneficiaries</span>
        <strong>{{ $allotment->beneficiaries_count }}</strong>
    </div>
    <div class="release-summary-card">
        <span>Pending</span>
        <strong>{{ $allotment->pending_releases_count + $allotment->verification_releases_count }}</strong>
    </div>
    <div class="release-summary-card">
        <span>Released</span>
        <strong>{{ $allotment->released_releases_count }}</strong>
    </div>
    <div class="release-summary-card">
        <span>Total Released</span>
        <strong>PHP {{ number_format((float) ($allotment->released_total ?? 0), 2) }}</strong>
    </div>
</div>

<section class="release-workspace">
    <div class="release-toolbar">
        <div class="field">
            <label>Scan Barcode or Enter ID</label>
            <input data-release-scan-input data-scan-url="{{ route('distributions.scan', $allotment) }}" placeholder="Example: DIST-000001, BEN-1, or ML-1" autocomplete="off">
        </div>
        <button class="btn btn-primary" type="button" data-release-scan-button>Find Beneficiary</button>
    </div>

    <div class="release-filters">
        <div class="field">
            <label>Search in Allotment</label>
            <input data-release-search placeholder="Name, barangay, barcode">
        </div>
        <div class="field">
            <label>Status</label>
            <select data-release-status>
                <option value="">All</option>
                @foreach(['Pending','For Verification','Released','Cancelled'] as $status)
                    <option>{{ $status }}</option>
                @endforeach
            </select>
        </div>
    </div>
</section>

<x-data-table>
    <table class="table">
        <thead>
            <tr>
                <th>Barcode</th>
                <th>Beneficiary</th>
                <th>Barangay</th>
                <th>Classification</th>
                <th>Share</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        @forelse($allotment->beneficiaries as $beneficiary)
            @php
                $distribution = $beneficiary->distribution;
                $barcode = $distribution ? 'DIST-' . str_pad((string) $distribution->id, 6, '0', STR_PAD_LEFT) : 'N/A';
                $releaseStatus = $distribution?->release_status ?? 'Pending';
            @endphp
            <tr data-release-row data-name="{{ strtolower($beneficiary->masterList->full_name) }}" data-barangay="{{ strtolower($beneficiary->masterList->barangay) }}" data-barcode="{{ strtolower($barcode) }}" data-status="{{ $releaseStatus }}">
                <td>
                    <strong>{{ $barcode }}</strong><br>
                    <span class="muted">BEN-{{ $beneficiary->id }} | ML-{{ $beneficiary->master_list_id }}</span>
                </td>
                <td>{{ $beneficiary->masterList->full_name }}</td>
                <td>{{ $beneficiary->masterList->barangay }}</td>
                <td>{{ $beneficiary->masterList->classification?->name ?? 'N/A' }}</td>
                <td>PHP {{ number_format((float) $beneficiary->share_amount, 2) }}</td>
                <td><x-status-badge :status="$releaseStatus" /></td>
                <td class="actions">
                    @if($distribution)
                        <button class="btn btn-outline" type="button" data-release-prefill="{{ $barcode }}">Scan</button>
                        <a class="btn btn-outline btn-icon" href="{{ route('distributions.edit', $distribution) }}" aria-label="Edit release status for {{ $beneficiary->masterList->full_name }}">
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="m4 20 4.8-1 9.9-9.9a2.1 2.1 0 0 0-3-3L5.8 16 4 20Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                                <path d="m14.5 7.5 2 2" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                            </svg>
                        </a>
                    @else
                        <span class="muted">No distribution record</span>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="7">No beneficiaries selected for this allotment.</td></tr>
        @endforelse
        </tbody>
    </table>
</x-data-table>

<div class="release-found-modal" id="release-found-modal" hidden aria-hidden="true">
    <div class="release-found-backdrop" data-release-close></div>
    <section class="release-found-panel" role="dialog" aria-modal="true" aria-labelledby="release-found-title">
        <header class="release-found-head">
            <div>
                <p>Beneficiary Found</p>
                <h2 id="release-found-title" data-release-name></h2>
                <span data-release-meta></span>
            </div>
            <button class="filter-close-button" type="button" data-release-close aria-label="Close beneficiary preview">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
            </button>
        </header>

        <div class="release-found-body">
            <div class="release-profile-grid">
                <div class="release-profile-card">
                    <span>Barcode</span>
                    <strong data-release-barcode></strong>
                    <p data-release-status-text></p>
                </div>
                <div class="release-profile-card">
                    <span>Current Allotment</span>
                    <strong data-release-allotment></strong>
                    <p data-release-share></p>
                </div>
                <div class="release-profile-card">
                    <span>Contact</span>
                    <strong data-release-contact></strong>
                    <p data-release-id-line></p>
                </div>
            </div>

            <div class="release-history-card">
                <h3>Past Allotments Received</h3>
                <table class="table">
                    <thead><tr><th>Allotment</th><th>Status</th><th>Amount</th><th>Released At</th></tr></thead>
                    <tbody data-release-history></tbody>
                </table>
            </div>

            <div class="release-found-actions">
                <span class="badge" data-release-status-badge></span>
                <button class="btn btn-outline" type="button" data-release-close>Cancel</button>
                <button class="btn btn-accent" type="button" data-release-submit>Release Assistance</button>
            </div>
        </div>
    </section>
</div>

<div class="release-snackbar" id="release-snackbar" hidden></div>

<style>
    .release-summary-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px;margin-bottom:18px}
    .release-summary-card{background:#fff;border:1px solid var(--border);border-radius:8px;padding:18px;box-shadow:0 12px 28px rgba(15,31,92,.06)}
    .release-summary-card span{display:block;color:var(--muted);font-size:12px;font-weight:800;text-transform:uppercase}
    .release-summary-card strong{display:block;color:var(--primary-deep);font-size:24px;margin-top:6px}
    .btn-icon{width:42px;height:42px;padding:0}
    .btn-icon svg{width:19px;height:19px}
    .release-workspace{border:1px solid var(--border);border-radius:8px;background:#fff;box-shadow:var(--shadow);padding:18px;margin-bottom:20px}
    .release-toolbar{display:grid;grid-template-columns:minmax(0,1fr) auto;gap:12px;align-items:end}
    .release-filters{display:grid;grid-template-columns:minmax(0,1fr) 230px;gap:12px;margin-top:14px}
    .release-toolbar .field,.release-filters .field{margin-bottom:0}
    .release-found-modal[hidden],.release-snackbar[hidden]{display:none}
    .release-found-modal{position:fixed;inset:0;z-index:280;display:grid;place-items:center;padding:24px}
    .release-found-backdrop{position:absolute;inset:0;background:rgba(7,17,31,.58);backdrop-filter:blur(7px)}
    .release-found-panel{position:relative;z-index:1;width:min(920px,100%);max-height:88vh;overflow:auto;border-radius:8px;background:#fff;border:1px solid var(--border);box-shadow:0 34px 90px rgba(7,17,31,.32)}
    .release-found-head{display:flex;align-items:flex-start;justify-content:space-between;gap:18px;padding:22px;border-bottom:1px solid var(--border);background:linear-gradient(135deg,#F8FBFF,#EAF2FF)}
    .release-found-head p{margin:0 0 4px;color:var(--primary);font-size:12px;font-weight:900;letter-spacing:.08em;text-transform:uppercase}
    .release-found-head h2{margin:0;color:var(--primary-deep);font-size:28px;line-height:1.15}
    .release-found-head span{display:block;margin-top:6px;color:var(--muted);font-weight:700}
    .filter-close-button{display:grid;place-items:center;width:42px;height:42px;border:1px solid var(--border);border-radius:8px;background:#fff;color:var(--primary-deep);cursor:pointer}
    .filter-close-button svg{width:20px;height:20px}
    .release-found-body{padding:20px}
    .release-profile-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px;margin-bottom:16px}
    .release-profile-card{border:1px solid var(--border);border-radius:8px;background:#F8FBFF;padding:16px}
    .release-profile-card span{display:block;color:var(--muted);font-size:12px;font-weight:800;text-transform:uppercase}
    .release-profile-card strong{display:block;margin-top:5px;color:var(--primary-deep);font-size:18px}
    .release-profile-card p{margin:5px 0 0;color:var(--muted)}
    .release-history-card{border:1px solid var(--border);border-radius:8px;padding:16px;margin-bottom:16px}
    .release-history-card h3{margin:0 0 10px;color:var(--primary-deep)}
    .release-found-actions{display:flex;align-items:center;justify-content:flex-end;gap:10px}
    .release-snackbar{position:fixed;right:26px;bottom:26px;z-index:400;min-width:280px;max-width:420px;padding:14px 16px;border-radius:8px;background:var(--primary-deep);color:#fff;box-shadow:0 22px 50px rgba(7,17,31,.28);font-weight:800}
    .release-snackbar.error{background:#991B1B}.release-snackbar.success{background:#166534}
    @media(max-width:900px){.release-summary-grid,.release-profile-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.release-toolbar,.release-filters{grid-template-columns:1fr}}
    @media(max-width:640px){.release-summary-grid,.release-profile-grid{grid-template-columns:1fr}.release-found-actions{align-items:stretch;flex-direction:column}.release-found-actions .btn{width:100%}.release-found-modal{padding:12px}.release-found-head h2{font-size:22px}}
</style>

<script>
    let releasePayload = null;
    const csrfToken = '{{ csrf_token() }}';
    const foundModal = document.getElementById('release-found-modal');

    function showReleaseSnackbar(message, type = 'error') {
        const snackbar = document.getElementById('release-snackbar');
        snackbar.textContent = message;
        snackbar.className = `release-snackbar ${type}`;
        snackbar.hidden = false;
        window.clearTimeout(snackbar.dataset.timeoutId);
        snackbar.dataset.timeoutId = window.setTimeout(() => snackbar.hidden = true, 3600);
    }

    function statusClass(status) {
        return `badge badge-${String(status || '').toLowerCase().replaceAll(' ', '-')}`;
    }

    function closeFoundModal() {
        foundModal.hidden = true;
        foundModal.setAttribute('aria-hidden', 'true');
    }

    function openFoundModal(payload) {
        releasePayload = payload;
        foundModal.querySelector('[data-release-name]').textContent = payload.beneficiary.full_name;
        foundModal.querySelector('[data-release-meta]').textContent = `${payload.beneficiary.classification} | ${payload.beneficiary.barangay}`;
        foundModal.querySelector('[data-release-barcode]').textContent = payload.distribution.barcode;
        foundModal.querySelector('[data-release-status-text]').textContent = `Release status: ${payload.distribution.release_status}`;
        foundModal.querySelector('[data-release-allotment]').textContent = payload.allotment.project_name;
        foundModal.querySelector('[data-release-share]').textContent = `Share amount: PHP ${payload.beneficiary.share_amount}`;
        foundModal.querySelector('[data-release-contact]').textContent = payload.beneficiary.contact_number;
        foundModal.querySelector('[data-release-id-line]').textContent = `BEN-${payload.beneficiary.id} | ML-${payload.beneficiary.master_list_id}`;

        const badge = foundModal.querySelector('[data-release-status-badge]');
        badge.textContent = payload.distribution.release_status;
        badge.className = statusClass(payload.distribution.release_status);

        const submit = foundModal.querySelector('[data-release-submit]');
        submit.disabled = payload.distribution.release_status === 'Released';
        submit.textContent = payload.distribution.release_status === 'Released' ? 'Already Released' : 'Release Assistance';

        const history = foundModal.querySelector('[data-release-history]');
        history.innerHTML = payload.history.length
            ? payload.history.map((item) => `<tr><td>${item.allotment}</td><td>${item.status}</td><td>PHP ${item.amount}</td><td>${item.released_at}</td></tr>`).join('')
            : '<tr><td colspan="4">No past allotments recorded.</td></tr>';

        foundModal.hidden = false;
        foundModal.setAttribute('aria-hidden', 'false');
    }

    async function scanRelease(input) {
        const code = input.value.trim();
        if (!code) {
            showReleaseSnackbar('Scan a barcode or enter a beneficiary release ID first.');
            return;
        }

        const url = `${input.dataset.scanUrl}?code=${encodeURIComponent(code)}`;
        try {
            const response = await fetch(url, {headers:{'Accept':'application/json'}});
            const payload = await response.json();
            if (!response.ok) throw new Error(payload.message || 'No beneficiary found for this barcode.');
            openFoundModal(payload);
        } catch (error) {
            closeFoundModal();
            showReleaseSnackbar(error.message || 'Could not find the scanned barcode.');
        }
    }

    function filterReleaseRows() {
        const search = (document.querySelector('[data-release-search]')?.value || '').toLowerCase();
        const status = document.querySelector('[data-release-status]')?.value || '';

        document.querySelectorAll('[data-release-row]').forEach((row) => {
            const matchesSearch = !search || row.dataset.name.includes(search) || row.dataset.barangay.includes(search) || row.dataset.barcode.includes(search);
            const matchesStatus = !status || row.dataset.status === status;
            row.hidden = !(matchesSearch && matchesStatus);
        });
    }

    document.addEventListener('click', async (event) => {
        if (event.target.closest('[data-release-close]')) {
            closeFoundModal();
            return;
        }

        const scanButton = event.target.closest('[data-release-scan-button]');
        if (scanButton) {
            await scanRelease(document.querySelector('[data-release-scan-input]'));
            return;
        }

        const prefill = event.target.closest('[data-release-prefill]');
        if (prefill) {
            const input = document.querySelector('[data-release-scan-input]');
            input.value = prefill.dataset.releasePrefill;
            await scanRelease(input);
            return;
        }

        const releaseButton = event.target.closest('[data-release-submit]');
        if (releaseButton && releasePayload) {
            releaseButton.disabled = true;
            releaseButton.textContent = 'Releasing...';

            try {
                const response = await fetch(releasePayload.distribution.release_url, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({remarks: 'Released via barcode scanner.'}),
                });
                const updated = await response.json();
                if (!response.ok) throw new Error(updated.message || 'Release failed.');

                openFoundModal(updated);
                showReleaseSnackbar('Assistance marked as released.', 'success');
                window.setTimeout(() => window.location.reload(), 800);
            } catch (error) {
                releaseButton.disabled = false;
                releaseButton.textContent = 'Release Assistance';
                showReleaseSnackbar(error.message || 'Unable to release assistance.');
            }
        }
    });

    document.addEventListener('input', (event) => {
        if (event.target.matches('[data-release-search]')) filterReleaseRows();
    });

    document.addEventListener('change', (event) => {
        if (event.target.matches('[data-release-status]')) filterReleaseRows();
    });

    document.addEventListener('keydown', async (event) => {
        if (event.key === 'Escape') closeFoundModal();
        if (event.key === 'Enter' && event.target.matches('[data-release-scan-input]')) {
            event.preventDefault();
            await scanRelease(event.target);
        }
    });
</script>
@endsection
