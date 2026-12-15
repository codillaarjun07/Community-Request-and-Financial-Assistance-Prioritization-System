<?php

namespace Database\Seeders;

use App\Models\Allotment;
use App\Models\AuditLog;
use App\Models\Beneficiary;
use App\Models\BeneficiaryApplication;
use App\Models\Classification;
use App\Models\Department;
use App\Models\Distribution;
use App\Models\MasterList;
use App\Models\Notification as UserNotification;
use App\Models\Role;
use App\Models\SourceOfFund;
use App\Models\User;
use App\Services\AiPrioritizationService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $roles = collect([
            ['name' => 'Admin', 'description' => 'Full system access'],
            ['name' => 'Staff', 'description' => 'Operational module access'],
            ['name' => 'Beneficiary', 'description' => 'Approved beneficiary portal access'],
        ])->mapWithKeys(fn ($role) => [$role['name'] => Role::updateOrCreate(['name' => $role['name']], $role)]);

        $classifications = collect([
            'Senior Citizen',
            'PWD',
            'Solo Parent',
            'Low Income',
            'Unemployed',
            'Medical Assistance',
            'Educational Assistance',
            'Emergency Assistance',
        ])->mapWithKeys(fn ($name) => [$name => Classification::updateOrCreate(['name' => $name], ['description' => $name, 'status' => 'Active'])]);

        $departments = collect(['Municipal Social Welfare and Development', 'Health Office', 'Education Office'])
            ->mapWithKeys(fn ($name) => [$name => Department::updateOrCreate(['name' => $name], ['status' => 'Active'])]);

        $funds = collect(['General Fund', 'Calamity Fund', 'Social Services Fund'])
            ->mapWithKeys(fn ($name) => [$name => SourceOfFund::updateOrCreate(['name' => $name], ['status' => 'Active'])]);

        $admin = User::updateOrCreate(
            ['email' => 'admin@example.test'],
            [
                'role_id' => $roles['Admin']->id,
                'name' => 'System Administrator',
                'first_name' => 'System',
                'last_name' => 'Administrator',
                'office' => 'Mayor Office',
                'username' => 'admin',
                'password' => Hash::make('password'),
                'status' => 'Active',
            ]
        );

        $staff = User::updateOrCreate(
            ['email' => 'staff@example.test'],
            [
                'role_id' => $roles['Staff']->id,
                'name' => 'LGU Staff',
                'first_name' => 'LGU',
                'last_name' => 'Staff',
                'office' => 'MSWDO',
                'username' => 'staff',
                'password' => Hash::make('password'),
                'status' => 'Active',
            ]
        );

        $applications = collect([
            [
                'first_name' => 'Maria',
                'middle_name' => 'Reyes',
                'last_name' => 'Santos',
                'gender' => 'Female',
                'birthdate' => '1955-04-12',
                'contact_number' => '09170000001',
                'email' => 'beneficiary@example.test',
                'barangay' => 'Barangay Uno',
                'address' => 'Purok 1',
                'classification_id' => $classifications['Senior Citizen']->id,
                'monthly_income' => 3500,
                'household_size' => 5,
                'employment_status' => 'Unemployed',
                'civil_status' => 'Widowed',
                'reason_for_assistance' => 'Needs support for medicines and daily food expenses.',
                'status' => 'Approved',
                'reviewed_by' => $admin->id,
                'reviewed_at' => now()->subDays(8),
            ],
            [
                'first_name' => 'Jose',
                'middle_name' => 'Dela',
                'last_name' => 'Cruz',
                'gender' => 'Male',
                'birthdate' => '1982-08-22',
                'contact_number' => '09170000002',
                'email' => 'jose@example.test',
                'barangay' => 'Barangay Dos',
                'address' => 'Purok 3',
                'classification_id' => $classifications['PWD']->id,
                'monthly_income' => 4800,
                'household_size' => 6,
                'employment_status' => 'Self-employed',
                'civil_status' => 'Married',
                'reason_for_assistance' => 'Household income is irregular and medical expenses are increasing.',
                'status' => 'Approved',
                'reviewed_by' => $staff->id,
                'reviewed_at' => now()->subDays(6),
            ],
            [
                'first_name' => 'Ana',
                'middle_name' => null,
                'last_name' => 'Garcia',
                'gender' => 'Female',
                'birthdate' => '1991-02-03',
                'contact_number' => '09170000003',
                'email' => 'ana@example.test',
                'barangay' => 'Barangay Tres',
                'address' => 'Sitio Maligaya',
                'classification_id' => $classifications['Solo Parent']->id,
                'monthly_income' => 7000,
                'household_size' => 4,
                'employment_status' => 'Employed',
                'civil_status' => 'Separated',
                'reason_for_assistance' => 'Requests educational assistance for two children.',
                'status' => 'Pending',
            ],
            [
                'first_name' => 'Carlos',
                'middle_name' => null,
                'last_name' => 'Ramos',
                'gender' => 'Male',
                'birthdate' => '1975-12-19',
                'contact_number' => '09170000004',
                'email' => 'carlos@example.test',
                'barangay' => 'Barangay Uno',
                'address' => 'Purok 5',
                'classification_id' => $classifications['Low Income']->id,
                'monthly_income' => 18000,
                'household_size' => 2,
                'employment_status' => 'Employed',
                'civil_status' => 'Married',
                'reason_for_assistance' => 'Requested duplicate assistance already received from another program.',
                'status' => 'Rejected',
                'reviewed_by' => $admin->id,
                'reviewed_at' => now()->subDays(4),
                'remarks' => 'Does not meet current program criteria.',
            ],
            [
                'first_name' => 'Liza',
                'middle_name' => 'Mae',
                'last_name' => 'Torres',
                'gender' => 'Female',
                'birthdate' => '1998-07-11',
                'contact_number' => '09170000005',
                'email' => 'liza@example.test',
                'barangay' => 'Barangay Cuatro',
                'address' => 'Purok 2',
                'classification_id' => $classifications['Emergency Assistance']->id,
                'monthly_income' => 2500,
                'household_size' => 7,
                'employment_status' => 'Unemployed',
                'civil_status' => 'Single',
                'reason_for_assistance' => 'Family was affected by a recent fire incident.',
                'status' => 'Approved',
                'reviewed_by' => $admin->id,
                'reviewed_at' => now()->subDays(3),
            ],
        ])->map(fn ($data) => BeneficiaryApplication::updateOrCreate(['email' => $data['email']], $data));

        $scoring = app(AiPrioritizationService::class);

        foreach ($applications->where('status', 'Approved') as $application) {
            $application->load('classification');
            $score = $scoring->scoreApplication($application);
            $master = MasterList::updateOrCreate(
                ['beneficiary_application_id' => $application->id],
                [
                    'full_name' => $application->full_name,
                    'barangay' => $application->barangay,
                    'classification_id' => $application->classification_id,
                    'monthly_income' => $application->monthly_income,
                    'household_size' => $application->household_size,
                    'employment_status' => $application->employment_status,
                    'socio_economic_score' => $score,
                    'ai_priority_score' => $score,
                    'approval_status' => 'Approved',
                    'created_by' => $application->reviewed_by,
                ]
            );

            $user = User::updateOrCreate(
                ['email' => $application->email],
                [
                    'role_id' => $roles['Beneficiary']->id,
                    'beneficiary_application_id' => $application->id,
                    'master_list_id' => $master->id,
                    'name' => $application->full_name,
                    'first_name' => $application->first_name,
                    'last_name' => $application->last_name,
                    'username' => $application->email,
                    'password' => Hash::make('password'),
                    'status' => 'Active',
                ]
            );

            UserNotification::updateOrCreate(
                ['user_id' => $user->id, 'title' => 'Application Approved'],
                ['message' => 'Your beneficiary application has been approved.']
            );
        }

        $allotment = Allotment::updateOrCreate(
            ['project_name' => 'Emergency Cash Assistance Batch 1'],
            [
                'description' => 'Initial local assistance release for highly prioritized approved beneficiaries.',
                'department_id' => $departments['Municipal Social Welfare and Development']->id,
                'source_of_fund_id' => $funds['Social Services Fund']->id,
                'budget' => 150000,
                'number_of_beneficiaries' => 30,
                'status' => 'Active',
                'created_by' => $admin->id,
            ]
        );

        foreach (MasterList::whereIn('full_name', ['Maria Reyes Santos', 'Jose Dela Cruz'])->get() as $master) {
            $beneficiary = Beneficiary::updateOrCreate(
                ['allotment_id' => $allotment->id, 'master_list_id' => $master->id],
                [
                    'beneficiary_application_id' => $master->beneficiary_application_id,
                    'share_amount' => 5000,
                    'priority_score' => $master->ai_priority_score,
                    'status' => 'Endorsed',
                ]
            );

            Distribution::updateOrCreate(
                ['beneficiary_id' => $beneficiary->id],
                [
                    'allotment_id' => $allotment->id,
                    'release_status' => $master->full_name === 'Maria Reyes Santos' ? 'Released' : 'For Verification',
                    'released_amount' => $master->full_name === 'Maria Reyes Santos' ? 5000 : 0,
                    'released_at' => $master->full_name === 'Maria Reyes Santos' ? now()->subDay() : null,
                    'released_by' => $master->full_name === 'Maria Reyes Santos' ? $staff->id : null,
                    'remarks' => $master->full_name === 'Maria Reyes Santos' ? 'Released during scheduled payout.' : 'Awaiting document verification.',
                ]
            );
        }

        AuditLog::insert([
            [
                'user_id' => $admin->id,
                'action' => 'Application Approved',
                'description' => 'Seeded approved application and beneficiary account.',
                'ip_address' => '127.0.0.1',
                'user_agent' => 'Seeder',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => $staff->id,
                'action' => 'Distribution Released',
                'description' => 'Seeded distribution release for test data.',
                'ip_address' => '127.0.0.1',
                'user_agent' => 'Seeder',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
