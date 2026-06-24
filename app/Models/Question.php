<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Question extends Model
{
    protected $fillable = ['question_bank_id', 'type', 'content', 'image', 'matching_pairs', 'answer_key', 'difficulty', 'score'];
    protected $casts = ['matching_pairs' => 'array', 'score' => 'decimal:2'];
    public function bank() { return $this->belongsTo(QuestionBank::class, 'question_bank_id'); }
    public function options() { return $this->hasMany(QuestionOption::class)->orderBy('order'); }
    public function quizzes() { return $this->belongsToMany(Quiz::class, 'quiz_question')->withPivot('order', 'score'); }
}
