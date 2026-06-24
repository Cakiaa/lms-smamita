<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupervisionItem extends Model
{
    protected $fillable = ['supervision_id', 'aspect_key', 'score', 'notes'];

    protected $casts = ['score' => 'integer'];

    public function supervision() { return $this->belongsTo(Supervision::class); }

    public function aspectLabel(): string
    {
        return Supervision::$aspects[$this->aspect_key] ?? $this->aspect_key;
    }
}
