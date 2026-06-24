<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Classroom extends Model
{
    public static array $jurusanOptions = [
        'Reguler', 'Tahfidz', 'M-ICO',
        'Peminatan A', 'Peminatan B', 'Peminatan C', 'Peminatan D',
        'Peminatan E', 'Peminatan F', 'Peminatan G',
    ];

    public static array $tipeOptions = [
        'aktif'  => 'Untuk Kelas Aktif Pembelajaran',
        'arsip'  => 'Arsip',
    ];

    protected $fillable = ['name', 'code', 'academic_year', 'homeroom_teacher_id', 'jurusan', 'tipe_kelas'];

    public function tipeLabelText(): string
    {
        return self::$tipeOptions[$this->tipe_kelas] ?? $this->tipe_kelas;
    }
    public function homeroomTeacher() { return $this->belongsTo(User::class, 'homeroom_teacher_id'); }
    public function students() { return $this->belongsToMany(User::class, 'classroom_student'); }
    public function schedules()    { return $this->hasMany(Schedule::class); }
    public function assignments()  { return $this->hasMany(Assignment::class); }
    public function attendanceSessions() { return $this->hasMany(AttendanceSession::class); }
    public function journals()     { return $this->hasMany(TeacherJournal::class); }
    public function cp()           { return $this->hasManyThrough(CapaianPembelajaran::class, Schedule::class, 'classroom_id', 'course_id', 'id', 'course_id'); }
}
