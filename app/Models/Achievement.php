<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Achievement extends Model
{
    protected $fillable = ['name', 'description', 'icon', 'criteria'];
    protected $casts = ['criteria' => 'array'];
    public function users() { return $this->belongsToMany(User::class, 'achievement_user')->withPivot('unlocked_at'); }
}
