<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExtracurricularScore extends Model
{
    protected $fillable = [
        'student_id', 'extracurricular_id', 'academic_year', 'semester', 'score', 'notes',
    ];

    protected $casts = ['score' => 'integer', 'semester' => 'integer'];

    public function student()          { return $this->belongsTo(User::class, 'student_id'); }
    public function extracurricular()  { return $this->belongsTo(Extracurricular::class); }

    public function predikat(): string
    {
        return match (true) {
            $this->score >= 86 => 'A',
            $this->score >= 71 => 'B',
            $this->score >= 56 => 'C',
            default            => 'D',
        };
    }

    public function predikatLabel(): string
    {
        return match ($this->predikat()) {
            'A' => 'Sangat Baik',
            'B' => 'Baik',
            'C' => 'Cukup',
            default => 'Perlu Bimbingan',
        };
    }

    public function predikatColor(): string
    {
        return match ($this->predikat()) {
            'A' => '#16a34a',
            'B' => '#1B3D8C',
            'C' => '#F97316',
            default => '#dc2626',
        };
    }
}
