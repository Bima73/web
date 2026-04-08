<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Store extends Model
{
    protected $fillable = ['name', 'address', 'phone', 'logo', 'online_mode'];

    protected $casts = ['online_mode' => 'boolean'];
}
