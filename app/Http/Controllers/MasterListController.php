<?php

namespace App\Http\Controllers;

use App\Models\Classification;
use App\Models\MasterList;
use Illuminate\Http\Request;

class MasterListController extends Controller
{
    public function index(Request $request)
    {
        $query = MasterList::with('classification', 'application');

        $query->when($request->search, fn ($q, $search) => $q->where('full_name', 'like', "%{$search}%"));
        $query->when($request->barangay, fn ($q, $barangay) => $q->where('barangay', $barangay));
        $query->when($request->classification_id, fn ($q, $classificationId) => $q->where('classification_id', $classificationId));
        $query->when($request->min_score, fn ($q, $score) => $q->where('ai_priority_score', '>=', $score));

        return view('master-list.index', [
            'records' => $query->latest()->paginate(10)->withQueryString(),
            'classifications' => Classification::orderBy('name')->get(),
            'barangays' => MasterList::select('barangay')->distinct()->orderBy('barangay')->pluck('barangay'),
        ]);
    }

    public function create()
    {
        return redirect()->route('master-list.index')->with('info', 'Master List records are created when applications are approved.');
    }

    public function store(Request $request)
    {
        return redirect()->route('master-list.index');
    }

    public function show(MasterList $masterList)
    {
        return view('master-list.show', ['record' => $masterList->load('classification', 'application', 'beneficiaries.allotment')]);
    }

    public function edit(MasterList $masterList)
    {
        return view('master-list.edit', [
            'record' => $masterList,
            'classifications' => Classification::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, MasterList $masterList)
    {
        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'barangay' => ['required', 'string', 'max:255'],
            'classification_id' => ['nullable', 'exists:classifications,id'],
            'monthly_income' => ['required', 'numeric', 'min:0'],
            'household_size' => ['required', 'integer', 'min:1'],
            'employment_status' => ['nullable', 'string', 'max:255'],
            'approval_status' => ['required', 'in:Approved,Inactive'],
        ]);

        $masterList->update($data);

        return redirect()->route('master-list.show', $masterList)->with('success', 'Master List record updated.');
    }

    public function destroy(MasterList $masterList)
    {
        $masterList->update(['approval_status' => 'Inactive']);

        return redirect()->route('master-list.index')->with('success', 'Master List record deactivated.');
    }
}
