<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CapaianPembelajaran extends Model
{
    protected $table = 'capaian_pembelajaran';

    protected $fillable = ['course_id', 'kode', 'elemen', 'deskripsi', 'alur_tujuan_pembelajaran', 'order'];

    public function course()     { return $this->belongsTo(Course::class); }
    public function tujuan()     { return $this->hasMany(TujuanPembelajaran::class)->orderBy('order'); }
}
