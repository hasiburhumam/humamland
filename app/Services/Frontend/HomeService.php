<?php

namespace App\Services\Frontend;

use App\Models\Project;
use App\Models\GeneralSetting;
use App\Models\ProjectDirector;
use Illuminate\Support\Facades\DB;

/**
 * Class HomeService
 * @package App\Services
 */
class HomeService
{
    public function generalSettings()
    {
        return GeneralSetting::latest()->first();
    }

    public function banner()
    {
        return DB::table('banners')->orderBy('id','DESC')->get();
    }

    public function videos()
    {
        return DB::table('video_tutorials')->where('type','frontend')->orderBy('id', 'DESC')->get();
    }

    public function aboutPage(){
        return DB::table('pages')->where('name','about')->first();
    }

    public function projectDetails($id){
        return Project::findOrFail($id);
    }

    public function category(){
        return DB::table('categories')->where('status',1)->orderBy('id','DESC')->get();
    }

    public function projects(){
        // return DB::table('projects')->with('project_director:id,name')->orderBy('id', 'DESC')->get();
        return Project::with('project_director')->orderBy('id', 'DESC')->where('show', 'on')->get();
    }


    public function galleries(){
        return DB::table('galleries')->orderBy('id', 'DESC')->get();
    }

    public function reviews(){
        return DB::table('reviews')->orderBy('id', 'DESC')->get();
    }

    public function managingTeam(){
        return DB::table('team_members')->where('status','active')->orderBy('id', 'DESC')->get();
    }

    public function directorTeam(){
        return ProjectDirector::with("project:id,name")->where('status','active')->orderBy('id', 'DESC')->get();
    }



    public function bannerKeyPoint()
    {
        return DB::table('banner_key_points')->orderBy('id', 'ASC')->get();
    }

    public function lastProject(){
        return Project::latest()->first();
    }
}
