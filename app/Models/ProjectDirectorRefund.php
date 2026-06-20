<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectDirectorRefund extends Model
{
    use HasFactory;
    protected $table = "project_director_refunds";
    protected $fillable = [
        'id', 'project_director_id', 'balance_id', 'created_by_id', 'amount', 'trx_id', 'comment', 'created_at', 'updated_at'
    ];

    public function creator(){
        return $this->belongsTo(Admin::class,'created_by_id','id')->select('id','name');
    }

    public function balance(){
        return $this->belongsTo(AdminBalance::class)->select('id','name');
    }
}
