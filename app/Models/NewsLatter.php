<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NewsLatter extends Model
{
    use HasFactory;
    protected $table = "news_latters";
    protected $fillable = [
        'id', 'ip_address', 'email', 'created_at', 'updated_at'
    ];
}
