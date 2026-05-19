<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $fillable = [

        'customer_id',

        'payment_id',

        'invoice_number',

        'amount',

        'status',

        'due_date',

        'description'

    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function payment()
    {
        return $this->belongsTo(Payment::class);
    }
    public function pppoeCustomer()
{
    return $this->belongsTo(
        PppoeCustomer::class
    );
}
}