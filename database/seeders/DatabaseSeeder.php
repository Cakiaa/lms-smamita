<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(RolePermissionSeeder::class);

        // ===== Akun demo tiap role =====
        $accounts = [
            ['Super Admin', 'superadmin@smam1ta.sch.id', User::SUPER_ADMIN],
            ['Admin Akademik', 'admin@smam1ta.sch.id', User::ADMIN],
            ['Pak Guru Budi', 'guru@smam1ta.sch.id', User::TEACHER],
            ['Siswa Andi', 'siswa@smam1ta.sch.id', User::STUDENT],
            ['Orang Tua Andi', 'ortu@smam1ta.sch.id', User::GUARDIAN],
            ['Pengawas Ujian', 'pengawas@smam1ta.sch.id', User::PROCTOR],
        ];

        foreach ($accounts as [$name, $email, $role]) {
            $u = User::updateOrCreate(
                ['email' => $email],
                ['name' => $name, 'password' => Hash::make('password'), 'is_active' => true, 'email_verified_at' => now()]
            );
            $u->assignRole($role);
        }

        // ===== Data dummy =====
        $teachers = User::factory()->count(6)->create()->each(fn ($u) => $u->assignRole(User::TEACHER));
        $students = User::factory()->count(50)->create([
            'created_at' => fn () => now()->subDays(rand(0, 180)),
        ])->each(fn ($u) => $u->assignRole(User::STUDENT));

        // Kategori & kursus contoh
        $categories = collect(['Matematika', 'IPA', 'Bahasa', 'Informatika', 'Agama'])
            ->map(fn ($n) => Category::updateOrCreate(['slug' => Str::slug($n)], ['name' => $n]));

        Course::factory()->count(12)->make()->each(function ($course) use ($categories, $teachers) {
            $course->category_id = $categories->random()->id;
            $course->instructor_id = $teachers->random()->id;
            $course->save();
        });

        // Enroll sebagian siswa ke kursus
        $courses = Course::all();
        foreach ($students->take(40) as $student) {
            foreach ($courses->random(rand(1, 4)) as $course) {
                \App\Models\Enrollment::firstOrCreate(
                    ['user_id' => $student->id, 'course_id' => $course->id],
                    ['progress' => rand(0, 100), 'enrolled_at' => now()->subDays(rand(0, 90))]
                );
            }
        }
    }
}
