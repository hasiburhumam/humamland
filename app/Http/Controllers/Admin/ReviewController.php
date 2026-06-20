<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index()
    {
        try {
            $data_list = Review::orderBy('id','DESC')->get();
            return send_single_data('data_list',$data_list,true);
        } catch (\Throwable $th) {
            return send_ms($th->getMessage(),false);
        }
    }


    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'nullable',
            'video' => 'required',
        ]);

        try {
            Review::create($data);
            return send_ms("Successfully Added New Review", true);
        } catch (\Throwable $th) {
            return send_ms($th->getMessage(), false);
        }
    }


    public function edit($id)
    {
        try {
            $item = Review::findOrFail($id);
            return send_single_data('item', $item, true);
        } catch (\Throwable $th) {
            return send_ms($th->getMessage(), false);
        }
    }


    public function update(Request $request, $id)
    {
        $item = Review::findOrFail($id);
        $data = $request->validate([
            'title' => 'nullable',
            'video' => 'required',
        ]);

        $item->update($data);
        try {
            return send_ms("Successfully Updated Gallery", true);
        } catch (\Throwable $th) {
            return send_ms($th->getMessage(), false);
        }
    }
}
