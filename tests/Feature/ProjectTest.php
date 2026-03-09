<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ProjectTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;
    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        Role::firstOrCreate(['name' => 'admin']);
        Role::firstOrCreate(['name' => 'user']);

        $this->user = User::factory()->create(['is_active' => true]);
        $this->user->assignRole('user');

        $this->admin = User::factory()->create(['is_active' => true]);
        $this->admin->assignRole('admin');
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('projects.index'))->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_view_projects(): void
    {
        $this->actingAs($this->user)
             ->get(route('projects.index'))
             ->assertOk();
    }

    public function test_user_can_create_project(): void
    {
        $this->actingAs($this->user)
             ->post(route('projects.store'), [
                 'name'     => 'Test Project',
                 'status'   => 'active',
                 'priority' => 'medium',
                 'color'    => '#4F46E5',
             ])
             ->assertRedirect();

        $this->assertDatabaseHas('projects', ['name' => 'Test Project', 'owner_id' => $this->user->id]);
    }

    public function test_user_cannot_edit_others_project(): void
    {
        $other = User::factory()->create();
        $other->assignRole('user');

        $project = Project::factory()->create(['owner_id' => $other->id]);

        $this->actingAs($this->user)
             ->put(route('projects.update', $project), [
                 'name'     => 'Hacked',
                 'status'   => 'active',
                 'priority' => 'low',
             ])
             ->assertForbidden();
    }

    public function test_admin_can_access_admin_dashboard(): void
    {
        $this->actingAs($this->admin)
             ->get(route('admin.dashboard'))
             ->assertOk();
    }

    public function test_regular_user_cannot_access_admin(): void
    {
        $this->actingAs($this->user)
             ->get(route('admin.dashboard'))
             ->assertForbidden();
    }

    public function test_owner_can_delete_project(): void
    {
        $project = Project::factory()->create(['owner_id' => $this->user->id]);

        $this->actingAs($this->user)
             ->delete(route('projects.destroy', $project))
             ->assertRedirect(route('projects.index'));

        $this->assertSoftDeleted('projects', ['id' => $project->id]);
    }
}
