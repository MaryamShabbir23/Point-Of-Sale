<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Str;

// HasApiTokens is provided by laravel/sanctum. If not yet installed, the API
// auth features are unavailable but all other functionality works normally.
if (class_exists(\Laravel\Sanctum\HasApiTokens::class)) {
    class AdminBase extends Authenticatable {
        use \Laravel\Sanctum\HasApiTokens, HasFactory, SoftDeletes;
    }
} else {
    class AdminBase extends Authenticatable {
        use HasFactory, SoftDeletes;
    }
}

class Admin extends AdminBase
{

    protected $guard = 'admin';

    protected $fillable = [
        'uuid',
        'store_id',
        'is_super_admin',
        'name',
        'email',
        'password',
        'roles_id',
        'mobile',
        'image',
        'current_device_id',
    ];

    protected $hidden = ['password'];

    protected $casts = [
        'is_super_admin' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::creating(function (Admin $admin) {
            if (empty($admin->uuid)) {
                $admin->uuid = (string) Str::uuid();
            }
        });
    }

    public function roles()
    {
        return $this->belongsTo(Roles::class);
    }

    public function store()
    {
        return $this->belongsTo(Store::class);
    }

    public function permissions()
    {
        return $this->hasMany(AdminPermission::class, 'admin_id');
    }

    public function sales()
    {
        return $this->hasMany(Sale::class, 'cashier_id');
    }

}
