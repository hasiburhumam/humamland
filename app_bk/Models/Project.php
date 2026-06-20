<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;
    protected $table = "projects";
    protected $fillable = [
        'id', 'category_id' ,'name', 'start_date', 'share_qty', 'deadline_date', 'image', 'description', 'status', 'show', 'created_at', 'updated_at'
    ];

    public function project_director(){
        return $this->hasMany('App\Models\ProjectDirector', 'project_id');
    }

    
}
