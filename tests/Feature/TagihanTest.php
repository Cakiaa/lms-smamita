<?php

namespace Tests\Feature;

use App\Models\SchoolBill;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TagihanTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $siswa;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);

        $this->admin = User::factory()->create();
        $this->admin->assignRole(User::ADMIN);

        $this->siswa = User::factory()->create();
        $this->siswa->assignRole(User::STUDENT);
    }

    public function test_student_can_view_own_tagihan(): void
    {
        $this->actingAs($this->siswa)
            ->get(route('tagihan.index'))
            ->assertOk();
    }

    public function test_admin_can_view_tagihan_manage(): void
    {
        $this->actingAs($this->admin)
            ->get(route('tagihan.manage'))
            ->assertOk();
    }

    public function test_student_cannot_access_tagihan_manage(): void
    {
        $this->actingAs($this->siswa)
            ->get(route('tagihan.manage'))
            ->assertForbidden();
    }

    public function test_admin_can_create_tagihan(): void
    {
        $this->actingAs($this->admin)
            ->post(route('tagihan.store'), [
                'student_id'  => [$this->siswa->id],
                'type'        => 'spp',
                'title'       => 'SPP Januari 2026',
                'amount'      => 500000,
                'month'       => 1,
                'year'        => 2026,
                'due_date'    => '2026-01-31',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('school_bills', [
            'student_id' => $this->siswa->id,
            'type'       => 'spp',
            'title'      => 'SPP Januari 2026',
        ]);
    }

    public function test_tagihan_amount_must_be_positive(): void
    {
        $this->actingAs($this->admin)
            ->post(route('tagihan.store'), [
                'student_ids' => [$this->siswa->id],
                'type'        => 'spp',
                'title'       => 'Test',
                'amount'      => -100,
                'month'       => 1,
                'year'        => 2026,
                'due_date'    => '2026-01-31',
            ])
            ->assertSessionHasErrors('amount');
    }

    public function test_admin_can_mark_tagihan_as_paid(): void
    {
        $bill = SchoolBill::create([
            'student_id'  => $this->siswa->id,
            'created_by'  => $this->admin->id,
            'type'        => 'spp',
            'title'       => 'SPP Februari',
            'amount'      => 500000,
            'month'       => 2,
            'year'        => 2026,
            'due_date'    => '2026-02-28',
            'status'      => 'unpaid',
        ]);

        $this->actingAs($this->admin)
            ->patch(route('tagihan.markPaid', $bill), [
                'payment_method' => 'transfer',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('school_bills', [
            'id'     => $bill->id,
            'status' => 'paid',
        ]);
    }

    public function test_student_only_sees_own_tagihan(): void
    {
        $other = User::factory()->create();
        $other->assignRole(User::STUDENT);

        SchoolBill::create([
            'student_id' => $this->siswa->id, 'created_by' => $this->admin->id,
            'type' => 'spp', 'title' => 'Tagihan Saya',
            'amount' => 500000, 'month' => 1, 'year' => 2026,
            'due_date' => '2026-01-31', 'status' => 'unpaid',
        ]);

        SchoolBill::create([
            'student_id' => $other->id, 'created_by' => $this->admin->id,
            'type' => 'spp', 'title' => 'Tagihan Orang Lain',
            'amount' => 500000, 'month' => 1, 'year' => 2026,
            'due_date' => '2026-01-31', 'status' => 'unpaid',
        ]);

        $this->actingAs($this->siswa)
            ->get(route('tagihan.index'))
            ->assertOk()
            ->assertSee('Tagihan Saya')
            ->assertDontSee('Tagihan Orang Lain');
    }
}
