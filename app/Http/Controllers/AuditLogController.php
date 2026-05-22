<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        $query = AuditLog::with('user');
        $query->when($request->search, fn ($q, $search) => $q->where('action', 'like', "%{$search}%")->orWhere('description', 'like', "%{$search}%"));
        $query->when($request->user_id, fn ($q, $userId) => $q->where('user_id', $userId));
        $query->when($request->date_from, fn ($q, $date) => $q->whereDate('created_at', '>=', $date));
        $query->when($request->date_to, fn ($q, $date) => $q->whereDate('created_at', '<=', $date));

        return view('audit-logs.index', [
            'logs' => $query->latest()->paginate(15)->withQueryString(),
            'users' => User::orderBy('name')->get(),
        ]);
    }
}
