<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuranProgress extends Model
{
    protected $table = 'quran_progress';

    protected $fillable = [
        'student_id', 'recorded_by', 'category', 'pencapaian', 'nilai', 'keterangan', 'tanggal',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'nilai'   => 'integer',
    ];

    public static array $categories = [
        'iqra'    => 'Iqra',
        'tahsin'  => 'Tahsin Al-Quran',
        'tahfidz' => 'Tahfidz',
    ];

    public static array $categoryColors = [
        'iqra'    => '#0891b2',
        'tahsin'  => '#1B3D8C',
        'tahfidz' => '#16a34a',
    ];

    public static array $categoryIcons = [
        'iqra'    => 'bi-book-half',
        'tahsin'  => 'bi-book',
        'tahfidz' => 'bi-journal-bookmark-fill',
    ];

    /** Contoh pencapaian untuk placeholder di form */
    public static array $pencapaianHints = [
        'iqra'    => 'Contoh: Iqra 3 halaman 15–20',
        'tahsin'  => 'Contoh: QS Al-Baqarah ayat 1–10',
        'tahfidz' => 'Contoh: QS Al-Mulk (hafal penuh)',
    ];

    public function student()  { return $this->belongsTo(User::class, 'student_id'); }
    public function recorder() { return $this->belongsTo(User::class, 'recorded_by'); }

    public function categoryLabel(): string { return self::$categories[$this->category] ?? $this->category; }
    public function categoryColor(): string { return self::$categoryColors[$this->category] ?? '#6b7280'; }
    public function categoryIcon(): string  { return self::$categoryIcons[$this->category] ?? 'bi-book'; }

    public function predikat(): string
    {
        return match (true) {
            $this->nilai >= 86 => 'Mumtaz',
            $this->nilai >= 71 => 'Jayyid Jiddan',
            $this->nilai >= 56 => 'Jayyid',
            default            => 'Maqbul',
        };
    }

    public function predikatColor(): string
    {
        return match (true) {
            $this->nilai >= 86 => '#16a34a',
            $this->nilai >= 71 => '#1B3D8C',
            $this->nilai >= 56 => '#F97316',
            default            => '#dc2626',
        };
    }
}
