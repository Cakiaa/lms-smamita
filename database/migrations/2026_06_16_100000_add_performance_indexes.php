<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('quiz_attempts', function (Blueprint $table) {
            $table->index('user_id',  'quiz_attempts_user_id_index');
            $table->index('status',   'quiz_attempts_status_index');
        });

        Schema::table('attempt_answers', function (Blueprint $table) {
            $table->index('quiz_attempt_id', 'attempt_answers_quiz_attempt_id_index');
        });

        Schema::table('point_logs', function (Blueprint $table) {
            $table->index('user_id', 'point_logs_user_id_index');
        });

        Schema::table('quran_progress', function (Blueprint $table) {
            $table->index('student_id',              'quran_progress_student_id_index');
            $table->index(['student_id', 'category'], 'quran_progress_student_category_index');
        });

        Schema::table('school_bills', function (Blueprint $table) {
            $table->index('student_id', 'school_bills_student_id_index');
            $table->index('status',     'school_bills_status_index');
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->index('invoice_id', 'payments_invoice_id_index');
        });

        Schema::table('supervisions', function (Blueprint $table) {
            $table->index('supervised_id', 'supervisions_supervised_id_index');
            $table->index('supervisor_id', 'supervisions_supervisor_id_index');
        });

        Schema::table('notifications', function (Blueprint $table) {
            $table->index('notifiable_id', 'notifications_notifiable_id_index');
            $table->index('read_at',       'notifications_read_at_index');
        });

        Schema::table('login_histories', function (Blueprint $table) {
            $table->index('user_id', 'login_histories_user_id_index');
        });

        Schema::table('announcements', function (Blueprint $table) {
            $table->index(['is_published', 'audience'], 'announcements_is_published_audience_index');
        });
    }

    public function down(): void
    {
        Schema::table('quiz_attempts', function (Blueprint $table) {
            $table->dropIndex('quiz_attempts_user_id_index');
            $table->dropIndex('quiz_attempts_status_index');
        });

        Schema::table('attempt_answers', function (Blueprint $table) {
            $table->dropIndex('attempt_answers_quiz_attempt_id_index');
        });

        Schema::table('point_logs', function (Blueprint $table) {
            $table->dropIndex('point_logs_user_id_index');
        });

        Schema::table('quran_progress', function (Blueprint $table) {
            $table->dropIndex('quran_progress_student_id_index');
            $table->dropIndex('quran_progress_student_category_index');
        });

        Schema::table('school_bills', function (Blueprint $table) {
            $table->dropIndex('school_bills_student_id_index');
            $table->dropIndex('school_bills_status_index');
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->dropIndex('payments_invoice_id_index');
        });

        Schema::table('supervisions', function (Blueprint $table) {
            $table->dropIndex('supervisions_supervised_id_index');
            $table->dropIndex('supervisions_supervisor_id_index');
        });

        Schema::table('notifications', function (Blueprint $table) {
            $table->dropIndex('notifications_notifiable_id_index');
            $table->dropIndex('notifications_read_at_index');
        });

        Schema::table('login_histories', function (Blueprint $table) {
            $table->dropIndex('login_histories_user_id_index');
        });

        Schema::table('announcements', function (Blueprint $table) {
            $table->dropIndex('announcements_is_published_audience_index');
        });
    }
};
