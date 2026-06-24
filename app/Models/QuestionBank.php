<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class QuestionBank extends Model
{
    protected $fillable = ['course_id', 'owner_id', 'name', 'subject'];
    public function questions() { return $this->hasMany(Question::class); }
    public function owner() { return $this->belongsTo(User::class, 'owner_id'); }
}
