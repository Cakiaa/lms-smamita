<?php

namespace Tests\Feature;

use App\Models\Classroom;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KelasTest extends TestCase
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

    public function test_admin_can_view_kelas_index(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.kelas.index'))
            ->assertOk()
            ->assertSee('Student Class');
    }

    public function test_student_cannot_access_kelas_index(): void
    {
        $this->actingAs($this->siswa)
            ->get(route('admin.kelas.index'))
            ->assertForbidden();
    }

    public function test_admin_can_create_kelas(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.kelas.store'), [
                'name'         => 'X-1',
                'code'         => 'X1',
                'academic_year'=> '2025/2026',
                'jurusan'      => 'Reguler',
                'tipe_kelas'   => 'aktif',
            ])
            ->assertRedirect(route('admin.kelas.index'));

        $this->assertDatabaseHas('classrooms', ['name' => 'X-1', 'jurusan' => 'Reguler']);
    }

    public function test_kelas_name_is_required(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.kelas.store'), ['name' => ''])
            ->assertSessionHasErrors('name');
    }

    public function test_admin_can_update_kelas(): void
    {
        $kela = Classroom::create([
            'name'       => 'X-1',
            'jurusan'    => 'Reguler',
            'tipe_kelas' => 'aktif',
        ]);

        $this->actingAs($this->admin)
            ->put(route('admin.kelas.update', $kela), [
                'name'      => 'X-1 Updated',
                'jurusan'   => 'Tahfidz',
                'tipe_kelas'=> 'aktif',
            ])
            ->assertRedirect(route('admin.kelas.index'));

        $this->assertDatabaseHas('classrooms', ['name' => 'X-1 Updated', 'jurusan' => 'Tahfidz']);
    }

    public function test_admin_can_delete_kelas(): void
    {
        $kela = Classroom::create(['name' => 'Hapus Ini', 'tipe_kelas' => 'aktif']);

        $this->actingAs($this->admin)
            ->delete(route('admin.kelas.destroy', $kela))
            ->assertRedirect();

        $this->assertDatabaseMissing('classrooms', ['id' => $kela->id]);
    }

    public function test_kelas_index_search_filters_results(): void
    {
        Classroom::create(['name' => 'XI-1', 'tipe_kelas' => 'aktif']);
        Classroom::create(['name' => 'XII-2', 'tipe_kelas' => 'aktif']);

        $this->actingAs($this->admin)
            ->get(route('admin.kelas.index', ['search' => 'XI-1']))
            ->assertOk()
            ->assertSee('XI-1')
            ->assertDontSee('XII-2');
    }

    public function test_admin_can_add_student_to_kelas(): void
    {
        $kela = Classroom::create(['name' => 'X-1', 'tipe_kelas' => 'aktif']);
        $student = User::factory()->create();
        $student->assignRole(User::STUDENT);

        $this->actingAs($this->admin)
            ->post(route('admin.kelas.siswa.add', $kela), ['student_id' => $student->id])
            ->assertRedirect();

        $this->assertTrue($kela->students()->where('user_id', $student->id)->exists());
    }

    public function test_admin_can_remove_student_from_kelas(): void
    {
        $kela = Classroom::create(['name' => 'X-1', 'tipe_kelas' => 'aktif']);
        $student = User::factory()->create();
        $student->assignRole(User::STUDENT);
        $kela->students()->attach($student->id);

        $this->actingAs($this->admin)
            ->delete(route('admin.kelas.siswa.remove', [$kela, $student]))
            ->assertRedirect();

        $this->assertFalse($kela->students()->where('user_id', $student->id)->exists());
    }
}
