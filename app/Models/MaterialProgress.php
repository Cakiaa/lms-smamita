<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class MaterialProgress extends Model
{
    protected $table = 'material_progress';
    protected $fillable = ['user_id', 'material_id', 'completed', 'last_position_seconds', 'watched_seconds', 'completed_at'];
    protected $casts = ['completed' => 'boolean', 'completed_at' => 'datetime'];
    public function user() { return $this->belongsTo(User::class); }
    public function material() { return $this->belongsTo(Material::class); }
}
