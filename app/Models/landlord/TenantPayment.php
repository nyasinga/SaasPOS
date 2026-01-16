<?php

namespace App\Models\landlord;

use Illuminate\Database\Eloquent\Model;

class TenantPayment extends Model
{
    protected $connection = 'landlord';
    protected $table = 'tenant_payments';

    protected $fillable = [
        'tenant_id',
        'amount',
        'paid_by',
        'transaction_id',
        'status',
        'payment_date',
        'subscription_period_start',
        'subscription_period_end',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'payment_date' => 'datetime',
        'subscription_period_start' => 'date',
        'subscription_period_end' => 'date',
    ];

    /**
     * Get the tenant that owns the payment.
     */
    public function tenant()
    {
        return $this->belongsTo(Tenant::class, 'tenant_id', 'id');
    }
}

