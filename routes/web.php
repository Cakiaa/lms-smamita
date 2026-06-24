<?php

use App\Http\Controllers\Admin\CourseBuilderController;
use App\Http\Controllers\Admin\CourseController as AdminCourseController;
use App\Http\Controllers\Admin\KelasController;
use App\Http\Controllers\Admin\MapelController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\SiswaController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\CapaianController;
use App\Http\Controllers\GradebookController;
use App\Http\Controllers\JurnalController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\TwoFactorChallengeController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EkstrakurikulerController;
use App\Http\Controllers\GuardianController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\QuranProgressController;
use App\Http\Controllers\PrestasiController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\QuizQuestionController;
use App\Http\Controllers\SchoolBillController;
use App\Http\Controllers\StudentNoteController;
use App\Http\Controllers\SupervisionController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\WebhookController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\RaporController;
use App\Http\Controllers\GamificationController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\BankSoalController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\StudentPortalController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('dashboard'));

// Verifikasi sertifikat — public
Route::get('sertifikat/verifikasi/{code}', [CertificateController::class, 'verify'])->name('certificates.verify');

// ── Payment webhooks (outside CSRF middleware) ───────────────────────────────
Route::withoutMiddleware([\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class])->group(function () {
    Route::post('webhooks/midtrans', [WebhookController::class, 'midtrans'])->name('webhooks.midtrans');
    Route::post('webhooks/xendit',   [WebhookController::class, 'xendit'])->name('webhooks.xendit');
});

/* ---------------- Guest ---------------- */
Route::middleware('guest')->group(function () {
    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);
    Route::get('register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('register', [RegisteredUserController::class, 'store']);
    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])->name('password.email');
    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('reset-password', [NewPasswordController::class, 'store'])->name('password.store');

    // 2FA challenge (user is temporarily logged out while session holds login.id)
    Route::get('two-factor-challenge',  [TwoFactorChallengeController::class, 'create'])->name('two-factor.login');
    Route::post('two-factor-challenge', [TwoFactorChallengeController::class, 'store']);
});

