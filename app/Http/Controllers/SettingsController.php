<?php

namespace App\Http\Controllers;

use App\Models\Classification;
use App\Models\Department;
use App\Models\Role;
use App\Models\SourceOfFund;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function index()
    {
        return view('settings.index', [
            'departments' => Department::orderBy('name')->get(),
            'sourceOfFunds' => SourceOfFund::orderBy('name')->get(),
            'classifications' => Classification::orderBy('name')->get(),
            'roles' => Role::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'type' => ['required', 'in:department,source_of_fund,classification,role'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $model = match ($data['type']) {
            'department' => Department::class,
            'source_of_fund' => SourceOfFund::class,
            'classification' => Classification::class,
            'role' => Role::class,
        };

        $model::firstOrCreate(['name' => $data['name']], [
            'description' => $data['description'] ?? null,
            'status' => 'Active',
        ]);

        return back()->with('success', 'Reference data saved.');
    }
}
