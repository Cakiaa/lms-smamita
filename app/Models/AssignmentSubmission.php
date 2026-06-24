<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class AssignmentSubmission extends Model
{
    protected $fillable = ['assignment_id', 'user_id', 'file_path', 'notes', 'score', 'feedback', 'status', 'revision_count', 'submitted_at'];
    protected $casts = ['submitted_at' => 'datetime', 'score' => 'decimal:2'];
    public function assignment() { return $this->belongsTo(Assignment::class); }
    public function user() { return $this->belongsTo(User::class); }
}
