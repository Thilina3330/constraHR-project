<?php

namespace Tests\Feature;

use App\Models\Site;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CreateSiteStaffSelectionTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        $adminEmail = config('app.admin_email', 'admin@example.com');

        return User::create([
            'name' => 'System Admin',
            'email' => $adminEmail,
            'password' => bcrypt('password123'),
            'role' => 'Admin',
            'job_role' => 'Admin',
            'status' => 'approved',
        ]);
    }

    public function test_create_site_only_lists_admin_approved_site_engineers_and_supervisors(): void
    {
        $admin = $this->createAdmin();

        $approvedEngineer = User::create([
            'name' => 'Approved Engineer',
            'email' => 'eng.approved@example.com',
            'password' => bcrypt('password123'),
            'role' => 'Site Engineer',
            'job_role' => 'Site Engineer',
            'status' => 'approved',
        ]);

        User::create([
            'name' => 'Pending Engineer',
            'email' => 'eng.pending@example.com',
            'password' => bcrypt('password123'),
            'role' => 'Site Engineer',
            'job_role' => 'Site Engineer',
            'status' => 'pending',
        ]);

        User::create([
            'name' => 'Rejected Engineer',
            'email' => 'eng.rejected@example.com',
            'password' => bcrypt('password123'),
            'role' => 'Site Engineer',
            'job_role' => 'Site Engineer',
            'status' => 'rejected',
        ]);

        $approvedSupervisor = User::create([
            'name' => 'Approved Supervisor',
            'email' => 'sup.approved@example.com',
            'password' => bcrypt('password123'),
            'role' => 'Site Supervisor',
            'job_role' => 'Site Supervisor',
            'status' => 'approved',
        ]);

        User::create([
            'name' => 'Pending Supervisor',
            'email' => 'sup.pending@example.com',
            'password' => bcrypt('password123'),
            'role' => 'Site Supervisor',
            'job_role' => 'Site Supervisor',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($admin)->get(route('site.create'));

        $response->assertStatus(200);
        $response->assertSee($approvedEngineer->name);
        $response->assertSee($approvedSupervisor->name);
        $response->assertDontSee('Pending Engineer');
        $response->assertDontSee('Rejected Engineer');
        $response->assertDontSee('Pending Supervisor');
        $response->assertDontSee('Amal Perera');
        $response->assertDontSee('Sunil Shantha');
    }

    public function test_admin_can_create_site_with_approved_engineer_and_supervisor(): void
    {
        $admin = $this->createAdmin();

        $engineer = User::create([
            'name' => 'Approved Engineer',
            'email' => 'eng@example.com',
            'password' => bcrypt('password123'),
            'role' => 'Site Engineer',
            'job_role' => 'Site Engineer',
            'status' => 'approved',
        ]);

        $supervisor = User::create([
            'name' => 'Approved Supervisor',
            'email' => 'sup@example.com',
            'password' => bcrypt('password123'),
            'role' => 'Site Supervisor',
            'job_role' => 'Site Supervisor',
            'status' => 'approved',
        ]);

        $response = $this->actingAs($admin)->post(route('site.store'), [
            'site_name' => 'Kandy Tower Project',
            'start_date' => '2026-12-27',
            'end_date' => '2027-06-30',
            'location' => 'Kandy',
            'budget' => 2500000,
            'site_engineer_id' => $engineer->id,
            'site_supervisor_id' => $supervisor->id,
        ]);

        $response->assertRedirect(route('site.view'));

        $site = Site::first();
        $this->assertNotNull($site);
        $this->assertSame('Kandy Tower Project', $site->Site_name);
        $this->assertSame($engineer->id, (int) $site->site_engineer_id);
        $this->assertSame($supervisor->id, (int) $site->site_supervisor_id);

        $showResponse = $this->actingAs($admin)->get(route('site.show', $site->Site_id));
        $showResponse->assertStatus(200);
        $showResponse->assertSee('Approved Engineer');
        $showResponse->assertSee('Approved Supervisor');

        $viewResponse = $this->actingAs($admin)->get(route('site.view'));
        $viewResponse->assertStatus(200);
        $viewResponse->assertSee('Approved Engineer');
        $viewResponse->assertSee('Approved Supervisor');
    }

    public function test_admin_can_create_site_with_approved_engineer_and_no_supervisor(): void
    {
        $admin = $this->createAdmin();

        $engineer = User::create([
            'name' => 'Solo Approved Engineer',
            'email' => 'solo.eng@example.com',
            'password' => bcrypt('password123'),
            'role' => 'Site Engineer',
            'job_role' => 'Site Engineer',
            'status' => 'approved',
        ]);

        $response = $this->actingAs($admin)->post(route('site.store'), [
            'site_name' => 'Matara Bridge',
            'start_date' => '2026-12-27',
            'end_date' => '2027-03-31',
            'location' => 'Matara',
            'site_engineer_id' => $engineer->id,
            'site_supervisor_id' => '',
        ]);

        $response->assertRedirect(route('site.view'));

        $site = Site::first();
        $this->assertNotNull($site);
        $this->assertSame($engineer->id, (int) $site->site_engineer_id);
        $this->assertNull($site->site_supervisor_id);
    }

    public function test_site_creation_rejects_unapproved_or_wrong_role_users(): void
    {
        $admin = $this->createAdmin();

        $pendingEngineer = User::create([
            'name' => 'Pending Engineer',
            'email' => 'eng.pending@example.com',
            'password' => bcrypt('password123'),
            'role' => 'Site Engineer',
            'job_role' => 'Site Engineer',
            'status' => 'pending',
        ]);

        $approvedEngineer = User::create([
            'name' => 'Approved Engineer',
            'email' => 'eng.approved@example.com',
            'password' => bcrypt('password123'),
            'role' => 'Site Engineer',
            'job_role' => 'Site Engineer',
            'status' => 'approved',
        ]);

        $pendingSupervisor = User::create([
            'name' => 'Pending Supervisor',
            'email' => 'sup.pending@example.com',
            'password' => bcrypt('password123'),
            'role' => 'Site Supervisor',
            'job_role' => 'Site Supervisor',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($admin)->post(route('site.store'), [
            'site_name' => 'Blocked Site',
            'start_date' => '2026-12-27',
            'end_date' => '2027-06-30',
            'location' => 'Colombo',
            'site_engineer_id' => $pendingEngineer->id,
            'site_supervisor_id' => $pendingSupervisor->id,
        ]);

        $response->assertSessionHasErrors(['site_engineer_id', 'site_supervisor_id']);
        $this->assertDatabaseCount('sites', 0);

        // Wrong role as supervisor (passing approved Site Engineer as supervisor)
        $wrongRoleResponse = $this->actingAs($admin)->post(route('site.store'), [
            'site_name' => 'Wrong Role Site',
            'start_date' => '2026-12-27',
            'end_date' => '2027-06-30',
            'location' => 'Galle',
            'site_engineer_id' => $approvedEngineer->id,
            'site_supervisor_id' => $approvedEngineer->id,
        ]);

        $wrongRoleResponse->assertSessionHasErrors(['site_supervisor_id']);
        $this->assertDatabaseCount('sites', 0);
    }

    public function test_assigned_engineer_and_supervisor_can_view_their_site_only(): void
    {
        $admin = $this->createAdmin();

        $engineer = User::create([
            'name' => 'Site Eng',
            'email' => 'eng.access@example.com',
            'password' => bcrypt('password123'),
            'role' => 'Site Engineer',
            'job_role' => 'Site Engineer',
            'status' => 'approved',
        ]);

        $supervisor = User::create([
            'name' => 'Site Sup',
            'email' => 'sup.access@example.com',
            'password' => bcrypt('password123'),
            'role' => 'Site Supervisor',
            'job_role' => 'Site Supervisor',
            'status' => 'approved',
        ]);

        $otherEngineer = User::create([
            'name' => 'Other Eng',
            'email' => 'other.eng@example.com',
            'password' => bcrypt('password123'),
            'role' => 'Site Engineer',
            'job_role' => 'Site Engineer',
            'status' => 'approved',
        ]);

        $assignedSite = Site::create([
            'Site_name' => 'Assigned Site',
            'start_date' => '2026-12-27',
            'end_date' => '2027-03-31',
            'location' => 'Colombo',
            'budget' => 100000,
            'site_engineer_id' => $engineer->id,
            'site_supervisor_id' => $supervisor->id,
        ]);

        $otherSite = Site::create([
            'Site_name' => 'Other Site',
            'start_date' => '2026-12-27',
            'end_date' => '2027-03-31',
            'location' => 'Kandy',
            'budget' => 100000,
            'site_engineer_id' => $otherEngineer->id,
            'site_supervisor_id' => null,
        ]);

        $adminView = $this->actingAs($admin)->get(route('site.view'));
        $adminView->assertStatus(200);
        $adminView->assertSee('Assigned Site');
        $adminView->assertSee('Other Site');

        $engView = $this->actingAs($engineer)->get(route('site.view'));
        $engView->assertStatus(200);
        $engView->assertSee('Assigned Site');
        $engView->assertDontSee('Other Site');

        $supView = $this->actingAs($supervisor)->get(route('site.view'));
        $supView->assertStatus(200);
        $supView->assertSee('Assigned Site');
        $supView->assertDontSee('Other Site');

        $this->actingAs($supervisor)->get(route('site.show', $assignedSite->Site_id))->assertStatus(200);
        $this->actingAs($supervisor)->get(route('site.show', $otherSite->Site_id))->assertStatus(403);
    }
}
