<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\AdminDebitCashbook;
use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\ProjectDirector;
use App\Models\ProjectDirectorPayment;

class DashboardController extends Controller
{
    public function projectInformation()
    {
        $phone = session()->get('member')['phone'];

        try {
            $projects = [];
            $projects['total_share'] = ProjectDirector::where('phone', $phone)->sum('share_qty');
            $projects['projectPayment'] = ProjectDirector::with(['project', 'projectPayment'])->where('phone', $phone)->get();
            return send_single_data('all_projects', $projects, true);
        } catch (\Throwable $th) {
            return send_ms($th->getMessage(), false);
        }
    }
    public function projectCost()
    {
        $phone = session()->get('member')['phone'];
        $directorProjects = ProjectDirector::with(['project', 'projectPayment'])->where('phone', $phone)->get();

        $projects = [];

        foreach ($directorProjects as $value) {
            $project_id = $value->project->id;

            try {
                $projects[] = [
                    'project_id'    => $project_id,
                    'project_name'  => $value->project->name ?? '',
                    'total_amount'  => AdminDebitCashbook::where('purpose', $project_id)->sum('amount'),
                    'expense_list'  => AdminDebitCashbook::with(['project', 'balance', 'createBy'])
                        ->where('purpose', $project_id)
                        ->get(),
                ];
            } catch (\Throwable $th) {
                return send_ms($th->getMessage(), false);
            }
        }

        return send_single_data('project_cost', $projects, true);
    }

    public function projectDetails($id)
    {
        $phone = session()->get('member')['phone'];

        try {
            $projects = [];
            $projects['projectPayment'] = ProjectDirector::with(['project', 'projectPayment'])->where('phone', $phone)->where('id', $id)->get();
            return send_single_data('all_projects', $projects, true);
        } catch (\Throwable $th) {
            return send_ms($th->getMessage(), false);
        }
    }
}
