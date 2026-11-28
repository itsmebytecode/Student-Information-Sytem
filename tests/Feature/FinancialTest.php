<?php

namespace Tests\Feature;

use App\Models\AcademicTerm;
use App\Models\FeeSchedule;
use App\Models\PaymentRecord;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FinancialTest extends TestCase
{
    use RefreshDatabase;

    public function test_financial_requires_auth(): void
    {
        $this->get('/financial')->assertRedirect('/login');
    }

    public function test_financial_index_loads(): void
    {
        $user = User::factory()->create(['student_id' => 'STU-009']);
        StudentProfile::create(['user_id' => $user->id, 'year_level' => 1, 'program' => 'BSCS', 'section' => 'A']);
        $term = AcademicTerm::create(['label' => '1st Sem', 'school_year' => '2026-2027', 'is_active' => true, 'enrollment_open' => true]);
        FeeSchedule::create(['term_id' => $term->id, 'program' => 'BSCS', 'year_level' => 1, 'total_amount' => 45000.00]);
        PaymentRecord::create([
            'user_id' => $user->id, 'term_id' => $term->id,
            'reference_no' => 'PAY-001', 'amount' => 15000.00,
            'payment_method' => 'Cash', 'paid_at' => now(),
        ]);

        $this->actingAs($user);
        $response = $this->get('/financial');
        $response->assertOk();
        $response->assertSee('45,000.00');
        $response->assertSee('15,000.00');
        $response->assertSee('PAY-001');
    }

    public function test_balance_is_shown(): void
    {
        $user = User::factory()->create(['student_id' => 'STU-010']);
        StudentProfile::create(['user_id' => $user->id, 'year_level' => 1, 'program' => 'BSCS', 'section' => 'A']);
        $term = AcademicTerm::create(['label' => '1st Sem', 'school_year' => '2026-2027', 'is_active' => true, 'enrollment_open' => true]);
        FeeSchedule::create(['term_id' => $term->id, 'program' => 'BSCS', 'year_level' => 1, 'total_amount' => 45000.00]);

        $this->actingAs($user);
        $response = $this->get('/financial');
        $response->assertOk();
        $response->assertSee('Balance Due');
        $response->assertSee('45,000.00'); // balance = 45000 - 0 = 45000
    }

    public function test_payment_history_visible(): void
    {
        $user = User::factory()->create(['student_id' => 'STU-011']);
        $term = AcademicTerm::create(['label' => '1st Sem', 'school_year' => '2026-2027', 'is_active' => true, 'enrollment_open' => true]);
        PaymentRecord::create([
            'user_id' => $user->id, 'term_id' => $term->id,
            'reference_no' => 'REF-XYZ', 'amount' => 5000.00,
            'payment_method' => 'GCash', 'paid_at' => now(),
        ]);

        $this->actingAs($user);
        $response = $this->get('/financial');
        $response->assertOk();
        $response->assertSee('REF-XYZ');
        $response->assertSee('GCash');
    }
}
