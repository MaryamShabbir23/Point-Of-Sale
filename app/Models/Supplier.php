<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Supplier extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'uuid', 'name', 'contact_person', 'phone', 'email', 'address', 'is_active',
    ];

    protected $casts = ['is_active' => 'boolean'];

    protected static function booted(): void
    {
        static::creating(function (Supplier $s) {
            if (empty($s->uuid)) $s->uuid = (string) Str::uuid();
        });
    }

    public function purchases() { return $this->hasMany(Purchase::class); }
}
