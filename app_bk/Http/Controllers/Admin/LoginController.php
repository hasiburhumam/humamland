<?php

namespace App\Http\Controllers\Admin;

use Exception;
use Carbon\Carbon;
use App\Models\Admin;
use Illuminate\Http\Request;
use App\Models\OtpVerification;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;

class LoginController extends Controller
{
    public function login(Request $request)
    {
        $validatedData = $request->validate([
            'email' => 'required ',
            'password' => 'required',
        ]);
        $credential = ['email' => $request->email, 'password' => $request->password, 'status' => 1];

        if (Auth::guard('admin')->attempt($credential)) {

            Session::put('admin', Auth::guard('admin')->user());
            $admin = Auth::guard('admin')->user();
            $admin->last_login_time = Carbon::now();
            $admin->save();

            return response()->json([
                'status' => true,
                'admin' => $admin->id,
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


    public function addAdmin(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:admins,email',
            'password' => 'required|string|min:8',
            'imageFile' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        try {
            $admin = new Admin();
            $admin->name = $request->name;
            $admin->email = $request->email;
            $admin->password = Hash::make($request->password);
            $admin->status = 1;

            // Save image if provided
            if ($request->hasFile('imageFile')) {
                $path = $request->file('imageFile')->store('images/admin/allAdmin', 'public');
                $admin->image = $path;
            }

            $admin->save();

            return response()->json([
                'status' => true,
                'message' => 'Admin added successfully',
                'admin_id' => $admin->id,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Something went wrong',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function updateAdmin($id, Request $request)
    {
        try {
            $admin = Admin::findOrFail($id);

            $validatedData = $request->validate([
                'name' => 'nullable|string|max:255',
                'email' => 'nullable|email',
                'password' => 'nullable|string|min:8',
                'imageFile' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            ]);

            if ($request->hasFile('imageFile')) {
                if ($admin->image && Storage::disk('public')->exists($admin->image)) {
                    unlink(public_path('storage/'.$admin->image));
                }

                $path = $request->file('imageFile')->store('images/admin/allAdmin', 'public');
            }

            $admin->update([
                'name' => $request->name,
                'email' => $request->email,
                'password' => $admin->password ?? Hash::make($request->password),
                'image' => $path ?? $admin->image,
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Admin updated successfully',
                'admin_id' => $admin->id,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Something went wrong',
                'error' => $e->getMessage(),
            ], 500);
        }
    }



    public function show($id)
    {
        try {
            $item = Admin::findOrFail($id);
            return send_single_data('item', $item, true);
        } catch (\Throwable $th) {
            return send_ms($th->getMessage(), false);
        }
    }


    public function allAdmin()
    {
        try {
            $item_list = Admin::orderBy('id', 'desc')
                ->get();
            return send_single_data('item_list', $item_list, true);
        } catch (\Throwable $th) {
            return send_ms($th->getMessage(), false);
        }
    }

    public function destroy($id)
    {
        try {
            $item = Admin::findOrFail($id);
            if (Storage::disk('public')->exists($item->image)) {
                // Delete the existing file
                Storage::disk('public')->delete($item->image);
            }
            $item->delete();
            return send_ms('Successfully Deleted Item!', true);
        } catch (\Throwable $th) {
            return send_ms($th->getMessage(), false);
        }
    }



    public function otpVerification(Request $request)
    {

        $validatedData = $request->validate([
            'code' => 'required:digits:4'
        ]);

        //  return $request->all();
        $otp = OtpVerification::where('mobile_no', session('admin')['phone'])->latest()->first();
        $to_time = strtotime(Carbon::now()->format('Y-m-d g:i:s'));
        $from_time = strtotime(Carbon::parse($otp->created_at)->format('Y-m-d g:i:s'));
        $expire_time = round(abs($to_time - $from_time) / 60, 2);

        if (Hash::check($request->code, $otp->code)) {
            if ($expire_time > 5) {
                return response()->json([
                    'status' => 'EXPIRED',
                    'message' => 'Code Time Expired',
                ]);
            } else {
                return response()->json([
                    'status' => "OK",
                    'message' => 'verified successfully',
                ]);
            }
        } else {
            return response()->json([
                'status' => 'FAILED',
                'message' => " Code isn't matching ",
            ]);
        }
    }


    public function admin()
    {
        $admin = session()->get('admin');
        if ($admin) {
            return response()->json([
                'status' => 'SUCCESS',
                'admin' => $admin
            ]);
        }
    }

    public function logout()
    {
        $admin = Auth::guard('admin')->user();
        $admin->last_logout_time = Carbon::now();
        $admin->save();
        Auth::guard('admin')->logout();
        session()->forget('admin');
        return response()->json([
            'status' => true,
            'message' => 'Logout successfully'
        ]);
    }

    public function checkAuthAdmin()
    {

        if (Auth::guard('admin')->user()) {
            $admin = Admin::where('id', Auth::guard('admin')->user()->id)->first();
            $token = Hash::make(rand(11111, 99999) . 'admin-' . $admin->id);
            return response()->json([
                'status' => 'AUTHORIZED',
                'message' => 'you are login now',
                'admin' => $admin->id,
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

        if (Auth::guard('admin')->user()) {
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
