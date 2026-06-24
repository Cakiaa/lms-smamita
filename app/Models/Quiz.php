<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int         $id
 * @property int|null    $course_id
 * @property int         $created_by
 * @property string      $type
 * @property string      $title
 * @property string|null $description
 * @property int         $duration_minutes
 * @property int         $max_attempts
 * @property float       $passing_score
 * @property bool        $shuffle_questions
 * @property bool        $shuffle_options
 * @property bool        $show_result
 * @property bool        $is_published
 * @property \Illuminate\Support\Carbon|null $start_at
 * @property \Illuminate\Support\Carbon|null $end_at
 */
class Quiz extends Model
{
    protected $fillable = [
        'course_id', 'created_by', 'type', 'title', 'description', 'duration_minutes', 'max_attempts',
        'passing_score', 'shuffle_questions', 'shuffle_options', 'show_result', 'start_at', 'end_at', 'is_published',
    ];

    public static array $types = [
        'ujian_harian' => 'Ujian Harian',
        'uts'          => 'UTS',
    ];

    public function typeLabel(): string
    {
        return self::$types[$this->type] ?? $this->type;
    }
    protected $casts = [
        'shuffle_questions' => 'boolean', 'shuffle_options' => 'boolean', 'show_result' => 'boolean',
        'is_published' => 'boolean', 'start_at' => 'datetime', 'end_at' => 'datetime', 'passing_score' => 'decimal:2',
    ];
    public function course() { return $this->belongsTo(Course::class); }
    public function questions() { return $this->belongsToMany(Question::class, 'quiz_question')->withPivot('order', 'score'); }
    public function attempts() { return $this->hasMany(QuizAttempt::class); }
}
