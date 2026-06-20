<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AccountPurpose extends Model
{
    use HasFactory;
    protected $table = "account_purposes";
    protected $fillable = [ 'id', 'owner_id', 'title', 'status' ];
    public $timestamps;
}
