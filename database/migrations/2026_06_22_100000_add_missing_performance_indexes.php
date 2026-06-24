<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // login_histories: kolom logged_in_at diquery 7x per load dashboard admin
        Schema::table('login_histories', function (Blueprint $table) {
            $table->index(['successful', 'logged_in_at'], 'login_histories_successful_date_index');
        });

        // courses: status difilter di setiap halaman katalog & dashboard
        Schema::table('courses', function (Blueprint $table) {
            $table->index('status',                      'courses_status_index');
            $table->index(['status', 'instructor_id'],   'courses_status_instructor_index');
        });

        // assignments: deadline diquery di dashboard & student portal
        Schema::table('assignments', function (Blueprint $table) {
            $table->index('deadline',              'assignments_deadline_index');
            $table->index(['course_id', 'deadline'], 'assignments_course_deadline_index');
        });

        // assignment_submissions: status & user_id diquery di banyak tempat
        Schema::table('assignment_submissions', function (Blueprint $table) {
            $table->index('status',  'assignment_submissions_status_index');
            $table->index('user_id', 'assignment_submissions_user_id_index');
        });

        // payments: status diquery di ReportController & dashboard revenue
        Schema::table('payments', function (Blueprint $table) {
            $table->index('status', 'payments_status_index');
        });

        // enrollments: status & [user_id, status] diquery di ReportController & student portal
        Schema::table('enrollments', function (Blueprint $table) {
            $table->index('status',              'enrollments_status_index');
            $table->index(['user_id', 'status'], 'enrollments_user_status_index');
        });

        // users: is_online diquery di dashboard admin (2x per load)
        Schema::table('users', function (Blueprint $table) {
            $table->index('is_online', 'users_is_online_index');
        });

        // attendances: status diquery di ReportController
        Schema::table('attendances', function (Blueprint $table) {
            $table->index('status',  'attendances_status_index');
            $table->index('user_id', 'attendances_user_id_index');
        });
    }

    public function down(): void
    {
        Schema::table('login_histories', function (Blueprint $table) {
            $table->dropIndex('login_histories_successful_date_index');
        });

        Schema::table('courses', function (Blueprint $table) {
            $table->dropIndex('courses_status_index');
            $table->dropIndex('courses_status_instructor_index');
        });

        Schema::table('assignments', function (Blueprint $table) {
            $table->dropIndex('assignments_deadline_index');
            $table->dropIndex('assignments_course_deadline_index');
        });

        Schema::table('assignment_submissions', function (Blueprint $table) {
            $table->dropIndex('assignment_submissions_status_index');
            $table->dropIndex('assignment_submissions_user_id_index');
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->dropIndex('payments_status_index');
        });

        Schema::table('enrollments', function (Blueprint $table) {
            $table->dropIndex('enrollments_status_index');
            $table->dropIndex('enrollments_user_status_index');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex('users_is_online_index');
        });

        Schema::table('attendances', function (Blueprint $table) {
            $table->dropIndex('attendances_status_index');
            $table->dropIndex('attendances_user_id_index');
        });
    }
};
