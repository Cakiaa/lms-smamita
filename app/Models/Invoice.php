<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Invoice extends Model
{
    protected $fillable = ['invoice_number', 'user_id', 'course_id', 'amount', 'tax', 'total', 'status', 'due_at'];
    protected $casts = ['due_at' => 'datetime', 'amount' => 'decimal:2', 'tax' => 'decimal:2', 'total' => 'decimal:2'];
    public function user() { return $this->belongsTo(User::class); }
    public function course() { return $this->belongsTo(Course::class); }
    public function payments() { return $this->hasMany(Payment::class); }
}
