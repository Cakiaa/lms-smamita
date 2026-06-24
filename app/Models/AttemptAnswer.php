<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class AttemptAnswer extends Model
{
    protected $fillable = ['quiz_attempt_id', 'question_id', 'selected_options', 'answer_text', 'score', 'is_correct'];
    protected $casts = ['selected_options' => 'array', 'is_correct' => 'boolean', 'score' => 'decimal:2'];
    public function attempt() { return $this->belongsTo(QuizAttempt::class, 'quiz_attempt_id'); }
    public function question() { return $this->belongsTo(Question::class); }
}
