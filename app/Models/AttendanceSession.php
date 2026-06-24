<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use App\Models\Course;
class AttendanceSession extends Model
{
    protected $fillable = ['course_id', 'classroom_id', 'opened_by', 'title', 'qr_token', 'method', 'latitude', 'longitude', 'radius_meters', 'opens_at', 'closes_at'];
    protected $casts = ['opens_at' => 'datetime', 'closes_at' => 'datetime'];
    public function attendances() { return $this->hasMany(Attendance::class); }
    public function classroom() { return $this->belongsTo(Classroom::class); }
    public function course() { return $this->belongsTo(Course::class); }
}
