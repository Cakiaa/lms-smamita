<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Announcement extends Model
{
    protected $fillable = [
        'created_by', 'title', 'content', 'audience',
        'classroom_id', 'is_published', 'published_at', 'expires_at',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'published_at' => 'datetime',
        'expires_at'   => 'datetime',
    ];

    public static array $audiences = [
        'all'      => 'Semua',
        'student'  => 'Siswa',
        'teacher'  => 'Guru',
        'guardian' => 'Wali Murid',
    ];

    public function creator()   { return $this->belongsTo(User::class, 'created_by'); }
    public function classroom() { return $this->belongsTo(Classroom::class); }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_published', true)
            ->where(fn ($q) => $q->whereNull('published_at')->orWhere('published_at', '<=', now()))
            ->where(fn ($q) => $q->whereNull('expires_at')->orWhere('expires_at', '>=', now()));
    }

    public function scopeForRole(Builder $query, string $role): Builder
    {
        return $query->where(fn ($q) =>
            $q->where('audience', 'all')->orWhere('audience', $role)
        );
    }

    public function audienceLabel(): string
    {
        return self::$audiences[$this->audience] ?? $this->audience;
    }
}
