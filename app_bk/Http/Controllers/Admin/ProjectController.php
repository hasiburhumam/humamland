<?php

namespace App\Http\Controllers\Admin;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\ProjectDirector;
use Illuminate\Support\Facades\Storage;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        try {
            $item_list = Project::orderBy('id', 'DESC')->get();
            foreach($item_list as $list){
                $list->{'sold_share'} = ProjectDirector::where('project_id', $list->id)->sum('share_qty');
                $list->{'unsold_share'} = $list->share_qty - ProjectDirector::where('project_id', $list->id)->sum('share_qty');
            }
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
            'category_id' => 'required',
            'name' => 'required',
            'start_date' => 'nullable',
            'deadline_date'  => 'nullable',
            'description' => 'required',
            'share_qty' => 'required'
        ]);

        try {
            if ($request->hasFile('imageFile')) {
                $path = $request->file('imageFile')->store('images/admin/project', 'public');
                $data['image'] = $path;
            }
            Project::create($data);
            return send_ms("Successfully Added New Project", true);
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
            $item = Project::findOrFail($id);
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
        $item = Project::findOrFail($id);
        $data = $request->validate([
            'category_id' => 'required',
            'name' => 'required',
            'start_date' => 'nullable',
            'share_qty' => 'required',
            'deadline_date'  => 'nullable',
            'description' => 'required',
            'show' => 'required',
        ]);

        DB::beginTransaction();
        try {
            if ($request->hasFile('imageFile')) {
                // Check if the file exists
                if (Storage::disk('public')->exists($item->image)) {
                    // Delete the existing file
                    Storage::disk('public')->delete($item->image);
                }
                $path = $request->file('imageFile')->store('images/admin/project', 'public');
                $data['image'] = $path;
            }
            $item->update($data);
            DB::commit();
            return send_ms("Successfully Updated Project", true);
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
            $item = Project::findOrFail($id);
            if($item->show == 'on'){
                $item->show = 'off';
            }
            else{
                $item->show = 'on';
            }
            $item->save();
            return send_ms('Successfully change status in Item!', true);
        } catch (\Throwable $th) {
            return send_ms($th->getMessage(), false);
        }
    }


    


}
