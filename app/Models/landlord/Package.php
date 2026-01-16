<?php

namespace App\Models\landlord;

use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    protected $connection = 'landlord';
    protected $table = 'packages';

    protected $fillable = [
        'name',
        'description',
        'price',
        'is_free_trial',
        'features',
        'role_permission_values',
        'is_active',
    ];

    protected $casts = [
        'features' => 'array',
        'is_free_trial' => 'boolean',
        'is_active' => 'boolean',
        'price' => 'decimal:2',
    ];

    /**
     * Get the tenants using this package.
     */
    public function tenants()
    {
        return $this->hasMany(Tenant::class, 'package_id');
    }
}

