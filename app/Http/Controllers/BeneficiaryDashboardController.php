<?php

namespace App\Http\Controllers;

use App\Models\Beneficiary;
use App\Models\Notification as UserNotification;

class BeneficiaryDashboardController extends Controller
{
    public function index()
    {
        return view('beneficiary.dashboard', $this->payload());
    }

    public function applicationStatus()
    {
        return view('beneficiary.application-status', $this->payload());
    }

    public function assistanceHistory()
    {
        return view('beneficiary.assistance-history', $this->payload());
    }

    public function releaseStatus()
    {
        return view('beneficiary.release-status', $this->payload());
    }

    public function notifications()
    {
        $payload = $this->payload();
        UserNotification::where('user_id', auth()->id())->update(['is_read' => true]);

        return view('beneficiary.notifications', $payload);
    }

    public function profile()
    {
        return view('beneficiary.profile', $this->payload());
    }

    private function payload(): array
    {
        $user = auth()->user()->load('beneficiaryApplication.classification', 'masterList.classification');

        return [
            'user' => $user,
            'application' => $user->beneficiaryApplication,
            'masterList' => $user->masterList,
            'beneficiaries' => Beneficiary::where('master_list_id', $user->master_list_id)
                ->with('allotment', 'distribution')
                ->latest()
                ->get(),
            'notifications' => UserNotification::where('user_id', $user->id)->latest()->limit(10)->get(),
        ];
    }
}
