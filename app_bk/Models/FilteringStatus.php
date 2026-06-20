<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FilteringStatus extends Model
{
    use HasFactory;
    protected $table = 'filtering_statuses';
    public $timestamps = false;
    protected $fillable = [
        'id', 'owner_id', 'status'
    ];
}
