<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeacherJournal extends Model
{
    protected $fillable = [
        'teacher_id', 'course_id', 'classroom_id', 'tanggal', 'jam_pelajaran',
        'topik_materi', 'cp_ids', 'kegiatan_pendahuluan', 'kegiatan_inti',
        'kegiatan_penutup', 'catatan_refleksi', 'hadir', 'tidak_hadir', 'status',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'cp_ids'  => 'array',
    ];

    public function teacher()   { return $this->belongsTo(User::class, 'teacher_id'); }
    public function course()    { return $this->belongsTo(Course::class); }
    public function classroom() { return $this->belongsTo(Classroom::class); }
}
