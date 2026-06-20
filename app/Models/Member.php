<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Member extends Model
{
    use Notifiable;
    // protected $guard = 'member';
    use HasFactory;
    protected $guarded = [];

    protected $hidden = [
        'password',
    ];
}
