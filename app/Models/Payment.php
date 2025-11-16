<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'payment_method',
        'bank_name',
        'payment_proof',
        'status',
        'transaction_ref',
        'paid_at',
        'notes',
    ];

    protected $casts = [
        'paid_at' => 'datetime',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function isOnsite()
    {
        return $this->payment_method === 'onsite';
    }

    public function isMbanking()
    {
        return $this->payment_method === 'mbanking';
    }

    public function isPaypal()
    {
        return $this->payment_method === 'paypal';
    }

    public function isPending()
    {
        return $this->status === 'pending';
    }

    public function isSuccess()
    {
        return $this->status === 'success';
    }

    public function isFailed()
    {
        return $this->status === 'failed';
    }
}
