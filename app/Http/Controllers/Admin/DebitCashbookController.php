<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\DebitCashbookRequest;
use App\Models\AdminDebitCashbook;
use App\Services\Admin\ExpenseService;
use Illuminate\Http\Request;

class DebitCashbookController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        return (new ExpenseService())->index($request);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    // In your DebitCashbookController.php
    public function store(Request $request)
    {
        $data = $request->validate([
            'balance_id' => 'required',
            'purpose' => 'required',
            'date' => 'required|date',
            'amount' => 'required|numeric|min:1',
            'comments' => 'nullable|max:150',
            'imageFile' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data['create_by_id'] = auth('admin')->id();
        $data['status'] = 'unlock';

        if ($request->hasFile('imageFile')) {
            $data['image'] = $request->file('imageFile')->store('images/admin/expense', 'public');
        }

        try {
            $result = (new ExpenseService())->storeDebit($data);
            return response()->json($result);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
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
        return (new ExpenseService())->show($id);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function updateDebitCashbooks(Request $request, $id)
    {
        $data = $request->validate([
            'balance_id' => 'required',
            'purpose' => 'required',
            'date' => 'required',
            'amount' => 'required|numeric',
            'comments' => 'required|max:150',
            'imageFile' => 'nullable',

        ]);
        $data['create_by_id'] = admin_id();
        $data['status'] = 'unlock';

        $debit = AdminDebitCashbook::where('id', $id)->firstOrFail();
        if ($request->hasFile('imageFile')) {
            if ($debit->image) {
                unlink(public_path('storage/' . $debit->image));
            }

            $data['image'] = $request->file('imageFile')->store('images/admin/expense', 'public');
        }
        return (new ExpenseService())->updateDebitCashbooks($data, $id);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
