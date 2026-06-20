<?php

namespace App\Services;

use App\Models\GeneralSetting;

/**
 * Class GeneralService
 * @package App\Services
 */
class GeneralService
{
    public function generalSetting(){
        return GeneralSetting::latest()->first();
    }
}
