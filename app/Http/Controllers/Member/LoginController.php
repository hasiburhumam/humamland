<?php

namespace App\Http\Controllers\Member;

use Exception;
use Carbon\Carbon;
use App\Models\Member;
use Illuminate\Http\Request;
use App\Models\OtpVerification;
use App\Http\Controllers\Controller;
use App\Models\ProjectDirector;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;

class LoginController extends Controller
{
    public function login(Request $request)
    {
        $validatedData = $request->validate([
            'phone' => 'required ',
            'password' => 'required',
        ]);

        $credential = ['phone' => $request->phone, 'password' => $request->password, 'status' => 1];

        if (Auth::guard('member')->attempt($credential)) {

            Session::put('member', Auth::guard('member')->user());
            $member = Auth::guard('member')->user();

            return response()->json([
                'status' => true,
                'member' => $member->id,
                'token' => Hash::make($request->password),
                'message' => 'Login successfully'
            ]);
        } else {

            return response()->json([
                'status' => false,
                'message' => 'sorry ! invalid login information '
            ]);
        }
    }
    // public function login(Request $request)
    // {
    //     $validatedData = $request->validate([
    //         'email' => 'required ',
    //         'password' => 'required',
    //     ]);

    //     $member = Member::where('email', $request->email)->where('status', 1)->first();

    //     if ($member && Hash::check($request->password, $member->password)) {
    //         Auth::guard('member')->login($member);


    //         return response()->json([
    //             'status' => true,
    //             'member' => $member->id,
    //             'token' => Hash::make($request->password),
    //             'message' => 'Login successfully'
    //         ]);
    //     } else {

    //         return response()->json([
    //             'status' => false,
    //             'message' => 'sorry ! invalid login information '
    //         ]);
    //     }
    // }

    public function member()
    {
        $member = session()->get('member');
        if ($member) {
            return response()->json([
                'status' => 'SUCCESS',
                'member' => $member
            ]);
        }
    }

    public function logout()
    {
        $member = Auth::guard('member')->user();
        Auth::guard('member')->logout();
        session()->forget('member');
        return response()->json([
            'status' => true,
            'message' => 'Logout successfully'
        ]);
    }

    public function checkAuthMember()
    {

        if (Auth::guard('member')->user()) {
            $member = ProjectDirector::where('id', Auth::guard('member')->user()->id)->first();
            $token = Hash::make(rand(11111, 99999) . 'member-' . $member->id);
            return response()->json([
                'status' => 'AUTHORIZED',
                'message' => 'you are login now',
                'member' => $member->id,
                'token' => $token,
            ]);
        } else {
            return response()->json([
                'status' => 'UNAUTHORIZED',
                'message' => 'you are not login',
            ]);
        }
    }

    public function checkAuthenticate()
    {

        if (Auth::guard('member')->user()) {
            return response()->json([
                'status' => 'AUTHORIZED',
                'message' => 'you are login',
            ]);
        } else {
            return response()->json([
                'status' => 'UNAUTHORIZED',
                'message' => 'you are not login',
            ]);
        }
    }
}
