<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // ===== Definisi permission per grup =====
        $groups = [
            'Pengguna'   => ['users.view', 'users.create', 'users.update', 'users.delete', 'users.import', 'users.export', 'users.reset_password'],
            'Role'       => ['roles.view', 'roles.create', 'roles.update', 'roles.delete'],
            'Kursus'     => ['courses.view', 'courses.create', 'courses.update', 'courses.delete', 'courses.publish'],
            'Materi'     => ['materials.view', 'materials.manage'],
            'Kuis'       => ['quizzes.view', 'quizzes.create', 'quizzes.update', 'quizzes.delete', 'quizzes.grade'],
            'Ujian'      => ['exams.view', 'exams.create', 'exams.update', 'exams.delete', 'exams.proctor'],
            'Tugas'      => ['assignments.view', 'assignments.create', 'assignments.grade', 'assignments.submit'],
            'Sertifikat' => ['certificates.view', 'certificates.generate', 'certificates.template'],
            'Absensi'    => ['attendance.view', 'attendance.manage', 'attendance.check_in'],
            'Laporan'    => ['reports.view', 'reports.export'],
            'Pembayaran' => ['payments.view', 'payments.manage', 'payments.refund'],
            'Sistem'     => ['settings.manage', 'logs.view', 'monitoring.view'],
        ];

        $all = [];
        foreach ($groups as $group => $perms) {
            foreach ($perms as $name) {
                $p = Permission::updateOrCreate(
                    ['name' => $name],
                    ['display_name' => Str::headline(str_replace('.', ' ', $name)), 'group' => $group]
                );
                $all[$name] = $p->id;
            }
        }

        // ===== Definisi role =====
        $roles = [
            'super_admin'    => ['display' => 'Super Admin', 'perms' => 'ALL'],
            'admin_akademik' => ['display' => 'Admin Akademik', 'perms' => [
                'users.view','users.create','users.update','users.import','users.export','users.reset_password',
                'courses.view','courses.create','courses.update','courses.publish','materials.view','materials.manage',
                'quizzes.view','exams.view','exams.create','assignments.view','certificates.view','certificates.generate','certificates.template',
                'attendance.view','attendance.manage','reports.view','reports.export','payments.view','logs.view','monitoring.view',
            ]],
            'guru'           => ['display' => 'Guru / Instruktur', 'perms' => [
                'courses.view','courses.create','courses.update','materials.view','materials.manage',
                'quizzes.view','quizzes.create','quizzes.update','quizzes.grade','exams.view','exams.create','exams.update',
                'assignments.view','assignments.create','assignments.grade','attendance.view','attendance.manage',
                'certificates.view','certificates.generate','reports.view','reports.export',
            ]],
            'siswa'          => ['display' => 'Siswa', 'perms' => [
                'courses.view','materials.view','quizzes.view','exams.view','assignments.view','assignments.submit',
                'attendance.check_in','certificates.view',
            ]],
            'orang_tua'      => ['display' => 'Orang Tua', 'perms' => [
                'courses.view','reports.view','attendance.view','certificates.view',
            ]],
            'pengawas_ujian' => ['display' => 'Pengawas Ujian', 'perms' => [
                'exams.view','exams.proctor','attendance.view','monitoring.view',
            ]],
        ];

        foreach ($roles as $name => $cfg) {
            $role = Role::updateOrCreate(
                ['name' => $name],
                ['display_name' => $cfg['display'], 'is_system' => true]
            );
            $ids = $cfg['perms'] === 'ALL'
                ? array_values($all)
                : collect($cfg['perms'])->map(fn ($n) => $all[$n] ?? null)->filter()->values()->all();
            $role->permissions()->sync($ids);
        }
    }
}
