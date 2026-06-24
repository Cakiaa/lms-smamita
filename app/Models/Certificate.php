<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Certificate extends Model
{
    protected $fillable = [
        'user_id', 'course_id', 'template_id',
        'certificate_number', 'verification_code',
        'file_path', 'final_score', 'issued_at',
    ];

    protected $casts = [
        'issued_at'   => 'datetime',
        'final_score' => 'decimal:2',
    ];

    public function user()     { return $this->belongsTo(User::class); }
    public function course()   { return $this->belongsTo(Course::class); }
    public function template() { return $this->belongsTo(CertificateTemplate::class); }
}
