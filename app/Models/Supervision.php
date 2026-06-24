<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supervision extends Model
{
    protected $fillable = [
        'academic_year', 'semester', 'supervised_id', 'supervisor_id',
        'supervisi_date', 'status', 'overall_score', 'overall_notes',
    ];

    protected $casts = [
        'supervisi_date' => 'date',
        'overall_score'  => 'float',
        'semester'       => 'integer',
    ];

    /** Aspek penilaian standar (key => label) */
    public static array $aspects = [
        'persiapan'   => 'Persiapan Pembelajaran',
        'pendahuluan' => 'Kegiatan Pendahuluan',
        'inti'        => 'Kegiatan Inti Pembelajaran',
        'pengelolaan' => 'Pengelolaan Kelas',
        'penilaian'   => 'Penilaian & Evaluasi',
        'kepribadian' => 'Sikap & Kepribadian Guru',
    ];

    /** Kategori predikat berdasarkan skor 0-100 */
    public static function predikat(float $score): string
    {
        return match (true) {
            $score >= 86 => 'Amat Baik',
            $score >= 71 => 'Baik',
            $score >= 56 => 'Cukup',
            default      => 'Kurang',
        };
    }

    public static function predikatColor(float $score): string
    {
        return match (true) {
            $score >= 86 => '#16a34a',
            $score >= 71 => '#1B3D8C',
            $score >= 56 => '#F97316',
            default      => '#dc2626',
        };
    }

    public function supervised() { return $this->belongsTo(User::class, 'supervised_id'); }
    public function supervisor() { return $this->belongsTo(User::class, 'supervisor_id'); }
    public function items()      { return $this->hasMany(SupervisionItem::class); }

    /** Hitung ulang overall_score dari rata-rata items, lalu simpan */
    public function recalculate(): void
    {
        $items = $this->items;
        $avg   = $items->count() ? round($items->avg('score'), 2) : null;
        $this->update(['overall_score' => $avg]);
    }
}
