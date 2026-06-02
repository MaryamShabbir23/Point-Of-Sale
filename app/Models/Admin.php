<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Admin extends Authenticatable
{
    use HasFactory;

    protected $guard = 'admin';

    protected $fillable = [
        'name',
        'email',
        'password',
        'roles_id',
        'mobile',
        'store_id',
        'current_device_id',
    ];

    protected $hidden = [
        'password',
    ];
    public function roles()
    {
        return $this->belongsTo(Roles::class);
    }
}
