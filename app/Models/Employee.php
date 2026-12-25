<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $fillable = ['nik', 'name', 'department', 'pin', 'qr_token'];

    protected $hidden = ['pin', 'qr_token'];

    protected $casts = ['pin' => 'hashed', 'is_active' => 'boolean'];
}