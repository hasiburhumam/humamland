<?php

namespace App\Services ;

use Exception;
use App\Models\GeneralSetting;


class SmsService{


   public static  $setting = '' ;

   public  function __construct() {

     self::$setting= GeneralSetting::latest()->first();

   }


    public   static function directorPaymentConfirmationMessage($director,$amount,$total_paid_amount,$payable_amount,$total_amount){

        $sms = 'Assalamualikum, '.$director->name .' you have paid '. number_format($amount).'/= as your Land Share to Apon Community. Your Total Paid Amount is ' . number_format($total_paid_amount). '/= & Your Due Amount is '. $payable_amount .'/= Thanks by https://aponcommunity.com';
        return self::smsApi($director->phone,$sms);
    }



    public   static function directorRefundConfirmationMessage($director,$amount,$payable_amount){

        $sms = 'Assalamualikum, '.$director->name .' you have refunded '. number_format($amount).'/=  from your director fund and  payable amount is '. $payable_amount .'/= Thanks for being with us '.  self::$setting->title ;
        return self::smsApi($director->phone,$sms);
    }



     



    public  static   function   smsApi($contacts,$sms){

    //     $curl = curl_init("url".$contacts."&messageContent=". urlencode($sms).'"');
    //     curl_setopt_array($curl, [
    //         CURLOPT_RETURNTRANSFER => true,
    //         CURLOPT_ENCODING => '', 
    //         CURLOPT_MAXREDIRS => 10,
    //         CURLOPT_TIMEOUT => 30,
    //         CURLOPT_FOLLOWLOCATION => true,
    //         CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    //         CURLOPT_CUSTOMREQUEST => 'GET',
    //     ]);
        
    //     $response = curl_exec($curl);
    //     if (curl_errno($curl)) {
    //         echo 'cURL error: ' . curl_error($curl);
    //     } else {
    //         // echo $response;
    //     }
    //     curl_close($curl);



    }








}
