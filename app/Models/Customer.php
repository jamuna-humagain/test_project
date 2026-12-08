<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    protected $fillable=[
        'name',
        'email',
        'password',
        'phone',
    ];

    protected $hidden=[
        'password',
        'remember_token',
    ];

    protected function casts():array{
        return[
            'email_verified_at'=>'datetime',
            'password'=>'hashed'
        ];
    }

    public function orders():HasMany
    {
        return $this->hasMany(Order::class);
    }
}
