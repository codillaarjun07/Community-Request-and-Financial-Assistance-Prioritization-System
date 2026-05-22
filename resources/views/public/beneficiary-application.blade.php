@extends('layouts.public')
@section('title', 'Beneficiary Application')
@section('content')
<div class="container" style="padding:32px 20px">
    <div class="card">
        <h1 style="color:var(--primary);margin-top:0">Beneficiary Application</h1>
        <p class="muted">Complete all required details. Submission does not create a beneficiary account until approval.</p>
        <form method="POST" action="{{ route('beneficiary.application.store') }}" enctype="multipart/form-data">
            @csrf
            <h3>1. Personal Information</h3>
            <div class="grid grid-2">
                <x-form-input label="First Name" name="first_name" required />
                <x-form-input label="Middle Name" name="middle_name" />
                <x-form-input label="Last Name" name="last_name" required />
                <x-form-input label="Suffix" name="suffix" />
                <x-form-select label="Gender" name="gender" :options="['Male'=>'Male','Female'=>'Female','Prefer not to say'=>'Prefer not to say']" required />
                <x-form-input label="Birthdate" name="birthdate" type="date" required />
                <x-form-input label="Contact Number" name="contact_number" required />
                <x-form-input label="Email" name="email" type="email" />
            </div>
            <h3>2. Address and Barangay</h3>
            <div class="grid grid-2">
                <x-form-input label="Barangay" name="barangay" required />
                <x-form-input label="Complete Address" name="address" required />
            </div>
            <h3>3. Household and Socio-economic Information</h3>
            <div class="grid grid-2">
                <x-form-select label="Classification" name="classification_id" :options="$classifications->pluck('name','id')" />
                <x-form-input label="Monthly Income" name="monthly_income" type="number" required />
                <x-form-input label="Household Size" name="household_size" type="number" required />
                <x-form-select label="Employment Status" name="employment_status" :options="['Employed'=>'Employed','Self-employed'=>'Self-employed','Unemployed'=>'Unemployed','Retired'=>'Retired']" />
                <x-form-select label="Civil Status" name="civil_status" :options="['Single'=>'Single','Married'=>'Married','Widowed'=>'Widowed','Separated'=>'Separated']" />
            </div>
            <h3>4. Reason and Supporting Document</h3>
            <x-form-textarea label="Reason for Assistance" name="reason_for_assistance" required />
            <div class="field">
                <label for="supporting_document">Supporting Document (PDF, JPG, PNG)</label>
                <input id="supporting_document" name="supporting_document" type="file" accept=".pdf,.jpg,.jpeg,.png">
            </div>
            <button class="btn btn-accent">Submit Application</button>
        </form>
    </div>
</div>
@endsection
