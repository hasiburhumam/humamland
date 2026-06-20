<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AccountPurpose;
use App\Models\AdminAccountPurpose;
use App\Models\AdminDebitCashbook;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;
class AccountPurposeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        try {
            $purpose_list = AdminAccountPurpose::orderBy('id', 'DESC')->get();
            return send_single_data('purpose_list', $purpose_list, true);
        } catch (\Throwable $th) {
            return send_ms($th->getMessage(), false);
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => [
                'required', 'max:100', 'min:3',
                Rule::unique('admin_account_purposes'),
            ],
        ]);

        try {
            $data['slug'] = Str::slug($data['title']);
            $account = AdminAccountPurpose::create($data);
            return send_single_data_with_message('account_id', $account->id, true, 'Successfully Added Account Purpose');
        } catch (\Throwable $th) {
            return send_ms($th->getMessage(), false);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {


        try {
            $purpose = AdminAccountPurpose::findOrFail($id);
            return send_single_data('purpose', $purpose, true);
        } catch (\Throwable $th) {
            return send_ms($th->getMessage(), false);
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $account_purpose = AdminAccountPurpose::findOrFail($id);
        $data = $request->validate([
            'title' => [
                'required', 'max:100', 'min:3',
                Rule::unique('admin_account_purposes')->ignore($id),
            ],
        ]);
        try {
            $data['slug'] = Str::slug($data['title']);
            $account_purpose->update($data);
            return send_ms('Successfully Updated Account Purpose', true);
        } catch (\Throwable $th) {
            return send_ms($th->getMessage(), false);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        try {
            AdminAccountPurpose::where('id', $id)->delete();
            return send_ms('Successfully Deleted Account Purpose', true);
        } catch (\Throwable $th) {
            return send_ms($th->getMessage(), false);
        }
    }



    public function purposeWiseDetails($purpose)
    {
        $purpose_details = AdminDebitCashbook::where('purpose', $purpose)->orderBy('id', 'desc')->get();
        $purpose_amount = AdminDebitCashbook::where('purpose', $purpose)->sum('amount');
        return response()->json([
            'success' => true,
            'purpose_details' => $purpose_details,
            'purpose_amount' => $purpose_amount,
        ]);
    }


    public function purposeWisePDF($slug)
    {
        $purpose = AdminAccountPurpose::where('slug', $slug)->first();
        $purpose_details = AdminDebitCashbook::where('purpose', $slug)->with('balance', 'createBy')->get();
        $amount = $purpose_details->sum('amount');
        return view('admin.invoice.purpose_details', compact('purpose_details', 'purpose', 'amount'));     
    }
}
