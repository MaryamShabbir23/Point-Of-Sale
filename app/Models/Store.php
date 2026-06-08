<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Store extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'uuid',
        'name',
        'address',
        'phone',
        'email',
        'license_key',
        'timezone',
        'currency',
        'default_tax_rate',
        'is_active',
        'is_default',
    ];

    protected $casts = [
        'is_active'        => 'boolean',
        'is_default'       => 'boolean',
        'default_tax_rate' => 'decimal:2',
    ];

    protected static function booted(): void
    {
        static::creating(function (Store $store) {
            if (empty($store->uuid)) {
                $store->uuid = (string) Str::uuid();
            }
        });
    }

    public function admins()
    {
        return $this->hasMany(Admin::class);
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function categories()
    {
        return $this->hasMany(Category::class);
    }

    public function customers()
    {
        return $this->hasMany(Customer::class);
    }

    public function sales()
    {
        return $this->hasMany(Sale::class);
    }

    public function purchases()
    {
        return $this->hasMany(Purchase::class);
    }

    public function expenses()
    {
        return $this->hasMany(Expense::class);
    }

    public function taxSettings()
    {
        return $this->hasMany(TaxSetting::class);
    }

    public function defaultTax()
    {
        return $this->hasOne(TaxSetting::class)->where('is_default', true)->where('is_active', true);
    }

}
