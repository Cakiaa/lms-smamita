<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int         $id
 * @property int         $student_id
 * @property int         $created_by
 * @property string      $type
 * @property string      $title
 * @property float       $amount
 * @property int|null    $month
 * @property int         $year
 * @property \Illuminate\Support\Carbon $due_date
 * @property string      $status
 * @property \Illuminate\Support\Carbon|null $paid_at
 * @property string|null $payment_method
 * @property string|null $note
 */
class SchoolBill extends Model
{
    protected $fillable = [
        'student_id', 'created_by', 'type', 'title', 'amount',
        'month', 'year', 'due_date', 'status', 'paid_at',
        'payment_method', 'note',
    ];

    protected $casts = [
        'due_date' => 'date',
        'paid_at'  => 'datetime',
        'amount'   => 'decimal:2',
    ];

    public static array $types = [
        'spp'      => 'SPP',
        'dsp'      => 'DSP',
        'kegiatan' => 'Kegiatan',
        'seragam'  => 'Seragam',
        'lainnya'  => 'Lainnya',
    ];

    public static array $months = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret',    4 => 'April',
        5 => 'Mei',     6 => 'Juni',      7 => 'Juli',     8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function typeLabel(): string
    {
        return self::$types[$this->type] ?? $this->type;
    }

    public function monthLabel(): ?string
    {
        return $this->month ? (self::$months[$this->month] ?? null) : null;
    }

    public function isOverdue(): bool
    {
        return $this->status === 'unpaid' && $this->due_date->isPast();
    }

    /** Recalculate & persist status based on due_date */
    public function syncStatus(): void
    {
        if ($this->status !== 'paid') {
            $this->status = $this->due_date->isPast() ? 'overdue' : 'unpaid';
            $this->saveQuietly();
        }
    }
}
