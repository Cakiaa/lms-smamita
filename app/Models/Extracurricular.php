<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Extracurricular extends Model
{
    protected $fillable = ['name', 'description', 'pembina_id', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function pembina() { return $this->belongsTo(User::class, 'pembina_id'); }
    public function scores()  { return $this->hasMany(ExtracurricularScore::class); }
}
