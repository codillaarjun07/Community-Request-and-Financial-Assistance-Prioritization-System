<?php

namespace Tests\Feature;

use App\Models\BeneficiaryApplication;
use App\Models\Classification;
use App\Models\Allotment;
use App\Models\Beneficiary;
use App\Models\Distribution;
use App\Models\MasterList;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FinancialAssistanceFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_application_submission_creates_pending_record(): void
    {
        $classification = Classification::create(['name' => 'Low Income', 'status' => 'Active']);

        $this->post(route('beneficiary.application.store'), [
            'first_name' => 'Public',
            'last_name' => 'Applicant',
            'gender' => 'Female',
            'birthdate' => '1990-01-01',
            'contact_number' => '09179999999',
            'email' => 'public.applicant@example.test',
            'barangay' => 'Barangay Test',
            'address' => 'Test Address',
            'classification_id' => $classification->id,
            'monthly_income' => 3000,
            'household_size' => 4,
            'employment_status' => 'Unemployed',
            'civil_status' => 'Single',
            'reason_for_assistance' => 'Needs temporary assistance.',
        ])->assertRedirect(route('beneficiary.application.success'));

        $this->assertDatabaseHas('beneficiary_applications', [
            'email' => 'public.applicant@example.test',
            'status' => 'Pending',
        ]);
    }

    public function test_login_redirects_by_role_and_blocks_beneficiary_from_admin_routes(): void
    {
        $this->seed();

        $this->post(route('login.store'), [
            'login' => 'admin@example.test',
            'password' => 'password',
        ])->assertRedirect(route('dashboard'));

        auth()->logout();

        $this->post(route('login.store'), [
            'login' => 'beneficiary@example.test',
            'password' => 'password',
        ])->assertRedirect(route('beneficiary.dashboard'));

        $this->get(route('dashboard'))->assertForbidden();
    }

    public function test_admin_approval_creates_master_list_and_active_beneficiary_account(): void
    {
        $this->seed();

        $admin = User::where('email', 'admin@example.test')->firstOrFail();
        $application = BeneficiaryApplication::where('status', 'Pending')->firstOrFail();

        $this->actingAs($admin)
            ->post(route('applications.approve', $application), ['remarks' => 'Approved in feature test'])
            ->assertRedirect(route('applications.show', $application));

        $this->assertDatabaseHas('beneficiary_applications', [
            'id' => $application->id,
            'status' => 'Approved',
        ]);

        $this->assertDatabaseHas('master_lists', [
            'beneficiary_application_id' => $application->id,
            'approval_status' => 'Approved',
        ]);

        $this->assertDatabaseHas('users', [
            'beneficiary_application_id' => $application->id,
            'status' => 'Active',
        ]);
    }

    public function test_admin_and_beneficiary_dashboards_render(): void
    {
        $this->seed();

        $admin = User::where('email', 'admin@example.test')->firstOrFail();
        $beneficiary = User::where('email', 'beneficiary@example.test')->firstOrFail();

        $this->actingAs($admin)->get(route('dashboard'))->assertOk();
        $this->actingAs($admin)->get(route('analytics.index'))->assertOk();
        $this->actingAs($admin)->get(route('applications.index'))->assertOk();
        $this->actingAs($admin)->get(route('applications.show', BeneficiaryApplication::firstOrFail()))->assertOk();
        $this->actingAs($admin)->get(route('master-list.index'))->assertOk();
        $this->actingAs($admin)->get(route('master-list.show', MasterList::firstOrFail()))->assertOk();
        $this->actingAs($admin)->get(route('allotments.index'))->assertOk();
        $this->actingAs($admin)->get(route('allotments.show', Allotment::firstOrFail()))->assertOk();
        $this->actingAs($admin)->get(route('beneficiaries.show', Beneficiary::firstOrFail()))->assertOk();
        $this->actingAs($admin)->get(route('distributions.index'))->assertOk();
        $this->actingAs($admin)->get(route('distributions.release.view', Allotment::firstOrFail()))->assertOk();
        $this->actingAs($admin)->get(route('distributions.show', Distribution::firstOrFail()))->assertOk();
        $this->actingAs($beneficiary)->get(route('beneficiary.dashboard'))->assertOk();
        $this->actingAs($beneficiary)->get(route('beneficiary.release.status'))->assertOk();
    }

    public function test_distribution_barcode_scan_and_release_updates_record(): void
    {
        $this->seed();

        $admin = User::where('email', 'admin@example.test')->firstOrFail();
        $distribution = Distribution::where('release_status', '!=', 'Released')->with('allotment')->firstOrFail();
        $barcode = 'DIST-' . str_pad((string) $distribution->id, 6, '0', STR_PAD_LEFT);

        $this->actingAs($admin)
            ->getJson(route('distributions.scan', $distribution->allotment) . '?code=' . $barcode)
            ->assertOk()
            ->assertJsonPath('distribution.id', $distribution->id);

        $this->actingAs($admin)
            ->postJson(route('distributions.release', $distribution), ['remarks' => 'Released in feature test'])
            ->assertOk()
            ->assertJsonPath('distribution.release_status', 'Released');

        $this->assertDatabaseHas('distributions', [
            'id' => $distribution->id,
            'release_status' => 'Released',
            'released_by' => $admin->id,
        ]);
    }
}
