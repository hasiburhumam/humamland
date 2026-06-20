<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use NumberFormatter;

class ProjectDirector extends Authenticatable
{
    use HasFactory;
    use Notifiable;
    // protected $guard = ['member','admin'];
    protected $table = 'project_directors';
    protected $fillable = [
        'id',
        'project_id',
        'name',
        'phone',
        'designation',
        'email',
        'password',
        'address',
        'image',
        'share_value',
        'share_qty',
        'total_amount',
        'total_paid_amount',
        'total_refund_amount',
        'status',
        'created_at',
        'updated_at'
    ];

    public function project()
    {
        return $this->belongsTo(Project::class, 'project_id', 'id');
    }

    public function projectPayment()
    {
        return $this->hasMany(ProjectDirectorPayment::class, 'project_director_id');
    }


    function formatBangladeshiNumber($number)
    {
        $formatter = new NumberFormatter('bn_BD', NumberFormatter::DECIMAL);
        return $formatter->format($number);
    }




    // *************** Bulk SMS For director and members ***************//
    public static function sendMessageToDirector($directors, $message)
    {
        $contacts = '';
        foreach ($directors as  $key => $director) {
            $contacts .= '88' . $director->phone . ',';
        }
        return self::smsApi($contacts, $message);
    }

    public static function smsApi($contacts, $sms)
    {


        $curl = curl_init("http://103.53.84.15:8746/sendtext?apikey=&secretkey=0f79553a&callerID=8801841&toUser=" . $contacts . "&messageContent=" . urlencode($sms) . '');
        curl_setopt_array($curl, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '', // Allow gzip/deflate encoding
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'GET',
        ]);

        $response = curl_exec($curl);
        // Check for cURL errors
        if (curl_errno($curl)) {
            echo 'cURL error: ' . curl_error($curl);
        } else {
            // echo $response;
        }
        curl_close($curl);
    }
}
