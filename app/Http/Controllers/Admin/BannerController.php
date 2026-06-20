<?php

namespace App\Http\Controllers\Admin;

use App\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class BannerController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        try {
            $item_list = Banner::orderBy('id', 'DESC')->get();
            return send_single_data('item_list', $item_list, true);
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
            'title' => 'nullable',
            'title_bn' => 'nullable',
            'sub_title'  => 'nullable',
            'sub_title_bn' => 'nullable',
            'description' => 'nullable',
            'description_bn' => 'nullable',
        ]);

        DB::beginTransaction();
        try {
            if ($request->hasFile('imageFile')) {
                $path = $request->file('imageFile')->store('images/admin/banner', 'public');
                $data['image'] = $path;
            }
            Banner::query()->create($data);
            DB::commit();
            return send_ms("Successfully Added New Banner", true);
        } catch (\Throwable $th) {
            DB::rollBack();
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
            $item = Banner::findOrFail($id);
            return send_single_data('item', $item, true);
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
        $item = Banner::findOrFail($id);
        $data = $request->validate([
            'title' => 'nullable',
            'title_bn' => 'nullable',
            'sub_title'  => 'nullable',
            'sub_title_bn' => 'nullable',
            'description' => 'nullable',
            'description_bn' => 'nullable',
        ]);

        DB::beginTransaction();
        try {
            if ($request->hasFile('imageFile')) {
                // Check if the file exists
                if (Storage::disk('public')->exists($item->image)) {
                    // Delete the existing file
                    Storage::disk('public')->delete($item->image);
                }
                $path = $request->file('imageFile')->store('images/admin/banner', 'public');
                $data['image'] = $path;
            }
            $item->update($data);
            DB::commit();
            return send_ms("Successfully Updated Banner", true);
        } catch (\Throwable $th) {
            DB::rollBack();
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
            $item = Banner::findOrFail($id);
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
}