/* ---------------- Authenticated ---------------- */
Route::middleware('auth')->group(function () {
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profil
    Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::get('profile/security', [ProfileController::class, 'security'])->name('profile.security');
    Route::post('profile/2fa/enable',  [ProfileController::class, 'enable2fa'])->name('profile.2fa.enable');
    Route::post('profile/2fa/disable', [ProfileController::class, 'disable2fa'])->name('profile.2fa.disable');

    // Katalog & belajar
    Route::get('courses', [CourseController::class, 'index'])->name('courses.index');
    Route::get('courses/{course}', [CourseController::class, 'show'])->name('courses.show');
    Route::post('courses/{course}/enroll', [CourseController::class, 'enroll'])->name('courses.enroll');
    Route::get('courses/{course}/learn/{material}', [CourseController::class, 'learn'])->name('courses.learn');
    Route::post('materials/{material}/progress', [CourseController::class, 'trackProgress'])->name('materials.progress');

    // Kuis / Ujian — student facing
    Route::get('quizzes', [QuizController::class, 'index'])->name('quizzes.index');
    Route::get('quizzes/{quiz}/start', [QuizController::class, 'start'])->name('quizzes.start');
    Route::post('attempts/{attempt}/autosave', [QuizController::class, 'autosave'])->name('quizzes.autosave');
    Route::post('attempts/{attempt}/submit', [QuizController::class, 'submit'])->name('quizzes.submit');

    // Kuis / Ujian — teacher CRUD (static segments before {quiz} wildcard)
    Route::get('quizzes/buat',                       [QuizController::class, 'create'])->name('quizzes.create');
    Route::post('quizzes',                           [QuizController::class, 'store'])->name('quizzes.store');
    Route::get('quizzes/{quiz}/edit',                [QuizController::class, 'edit'])->name('quizzes.edit');
    Route::put('quizzes/{quiz}',                     [QuizController::class, 'update'])->name('quizzes.update');
    Route::delete('quizzes/{quiz}',                  [QuizController::class, 'destroy'])->name('quizzes.destroy');
    Route::patch('quizzes/{quiz}/publish',           [QuizController::class, 'togglePublish'])->name('quizzes.publish');
    Route::get('teacher/quizzes',                    [QuizController::class, 'manage'])->name('quizzes.manage');

    Route::get('quizzes/{quiz}', [QuizController::class, 'show'])->name('quizzes.show');

    // Kuis — hasil & penilaian
    Route::get('attempts/{attempt}/result',      [QuizController::class, 'result'])->name('quizzes.result');
    Route::get('quizzes/{quiz}/attempts',        [QuizController::class, 'attempts'])->name('quizzes.grade-list');
    Route::get('attempts/{attempt}/grade',       [QuizController::class, 'showGrade'])->name('quizzes.grade');
    Route::post('attempts/{attempt}/grade',      [QuizController::class, 'gradeAttempt'])->name('quizzes.grade.store');

    // ── Kelola Soal Ujian (guru) ─────────────────────────────────────────────
    Route::get('quizzes/{quiz}/soal',                    [QuizQuestionController::class, 'index'])->name('quizzes.questions.index');
    Route::get('quizzes/{quiz}/soal/buat',               [QuizQuestionController::class, 'create'])->name('quizzes.questions.create');
    Route::post('quizzes/{quiz}/soal',                   [QuizQuestionController::class, 'store'])->name('quizzes.questions.store');
    Route::get('quizzes/{quiz}/soal/{question}/edit',    [QuizQuestionController::class, 'edit'])->name('quizzes.questions.edit');
    Route::put('quizzes/{quiz}/soal/{question}',         [QuizQuestionController::class, 'update'])->name('quizzes.questions.update');
    Route::delete('quizzes/{quiz}/soal/{question}',      [QuizQuestionController::class, 'destroy'])->name('quizzes.questions.destroy');
    Route::post('quizzes/{quiz}/soal/reorder',           [QuizQuestionController::class, 'reorder'])->name('quizzes.questions.reorder');

    // ── Absensi ──────────────────────────────────────────────────────────────
    Route::get('attendance',                             [AttendanceController::class, 'index'])->name('attendance.index');
    Route::get('attendance/create',                      [AttendanceController::class, 'create'])->name('attendance.create');
    Route::post('attendance',                            [AttendanceController::class, 'store'])->name('attendance.store');
    Route::get('attendance/{session}',                   [AttendanceController::class, 'show'])->name('attendance.show');
    Route::get('attendance/{session}/fill',              [AttendanceController::class, 'fill'])->name('attendance.fill');
    Route::post('attendance/{session}/fill',             [AttendanceController::class, 'saveFill'])->name('attendance.saveFill');
    Route::delete('attendance/{session}',                [AttendanceController::class, 'destroy'])->name('attendance.destroy');

    // ── Penugasan (tugas / LKPD / ujian harian) – teacher CRUD ───────────────
    Route::get('assignments/create',                     [AssignmentController::class, 'create'])->name('assignments.create');
    Route::post('assignments',                           [AssignmentController::class, 'store'])->name('assignments.store');
    Route::get('assignments/{assignment}/edit',          [AssignmentController::class, 'edit'])->name('assignments.edit');
    Route::put('assignments/{assignment}',               [AssignmentController::class, 'update'])->name('assignments.update');
    Route::delete('assignments/{assignment}',            [AssignmentController::class, 'destroy'])->name('assignments.destroy');

    // ── Nilai / Gradebook ────────────────────────────────────────────────────
    Route::get('nilai',                                  [GradebookController::class, 'index'])->name('nilai.index');
    Route::get('nilai/course/{course}',                  [GradebookController::class, 'course'])->name('nilai.course');
    Route::get('nilai/kelas/{classroom}',                [GradebookController::class, 'classroom'])->name('nilai.classroom');
    Route::patch('nilai/submissions/{submission}',       [GradebookController::class, 'updateScore'])->name('nilai.update');
    Route::post('nilai/bulk',                            [GradebookController::class, 'bulkScore'])->name('nilai.bulk');

    // ── Jurnal Mengajar ──────────────────────────────────────────────────────
    Route::get('jurnal',                                 [JurnalController::class, 'index'])->name('jurnal.index');
    Route::get('jurnal/create',                          [JurnalController::class, 'create'])->name('jurnal.create');
    Route::post('jurnal',                                [JurnalController::class, 'store'])->name('jurnal.store');
    Route::get('jurnal/{jurnal}',                        [JurnalController::class, 'show'])->name('jurnal.show');
    Route::get('jurnal/{jurnal}/edit',                   [JurnalController::class, 'edit'])->name('jurnal.edit');
    Route::put('jurnal/{jurnal}',                        [JurnalController::class, 'update'])->name('jurnal.update');
    Route::delete('jurnal/{jurnal}',                     [JurnalController::class, 'destroy'])->name('jurnal.destroy');
    Route::get('jurnal/cp-by-course/{course}',           [JurnalController::class, 'cpByCourse'])->name('jurnal.cpByCourse');

    // ── Capaian Pembelajaran (CP) ─────────────────────────────────────────────
    Route::get('cp/{course}',                            [CapaianController::class, 'index'])->name('cp.index');
    Route::post('cp/{course}',                           [CapaianController::class, 'store'])->name('cp.store');
    Route::patch('cp/item/{cp}',                         [CapaianController::class, 'update'])->name('cp.update');
    Route::delete('cp/item/{cp}',                        [CapaianController::class, 'destroy'])->name('cp.destroy');
    Route::post('cp/item/{cp}/tp',                       [CapaianController::class, 'storeTp'])->name('cp.tp.store');
    Route::delete('cp/tp/{tp}',                          [CapaianController::class, 'destroyTp'])->name('cp.tp.destroy');

    // ── Teacher Hub ──────────────────────────────────────────────────────────
    Route::get('teacher',                                [TeacherController::class, 'hub'])->name('teacher.hub');

    // Chat
    Route::get('chat',              [ChatController::class, 'index'])->name('chat.index');
    Route::get('chat/{room}',       [ChatController::class, 'show'])->name('chat.show');
    Route::post('chat/{room}/send', [ChatController::class, 'send'])->name('chat.send');
    Route::post('chat/dm',          [ChatController::class, 'createDm'])->name('chat.dm');

    // Payment checkout (kursus berbayar)
    Route::get('courses/{course}/checkout', [PaymentController::class, 'checkout'])->name('payments.checkout');

    // ── Tagihan Sekolah ──────────────────────────────────────────────────────
    Route::get('tagihan',                              [SchoolBillController::class, 'index'])->name('tagihan.index');
    Route::get('tagihan/kelola',                       [SchoolBillController::class, 'manage'])->name('tagihan.manage');
    Route::get('tagihan/buat',                         [SchoolBillController::class, 'create'])->name('tagihan.create');
    Route::post('tagihan',                             [SchoolBillController::class, 'store'])->name('tagihan.store');
    Route::get('tagihan/{tagihan}/edit',               [SchoolBillController::class, 'edit'])->name('tagihan.edit');
    Route::put('tagihan/{tagihan}',                    [SchoolBillController::class, 'update'])->name('tagihan.update');
    Route::delete('tagihan/{tagihan}',                 [SchoolBillController::class, 'destroy'])->name('tagihan.destroy');
    Route::patch('tagihan/{tagihan}/lunas',            [SchoolBillController::class, 'markPaid'])->name('tagihan.markPaid');
    Route::patch('tagihan/{tagihan}/batal-lunas',      [SchoolBillController::class, 'markUnpaid'])->name('tagihan.markUnpaid');

    // ── Supervisi Guru ───────────────────────────────────────────────────────
    Route::get('supervisi',                         [SupervisionController::class, 'index'])->name('supervisions.index');
    Route::get('supervisi/buat',                    [SupervisionController::class, 'create'])->name('supervisions.create');
    Route::post('supervisi',                        [SupervisionController::class, 'store'])->name('supervisions.store');
    Route::get('supervisi/{supervision}',           [SupervisionController::class, 'show'])->name('supervisions.show');
    Route::get('supervisi/{supervision}/edit',      [SupervisionController::class, 'edit'])->name('supervisions.edit');
    Route::put('supervisi/{supervision}',           [SupervisionController::class, 'update'])->name('supervisions.update');
    Route::delete('supervisi/{supervision}',        [SupervisionController::class, 'destroy'])->name('supervisions.destroy');

    // ── Catatan Perkembangan Siswa (BK) ─────────────────────────────────────
    Route::get('catatan-siswa/saya',               [StudentNoteController::class, 'myNotes'])->name('student-notes.mine');
    Route::get('catatan-siswa',                    [StudentNoteController::class, 'index'])->name('student-notes.index');
    Route::get('catatan-siswa/buat',               [StudentNoteController::class, 'create'])->name('student-notes.create');
    Route::post('catatan-siswa',                   [StudentNoteController::class, 'store'])->name('student-notes.store');
    Route::get('catatan-siswa/{studentNote}',      [StudentNoteController::class, 'show'])->name('student-notes.show');
    Route::get('catatan-siswa/{studentNote}/edit', [StudentNoteController::class, 'edit'])->name('student-notes.edit');
    Route::put('catatan-siswa/{studentNote}',      [StudentNoteController::class, 'update'])->name('student-notes.update');
    Route::delete('catatan-siswa/{studentNote}',   [StudentNoteController::class, 'destroy'])->name('student-notes.destroy');

    // Tugas
    Route::get('assignments', [AssignmentController::class, 'index'])->name('assignments.index');
    Route::get('assignments/{assignment}', [AssignmentController::class, 'show'])->name('assignments.show');
    Route::post('assignments/{assignment}/submit', [AssignmentController::class, 'submit'])->name('assignments.submit');
    Route::post('submissions/{submission}/grade', [AssignmentController::class, 'grade'])->name('submissions.grade');
    // ── Portal Wali Siswa ────────────────────────────────────────────────────
    Route::get('wali/kehadiran',                [GuardianController::class, 'attendance'])->name('guardian.attendance');
    Route::get('wali/nilai',                    [GuardianController::class, 'grades'])->name('guardian.grades');
    Route::get('wali/prestasi',                 [GuardianController::class, 'achievements'])->name('guardian.achievements');
    Route::get('wali/rapor',                    [GuardianController::class, 'rapor'])->name('guardian.rapor');
    Route::get('wali/rapor/pdf',               [GuardianController::class, 'raporPdf'])->name('guardian.rapor-pdf');
    Route::get('wali/tagihan',                  [GuardianController::class, 'tagihan'])->name('guardian.tagihan');
    Route::get('wali/jadwal',                   [GuardianController::class, 'jadwal'])->name('guardian.jadwal');

    // ── Progres Mengaji ──────────────────────────────────────────────────────
    Route::get('mengaji/saya',                       [QuranProgressController::class, 'myProgress'])->name('mengaji.mine');
    Route::get('mengaji',                            [QuranProgressController::class, 'index'])->name('mengaji.index');
    Route::get('mengaji/tambah',                     [QuranProgressController::class, 'create'])->name('mengaji.create');
    Route::post('mengaji',                           [QuranProgressController::class, 'store'])->name('mengaji.store');
    Route::get('mengaji/siswa/{student}',            [QuranProgressController::class, 'history'])->name('mengaji.history');
    Route::get('mengaji/{mengaji}/edit',             [QuranProgressController::class, 'edit'])->name('mengaji.edit');
    Route::put('mengaji/{mengaji}',                  [QuranProgressController::class, 'update'])->name('mengaji.update');
    Route::delete('mengaji/{mengaji}',               [QuranProgressController::class, 'destroy'])->name('mengaji.destroy');

    // ── Prestasi Siswa ───────────────────────────────────────────────────────
    Route::get('prestasi',                   [PrestasiController::class, 'index'])->name('prestasi.index');
    Route::get('prestasi/buat',              [PrestasiController::class, 'create'])->name('prestasi.create');
    Route::post('prestasi',                  [PrestasiController::class, 'store'])->name('prestasi.store');
    Route::get('prestasi/{prestasi}',        [PrestasiController::class, 'show'])->name('prestasi.show');
    Route::get('prestasi/{prestasi}/edit',   [PrestasiController::class, 'edit'])->name('prestasi.edit');
    Route::put('prestasi/{prestasi}',        [PrestasiController::class, 'update'])->name('prestasi.update');
    Route::delete('prestasi/{prestasi}',     [PrestasiController::class, 'destroy'])->name('prestasi.destroy');

    // ── Ekstrakulikuler ──────────────────────────────────────────────────────
    Route::get('ekskul/nilai-saya',          [EkstrakurikulerController::class, 'myScores'])->name('ekskul.myScores');
    Route::get('ekskul',                     [EkstrakurikulerController::class, 'index'])->name('ekskul.index');
    Route::get('ekskul/buat',                [EkstrakurikulerController::class, 'create'])->name('ekskul.create');
    Route::post('ekskul',                    [EkstrakurikulerController::class, 'store'])->name('ekskul.store');
    Route::get('ekskul/{ekskul}/edit',       [EkstrakurikulerController::class, 'edit'])->name('ekskul.edit');
    Route::put('ekskul/{ekskul}',            [EkstrakurikulerController::class, 'update'])->name('ekskul.update');
    Route::delete('ekskul/{ekskul}',         [EkstrakurikulerController::class, 'destroy'])->name('ekskul.destroy');
    Route::get('ekskul/{ekskul}/nilai',      [EkstrakurikulerController::class, 'nilai'])->name('ekskul.nilai');
    Route::post('ekskul/{ekskul}/nilai',     [EkstrakurikulerController::class, 'saveNilai'])->name('ekskul.saveNilai');

    Route::get('notifications', [NotificationController::class, 'index'])->name('notifications.index');

    /* ---------- Jadwal Pelajaran ---------- */
    Route::get('jadwal/kalender',           [ScheduleController::class, 'kalender'])->name('jadwal.kalender');
    Route::get('jadwal/saya',               [ScheduleController::class, 'mySchedule'])->name('jadwal.my');
    Route::get('jadwal',                    [ScheduleController::class, 'index'])->name('jadwal.index');
    Route::get('jadwal/buat',               [ScheduleController::class, 'create'])->name('jadwal.create');
    Route::post('jadwal',                   [ScheduleController::class, 'store'])->name('jadwal.store');
    Route::get('jadwal/{jadwal}/edit',      [ScheduleController::class, 'edit'])->name('jadwal.edit');
    Route::put('jadwal/{jadwal}',           [ScheduleController::class, 'update'])->name('jadwal.update');
    Route::delete('jadwal/{jadwal}',        [ScheduleController::class, 'destroy'])->name('jadwal.destroy');

    /* ---------- Rapor Siswa ---------- */
    Route::get('rapor',                         [RaporController::class, 'index'])->name('rapor.index');
    Route::get('rapor/{student}',               [RaporController::class, 'show'])->name('rapor.show');
    Route::get('rapor/{student}/pdf',           [RaporController::class, 'pdf'])->name('rapor.pdf');
    Route::get('rapor/kelas/{classroom}/export', [RaporController::class, 'exportKelas'])->name('rapor.export-kelas');

    /* ---------- Gamifikasi ---------- */
    Route::get('gamifikasi',                [GamificationController::class, 'index'])->name('gamifikasi.index');
    Route::get('gamifikasi/badge-saya',     [GamificationController::class, 'badges'])->name('gamifikasi.badges');
    Route::get('gamifikasi/kelola',         [GamificationController::class, 'adminBadges'])->name('gamifikasi.admin-badges');
    Route::post('gamifikasi/badge',         [GamificationController::class, 'storeBadge'])->name('gamifikasi.badge.store');
    Route::put('gamifikasi/badge/{badge}',  [GamificationController::class, 'updateBadge'])->name('gamifikasi.badge.update');
    Route::delete('gamifikasi/badge/{badge}', [GamificationController::class, 'destroyBadge'])->name('gamifikasi.badge.destroy');
    Route::post('gamifikasi/award-points',  [GamificationController::class, 'awardPoints'])->name('gamifikasi.award-points');

    /* ---------- Bank Soal ---------- */
    Route::get('bank-soal',                                        [BankSoalController::class, 'index'])->name('bank-soal.index');
    Route::get('bank-soal/buat',                                   [BankSoalController::class, 'create'])->name('bank-soal.create');
    Route::post('bank-soal',                                       [BankSoalController::class, 'store'])->name('bank-soal.store');
    Route::get('bank-soal/{bank}',                                 [BankSoalController::class, 'show'])->name('bank-soal.show');
    Route::get('bank-soal/{bank}/edit',                            [BankSoalController::class, 'edit'])->name('bank-soal.edit');
    Route::put('bank-soal/{bank}',                                 [BankSoalController::class, 'update'])->name('bank-soal.update');
    Route::delete('bank-soal/{bank}',                              [BankSoalController::class, 'destroy'])->name('bank-soal.destroy');
    Route::get('bank-soal/{bank}/soal/tambah',                    [BankSoalController::class, 'createQuestion'])->name('bank-soal.question.create');
    Route::post('bank-soal/{bank}/soal',                          [BankSoalController::class, 'storeQuestion'])->name('bank-soal.question.store');
    Route::get('bank-soal/{bank}/soal/{question}/edit',           [BankSoalController::class, 'editQuestion'])->name('bank-soal.question.edit');
    Route::put('bank-soal/{bank}/soal/{question}',                [BankSoalController::class, 'updateQuestion'])->name('bank-soal.question.update');
    Route::delete('bank-soal/{bank}/soal/{question}',             [BankSoalController::class, 'destroyQuestion'])->name('bank-soal.question.destroy');
    Route::post('bank-soal/{bank}/lampirkan',                     [BankSoalController::class, 'attachToQuiz'])->name('bank-soal.attach');
    Route::get('bank-soal/template/unduh',                        [BankSoalController::class, 'downloadTemplate'])->name('bank-soal.template');
    Route::post('bank-soal/{bank}/import',                        [BankSoalController::class, 'importQuestions'])->name('bank-soal.import');

    /* ---------- Nilai Massal ---------- */
    Route::get('assignments/{assignment}/nilai-massal',  [GradebookController::class, 'bulkInput'])->name('nilai.bulk-input');
    Route::post('assignments/{assignment}/nilai-massal', [GradebookController::class, 'bulkInputSave'])->name('nilai.bulk-input.save');

    /* ---------- Sertifikat ---------- */
    Route::get('sertifikat',                             [CertificateController::class, 'index'])->name('certificates.index');
    Route::get('sertifikat/{certificate}/unduh',         [CertificateController::class, 'download'])->name('certificates.download');

    /* ---------- Pengumuman ---------- */
    Route::get('pengumuman',                             [AnnouncementController::class, 'index'])->name('announcements.index');
    Route::get('pengumuman/kelola',                      [AnnouncementController::class, 'adminIndex'])->name('announcements.admin');
    Route::get('pengumuman/buat',                        [AnnouncementController::class, 'create'])->name('announcements.create');
    Route::post('pengumuman',                            [AnnouncementController::class, 'store'])->name('announcements.store');
    Route::get('pengumuman/{announcement}',              [AnnouncementController::class, 'show'])->name('announcements.show');
    Route::get('pengumuman/{announcement}/edit',         [AnnouncementController::class, 'edit'])->name('announcements.edit');
    Route::put('pengumuman/{announcement}',              [AnnouncementController::class, 'update'])->name('announcements.update');
    Route::delete('pengumuman/{announcement}',           [AnnouncementController::class, 'destroy'])->name('announcements.destroy');

    /* ---------- Portal Siswa ---------- */
    Route::get('siswa/kursus-saya',                      [StudentPortalController::class, 'myCourses'])->name('student.courses');
    Route::get('siswa/tugas-saya',                       [StudentPortalController::class, 'myAssignments'])->name('student.assignments');
    Route::get('siswa/nilai-saya',                       [StudentPortalController::class, 'myGrades'])->name('student.grades');

    /* ---------- Area Admin ---------- */
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('sertifikat',                         [CertificateController::class, 'adminIndex'])->name('certificates.index');
        Route::post('sertifikat/terbitkan',              [CertificateController::class, 'issue'])->name('certificates.issue');
        Route::delete('sertifikat/{certificate}',        [CertificateController::class, 'destroy'])->name('certificates.destroy');
    });

    Route::prefix('admin')->name('admin.')->middleware('role:super_admin,admin_akademik')->group(function () {
        // Manajemen User
        Route::get('users/export/excel', [UserController::class, 'exportExcel'])->name('users.export.excel');
        Route::get('users/export/pdf', [UserController::class, 'exportPdf'])->name('users.export.pdf');
        Route::post('users/import', [UserController::class, 'import'])->name('users.import');
        Route::patch('users/{user}/toggle', [UserController::class, 'toggleActive'])->name('users.toggle');
        Route::patch('users/{user}/reset-password', [UserController::class, 'resetPassword'])->name('users.reset');
        Route::patch('users/{id}/restore', [UserController::class, 'restore'])->name('users.restore');
        Route::get('users/{user}/activity', [UserController::class, 'activity'])->name('users.activity');
        Route::resource('users', UserController::class)->except('show');

        // Role & Permission (RBAC dinamis)
        Route::resource('roles', RoleController::class)->except('show')->middleware('role:super_admin');

        // Kursus
        Route::resource('courses', AdminCourseController::class);

        // Course Builder (reorder routes before parameterized to avoid slug collision)
        Route::post('modules/reorder',   [CourseBuilderController::class, 'reorderModules'])->name('modules.reorder');
        Route::post('chapters/reorder',  [CourseBuilderController::class, 'reorderChapters'])->name('chapters.reorder');
        Route::post('materials/reorder', [CourseBuilderController::class, 'reorderMaterials'])->name('materials.reorder');

        Route::post('courses/{course}/modules',      [CourseBuilderController::class, 'storeModule'])->name('courses.modules.store');
        Route::patch('modules/{module}',             [CourseBuilderController::class, 'updateModule'])->name('modules.update');
        Route::delete('modules/{module}',            [CourseBuilderController::class, 'destroyModule'])->name('modules.destroy');

        Route::post('modules/{module}/chapters',     [CourseBuilderController::class, 'storeChapter'])->name('modules.chapters.store');
        Route::patch('chapters/{chapter}',           [CourseBuilderController::class, 'updateChapter'])->name('chapters.update');
        Route::delete('chapters/{chapter}',          [CourseBuilderController::class, 'destroyChapter'])->name('chapters.destroy');

        Route::post('chapters/{chapter}/materials',  [CourseBuilderController::class, 'storeMaterial'])->name('chapters.materials.store');
        Route::patch('materials/{material}',         [CourseBuilderController::class, 'updateMaterial'])->name('materials.update');
        Route::delete('materials/{material}',        [CourseBuilderController::class, 'destroyMaterial'])->name('materials.destroy');
        Route::get('materials/{material}',           [CourseBuilderController::class, 'showMaterial'])->name('materials.show');

        // Siswa
        Route::get('siswa/template',            [SiswaController::class, 'template'])->name('siswa.template');
        Route::post('siswa/import',             [SiswaController::class, 'import'])->name('siswa.import');
        Route::get('siswa/buat',                [SiswaController::class, 'create'])->name('siswa.create');
        Route::post('siswa',                    [SiswaController::class, 'store'])->name('siswa.store');
        Route::get('siswa/{siswa}/edit',        [SiswaController::class, 'edit'])->name('siswa.edit');
        Route::put('siswa/{siswa}',             [SiswaController::class, 'update'])->name('siswa.update');
        Route::delete('siswa/{siswa}',          [SiswaController::class, 'destroy'])->name('siswa.destroy');
        Route::get('siswa',                     [SiswaController::class, 'index'])->name('siswa.index');

        // Kelas
        Route::post('kelas/{kela}/siswa',             [KelasController::class, 'addStudent'])->name('kelas.siswa.add');
        Route::delete('kelas/{kela}/siswa/{student}', [KelasController::class, 'removeStudent'])->name('kelas.siswa.remove');
        Route::get('kelas/buat',               [KelasController::class, 'create'])->name('kelas.create');
        Route::post('kelas',                   [KelasController::class, 'store'])->name('kelas.store');
        Route::get('kelas/{kela}/edit',        [KelasController::class, 'edit'])->name('kelas.edit');
        Route::put('kelas/{kela}',             [KelasController::class, 'update'])->name('kelas.update');
        Route::delete('kelas/{kela}',          [KelasController::class, 'destroy'])->name('kelas.destroy');
        Route::get('kelas',                    [KelasController::class, 'index'])->name('kelas.index');

        // Mata Pelajaran & Guru Pengajar
        Route::get('mapel/guru',               [MapelController::class, 'guru'])->name('mapel.guru');
        Route::get('mapel/buat',               [MapelController::class, 'create'])->name('mapel.create');
        Route::post('mapel',                   [MapelController::class, 'store'])->name('mapel.store');
        Route::get('mapel/{mapel}/edit',       [MapelController::class, 'edit'])->name('mapel.edit');
        Route::put('mapel/{mapel}',            [MapelController::class, 'update'])->name('mapel.update');
        Route::delete('mapel/{mapel}',         [MapelController::class, 'destroy'])->name('mapel.destroy');
        Route::get('mapel',                    [MapelController::class, 'index'])->name('mapel.index');

        // Laporan
        Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('reports/grades', [ReportController::class, 'grades'])->name('reports.grades');
        Route::get('reports/attendance', [ReportController::class, 'attendance'])->name('reports.attendance');
        Route::get('reports/revenue', [ReportController::class, 'revenue'])->name('reports.revenue');
        Route::get('reports/export', [ReportController::class, 'export'])->name('reports.export');
    });
});
