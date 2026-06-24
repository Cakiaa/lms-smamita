<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Course extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'category_id', 'instructor_id', 'title', 'slug', 'thumbnail', 'banner',
        'short_description', 'description', 'prerequisites', 'objectives', 'level',
        'duration_minutes', 'price', 'is_free', 'status', 'meta_title', 'meta_description',
    ];

    protected $casts = [
        'prerequisites' => 'array',
        'objectives' => 'array',
        'is_free' => 'boolean',
        'price' => 'decimal:2',
    ];

    public function getRouteKeyName(): string { return 'slug'; }

    public function category() { return $this->belongsTo(Category::class); }
    public function instructor() { return $this->belongsTo(User::class, 'instructor_id'); }
    public function tags() { return $this->belongsToMany(Tag::class, 'course_tag'); }
    public function modules() { return $this->hasMany(Module::class)->orderBy('order'); }
    public function enrollments() { return $this->hasMany(Enrollment::class); }
    public function students() { return $this->belongsToMany(User::class, 'enrollments')->withPivot('progress', 'status'); }
    public function quizzes() { return $this->hasMany(Quiz::class); }
    public function assignments() { return $this->hasMany(Assignment::class); }

    public function getMaterialsCountAttribute(): int
    {
        return Material::whereHas('chapter.module', fn ($q) => $q->where('course_id', $this->id))->count();
    }
}
