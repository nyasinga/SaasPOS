<?php

namespace App\Models\landlord;

use Stancl\Tenancy\Database\Models\Tenant as BaseTenant;
use Stancl\Tenancy\Contracts\TenantWithDatabase;
use Stancl\Tenancy\Database\Concerns\HasDatabase;
use Stancl\Tenancy\Database\Concerns\HasDomains;

class Tenant extends BaseTenant implements TenantWithDatabase
{
    use HasDatabase, HasDomains;

    /**
     * Override to ensure we use landlord connection.
     */
    public function getConnectionName()
    {
        return 'landlord';
    }

    protected $fillable = [
        'id',
        'package_id',
        'subscription_type',
        'company_name',
        'phone_number',
        'email',
        'expiry_date',
        'data',
    ];

    protected $casts = [
        'data' => 'array',
        'expiry_date' => 'date',
    ];

    /**
     * Get the columns that should be selected from the tenants table.
     * These columns are stored in the tenant's database connection config.
     */
    public static function getCustomColumns(): array
    {
        return [
            'id',
            'package_id',
            'subscription_type',
            'company_name',
            'phone_number',
            'email',
            'expiry_date',
        ];
    }

    /**
     * Get the package associated with the tenant.
     */
    public function package()
    {
        return $this->belongsTo(Package::class, 'package_id');
    }

    /**
     * Get the payments for the tenant.
     */
    public function payments()
    {
        return $this->hasMany(TenantPayment::class, 'tenant_id', 'id');
    }

    /**
     * Check if tenant subscription is expired.
     */
    public function isExpired(): bool
    {
        if (!$this->expiry_date) {
            return false;
        }

        return now()->greaterThan($this->expiry_date);
    }
}

