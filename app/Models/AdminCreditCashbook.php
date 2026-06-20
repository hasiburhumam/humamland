<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use DateTimeInterface;

class AdminCreditCashbook extends Model
{
    use HasFactory;
    protected $table = 'admin_credit_cashbooks';
    protected $fillable = [
        'id', 'balance_id', 'create_by_id', 'purpose', 'date', 'amount', 'comments', 'is_income', 'status', 'created_at', 'updated_at'
    ];

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function balance()
    {
        return $this->belongsTo(AdminBalance::class)->select('id', 'name', 'amount');
    }

    public function createBy()
    {
        return $this->belongsTo(Admin::class)->select('id', 'name', 'phone');
    }
}
