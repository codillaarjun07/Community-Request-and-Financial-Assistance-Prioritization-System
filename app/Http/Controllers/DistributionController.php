<?php

namespace App\Http\Controllers;

use App\Models\Allotment;
use App\Models\AuditLog;
use App\Models\Distribution;
use App\Models\Notification as UserNotification;
use App\Models\User;
use Illuminate\Http\Request;

class DistributionController extends Controller
{
    public function index(Request $request)
    {
        $query = Allotment::with('department', 'sourceOfFund')
            ->withCount([
                'beneficiaries',
                'distributions',
                'distributions as pending_releases_count' => fn ($q) => $q->where('release_status', 'Pending'),
                'distributions as verification_releases_count' => fn ($q) => $q->where('release_status', 'For Verification'),
                'distributions as released_releases_count' => fn ($q) => $q->where('release_status', 'Released'),
                'distributions as cancelled_releases_count' => fn ($q) => $q->where('release_status', 'Cancelled'),
            ])
            ->withSum(['distributions as released_total' => fn ($q) => $q->where('release_status', 'Released')], 'released_amount');

        $query->when($request->search, function ($q, $search) {
            $q->where(function ($nested) use ($search) {
                $nested->where('project_name', 'like', "%{$search}%")
                    ->orWhereHas('department', fn ($department) => $department->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('sourceOfFund', fn ($fund) => $fund->where('name', 'like', "%{$search}%"));
            });
        });

        $query->when($request->status, fn ($q, $status) => $q->where('status', $status));
        $query->when($request->release_status, fn ($q, $status) => $q->whereHas('distributions', fn ($distribution) => $distribution->where('release_status', $status)));

        return view('distributions.index', [
            'allotments' => $query->latest()->paginate(10)->withQueryString(),
        ]);
    }

    public function releaseWorkspace(Allotment $allotment)
    {
        $allotment = Allotment::with([
            'department',
            'sourceOfFund',
            'beneficiaries.masterList.classification',
            'beneficiaries.distribution.releasedBy',
            'beneficiaries.masterList.beneficiaries.allotment',
            'beneficiaries.masterList.beneficiaries.distribution',
        ])
            ->withCount([
                'beneficiaries',
                'distributions',
                'distributions as pending_releases_count' => fn ($q) => $q->where('release_status', 'Pending'),
                'distributions as verification_releases_count' => fn ($q) => $q->where('release_status', 'For Verification'),
                'distributions as released_releases_count' => fn ($q) => $q->where('release_status', 'Released'),
                'distributions as cancelled_releases_count' => fn ($q) => $q->where('release_status', 'Cancelled'),
            ])
            ->withSum(['distributions as released_total' => fn ($q) => $q->where('release_status', 'Released')], 'released_amount')
            ->findOrFail($allotment->id);

        return view('distributions.release', compact('allotment'));
    }

    public function create()
    {
        return redirect()->route('beneficiaries.index')->with('info', 'Distribution records are created when beneficiaries are selected.');
    }

    public function store(Request $request)
    {
        return redirect()->route('distributions.index');
    }

    public function show(Distribution $distribution)
    {
        return view('distributions.show', ['distribution' => $distribution->load('allotment', 'beneficiary.masterList.classification', 'releasedBy')]);
    }

    public function edit(Distribution $distribution)
    {
        return view('distributions.edit', ['distribution' => $distribution->load('beneficiary.masterList', 'allotment')]);
    }

    public function update(Request $request, Distribution $distribution)
    {
        $data = $request->validate([
            'release_status' => ['required', 'in:Pending,For Verification,Released,Cancelled'],
            'released_amount' => ['required', 'numeric', 'min:0'],
            'remarks' => ['nullable', 'string', 'max:2000'],
        ]);

        if ($data['release_status'] === 'Released') {
            $data['released_at'] = now();
            $data['released_by'] = auth()->id();
        }

        $distribution->update($data);
        $this->notifyBeneficiary($distribution);

        return redirect()->route('distributions.show', $distribution)->with('success', 'Distribution updated.');
    }

    public function scan(Request $request, Allotment $allotment)
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:120'],
        ]);

        $id = $this->extractScannedId($data['code']);

        if (! $id) {
            return response()->json(['message' => 'The scanned barcode does not contain a valid ID.'], 422);
        }

        $distribution = Distribution::with([
            'allotment',
            'beneficiary.masterList.classification',
            'beneficiary.masterList.application',
            'beneficiary.masterList.beneficiaries.allotment',
            'beneficiary.masterList.beneficiaries.distribution',
            'releasedBy',
        ])
            ->where('allotment_id', $allotment->id)
            ->where(function ($query) use ($id) {
                $query->where('id', $id)
                    ->orWhere('beneficiary_id', $id)
                    ->orWhereHas('beneficiary', fn ($beneficiary) => $beneficiary->where('master_list_id', $id));
            })
            ->first();

        if (! $distribution) {
            return response()->json(['message' => 'No beneficiary release record was found for this barcode and allotment.'], 404);
        }

        return response()->json($this->releasePayload($distribution));
    }

    public function release(Request $request, Distribution $distribution)
    {
        $data = $request->validate([
            'remarks' => ['nullable', 'string', 'max:2000'],
        ]);

        $distribution->load('beneficiary.masterList', 'allotment');

        if ($distribution->release_status !== 'Released') {
            $distribution->update([
                'release_status' => 'Released',
                'released_amount' => $distribution->beneficiary?->share_amount ?? $distribution->released_amount,
                'released_at' => now(),
                'released_by' => auth()->id(),
                'remarks' => $data['remarks'] ?? 'Released via barcode scan.',
            ]);

            AuditLog::create([
                'user_id' => auth()->id(),
                'action' => 'Distribution Released',
                'description' => 'Released distribution ID ' . $distribution->id . ' for ' . $distribution->beneficiary->masterList->full_name . '.',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            $this->notifyBeneficiary($distribution);
        }

        return response()->json($this->releasePayload($distribution->fresh([
            'allotment',
            'beneficiary.masterList.classification',
            'beneficiary.masterList.application',
            'beneficiary.masterList.beneficiaries.allotment',
            'beneficiary.masterList.beneficiaries.distribution',
            'releasedBy',
        ])));
    }

    public function destroy(Distribution $distribution)
    {
        $distribution->update(['release_status' => 'Cancelled']);

        return redirect()->route('distributions.index')->with('success', 'Distribution cancelled.');
    }

    public function report(Request $request)
    {
        $distributions = Distribution::with('allotment', 'beneficiary.masterList.classification')
            ->when($request->allotment_id, fn ($q, $id) => $q->where('allotment_id', $id))
            ->when($request->release_status, fn ($q, $status) => $q->where('release_status', $status))
            ->when($request->barangay, fn ($q, $barangay) => $q->whereHas('beneficiary.masterList', fn ($nested) => $nested->where('barangay', $barangay)))
            ->latest()
            ->get();

        $allotment = $request->allotment_id ? Allotment::find($request->allotment_id) : null;

        return view('distributions.report', compact('distributions', 'allotment'));
    }

    private function extractScannedId(string $code): ?int
    {
        $code = trim($code);

        if (preg_match('/(?:DIST|D|BEN|B|ML)[-:\s]*(\d+)/i', $code, $matches)) {
            return (int) $matches[1];
        }

        if (preg_match('/\d+/', $code, $matches)) {
            return (int) $matches[0];
        }

        return null;
    }

    private function releasePayload(Distribution $distribution): array
    {
        $masterList = $distribution->beneficiary->masterList;

        return [
            'distribution' => [
                'id' => $distribution->id,
                'barcode' => 'DIST-' . str_pad((string) $distribution->id, 6, '0', STR_PAD_LEFT),
                'release_status' => $distribution->release_status,
                'released_amount' => number_format((float) $distribution->released_amount, 2),
                'released_at' => $distribution->released_at?->format('M d, Y h:i A'),
                'release_url' => route('distributions.release', $distribution),
                'show_url' => route('distributions.show', $distribution),
            ],
            'beneficiary' => [
                'id' => $distribution->beneficiary->id,
                'master_list_id' => $masterList->id,
                'full_name' => $masterList->full_name,
                'barangay' => $masterList->barangay,
                'classification' => $masterList->classification?->name ?? 'N/A',
                'contact_number' => $masterList->application?->contact_number ?? 'N/A',
                'share_amount' => number_format((float) $distribution->beneficiary->share_amount, 2),
                'priority_score' => $distribution->beneficiary->priority_score,
            ],
            'allotment' => [
                'id' => $distribution->allotment->id,
                'project_name' => $distribution->allotment->project_name,
                'budget' => number_format((float) $distribution->allotment->budget, 2),
            ],
            'history' => $masterList->beneficiaries
                ->sortByDesc('created_at')
                ->map(fn ($beneficiary) => [
                    'allotment' => $beneficiary->allotment?->project_name ?? 'N/A',
                    'status' => $beneficiary->distribution?->release_status ?? 'Pending',
                    'amount' => number_format((float) ($beneficiary->distribution?->released_amount ?? 0), 2),
                    'released_at' => $beneficiary->distribution?->released_at?->format('M d, Y h:i A') ?? 'N/A',
                ])
                ->values(),
        ];
    }

    private function notifyBeneficiary(Distribution $distribution): void
    {
        $distribution->loadMissing('beneficiary.masterList');

        $user = User::where('master_list_id', $distribution->beneficiary->master_list_id)->first();
        if (! $user) {
            return;
        }

        UserNotification::create([
            'user_id' => $user->id,
            'title' => 'Release Status Updated',
            'message' => 'Your assistance release status for ' . $distribution->allotment?->project_name . ' is now ' . $distribution->release_status . '.',
        ]);
    }
}
