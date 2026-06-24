<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TujuanPembelajaran extends Model
{
    protected $table = 'tujuan_pembelajaran';

    protected $fillable = ['capaian_pembelajaran_id', 'kode', 'deskripsi', 'order'];

    public function capaian() { return $this->belongsTo(CapaianPembelajaran::class, 'capaian_pembelajaran_id'); }
}
