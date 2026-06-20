<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Portfolio extends Model
{
    use HasFactory;
    protected $table = "portfolios";
    protected $fillable = [
        'id', 'title', 'title_bn', 'description', 'description_bn', 'feature', 'feature_bn', 'url', 'image', 'image_position', 'status', 'created_at', 'updated_at'
    ];
}
