<div class="grid grid-2">
    <x-form-input label="First Name" name="first_name" :value="$user?->first_name" required />
    <x-form-input label="Last Name" name="last_name" :value="$user?->last_name" required />
    <x-form-input label="Office" name="office" :value="$user?->office" />
    <x-form-input label="Username" name="username" :value="$user?->username" required />
    <x-form-input label="Email" name="email" type="email" :value="$user?->email" required />
    <x-form-select label="Role" name="role_id" :options="$roles->pluck('name','id')" :value="$user?->role_id" required />
    <x-form-select label="Status" name="status" :options="['Active'=>'Active','Inactive'=>'Inactive']" :value="$user?->status ?? 'Active'" required />
    <x-form-input label="{{ $requirePassword ? 'Password' : 'Password (leave blank to keep current)' }}" name="password" type="password" :required="$requirePassword" />
</div>
