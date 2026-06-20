<?php

namespace App\Http\Controllers\Admin;

use App\Models\TeamMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class TeamMemberController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        try {
            $item_list = TeamMember::orderBy('id', 'DESC')->get();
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
            'name' => 'required',
            'phone'  => 'required|min:11|max:11|unique:team_members,phone',
            'email'  => 'required|max:100|unique:team_members,email',
            'designation'  => 'required',
            'address'  => 'required',
        ]);

        DB::beginTransaction();
        try {
            if ($request->hasFile('imageFile')) {
                $path = $request->file('imageFile')->store('images/admin/team-member', 'public');
                $data['image'] = $path;
            }
            TeamMember::create($data);
            DB::commit();
            return send_ms("Successfully Added New Team Member", true);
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
            $item = TeamMember::findOrFail($id);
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
        $item = TeamMember::findOrFail($id);
        $data = $request->validate([
            'name' => 'required',
            'phone'  => 'required|min:11|max:11|unique:team_members,phone,'.$id,
            'email'  => 'required|max:100|unique:team_members,email,'.$id,
            'designation'  => 'required',
            'address'  => 'required',
        ]);

        DB::beginTransaction();
        try {
            if ($request->hasFile('imageFile')) {
                // Check if the file exists
                if (Storage::disk('public')->exists($item->image)) {
                    // Delete the existing file
                    Storage::disk('public')->delete($item->image);
                }
                $path = $request->file('imageFile')->store('images/admin/team-member', 'public');
                $data['image'] = $path;
            }
            $item->update($data);
            DB::commit();
            return send_ms("Successfully Updated Team member", true);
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
            $item = TeamMember::findOrFail($id);
            $item->status = $item->status == 'active' ? 'inactive' : 'active';
            $item->save();
            $message = 'Successfully '.$item->status.' Director';
            return send_ms($message, true);
        } catch (\Throwable $th) {
            return send_ms($th->getMessage(), false);
        }
    }
}
