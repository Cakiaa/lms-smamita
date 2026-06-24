<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prestasi extends Model
{
    protected $fillable = [
        'student_id', 'recorded_by', 'category', 'level',
        'title', 'peringkat', 'organizer', 'event_date', 'description',
    ];

    protected $casts = ['event_date' => 'date'];

    public static array $categories = [
        'akademik'   => 'Akademik',
        'olahraga'   => 'Olahraga',
        'seni'       => 'Seni & Budaya',
        'iptek'      => 'IPTEK & Teknologi',
        'keagamaan'  => 'Keagamaan',
        'lainnya'    => 'Lainnya',
    ];

    public static array $categoryColors = [
        'akademik'   => '#1B3D8C',
        'olahraga'   => '#16a34a',
        'seni'       => '#7c3aed',
        'iptek'      => '#0891b2',
        'keagamaan'  => '#F97316',
        'lainnya'    => '#6b7280',
    ];

    public static array $levels = [
        'sekolah'         => 'Tingkat Sekolah',
        'kecamatan'       => 'Tingkat Kecamatan',
        'kabupaten'       => 'Tingkat Kabupaten/Kota',
        'provinsi'        => 'Tingkat Provinsi',
        'nasional'        => 'Tingkat Nasional',
        'internasional'   => 'Tingkat Internasional',
    ];

    public static array $levelBadge = [
        'sekolah'       => 'text-bg-secondary',
        'kecamatan'     => 'text-bg-info',
        'kabupaten'     => 'text-bg-primary',
        'provinsi'      => 'text-bg-warning',
        'nasional'      => 'text-bg-danger',
        'internasional' => 'text-bg-dark',
    ];

    public function student()    { return $this->belongsTo(User::class, 'student_id'); }
    public function recorder()   { return $this->belongsTo(User::class, 'recorded_by'); }

    public function categoryLabel(): string { return self::$categories[$this->category] ?? $this->category; }
    public function levelLabel(): string    { return self::$levels[$this->level] ?? $this->level; }
    public function categoryColor(): string { return self::$categoryColors[$this->category] ?? '#6b7280'; }
}
