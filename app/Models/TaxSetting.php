<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaxSetting extends Model
{
    protected $fillable = [
        'store_id', 'name', 'rate', 'is_inclusive', 'is_default', 'is_active',
    ];

    protected $casts = [
        'rate'         => 'decimal:2',
        'is_inclusive' => 'boolean',
        'is_default'   => 'boolean',
        'is_active'    => 'boolean',
    ];

    public function store() { return $this->belongsTo(Store::class); }
}
