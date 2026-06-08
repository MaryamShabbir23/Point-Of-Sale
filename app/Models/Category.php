<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Category extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'uuid', 'store_id', 'name', 'slug',
        'description', 'image_path', 'is_active', 'sort_order',
        'sync_status', 'last_synced_at',
    ];

    protected $casts = [
        'is_active'      => 'boolean',
        'last_synced_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (Category $cat) {
            if (empty($cat->uuid)) $cat->uuid = (string) Str::uuid();
            if (empty($cat->slug)) $cat->slug = Str::slug($cat->name);
        });
    }

    public function store()    { return $this->belongsTo(Store::class); }
    public function products() { return $this->hasMany(Product::class); }
}
