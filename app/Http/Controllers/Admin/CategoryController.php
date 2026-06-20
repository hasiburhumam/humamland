<?php

namespace App\Http\Controllers\Admin;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Http\Controllers\Controller;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        try {
            $data_list = Category::where('status',1)->orderBy('id','DESC')->get();
            return send_single_data('data_list',$data_list,true);
        } catch (\Throwable $th) {
            return send_ms($th->getMessage(),false);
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
            'name' => 'required', Rule::unique('categories')
        ]);
        try {
            Category::create($data);
            return send_ms('Successfully Added New Category',true);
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
            $data = Category::where('status',1)->where('id',$id)->firstOrFail();
            return send_ms('data',$data,true);
        } catch (\Throwable $th) {
            return send_ms($th->getMessage(),false);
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
        $category = Category::where('status',1)->where('id',$id)->firstOrFail();
        $data = $request->validate([
            'name' => 'required', Rule::unique('categories')->ignore($id)
        ]);
        try {
            $category->update($data);
            return send_ms('Successfully Updated Category',true);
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
            $data = Category::where('status',1)->where('id',$id)->firstOrFail();
            $data->status = 0;
            $data->save();
            return send_ms('data',$data,true);
        } catch (\Throwable $th) {
            return send_ms($th->getMessage(),false);
        }
    }
}
