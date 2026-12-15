<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\BeneficiaryApplication;
use App\Models\Classification;
use Illuminate\Http\Request;

class BeneficiaryApplicationController extends Controller
{
    public function create()
    {
        return view('public.beneficiary-application', [
            'classifications' => Classification::where('status', 'Active')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'middle_name' => ['nullable', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'suffix' => ['nullable', 'string', 'max:50'],
            'gender' => ['required', 'string', 'max:50'],
            'birthdate' => ['required', 'date'],
            'contact_number' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'barangay' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:500'],
            'classification_id' => ['nullable', 'exists:classifications,id'],
            'monthly_income' => ['required', 'numeric', 'min:0'],
            'household_size' => ['required', 'integer', 'min:1'],
            'employment_status' => ['nullable', 'string', 'max:255'],
            'civil_status' => ['nullable', 'string', 'max:255'],
            'reason_for_assistance' => ['required', 'string', 'max:2000'],
            'supporting_document' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:4096'],
        ]);

        if ($request->hasFile('supporting_document')) {
            $data['supporting_document'] = $request->file('supporting_document')->store('supporting-documents');
        }

        $data['status'] = 'Pending';
        $application = BeneficiaryApplication::create($data);

        AuditLog::create([
            'action' => 'Application Submitted',
            'description' => 'Public beneficiary application ID ' . $application->id . ' was submitted.',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('beneficiary.application.success')->with('application_id', $application->id);
    }

    public function success()
    {
        return view('public.application-success');
    }
}
