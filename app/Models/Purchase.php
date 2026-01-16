<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Schema;

class Purchase extends Model
{
    use SoftDeletes {
        SoftDeletes::bootSoftDeletes as bootSoftDeletesTrait;
    }

    /**
     * Boot soft deletes only when the column exists on the current connection.
     */
    protected static function bootSoftDeletes()
    {
        $instance = new static;
        $connectionName = $instance->getConnectionName() ?: config('database.default');

        if (Schema::connection($connectionName)->hasColumn($instance->getTable(), 'deleted_at')) {
            static::bootSoftDeletesTrait();
        }
    }
    
    protected $fillable =[

        "reference_no", "user_id", "warehouse_id", "supplier_id", "currency_id", "exchange_rate", "item", "total_qty", "total_discount", "total_tax", "total_cost", "order_tax_rate", "order_tax", "order_discount", "shipping_cost", "grand_total","paid_amount", "status", "payment_status", "document", "note", "created_at", "deleted_by",
    ];
    
    public function user()
    {
    	return $this->belongsTo('App\Models\User');
    }

    public function supplier()
    {
    	return $this->belongsTo('App\Models\Supplier');
    }

    public function warehouse()
    {
    	return $this->belongsTo('App\Models\Warehouse');
    }

    public function currency()
    {
        return $this->belongsTo(Currency::class);
    }

    public function returns()
    {
        return $this->hasMany(ReturnPurchase::class,'purchase_id');
    }

    public function products()
    {
        return $this->belongsToMany(Product::class,'product_purchases')->withPivot('qty','tax','tax_rate','discount','total');
    }

    public function getCreatedAtFormattedAttribute()
    {
        $dateFormat = GeneralSetting::first()->date_format;
        return Carbon::parse($this->attributes['created_at'])->format($dateFormat);
    }

    public function deleter()
    {
        return $this->belongsTo(User::class, 'deleted_by')->withDefault([
            'name' => 'System/Unknown'
        ]);
    }
}
