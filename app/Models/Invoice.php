<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    public const STATUS_PENDING = 'pending';
    public const STATUS_PAID = 'paid';
    public const STATUS_OVERDUE = 'overdue';
    public const STATUS_CANCELLED = 'cancelled';

    public const STATUSES = [
        self::STATUS_PENDING,
        self::STATUS_PAID,
        self::STATUS_OVERDUE,
        self::STATUS_CANCELLED,
    ];

    protected $fillable = [
        'pppoe_customer_id',
        'payment_id',
        'invoice_number',
        'amount',
        'status',
        'due_date',
        'paid_at',
        'description'
    ];

    protected $casts = [
        'due_date' => 'date',
        'paid_at' => 'datetime',
        'amount' => 'decimal:2',
    ];

    public function pppoeCustomer()
    {
        return $this->belongsTo(Customer::class, 'pppoe_customer_id');
    }

    public function payment()
    {
        return $this->belongsTo(Payment::class);
    }

    public function scopeWithStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function markAsPaid()
    {
        $this->update([
            'status' => self::STATUS_PAID,
            'paid_at' => now(),
        ]);
    }

    public function markAsOverdue()
    {
        if ($this->status === self::STATUS_PENDING && $this->due_date && $this->due_date->isPast()) {
            $this->update(['status' => self::STATUS_OVERDUE]);
        }
    }
}