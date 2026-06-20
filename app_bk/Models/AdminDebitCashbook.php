<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Model;

class AdminDebitCashbook extends Model
{
    use HasFactory;
    protected $table = 'admin_debit_cashbooks';
    protected $fillable = [
        'id', 'image', 'balance_id', 'create_by_id', 'purpose', 'date', 'amount', 'comments', 'is_expense', 'status', 'created_at', 'updated_at'
    ];


    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function project()
    {
        return $this->belongsTo(Project::class,'purpose','id');
    }

    public function balance()
    {
        return $this->belongsTo(AdminBalance::class, 'balance_id', 'id')->select('id', 'name', 'amount');
    }

    public function createBy()
    {
        return $this->belongsTo(Admin::class, 'create_by_id', 'id')->select('id', 'name', 'phone');
    }
}
