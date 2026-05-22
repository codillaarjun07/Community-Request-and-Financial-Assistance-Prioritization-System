<?php

namespace App\Http\Controllers;

use App\Models\Allotment;
use App\Models\Beneficiary;
use Illuminate\Http\Request;

class BeneficiaryController extends Controller
{
    public function index(Request $request)
    {
        $query = Beneficiary::with('allotment', 'masterList.classification', 'distribution');
        $query->when($request->search, fn ($q, $search) => $q->whereHas('masterList', fn ($nested) => $nested->where('full_name', 'like', "%{$search}%")));
        $query->when($request->allotment_id, fn ($q, $id) => $q->where('allotment_id', $id));
        $query->when($request->status, fn ($q, $status) => $q->where('status', $status));

        return view('beneficiaries.index', [
            'beneficiaries' => $query->latest()->paginate(10)->withQueryString(),
            'allotments' => Allotment::orderBy('project_name')->get(),
        ]);
    }

    public function create()
    {
        return redirect()->route('allotments.index')->with('info', 'Select beneficiaries from an allotment page.');
    }

    public function store(Request $request)
    {
        return redirect()->route('beneficiaries.index');
    }

    public function show(Beneficiary $beneficiary)
    {
        return view('beneficiaries.show', ['beneficiary' => $beneficiary->load('allotment', 'masterList.classification', 'application', 'distribution')]);
    }

    public function edit(Beneficiary $beneficiary)
    {
        return view('beneficiaries.edit', ['beneficiary' => $beneficiary->load('masterList', 'allotment')]);
    }

    public function update(Request $request, Beneficiary $beneficiary)
    {
        $data = $request->validate([
            'share_amount' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'in:Recommended,Endorsed,Approved,Removed'],
        ]);

        $beneficiary->update($data);

        return redirect()->route('beneficiaries.show', $beneficiary)->with('success', 'Beneficiary updated.');
    }

    public function destroy(Beneficiary $beneficiary)
    {
        $beneficiary->update(['status' => 'Removed']);

        return redirect()->route('beneficiaries.index')->with('success', 'Beneficiary removed from active selection.');
    }
}
