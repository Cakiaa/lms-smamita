<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Material extends Model
{
    protected $fillable = [
        'chapter_id', 'title', 'type', 'video_source', 'file_path', 'external_url',
        'html_content', 'duration_seconds', 'watermark', 'is_preview', 'order',
    ];
    protected $casts = ['watermark' => 'boolean', 'is_preview' => 'boolean'];

    public function chapter() { return $this->belongsTo(Chapter::class); }
    public function progress() { return $this->hasMany(MaterialProgress::class); }
}
