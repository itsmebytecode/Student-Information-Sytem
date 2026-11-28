<?php

namespace Tests\Feature;

use App\Models\AcademicTerm;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    private function actingAsStudent(): User
    {
        $user = User::factory()->create([
            'name'       => 'Alice Santos',
            'student_id' => 'STU-001',
            'email'      => 'alice@example.com',
        ]);

        StudentProfile::create([
            'user_id'          => $user->id,
            'year_level'       => 1,
            'program'          => 'BSCS',
            'section'          => 'A',
            'address'          => '123 Main St',
            'contact_number'   => '09171234567',
            'guardian_name'    => 'Bob Santos',
            'guardian_contact' => '09181234567',
        ]);

        $this->actingAs($user);
        return $user;
    }

    public function test_profile_show_requires_auth(): void
    {
        $response = $this->get('/profile');
        $response->assertRedirect('/login');
    }

    public function test_authenticated_user_can_view_profile(): void
    {
        $this->actingAsStudent();
        $response = $this->get('/profile');
        $response->assertOk();
        $response->assertSee('Alice Santos');
        $response->assertSee('BSCS');
    }

    public function test_profile_edit_page_loads(): void
    {
        $this->actingAsStudent();
        $response = $this->get('/profile/edit');
        $response->assertOk();
        $response->assertSee('Edit Profile');
    }

    public function test_profile_update_works(): void
    {
        $user = $this->actingAsStudent();

        $response = $this->put('/profile', [
            'name'             => 'Alice M. Santos',
            'year_level'       => 2,
            'program'          => 'BSIT',
            'section'          => 'B',
            'address'          => '456 Rizal Ave',
            'contact_number'   => '09191234567',
            'guardian_name'    => 'Carlos Santos',
            'guardian_contact' => '09201234567',
        ]);

        $response->assertRedirect('/profile');
        $user->refresh();
        $this->assertEquals('Alice M. Santos', $user->name);
        $this->assertEquals('BSIT', $user->profile->program);
        $this->assertEquals(2, $user->profile->year_level);
    }

    public function test_profile_update_validates_required_fields(): void
    {
        $this->actingAsStudent();
        $response = $this->put('/profile', []);
        $response->assertSessionHasErrors(['name', 'year_level', 'program', 'section']);
    }
}
