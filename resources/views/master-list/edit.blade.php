@extends('layouts.admin')
@section('title', 'Edit Master List')
@section('content')
<x-page-header title="Edit Master List Record" subtitle="{{ $record->full_name }}" />
<form class="card" method="POST" action="{{ route('master-list.update', $record) }}">
    @csrf @method('PUT')
    <div class="grid grid-2">
        <x-form-input label="Full Name" name="full_name" :value="$record->full_name" required />
        <x-form-input label="Barangay" name="barangay" :value="$record->barangay" required />
        <x-form-select label="Classification" name="classification_id" :options="$classifications->pluck('name','id')" :value="$record->classification_id" />
        <x-form-input label="Monthly Income" name="monthly_income" type="number" :value="$record->monthly_income" required />
        <x-form-input label="Household Size" name="household_size" type="number" :value="$record->household_size" required />
        <x-form-select label="Employment Status" name="employment_status" :value="$record->employment_status" :options="['Employed'=>'Employed','Self-employed'=>'Self-employed','Unemployed'=>'Unemployed','Retired'=>'Retired']" />
        <x-form-select label="Approval Status" name="approval_status" :value="$record->approval_status" :options="['Approved'=>'Approved','Inactive'=>'Inactive']" required />
    </div>
    <button class="btn btn-primary">Save Changes</button>
</form>
@endsection
