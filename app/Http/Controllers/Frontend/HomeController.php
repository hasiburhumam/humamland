<?php

namespace App\Http\Controllers\Frontend;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\ContactForm;
use App\Models\Project;
use App\Services\Frontend\HomeService;

class HomeController extends Controller
{

    public function index()
    {
        try {
            $data['banners'] = (new HomeService())->banner();
            $data['aboutPage'] = (new HomeService())->aboutPage();
            $data['category'] = (new HomeService())->category();
            $data['project'] = (new HomeService())->projects();
            $data['galleries'] = (new HomeService())->galleries();
            $data['reviews'] = (new HomeService())->reviews();
            $data['managingTeam'] = (new HomeService())->managingTeam();
            $data['directorTeam'] = (new HomeService())->directorTeam();
            $data['last_project'] = (new HomeService())->lastProject();
            $data['component'] = 'home';
            return view('frontend.page.index', compact('data'));
        } catch (\Throwable $th) {
            $error = $th->getMessage();
            return view('error', compact('error'));
        }
    }


    public function about()
    {
        try {
            $data['aboutPage'] = (new HomeService())->aboutPage();
            $data['component'] = 'about';
            return view('frontend.page.about', compact('data'));
        } catch (\Throwable $th) {
            $error = $th->getMessage();
            return view('error', compact('error'));
        }
    }


    public function project_details(Request $request)
    {
        try {
            $id = $request->id;
            $data['projectDetails'] = (new HomeService())->projectDetails($id);
            $data['component'] = 'project_details';
            return view('frontend.page.project_details', compact('data'));
        } catch (\Throwable $th) {
            $error = $th->getMessage();
            return view('error', compact('error'));
        }
    }

    public function specialTeam()
    {
        $data['managingTeam'] = (new HomeService())->managingTeam();
        return view('frontend.page.team',compact('data'));
    }

    public function director()
    {
        $data['directorTeam'] = (new HomeService())->directorTeam();
        $data['project'] = (new HomeService())->projects();
        return view('frontend.page.director',compact('data'));
    }



    public function gallery()
    {
        $data['category'] = (new HomeService())->category();
        $data['project'] = (new HomeService())->projects();
        $data['reviews'] = (new HomeService())->reviews();
        $data['galleries'] = (new HomeService())->galleries();
        $data['gallery'] = (new HomeService())->galleries();
        return view('frontend.page.all-gallery',compact('data'));
    }


    public function project()
    {
        $data['category'] = (new HomeService())->category();
        $data['reviews'] = (new HomeService())->reviews();
        $data['project'] = (new HomeService())->projects();
        $data['galleries'] = (new HomeService())->galleries();
        return view('frontend.page.gallery',compact('data'));
    }


    public function directorAll($id)
    {
        $data['project'] = Project::with('project_director')->findOrFail($id);
        $data['category'] = (new HomeService())->category();
        $data['reviews'] = (new HomeService())->reviews();
        $data['directorTeam'] = (new HomeService())->directorTeam();
        return view('frontend.page.all-director',compact('data'));
    }



    public function contact()
    {
        $data['last_project'] = (new HomeService())->aboutPage();
        return view('frontend.page.contact', compact('data'));
    }

    public function contactFormSubmit(Request $request){
        $data = $request->validate([
            'name' => 'required|max:60',
            'phone' => 'required|min:11|max:11',
            'email' => 'required|max:90',
            'address' => 'nullable',
            'message' => 'required|max:500',
        ]);


        try {
            ContactForm::create($data);
            return redirect()->back()->with('message', 'Message Sent');
        } catch (\Throwable $th) {
            $error = $th->getMessage();
            return view('error',compact('error'));
        }
    }
    /* +++++++++++++++++++++++ end class ++++++++++++++++++++++++ */
}
