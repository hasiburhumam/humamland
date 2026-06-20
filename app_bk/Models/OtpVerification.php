<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OtpVerification extends Model
{
    protected $table = 'otp_verifications';
    protected $fillable = [
        'id', 'mobile_no', 'code', 'created_at', 'expired_at', 'updated_at'
    ];
}
