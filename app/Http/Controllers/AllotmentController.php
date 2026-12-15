<?php

namespace App\Http\Controllers;

use App\Models\Allotment;
use App\Models\AuditLog;
use App\Models\Beneficiary;
use App\Models\Department;
use App\Models\Distribution;
use App\Models\MasterList;
use App\Models\SourceOfFund;
use App\Services\AiPrioritizationService;
use Illuminate\Http\Request;

class AllotmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Allotment::with('department', 'sourceOfFund')->withCount('beneficiaries');
        $query->when($request->search, fn ($q, $search) => $q->where('project_name', 'like', "%{$search}%"));
        $query->when($request->status, fn ($q, $status) => $q->where('status', $status));

        return view('allotments.index', ['allotments' => $query->latest()->paginate(10)->withQueryString()]);
    }

    public function create()
    {
        return view('allotments.create', $this->references());
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['created_by'] = auth()->id();
        $allotment = Allotment::create($data);

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'Allotment Created',
            'description' => 'Created allotment ' . $allotment->project_name . '.',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('allotments.show', $allotment)->with('success', 'Allotment created.');
    }

    public function show(Allotment $allotment, AiPrioritizationService $scoring)
    {
        $allotment->load('department', 'sourceOfFund', 'beneficiaries.masterList.classification', 'beneficiaries.distribution');
        $selected = $allotment->beneficiaries->pluck('master_list_id');
        $candidates = MasterList::with('application.classification', 'classification')
            ->where('approval_status', 'Approved')
            ->whereNotIn('id', $selected)
            ->get()
            ->map(function ($record) use ($scoring) {
                $record->candidate_score = $record->ai_priority_score ?: $scoring->scoreApplication($record->application);
                return $record;
            })
            ->sortByDesc('candidate_score')
            ->values();

        return view('allotments.show', compact('allotment', 'candidates'));
    }

    public function edit(Allotment $allotment)
    {
        return view('allotments.edit', array_merge(['allotment' => $allotment], $this->references()));
    }

    public function update(Request $request, Allotment $allotment)
    {
        $allotment->update($this->validated($request));

        return redirect()->route('allotments.show', $allotment)->with('success', 'Allotment updated.');
    }

    public function destroy(Allotment $allotment)
    {
        $allotment->update(['status' => 'Cancelled']);

        return redirect()->route('allotments.index')->with('success', 'Allotment cancelled.');
    }

    public function addBeneficiaries(Request $request, Allotment $allotment)
    {
        $data = $request->validate([
            'master_list_ids' => ['required', 'array'],
            'master_list_ids.*' => ['exists:master_lists,id'],
        ]);

        $shareAmount = $allotment->number_of_beneficiaries > 0
            ? round((float) $allotment->budget / $allotment->number_of_beneficiaries, 2)
            : 0;

        foreach ($data['master_list_ids'] as $masterListId) {
            $master = MasterList::with('application')->findOrFail($masterListId);
            $beneficiary = Beneficiary::firstOrCreate(
                ['allotment_id' => $allotment->id, 'master_list_id' => $master->id],
                [
                    'beneficiary_application_id' => $master->beneficiary_application_id,
                    'share_amount' => $shareAmount,
                    'priority_score' => $master->ai_priority_score,
                    'status' => 'Endorsed',
                ]
            );

            Distribution::firstOrCreate(
                ['beneficiary_id' => $beneficiary->id],
                [
                    'allotment_id' => $allotment->id,
                    'release_status' => 'Pending',
                    'released_amount' => 0,
                ]
            );
        }

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'Beneficiary Added to Allotment',
            'description' => 'Added beneficiaries to allotment ID ' . $allotment->id . '.',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('allotments.show', $allotment)->with('success', 'Selected beneficiaries were added.');
    }

    private function references(): array
    {
        return [
            'departments' => Department::where('status', 'Active')->orderBy('name')->get(),
            'sourceOfFunds' => SourceOfFund::where('status', 'Active')->orderBy('name')->get(),
        ];
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'project_name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'source_of_fund_id' => ['nullable', 'exists:source_of_funds,id'],
            'budget' => ['required', 'numeric', 'min:0'],
            'number_of_beneficiaries' => ['required', 'integer', 'min:1'],
            'status' => ['required', 'in:Active,Completed,Cancelled'],
        ]);
    }
}
