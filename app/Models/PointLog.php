<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class PointLog extends Model
{
    protected $fillable = ['user_id', 'points', 'reason', 'source_type', 'source_id'];
    public function user() { return $this->belongsTo(User::class); }
    public function source() { return $this->morphTo(); }
}
