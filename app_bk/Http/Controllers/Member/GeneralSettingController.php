<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Services\GeneralService;
use Illuminate\Http\Request;

class GeneralSettingController extends Controller
{
    /* ++++++++++++++++++++++++++ General Settings View ++++++++++++++++++++++++++ */
    public function index()
    {
        try {
            $general_settings = (new GeneralService())->generalSetting();
            return send_single_data('general_settings', $general_settings, true);
        } catch (\Throwable $th) {
            return send_ms($th->getMessage(), false);
        }
    }
}
