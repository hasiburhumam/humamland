<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DocumentationFile extends Model
{
    use HasFactory;

        protected $table = 'documentation_files';

        protected $fillable = [
        'documentation_id',
        'name',
    ];


    public function documentation()
    {
        return $this->belongsTo(Documentation::class, 'documentation_id');
    }
}
