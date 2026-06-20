<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdminAccountPurpose extends Model
{
    use HasFactory;
    protected $table = 'admin_account_purposes';
    protected $fillable = ['id', 'title', 'slug', 'status'];
    public $timestamps;
}
