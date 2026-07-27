<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class DepartmentManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Role::create(['name' => 'Super Admin']);
    }

    public function test_super_admin_can_access_departments_index(): void
    {
        $user = User::factory()->create();
        $user->assignRole('Super Admin');

        Department::create([
            'name' => 'Cardiology',
            'code' => 'CARD',
            'description' => 'Heart Care',
        ]);

        $response = $this->actingAs($user)->get(route('admin.departments.index'));

        $response->assertStatus(200);
        $response->assertSee('Cardiology');
        $response->assertSee('CARD');
    }

    public function test_super_admin_can_create_new_department(): void
    {
        $user = User::factory()->create();
        $user->assignRole('Super Admin');

        $response = $this->actingAs($user)->post(route('admin.departments.store'), [
            'name' => 'Neurology & Brain Care',
            'code' => 'NEURO',
            'description' => 'Brain & Nerve Surgery',
            'is_active' => '1',
        ]);

        $response->assertRedirect(route('admin.departments.index'));
        $this->assertDatabaseHas('departments', [
            'name' => 'Neurology & Brain Care',
            'code' => 'NEURO',
            'is_active' => true,
        ]);
    }

    public function test_super_admin_can_update_department(): void
    {
        $user = User::factory()->create();
        $user->assignRole('Super Admin');

        $dept = Department::create([
            'name' => 'Orthopedics',
            'code' => 'ORTH',
            'description' => 'Bone Care',
        ]);

        $response = $this->actingAs($user)->put(route('admin.departments.update', $dept), [
            'name' => 'Orthopedics & Joint Surgery',
            'code' => 'ORTHO',
            'description' => 'Bone, Joint, and Spine Care',
            'is_active' => '1',
        ]);

        $response->assertRedirect(route('admin.departments.index'));
        $this->assertDatabaseHas('departments', [
            'id' => $dept->id,
            'name' => 'Orthopedics & Joint Surgery',
            'code' => 'ORTHO',
        ]);
    }
}
