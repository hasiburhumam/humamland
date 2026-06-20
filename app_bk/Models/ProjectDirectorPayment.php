<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use DateTimeInterface;

class ProjectDirectorPayment extends Model
{
    use HasFactory;
    protected $table = "project_director_payments";
    protected $fillable = [
        'id', 'project_director_id', 'balance_id', 'created_by_id', 'amount', 'trx_id', 'comment', 'created_at', 'updated_at'
    ];

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function creator(){
        return $this->belongsTo(Admin::class,'created_by_id','id')->select('id','name');
    }

    public function balance(){
        return $this->belongsTo(AdminBalance::class)->select('id','name');
    }


    public function projectDirector(){
        return $this->belongsTo(ProjectDirector::class,'project_director_id','id')->select('id','name','project_id','total_paid_amount','total_amount');
    }
}
