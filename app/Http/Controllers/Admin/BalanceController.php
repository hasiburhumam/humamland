<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminBalance;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BalanceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        try {
            $balance_list = AdminBalance::select('id', 'name', 'amount')->orderBy('id', 'DESC')->get();
            return send_single_data('balance_list', $balance_list, true);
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
            'name' => [
                'required', 'max:100', 'min:3',
                Rule::unique('admin_balances'),
            ],
        ]);
        try {
            AdminBalance::create($data);
            return send_ms('Successfully Added New Balance', true);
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
            $balance = AdminBalance::findOrFail($id);
            return send_single_data('balance', $balance, true);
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
        $data = $request->validate([
            'name' => [
                'required', 'max:100', 'min:3',
                Rule::unique('admin_balances')->ignore($id),
            ],
        ]);

        try {
            $balance = AdminBalance::where('id', $id)->firstOrFail();
            $balance->update($data);
            return send_ms('Successfully Updated Balance', true);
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
    // public function destroy($id)
    // {
    //     try {
    //         AdminBalance::where('id', $id)->delete();
    //         return send_ms('Successfully Deleted Balance', true);
    //     } catch (\Throwable $th) {
    //         return send_ms($th->getMessage(), false);
    //     }
    // }
}
