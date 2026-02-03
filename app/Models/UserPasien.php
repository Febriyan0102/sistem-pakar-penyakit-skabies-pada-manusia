<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class UserPasien extends Authenticatable
{
    protected $table = 'patients'; // Nama tabel di database
    protected $fillable = ['nama', 'email', 'password'];
    protected $hidden = ['password', 'remember_token'];
}
