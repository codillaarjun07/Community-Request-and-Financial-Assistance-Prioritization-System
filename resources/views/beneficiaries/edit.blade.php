@extends('layouts.admin')
@section('title', 'Edit Beneficiary')
@section('content')
<x-page-header title="Edit Beneficiary" subtitle="{{ $beneficiary->masterList->full_name }}" />
<form class="card" method="POST" action="{{ route('beneficiaries.update', $beneficiary) }}">
    @csrf @method('PUT')
    <div class="grid grid-2">
        <x-form-input label="Share Amount" name="share_amount" type="number" :value="$beneficiary->share_amount" required />
        <x-form-select label="Status" name="status" :value="$beneficiary->status" :options="['Recommended'=>'Recommended','Endorsed'=>'Endorsed','Approved'=>'Approved','Removed'=>'Removed']" required />
    </div>
    <button class="btn btn-primary">Save Changes</button>
</form>
@endsection
