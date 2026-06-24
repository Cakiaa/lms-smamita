<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Assignment extends Model
{
    protected $fillable = [
        'course_id', 'classroom_id', 'created_by', 'title', 'type',
        'description', 'attachment', 'rubric', 'max_score', 'open_at', 'deadline',
        'allow_revision', 'durasi_menit',
    ];

    protected $casts = [
        'rubric'        => 'array',
        'open_at'       => 'datetime',
        'deadline'      => 'datetime',
        'allow_revision'=> 'boolean',
        'max_score'     => 'decimal:2',
    ];

    public function isOpen(): bool
    {
        return !$this->open_at || now()->gte($this->open_at);
    }

    public function isClosed(): bool
    {
        return $this->deadline && now()->gt($this->deadline);
    }

    public function course()    { return $this->belongsTo(Course::class); }
    public function classroom() { return $this->belongsTo(Classroom::class); }
    public function creator()   { return $this->belongsTo(User::class, 'created_by'); }
    public function submissions() { return $this->hasMany(AssignmentSubmission::class); }

    public function typeLabelAttribute(): string
    {
        return match($this->type) {
            'lkpd'        => 'LKPD',
            'ujian_harian'=> 'Ujian Harian',
            default       => 'Tugas',
        };
    }
}
