<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class QuizAttempt extends Model
{
    protected $fillable = ['quiz_id', 'user_id', 'attempt_number', 'status', 'score', 'autosave', 'started_at', 'submitted_at'];
    protected $casts = ['autosave' => 'array', 'started_at' => 'datetime', 'submitted_at' => 'datetime', 'score' => 'decimal:2'];
    public function quiz() { return $this->belongsTo(Quiz::class); }
    public function user() { return $this->belongsTo(User::class); }
    public function answers() { return $this->hasMany(AttemptAnswer::class); }
}
