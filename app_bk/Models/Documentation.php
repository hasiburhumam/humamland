<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Documentation extends Model
{
    use HasFactory;
        protected $fillable = [
        'title', 'description', 'image',
    ];

    public function images()
    {
        return $this->hasMany(DocumentationImage::class);
    }

    public function files()
    {
        return $this->hasMany(DocumentationFile::class);
    }
}
