<?php

namespace App\Services\Admin;

use Carbon\Carbon;
use App\Models\Sale;
use App\Models\Customer;
use App\Models\Merchant;
use App\Models\Supplier;
use App\Models\DebitCashbook;
use App\Models\CreditCashbook;
use App\Models\FilteringStatus;
use App\Models\AdminFilterStatus;
use App\Models\AdminDebitCashbook;
use Illuminate\Support\Facades\DB;
use App\Models\AdminCreditCashbook;
use App\Models\ContactForm;
use App\Models\Project;
use App\Models\ProjectDirector;
use App\Models\ProjectDirectorPayment;

/**
 * Class DashboardService
 * @package App\Services
 */
class DashboardService
{
    // property
    protected $start_date;
    protected $end_date;

    // define date
    protected function defineDate($data)
    {

        $start_date = Carbon::now()->format('Y-m-d');
        $end_date = "";
        if ($data->static_date != 'custom_date') {
            switch ($data->static_date) {
                case 'today':
                    $end_date = Carbon::now()->format('Y-m-d');
                    break;

                case 'yesterday':
                    $end_date = Carbon::now()->subDays(1)->format('Y-m-d');
                    break;

                case 'last_7_days':
                    $end_date = Carbon::now()->subDays(7)->format('Y-m-d');
                    break;

                case 'last_30_days':
                    $end_date = Carbon::now()->subDays(30)->format('Y-m-d');
                    break;

                case 'last_90_days':
                    $end_date = Carbon::now()->subDays(90)->format('Y-m-d');
                    break;

                case 'last_180_days':
                    $end_date = Carbon::now()->subDays(180)->format('Y-m-d');
                    break;

                case 'last_1_years':
                    $end_date = Carbon::now()->subDays(180)->format('Y-m-d');
                    break;

                default:
                    $end_date = 'life_time';
                    break;
            }
        } else {
            $start_date = Carbon::parse($data->start_date)->format('Y-m-d');
            $end_date = Carbon::parse($data->end_date)->format('Y-m-d');
        }

        $this->start_date = $start_date;
        $this->end_date = $end_date;
    }



    //  ============ filter list =============
    public function filterList()
    {
        $filtering_list = ['today', 'yesterday', 'last_7_days', 'last_30_days', 'last_90_days', 'last_180_days', 'last_1_years', 'life_time', 'custom_date'];
        return send_single_data('filtering_list', $filtering_list, true);
    }

    /* =================================== report =================================== */
    public function report($data)
    {
        // Call define data function 
        $this->defineDate($data);

        // set start & end date 
        $start_date = $this->start_date;
        $end_date = $this->end_date;

        try {

            $report = array();
            // life time
            if ($end_date == 'life_time') {

                $report['total_user'] = DB::table('merchants')->where('status', 1)->count();
                $report['total_transaction'] = DB::table('subscription_bills')->count();
                $report['total_transaction_amount'] = DB::table('subscription_bills')->sum('amount');
                $report['total_transaction_paid_amount'] = DB::table('subscription_bills')->where('status', 'paid')->sum('amount');
                $report['total_transaction_unpaid_amount'] = DB::table('subscription_bills')->where('status', 'unpaid')->sum('amount');
            }
            // date to date
            else {
                // total user 
                $report['total_user'] = DB::table('merchants')->where('status', 1)
                    ->whereDate('created_at', '<=', $start_date)
                    ->whereDate('created_at', '>=', $end_date)
                    ->count();
                // total transaction
                $report['total_transaction'] = DB::table('subscription_bills')
                    ->whereDate('created_at', '<=', $start_date)
                    ->whereDate('created_at', '>=', $end_date)
                    ->count();
                // total transaction amount
                $report['total_transaction_amount'] = DB::table('subscription_bills')
                    ->whereDate('created_at', '<=', $start_date)
                    ->whereDate('created_at', '>=', $end_date)
                    ->sum('amount');
                // total transaction paid amount
                $report['total_transaction_paid_amount'] = DB::table('subscription_bills')->where('status', 'paid')
                    ->whereDate('created_at', '<=', $start_date)
                    ->whereDate('created_at', '>=', $end_date)
                    ->sum('amount');
                // total transaction unpaid amount
                $report['total_transaction_unpaid_amount'] = DB::table('subscription_bills')
                    ->whereDate('created_at', '<=', $start_date)
                    ->whereDate('created_at', '>=', $end_date)
                    ->where('status', 'unpaid')->sum('amount');
            }



            return send_single_data('report', $report, true);
        } catch (\Throwable $th) {
            return send_ms($th->getMessage(), false);
        }
    }

