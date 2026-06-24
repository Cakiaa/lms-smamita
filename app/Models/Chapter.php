<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Chapter extends Model
{
    protected $fillable = ['module_id', 'title', 'order'];
    public function module() { return $this->belongsTo(Module::class); }
    public function materials() { return $this->hasMany(Material::class)->orderBy('order'); }
}
