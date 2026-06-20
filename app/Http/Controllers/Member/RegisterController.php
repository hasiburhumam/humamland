<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class RegisterController extends Controller
{
    public function register(Request $request){
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:members,email',
            'password' => 'required|string|min:8',
            'images' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $member = new Member();
        $member->name = $request->name;
        $member->email = $request->email;
        $member->password = Hash::make($request->password);
        $member->status = 1;
        $member->last_login_time = Carbon::now();

        if ($request->hasFile('images')) {
            $path = $request->file('images')->store('images/member','public');
        }

        $member->image = $path;

        $member->save();

        Auth::guard('member')->login($member);
        Session::put('member', $member);

        return response()->json([
            'status' => true,
            'member' => $member->id,
            'token' => Hash::make($request->password),
            'message' => 'Registration successful'
        ]);

    }
}
