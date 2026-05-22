<?php

namespace App\Http\Controllers;

use App\Models\Allotment;
use App\Models\Distribution;
use App\Models\Notification as UserNotification;
use App\Models\User;
use Illuminate\Http\Request;

class DistributionController extends Controller
{
    public function index(Request $request)
    {
        $query = Distribution::with('allotment', 'beneficiary.masterList.classification');
        $query->when($request->allotment_id, fn ($q, $id) => $q->where('allotment_id', $id));
        $query->when($request->release_status, fn ($q, $status) => $q->where('release_status', $status));
        $query->when($request->barangay, fn ($q, $barangay) => $q->whereHas('beneficiary.masterList', fn ($nested) => $nested->where('barangay', $barangay)));

        return view('distributions.index', [
            'distributions' => $query->latest()->paginate(10)->withQueryString(),
            'allotments' => Allotment::orderBy('project_name')->get(),
        ]);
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

        $user = User::where('master_list_id', $distribution->beneficiary->master_list_id)->first();
        if ($user) {
            UserNotification::create([
                'user_id' => $user->id,
                'title' => 'Release Status Updated',
                'message' => 'Your assistance release status is now ' . $distribution->release_status . '.',
            ]);
        }

        return redirect()->route('distributions.show', $distribution)->with('success', 'Distribution updated.');
    }

    public function destroy(Distribution $distribution)
    {
        $distribution->update(['release_status' => 'Cancelled']);

        return redirect()->route('distributions.index')->with('success', 'Distribution cancelled.');
    }

    public function report(Request $request)
    {
        $distributions = Distribution::with('allotment', 'beneficiary.masterList.classification')
            ->when($request->release_status, fn ($q, $status) => $q->where('release_status', $status))
            ->latest()
            ->get();

        return view('distributions.report', compact('distributions'));
    }
}
