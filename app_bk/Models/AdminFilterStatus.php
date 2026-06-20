<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdminFilterStatus extends Model
{
    use HasFactory;
    protected $table = 'admin_filter_statuses';
    public $timestamps = false;
    protected $fillable = [
        'id', 'admin_id', 'status'
    ];
}
