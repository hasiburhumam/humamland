<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\VideoTutorial;
use Illuminate\Validation\Rule;
use App\Http\Controllers\Controller;

class VideoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        try {
            $item_list = VideoTutorial::orderBy('id', 'DESC')->get();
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
            'title' => ['required', Rule::unique('video_tutorials'),],
            'title_bn' => ['required', Rule::unique('video_tutorials'),],
            'link' => 'required',
            'type' => 'required',
        ]);

        $data['slug'] = Str::slug($data['title']);

        try {
            VideoTutorial::query()->create($data);
            return send_ms("Successfully Added New Tutorials", true);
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
        $item = VideoTutorial::findOrFail($id);
        $data = $request->validate([
            'title' => ['required', Rule::unique('video_tutorials')->ignore($id),],
            'title_bn' => ['required', Rule::unique('video_tutorials')->ignore($id),],
            'link' => 'required',
            'type' => 'required',
        ]);
        try {
            $item->update($data);
            return send_ms("Successfully Updated Tutorials", true);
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
            VideoTutorial::where('id', $id)->delete();;
            return send_ms('Successfully Deleted Item!', true);
        } catch (\Throwable $th) {
            return send_ms($th->getMessage(), false);
        }
    }
}
