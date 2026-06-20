<?php

namespace App\Http\Controllers\Admin;

use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class PageController extends Controller
{
    public function index(){
        try {
            $data_list = Page::where('name', 'about')->get();
            return send_single_data('data_list',$data_list,true);
        } catch (\Throwable $th) {
            return send_ms($th->getMessage(),false);
        }
    }

    public function edit($id){
        try {
            $data = Page::findOrFail($id);
            return send_single_data('data',$data,true);
        } catch (\Throwable $th) {
            return send_ms($th->getMessage(),false);
        }
    }

    public function update(Request $request,$id){
        $item = Page::findOrFail($id);
        $data = $request->validate([
            'title' => 'required',
            'description' => 'required',
        ]);

        DB::beginTransaction();
        try {
            if ($request->hasFile('imageFile')) {
                // Check if the file exists
                if (Storage::disk('public')->exists($item->image)) {
                    // Delete the existing file
                    Storage::disk('public')->delete($item->image);
                }
                $path = $request->file('imageFile')->store('images/admin/page', 'public');
                $data['image'] = $path;
            }
            $item->update($data);
            DB::commit();
            return send_ms("Successfully Updated Page", true);
        } catch (\Throwable $th) {
            DB::rollBack();
            return send_ms($th->getMessage(), false);
        }
    }
}
