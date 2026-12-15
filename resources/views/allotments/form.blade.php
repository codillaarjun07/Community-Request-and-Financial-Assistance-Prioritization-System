<div class="grid grid-2">
    <x-form-input label="Project Name" name="project_name" :value="$allotment?->project_name" required />
    <x-form-select label="Department" name="department_id" :options="$departments->pluck('name','id')" :value="$allotment?->department_id" />
    <x-form-select label="Source of Fund" name="source_of_fund_id" :options="$sourceOfFunds->pluck('name','id')" :value="$allotment?->source_of_fund_id" />
    <x-form-input label="Budget" name="budget" type="number" :value="$allotment?->budget" required />
    <x-form-input label="Number of Beneficiaries" name="number_of_beneficiaries" type="number" :value="$allotment?->number_of_beneficiaries" required />
    <x-form-select label="Status" name="status" :options="['Active'=>'Active','Completed'=>'Completed','Cancelled'=>'Cancelled']" :value="$allotment?->status ?? 'Active'" required />
</div>
<x-form-textarea label="Description" name="description" :value="$allotment?->description" />
