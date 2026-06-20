<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    public function index()
    {
        try {
            $data_list = Gallery::orderBy('id','DESC')->get();
            return send_single_data('data_list',$data_list,true);
        } catch (\Throwable $th) {
            return send_ms($th->getMessage(),false);
        }
    }


    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'nullable',
        ]);

        try {
            if ($request->hasFile('imageFile')) {
                $path = $request->file('imageFile')->store('images/admin/gallery', 'public');
                $data['image'] = $path;
            }
            Gallery::create($data);
            return send_ms("Successfully Added New Gallery", true);
        } catch (\Throwable $th) {
            return send_ms($th->getMessage(), false);
        }
    }


    public function edit($id)
    {
        try {
            $item = Gallery::findOrFail($id);
            return send_single_data('item', $item, true);
        } catch (\Throwable $th) {
            return send_ms($th->getMessage(), false);
        }
    }


    public function update(Request $request, $id)
    {
        $item = Gallery::findOrFail($id);
        $data = $request->validate([
            'title' => 'nullable',
        ]);

        try {
            if ($request->hasFile('imageFile')) {
                // Check if the file exists
                if (Storage::disk('public')->exists($item->image)) {
                    // Delete the existing file
                    Storage::disk('public')->delete($item->image);
                }
                $path = $request->file('imageFile')->store('images/admin/gallery', 'public');
                $data['image'] = $path;
            }
            $item->update($data);
            return send_ms("Successfully Updated Gallery", true);
        } catch (\Throwable $th) {
            return send_ms($th->getMessage(), false);
        }
    }

}