    /* =================================== Feedback Report =================================== */
    public function feedbackReport()
    {
        try {
            $feedback = [];
            $feedback['pending'] = DB::table('support_tickets')->where('status', 'pending')->count();
            $feedback['answer'] = DB::table('support_tickets')->where('status', 'answer')->count();
            $feedback['completed'] = DB::table('support_tickets')->where('status', 'completed')->count();
            $feedback['closed'] = DB::table('support_tickets')->where('status', 'closed')->count();
            $feedback['customer_review'] = DB::table('merchant_reviews')->count();
            return send_single_data('feedback', $feedback, true);
        } catch (\Throwable $th) {
            return send_ms($th->getMessage(), false);
        }
    }

    /* =================================== income list =================================== */
    public function incomeList($data)
    {
        // Call define data function 
        $this->defineDate($data);

        // set start & end date 
        $start_date = $this->start_date;
        $end_date = $this->end_date;

        try {
            // life time
            if ($end_date === 'life_time') {
                $income_list = AdminCreditCashbook::with('balance')->limit(15)->orderBy('id', 'DESC')->get();
            }
            // date to date
            else {
                $income_list = AdminCreditCashbook::with('balance')
                    ->whereDate('created_at', '<=', $start_date)
                    ->whereDate('created_at', '>=', $end_date)
                    ->limit(15)->orderBy('id', 'DESC')->get();
            }
            return send_single_data('income_list', $income_list, true);
        } catch (\Throwable $th) {
            return send_ms($th->getMessage(), false);
        }
    }

    /* =================================== expense list =================================== */
    public function expenseList($data)
    {
        // Call define data function 
        $this->defineDate($data);
        // set start & end date 
        $start_date = $this->start_date;
        $end_date = $this->end_date;

        try {
            // life time
            if ($end_date === 'life_time') {
                $expense_list = AdminDebitCashbook::with('balance')
                    ->limit(15)->orderBy('id', 'DESC')->get();
            }
            // date to date
            else {
                $expense_list = AdminDebitCashbook::with('balance')
                    ->whereDate('created_at', '<=', $start_date)
                    ->whereDate('created_at', '>=', $end_date)
                    ->limit(15)->orderBy('id', 'DESC')->get();
            }
            return send_single_data('expense_list', $expense_list, true);
        } catch (\Throwable $th) {
            return send_ms($th->getMessage(), false);
        }
    }

    /* =================================== get filter status list =================================== */
    public function filterStatus()
    {
        try {
            $filter_status = AdminFilterStatus::where('admin_id', admin_id())->first();
            return send_single_data('filter_status', $filter_status, true);
        } catch (\Throwable $th) {
            return send_ms($th->getMessage(), false);
        }
    }

    /* =================================== set filter status list =================================== */
    public function setFilterStatus($data)
    {
        try {
            $filter_status = AdminFilterStatus::where('admin_id', admin_id())->first();
            $filter_status->status = $data->status;
            $filter_status->save();
            return send_ms('Successfully changed status', true);
        } catch (\Throwable $th) {
            return send_ms($th->getMessage(), false);
        }
    }
    /* +++++++++++++++++++++++ End class +++++++++++++++++++++++ */


    public function projectInformation()
    {
        try{
            $projects = [];
            $projects['total_projects'] = Project::count();
            $projects['total_share'] = Project::sum('share_qty');
            $projects['total_sold'] = ProjectDirector::sum('share_qty');
            $projects['collected_amount'] = ProjectDirectorPayment::sum('amount');
            return send_single_data('all_projects', $projects, true);
        } catch(\Throwable $th){
            return send_ms($th->getMessage(), false);
        }
    }
}
