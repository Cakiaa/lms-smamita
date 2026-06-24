<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Schedule extends Model
{
    protected $fillable = ['course_id', 'classroom_id', 'teacher_id', 'day', 'start_time', 'end_time', 'room'];
    public function course() { return $this->belongsTo(Course::class); }
    public function classroom() { return $this->belongsTo(Classroom::class); }
    public function teacher() { return $this->belongsTo(User::class, 'teacher_id'); }
}
