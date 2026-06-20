<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DocumentationImage extends Model
{
    use HasFactory;
        protected $table = 'documentation_images';


    protected $fillable = [
        'documentation_id',
        'image',

    ];


    public function documentation()
    {
        return $this->belongsTo(Documentation::class);
    }
}
