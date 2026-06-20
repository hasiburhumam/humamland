<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    use HasFactory;
    protected $table = "blogs";
    protected $fillable = [
        'id', 'create_by_id', 'blog_type_en', 'blog_type_bn', 'blog_title_en', 'blog_title_bn', 'blog_slug_en', 'blog_slug_bn', 'blog_description_en', 'blog_description_bn', 'image', 'status', 'meta_title', 'meta_description', 'meta_keyword', 'created_at', 'updated_at'
    ];
}
