<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentNote extends Model
{
    protected $fillable = [
        'student_id', 'written_by', 'category', 'title', 'content', 'happened_at', 'is_private',
    ];

    protected $casts = [
        'happened_at' => 'date',
        'is_private'  => 'boolean',
    ];

    public static array $categories = [
        'akademik'  => 'Akademik',
        'sikap'     => 'Sikap & Perilaku',
        'prestasi'  => 'Prestasi',
        'konseling' => 'Konseling',
        'kesehatan' => 'Kesehatan',
        'lainnya'   => 'Lainnya',
    ];

    public static array $categoryColors = [
        'akademik'  => '#1B3D8C',
        'sikap'     => '#F97316',
        'prestasi'  => '#16a34a',
        'konseling' => '#7c3aed',
        'kesehatan' => '#0891b2',
        'lainnya'   => '#6b7280',
    ];

    public function student() { return $this->belongsTo(User::class, 'student_id'); }
    public function author()  { return $this->belongsTo(User::class, 'written_by'); }

    public function categoryLabel(): string
    {
        return self::$categories[$this->category] ?? $this->category;
    }

    public function categoryColor(): string
    {
        return self::$categoryColors[$this->category] ?? '#6b7280';
    }
}
