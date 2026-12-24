<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Base;

class User extends Base
{
    protected $guarded = [];
    protected $hidden = ['password', 'remember_token'];
    protected $casts = ['password' => 'hashed'];
}
