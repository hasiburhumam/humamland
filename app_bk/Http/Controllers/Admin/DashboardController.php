<?php

namespace App\Http\Controllers\Admin;

use App\Models\ContactForm;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\Admin\DashboardService;

class DashboardController extends Controller
{
    /* +++++++++++++++++++++ Report +++++++++++++++++++++ */
    public function report(Request $request)
    {
        return (new DashboardService())->report($request);
    }

    /* +++++++++++++++++++++ Report +++++++++++++++++++++ */ 
    // 
    public function feedbackReport()
    {
        return (new DashboardService())->feedbackReport();
    }

    /* +++++++++++++++++++++ income list +++++++++++++++++++++ */
    public function incomeList(Request $request)
    {
        return (new DashboardService())->incomeList($request);
    }

    /* +++++++++++++++++++++ expense list +++++++++++++++++++++ */
    public function expenseList(Request $request)
    {
        return (new DashboardService())->expenseList($request);
    }

    /* +++++++++++++++++++++ filter list +++++++++++++++++++++ */
    public function filterList()
    {
        return (new DashboardService())->filterList();
    }

    /* +++++++++++++++++++++ filter status +++++++++++++++++++++ */
    public function filterStatus()
    {
        return (new DashboardService())->filterStatus();
    }

    /* +++++++++++++++++++++ set filter status +++++++++++++++++++++ */
    public function setFilterStatus(Request $request)
    {
        return (new DashboardService())->setFilterStatus($request);
    }

    public function projectInformation()
    {
        return (new DashboardService())->projectInformation();
    }


    public function message()
    {
        $messages = ContactForm::orderBy('id', 'desc')->get();
        return response()->json([
            'status' => true,
            'messages' => $messages,
        ]);
    }
}
