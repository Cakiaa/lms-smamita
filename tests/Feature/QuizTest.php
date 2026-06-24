<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Quiz;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QuizTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $guru;
    private User $siswa;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);

        $this->admin = User::factory()->create();
        $this->admin->assignRole(User::ADMIN);

        $this->guru = User::factory()->create();
        $this->guru->assignRole(User::TEACHER);

        $this->siswa = User::factory()->create();
        $this->siswa->assignRole(User::STUDENT);
    }

    public function test_quiz_index_renders_for_student(): void
    {
        $this->actingAs($this->siswa)
            ->get(route('quizzes.index'))
            ->assertOk()
            ->assertSee('Ujian Harian');
    }

    public function test_quiz_index_defaults_to_ujian_harian(): void
    {
        $this->actingAs($this->siswa)
            ->get(route('quizzes.index'))
            ->assertOk()
            ->assertSee('Ujian Harian');
    }

    public function test_quiz_index_shows_uts_tab(): void
    {
        $this->actingAs($this->siswa)
            ->get(route('quizzes.index', ['type' => 'uts']))
            ->assertOk()
            ->assertSee('UTS');
    }

    public function test_teacher_can_access_manage_page(): void
    {
        $this->actingAs($this->guru)
            ->get(route('quizzes.manage'))
            ->assertOk();
    }

    public function test_student_cannot_access_manage_page(): void
    {
        $this->actingAs($this->siswa)
            ->get(route('quizzes.manage'))
            ->assertForbidden();
    }

    public function test_teacher_can_create_quiz(): void
    {
        $this->actingAs($this->guru)
            ->post(route('quizzes.store'), [
                'type'             => 'ujian_harian',
                'title'            => 'Ujian Matematika Bab 1',
                'duration_minutes' => 60,
                'passing_score'    => 75,
                'max_attempts'     => 1,
                'is_published'     => false,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('quizzes', ['title' => 'Ujian Matematika Bab 1']);
    }

    public function test_quiz_title_is_required(): void
    {
        $this->actingAs($this->guru)
            ->post(route('quizzes.store'), [
                'type'  => 'ujian_harian',
                'title' => '',
            ])
            ->assertSessionHasErrors('title');
    }

    public function test_teacher_can_update_own_quiz(): void
    {
        $quiz = Quiz::create([
            'type'             => 'ujian_harian',
            'title'            => 'Judul Lama',
            'duration_minutes' => 45,
            'passing_score'    => 70,
            'max_attempts'     => 1,
            'created_by'       => $this->guru->id,
        ]);

        $this->actingAs($this->guru)
            ->put(route('quizzes.update', $quiz), [
                'type'             => 'ujian_harian',
                'title'            => 'Judul Baru',
                'duration_minutes' => 60,
                'passing_score'    => 75,
                'max_attempts'     => 1,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('quizzes', ['id' => $quiz->id, 'title' => 'Judul Baru']);
    }

    public function test_teacher_cannot_edit_another_teachers_quiz(): void
    {
        $other = User::factory()->create();
        $other->assignRole(User::TEACHER);

        $quiz = Quiz::create([
            'type'             => 'ujian_harian',
            'title'            => 'Milik Guru Lain',
            'duration_minutes' => 45,
            'passing_score'    => 70,
            'max_attempts'     => 1,
            'created_by'       => $other->id,
        ]);

        $this->actingAs($this->guru)
            ->put(route('quizzes.update', $quiz), [
                'type'  => 'ujian_harian',
                'title' => 'Coba Ganti',
                'duration_minutes' => 45,
                'passing_score'    => 70,
                'max_attempts'     => 1,
            ])
            ->assertForbidden();
    }

    public function test_admin_can_delete_any_quiz(): void
    {
        $quiz = Quiz::create([
            'type'             => 'uts',
            'title'            => 'Hapus Ini',
            'duration_minutes' => 90,
            'passing_score'    => 75,
            'max_attempts'     => 1,
            'created_by'       => $this->guru->id,
        ]);

        $this->actingAs($this->admin)
            ->delete(route('quizzes.destroy', $quiz))
            ->assertRedirect();

        $this->assertDatabaseMissing('quizzes', ['id' => $quiz->id]);
    }

    public function test_only_published_quizzes_shown_to_student(): void
    {
        Quiz::create([
            'type' => 'ujian_harian', 'title' => 'Dipublikasikan',
            'duration_minutes' => 45, 'passing_score' => 70,
            'max_attempts' => 1, 'is_published' => true,
            'created_by' => $this->guru->id,
        ]);
        Quiz::create([
            'type' => 'ujian_harian', 'title' => 'Draft Rahasia',
            'duration_minutes' => 45, 'passing_score' => 70,
            'max_attempts' => 1, 'is_published' => false,
            'created_by' => $this->guru->id,
        ]);

        $this->actingAs($this->siswa)
            ->get(route('quizzes.index'))
            ->assertOk()
            ->assertSee('Dipublikasikan')
            ->assertDontSee('Draft Rahasia');
    }
}
