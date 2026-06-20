<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    use HasFactory;
    protected $table = 'banners';
    protected $fillable = [
        'id', 'title', 'title_bn', 'sub_title', 'sub_title_bn', 'description', 'description_bn', 'image', 'created_at', 'updated_at'
    ];
}
