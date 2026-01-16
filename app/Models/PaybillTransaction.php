<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaybillTransaction extends Model
{
    use HasFactory;
    protected $fillable = [
        'callback_type',
        'customer_name',
        'customer_mobile',
        'customer_reference',
        'transaction_date',
        'transaction_reference',
        'payment_mode',
        'amount',
        'currency',
        'bill_number',
        'served_by',
        'additional_info',
        'order_amount',
        'service_charge',
        'order_currency',
        'status',
        'remarks',
        'bank_reference',
        'transaction_type',
        'account',
    ];
}
