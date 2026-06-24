<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class ChatRoom extends Model
{
    protected $fillable = ['name', 'type', 'created_by'];
    public function users() { return $this->belongsToMany(User::class, 'chat_room_user')->withPivot('last_read_at'); }
    public function messages() { return $this->hasMany(ChatMessage::class); }
}
