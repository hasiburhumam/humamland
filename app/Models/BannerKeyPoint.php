<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BannerKeyPoint extends Model
{
    use HasFactory;
    protected $table = "banner_key_points";
    protected $fillable = [
        'id', 'title', 'title_bn', 'sub_title', 'sub_title_bn', 'image', 'created_at', 'updated_at'
    ];
}
