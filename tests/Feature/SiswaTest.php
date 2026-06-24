<?php

namespace Tests\Feature;

use App\Models\Classroom;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiswaTest extends TestCase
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

    public function test_admin_can_view_siswa_index(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.siswa.index'))
            ->assertOk();
    }

    public function test_student_cannot_access_siswa_index(): void
    {
        $this->actingAs($this->siswa)
            ->get(route('admin.siswa.index'))
            ->assertForbidden();
    }

    public function test_admin_can_create_siswa(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.siswa.store'), [
                'name'     => 'Budi Santoso',
                'email'    => 'budi@smamita.sch.id',
                'nis_nip'  => '2024001',
                'gender'   => 'L',
                'password' => 'password123',
                'password_confirmation' => 'password123',
            ])
            ->assertRedirect(route('admin.siswa.index'));

        $this->assertDatabaseHas('users', ['email' => 'budi@smamita.sch.id']);

        $user = User::where('email', 'budi@smamita.sch.id')->first();
        $this->assertTrue($user->hasRole(User::STUDENT));
    }

    public function test_siswa_email_must_be_unique(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.siswa.store'), [
                'name'     => 'Duplikat',
                'email'    => $this->siswa->email,
                'password' => 'password123',
                'password_confirmation' => 'password123',
            ])
            ->assertSessionHasErrors('email');
    }

    public function test_admin_can_update_siswa(): void
    {
        $this->actingAs($this->admin)
            ->put(route('admin.siswa.update', $this->siswa), [
                'name'   => 'Nama Baru',
                'email'  => $this->siswa->email,
                'gender' => 'P',
            ])
            ->assertRedirect(route('admin.siswa.index'));

        $this->assertDatabaseHas('users', ['id' => $this->siswa->id, 'name' => 'Nama Baru']);
    }

    public function test_admin_can_delete_siswa(): void
    {
        $target = User::factory()->create();
        $target->assignRole(User::STUDENT);

        $this->actingAs($this->admin)
            ->delete(route('admin.siswa.destroy', $target))
            ->assertRedirect();

        $this->assertSoftDeleted('users', ['id' => $target->id]);
    }

    public function test_siswa_index_search_works(): void
    {
        $s1 = User::factory()->create(['name' => 'Andi Pratama']);
        $s1->assignRole(User::STUDENT);
        $s2 = User::factory()->create(['name' => 'Budi Santoso']);
        $s2->assignRole(User::STUDENT);

        $this->actingAs($this->admin)
            ->get(route('admin.siswa.index', ['search' => 'Andi']))
            ->assertOk()
            ->assertSee('Andi Pratama')
            ->assertDontSee('Budi Santoso');
    }

    public function test_admin_can_assign_siswa_to_kelas(): void
    {
        $kela = Classroom::create(['name' => 'X-1', 'tipe_kelas' => 'aktif']);

        $this->actingAs($this->admin)
            ->put(route('admin.siswa.update', $this->siswa), [
                'name'         => $this->siswa->name,
                'email'        => $this->siswa->email,
                'classroom_id' => $kela->id,
            ])
            ->assertRedirect();

        $this->assertTrue(
            $kela->students()->where('user_id', $this->siswa->id)->exists()
        );
    }
}
