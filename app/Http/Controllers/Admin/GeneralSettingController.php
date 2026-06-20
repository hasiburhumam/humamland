<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\GeneralSetting;
use App\Services\GeneralService;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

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

    /* ++++++++++++++++++++++++++ Update General Information ++++++++++++++++++++++++++ */
    public function updateGeneralInformation(Request $request, $id)
    {
        $general_settings = GeneralSetting::where('id', $id)->firstOrFail();
        $data = $request->validate([
            'title' => 'required',
            'contact_number' => 'required',
            'contact_email' => 'required',
            'office_time' => 'nullable',
            'website_link' => 'nullable',
            'contact_address' => 'nullable',
            'facebook_url' => 'nullable',
            'instagram_url' => 'nullable',
            'linkedin_url' => 'nullable',
            'video_url' => 'nullable',
            'youtube_url' => 'nullable',
            'twitter_url' => 'nullable',
            'google_map' => 'nullable',
            'about_us' => 'nullable',
            'completed_projects' => 'nullable',
            'on_going_projects' => 'nullable',
            'upcoming_projects' => 'nullable',
            'units_hand_overed' => 'nullable',
        ]);

        DB::beginTransaction();
        try {
            $general_settings->update($data);
            DB::commit();
            return send_ms('Successfully Updated General Information', true);
        } catch (\Throwable $th) {
            DB::rollBack();
            return send_ms($th->getMessage(), false);
        }
    }

    /* ++++++++++++++++++++++++++ file Upload ++++++++++++++++++++++++++ */
    public function fileUpload(Request $request, $id){
        try {
           $general_settings = GeneralSetting::where('id',$id)->firstOrFail();
            if ($request->hasFile('logo')) {
                // Check if the file exists
                if (Storage::disk('public')->exists($general_settings->logo)) {
                    // Delete the existing file
                    Storage::disk('public')->delete($general_settings->logo);
                }
                $path = $request->file('logo')->store('images/general-settings/logo', 'public');
                $general_settings->logo = $path;
            }
            
            if ($request->hasFile('fav_icon')) {
                // Check if the file exists
                if (Storage::disk('public')->exists($general_settings->fav_icon)) {
                    // Delete the existing file
                    Storage::disk('public')->delete($general_settings->fav_icon);
                }
                $path = $request->file('fav_icon')->store('images/general-settings/fav_icon', 'public');
                $general_settings->fav_icon = $path;
            }
            $general_settings->save();
            return send_ms("Successfully Upload new file", true);

        } catch (\Throwable $th) {
            return send_ms($th->getMessage(), false);
        }
    }

    
}
