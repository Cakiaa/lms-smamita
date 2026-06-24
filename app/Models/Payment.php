<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Payment extends Model
{
    protected $fillable = ['invoice_id', 'user_id', 'gateway', 'reference', 'payment_method', 'amount', 'status', 'payload', 'paid_at'];
    protected $casts = ['payload' => 'array', 'paid_at' => 'datetime', 'amount' => 'decimal:2'];
    public function invoice() { return $this->belongsTo(Invoice::class); }
    public function user() { return $this->belongsTo(User::class); }
}
