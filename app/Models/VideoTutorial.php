<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VideoTutorial extends Model
{
    use HasFactory;
    protected $table = "video_tutorials";
    protected $fillable = [
        'id', 'title', 'title_bn', 'slug', 'link', 'type', 'created_at', 'updated_at'
    ];
}
