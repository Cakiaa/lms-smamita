<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CertificateTemplate extends Model
{
    protected $fillable = ['name', 'background', 'layout', 'is_default'];
    protected $casts    = ['is_default' => 'boolean', 'layout' => 'array'];

    public function certificates() { return $this->hasMany(Certificate::class, 'template_id'); }
}
